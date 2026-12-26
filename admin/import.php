<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_admin();

// Handle CSV Template / Export downloads before any HTML output
$download = (string) ($_GET['download'] ?? '');
if ($download === 'template' || $download === 'export') {
    $filename = $download === 'template'
        ? 'farlex-products-template.csv'
        : 'farlex-products-export-' . date('Ymd') . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    // UTF-8 BOM so Microsoft Excel displays Hindi text cleanly
    echo "\xEF\xBB\xBF";

    $out = fopen('php://output', 'w');
    if ($out !== false) {
        fputcsv($out, ['name', 'category', 'pack', 'comp', 'uses', 'description', 'image', 'featured', 'status', 'slug'], ',', '"', '');
        if ($download === 'template') {
            fputcsv($out, [
                'SAMPLE-TONIC',
                'Feed Liquid',
                '500 ml, 1 Ltr',
                'Multivitamin, Herbal Liver Extract & Minerals',
                'Improves appetite and milk yield. / भूख एवं दूध उत्पादन बढ़ाने में सहायक।',
                'Give 50 ml twice daily or as directed by Veterinarian.',
                '',
                'yes',
                'published',
                'sample-tonic',
            ], ',', '"', '');
            fputcsv($out, [
                'SAMPLE-BOLUS',
                'Bolus',
                '10x4',
                'Calcium, Phosphorus & Vitamin D3',
                'Supports bone health and recovery. / हड्डियों की मजबूती के लिए।',
                '',
                '',
                'no',
                'published',
                'sample-bolus',
            ], ',', '"', '');
        } else {
            foreach (farlex_get_all_products() as $p) {
                fputcsv($out, [
                    (string) ($p['name'] ?? ''),
                    (string) ($p['category'] ?? ''),
                    (string) ($p['pack'] ?? ''),
                    (string) ($p['comp'] ?? ''),
                    (string) ($p['uses'] ?? ''),
                    (string) ($p['description'] ?? ''),
                    (string) ($p['image'] ?? ''),
                    !empty($p['featured']) ? 'yes' : 'no',
                    (string) ($p['status'] ?? 'published'),
                    (string) ($p['slug'] ?? ''),
                ], ',', '"', '');
            }
        }
        fclose($out);
    }
    exit;
}

$error = '';
$previewRows = null;
$parseErrors = [];
$importMode = 'update';
$tokenKey = 'farlex_csv_pending';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfPost = $_POST['csrf_token'] ?? null;
    if (!farlex_verify_csrf(is_string($csrfPost) ? $csrfPost : null)) {
        $error = 'Security token expired. Please try again.';
    } else {
        $step = (string) ($_POST['step'] ?? 'preview');
        $importMode = in_array($_POST['mode'] ?? 'update', ['update', 'skip', 'create'], true)
            ? (string) $_POST['mode']
            : 'update';

        if ($step === 'cancel') {
            unset($_SESSION[$tokenKey]);
            header('Location: import.php');
            exit;
        }

        if ($step === 'preview') {
            if (!isset($_FILES['csv_file']) || ($_FILES['csv_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $error = 'Please choose a valid .csv file to upload.';
            } else {
                $origName = strtolower((string) ($_FILES['csv_file']['name'] ?? ''));
                if (!str_ends_with($origName, '.csv')) {
                    $error = 'Only .csv files are supported. Save your Excel / Google Sheet as CSV (UTF-8) first.';
                } elseif (($_FILES['csv_file']['size'] ?? 0) > 5 * 1024 * 1024) {
                    $error = 'CSV file must be 5 MB or smaller.';
                } else {
                    try {
                        $parsed = farlex_parse_products_csv((string) $_FILES['csv_file']['tmp_name']);
                        if (empty($parsed['rows'])) {
                            $error = 'No valid product rows found in the CSV sheet.';
                        } else {
                            $previewRows = $parsed['rows'];
                            $parseErrors = $parsed['errors'];
                            $_SESSION[$tokenKey] = [
                                'rows' => $previewRows,
                                'mode' => $importMode,
                            ];
                        }
                    } catch (Throwable $e) {
                        $error = $e->getMessage();
                    }
                }
            }
        } elseif ($step === 'confirm') {
            $pending = $_SESSION[$tokenKey] ?? null;
            if (!is_array($pending) || empty($pending['rows'])) {
                $error = 'No pending CSV import found. Please upload the sheet again.';
            } else {
                $modeToUse = in_array($_POST['mode'] ?? ($pending['mode'] ?? 'update'), ['update', 'skip', 'create'], true)
                    ? (string) ($_POST['mode'] ?? $pending['mode'])
                    : 'update';
                $result = farlex_bulk_import_products($pending['rows'], $modeToUse);
                unset($_SESSION[$tokenKey]);
                farlex_flash(
                    'success',
                    sprintf(
                        'CSV Import complete: %d added, %d updated, %d skipped.',
                        $result['added'],
                        $result['updated'],
                        $result['skipped']
                    )
                );
                header('Location: index.php');
                exit;
            }
        }
    }
}

$existingByKey = [];
foreach (farlex_get_all_products() as $ep) {
    $existingByKey[strtolower((string) ($ep['name'] ?? ''))] = true;
    $existingByKey[(string) ($ep['slug'] ?? '')] = true;
}

$csrf = farlex_csrf_token();
admin_render_header('CSV Sheet Bulk Import', 'import');
?>

<!-- Download Template / Export Bar -->
<div class="grid sm:grid-cols-2 gap-4 mb-6">
    <a href="import.php?download=template" class="bg-white rounded-2xl border border-slate-200 hover:border-forest p-5 shadow-sm flex items-center gap-4 transition-all group">
        <span class="w-12 h-12 rounded-2xl bg-emerald-50 text-forest group-hover:bg-forest group-hover:text-gold flex items-center justify-center transition-colors shrink-0">
            <i class="fa-solid fa-file-arrow-down text-xl"></i>
        </span>
        <div>
            <div class="font-heading font-extrabold text-sm text-slate-900">Download Sample CSV Template</div>
            <div class="text-xs text-slate-500 mt-0.5">Ready for Excel / Google Sheets (UTF-8 Hindi supported).</div>
        </div>
    </a>

    <a href="import.php?download=export" class="bg-white rounded-2xl border border-slate-200 hover:border-forest p-5 shadow-sm flex items-center gap-4 transition-all group">
        <span class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 group-hover:bg-gold group-hover:text-forest-dark flex items-center justify-center transition-colors shrink-0">
            <i class="fa-solid fa-file-export text-xl"></i>
        </span>
        <div>
            <div class="font-heading font-extrabold text-sm text-slate-900">Export Current Products CSV</div>
            <div class="text-xs text-slate-500 mt-0.5">Download all <?= count(farlex_get_all_products()) ?> products to edit in bulk &amp; re-upload.</div>
        </div>
    </a>
</div>

<?php if ($error !== ''): ?>
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold rounded-2xl px-4 py-3.5 flex items-center gap-2.5">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?= farlex_e($error) ?></span>
    </div>
<?php endif; ?>

<?php if ($previewRows === null): ?>
    <!-- Step 1: Upload Form -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h2 class="font-heading font-extrabold text-xl text-slate-900 mb-1">Upload Products CSV Sheet</h2>
        <p class="text-xs text-slate-500 mb-6">
            Upload your sheet to preview every row before saving to the live website. Supported columns:
            <code class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-800">name, category, pack, comp, uses, description, image, featured, status, slug</code>
        </p>

        <form method="POST" action="import.php" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
            <input type="hidden" name="step" value="preview">

            <label class="block border-2 border-dashed border-slate-300 hover:border-forest bg-slate-50 rounded-2xl p-10 text-center cursor-pointer transition-colors">
                <i class="fa-solid fa-file-csv text-5xl text-emeraldVet/70 mb-3 block"></i>
                <div class="font-heading font-bold text-slate-800 text-sm">Click to choose your CSV sheet</div>
                <div class="text-xs text-slate-500 mt-1">`.csv` UTF-8 format • Max 5 MB • Hindi/Devanagari supported</div>
                <input id="csvFileInput" type="file" name="csv_file" accept=".csv,text/csv" required class="hidden">
                <div id="csvFileName" class="mt-3 text-xs font-bold text-forest"></div>
            </label>

            <div class="grid sm:grid-cols-3 gap-3">
                <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="radio" name="mode" value="update" checked class="mt-1 text-forest focus:ring-forest">
                    <span>
                        <span class="block text-xs font-bold text-slate-900">Update Existing</span>
                        <span class="block text-[11px] text-slate-500">Adds new rows &amp; updates matching names/slugs</span>
                    </span>
                </label>
                <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="radio" name="mode" value="skip" class="mt-1 text-forest focus:ring-forest">
                    <span>
                        <span class="block text-xs font-bold text-slate-900">Skip Duplicates</span>
                        <span class="block text-[11px] text-slate-500">Only adds brand-new products</span>
                    </span>
                </label>
                <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="radio" name="mode" value="create" class="mt-1 text-forest focus:ring-forest">
                    <span>
                        <span class="block text-xs font-bold text-slate-900">Always Create New</span>
                        <span class="block text-[11px] text-slate-500">Creates new entries with unique slugs</span>
                    </span>
                </label>
            </div>

            <button type="submit" class="bg-forest hover:bg-emeraldVet text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-md inline-flex items-center gap-2 transition-all">
                <i class="fa-solid fa-magnifying-glass text-gold"></i> Preview CSV Before Import
            </button>
        </form>
    </div>

    <div class="mt-6 bg-emerald-50/70 border border-emerald-200 rounded-2xl p-5 text-xs text-slate-700 space-y-1.5">
        <div class="font-heading font-extrabold text-forest text-sm"><i class="fa-solid fa-circle-info mr-1.5"></i> Valid Categories</div>
        <div class="flex flex-wrap gap-1.5 pt-1">
            <?php foreach (farlex_get_categories() as $cat): ?>
                <span class="bg-white border border-emerald-200 text-forest font-bold px-2.5 py-1 rounded-lg"><?= farlex_e((string) $cat['id']) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        const csvInput = document.getElementById('csvFileInput');
        const csvName = document.getElementById('csvFileName');
        if (csvInput && csvName) {
            csvInput.addEventListener('change', () => {
                csvName.textContent = csvInput.files && csvInput.files[0] ? 'Selected: ' + csvInput.files[0].name : '';
            });
        }
    </script>
<?php else: ?>
    <!-- Step 2: Preview & Confirm -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-heading font-extrabold text-lg text-slate-900">Preview Ready — <?= count($previewRows) ?> Row(s) Found</h2>
                <p class="text-xs text-slate-500">Review the parsed products below and click Confirm Import to save them.</p>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="import.php" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                    <input type="hidden" name="step" value="cancel">
                    <button type="submit" class="text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2.5 rounded-xl transition-colors">Cancel</button>
                </form>
                <form method="POST" action="import.php" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                    <input type="hidden" name="step" value="confirm">
                    <input type="hidden" name="mode" value="<?= farlex_e($importMode) ?>">
                    <button type="submit" class="text-xs font-bold bg-forest hover:bg-emeraldVet text-white px-5 py-2.5 rounded-xl shadow-md transition-colors inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-check text-gold"></i> Confirm Import (<?= farlex_e(ucfirst($importMode)) ?>)
                    </button>
                </form>
            </div>
        </div>

        <?php if (!empty($parseErrors)): ?>
            <div class="px-6 py-3 bg-amber-50 border-b border-amber-200 text-xs text-amber-800 space-y-0.5">
                <?php foreach ($parseErrors as $pe): ?>
                    <div><i class="fa-solid fa-triangle-exclamation mr-1"></i><?= farlex_e($pe) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Product Name</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Packing</th>
                        <th class="py-3 px-4">Composition</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($previewRows as $r): ?>
                        <?php
                        $slugKey = $r['slug'] !== '' ? farlex_slugify($r['slug']) : farlex_slugify($r['name']);
                        $exists = isset($existingByKey[strtolower($r['name'])]) || isset($existingByKey[$slugKey]);
                        $actionLabel = !$exists ? 'New' : ($importMode === 'skip' ? 'Skip' : ($importMode === 'create' ? 'New Copy' : 'Update'));
                        $actionCls = !$exists || $importMode === 'create'
                            ? 'bg-emerald-50 text-emerald-700'
                            : ($importMode === 'skip' ? 'bg-slate-100 text-slate-500' : 'bg-amber-50 text-amber-700');
                        ?>
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4 whitespace-nowrap"><span class="font-bold px-2.5 py-0.5 rounded-full <?= $actionCls ?>"><?= $actionLabel ?></span></td>
                            <td class="py-3 px-4 font-bold text-slate-900 whitespace-nowrap"><?= farlex_e($r['name']) ?></td>
                            <td class="py-3 px-4 whitespace-nowrap text-slate-700"><?= farlex_e($r['category']) ?></td>
                            <td class="py-3 px-4 whitespace-nowrap text-slate-600"><?= farlex_e($r['pack']) ?></td>
                            <td class="py-3 px-4 max-w-xs truncate text-slate-600"><?= farlex_e($r['comp']) ?></td>
                            <td class="py-3 px-4 whitespace-nowrap font-semibold text-slate-700"><?= farlex_e(ucfirst($r['status'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php admin_render_footer(); ?>
