<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_admin();

// Handle Delete / Toggle Status POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!farlex_verify_csrf(is_string($token) ? $token : null)) {
        farlex_flash('error', 'Security token expired. Please try again.');
        header('Location: index.php');
        exit;
    }

    $action = (string) ($_POST['action'] ?? '');
    $id = trim((string) ($_POST['id'] ?? ''));

    if ($action === 'delete' && $id !== '') {
        if (farlex_delete_product($id)) {
            farlex_flash('success', 'Product deleted successfully.');
        } else {
            farlex_flash('error', 'Product not found.');
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'toggle_status' && $id !== '') {
        $prod = farlex_find_product_by_id($id);
        if ($prod !== null) {
            $prod['status'] = ($prod['status'] ?? 'published') === 'published' ? 'draft' : 'published';
            farlex_save_product($prod, $id);
            farlex_flash('success', $prod['name'] . ' marked as ' . ucfirst($prod['status']) . '.');
        }
        header('Location: index.php');
        exit;
    }
}

$allProducts = farlex_get_all_products();
$categories = farlex_get_categories();
$inquiries = farlex_get_inquiries();

$totalCount = count($allProducts);
$publishedCount = count(array_filter($allProducts, static fn(array $p): bool => ($p['status'] ?? 'published') === 'published'));
$withImagesCount = count(array_filter($allProducts, static fn(array $p): bool => !empty($p['image'])));
$draftCount = $totalCount - $publishedCount;

// Filters
$q = trim((string) ($_GET['q'] ?? ''));
$catFilter = trim((string) ($_GET['category'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));

$filtered = array_values(array_filter($allProducts, static function (array $p) use ($q, $catFilter, $statusFilter): bool {
    if ($catFilter !== '' && ($p['category'] ?? '') !== $catFilter) {
        return false;
    }
    if ($statusFilter !== '' && ($p['status'] ?? 'published') !== $statusFilter) {
        return false;
    }
    if ($q !== '') {
        $haystack = strtolower(($p['name'] ?? '') . ' ' . ($p['comp'] ?? '') . ' ' . ($p['pack'] ?? '') . ' ' . ($p['category'] ?? ''));
        if (!str_contains($haystack, strtolower($q))) {
            return false;
        }
    }
    return true;
}));

$csrf = farlex_csrf_token();
admin_render_header('Product Dashboard', 'products');
?>

<!-- KPI Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Products</span>
            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-forest flex items-center justify-center"><i class="fa-solid fa-boxes-stacked"></i></span>
        </div>
        <div class="font-heading font-extrabold text-3xl text-slate-900 mt-2"><?= $totalCount ?></div>
        <div class="text-xs text-slate-500 mt-1"><?= count($categories) ?> active categories</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Published</span>
            <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center"><i class="fa-solid fa-circle-check"></i></span>
        </div>
        <div class="font-heading font-extrabold text-3xl text-slate-900 mt-2"><?= $publishedCount ?></div>
        <div class="text-xs text-slate-500 mt-1"><?= $draftCount ?> draft(s) hidden</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">With Images</span>
            <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i class="fa-solid fa-image"></i></span>
        </div>
        <div class="font-heading font-extrabold text-3xl text-slate-900 mt-2"><?= $withImagesCount ?></div>
        <div class="text-xs text-slate-500 mt-1">Uploaded product photos</div>
    </div>
    <a href="inquiries.php" class="bg-white rounded-2xl border border-slate-200 hover:border-forest p-5 shadow-sm transition-colors block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Inquiries</span>
            <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center"><i class="fa-solid fa-envelope-open-text"></i></span>
        </div>
        <div class="font-heading font-extrabold text-3xl text-slate-900 mt-2"><?= count($inquiries) ?></div>
        <div class="text-xs text-emeraldVet font-semibold mt-1">View submissions →</div>
    </a>
</div>

<!-- Filter Bar -->
<form method="GET" action="index.php" class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
    <div class="md:col-span-5 relative">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" name="q" value="<?= farlex_e($q) ?>" placeholder="Search by name, composition, packing..."
               class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
    </div>
    <div class="md:col-span-3">
        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= farlex_e((string) $cat['id']) ?>" <?= $catFilter === $cat['id'] ? 'selected' : '' ?>>
                    <?= farlex_e((string) $cat['id']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="md:col-span-2">
        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            <option value="">All Status</option>
            <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
            <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
    </div>
    <div class="md:col-span-2 flex gap-2">
        <button type="submit" class="flex-1 bg-forest hover:bg-emeraldVet text-white font-bold text-xs py-2.5 px-3 rounded-xl transition-colors">Filter</button>
        <?php if ($q !== '' || $catFilter !== '' || $statusFilter !== ''): ?>
            <a href="index.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-2.5 px-3 rounded-xl transition-colors">Reset</a>
        <?php endif; ?>
    </div>
</form>

<!-- Products Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
        <h2 class="font-heading font-extrabold text-base text-slate-900">
            Products Catalogue <span class="text-xs font-semibold text-slate-400 ml-1">(<?= count($filtered) ?> shown)</span>
        </h2>
        <div class="flex items-center gap-2">
            <a href="import.php" class="inline-flex items-center gap-1.5 text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-forest border border-emerald-200 px-3.5 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-file-csv text-emeraldVet"></i> CSV Sheet Import
            </a>
            <a href="product-form.php" class="inline-flex items-center gap-1.5 text-xs font-bold bg-gold hover:bg-gold-light text-forest-dark px-3.5 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-cloud-arrow-up"></i> Add / Upload Product
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3 px-4">Product</th>
                    <th class="py-3 px-4">Category</th>
                    <th class="py-3 px-4">Packing</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (empty($filtered)): ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-500">
                            <i class="fa-solid fa-box-open text-3xl text-slate-300 mb-2 block"></i>
                            No products match your filter.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filtered as $p): ?>
                        <?php
                        $style = farlex_category_style((string) $p['category']);
                        $isPub = ($p['status'] ?? 'published') === 'published';
                        ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3.5">
                                    <a href="product-view.php?id=<?= rawurlencode((string) $p['id']) ?>" class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 bg-slate-50 flex items-center justify-center shrink-0">
                                        <?php if (!empty($p['image'])): ?>
                                            <img src="../<?= farlex_e((string) $p['image']) ?>" alt="<?= farlex_e((string) $p['name']) ?>" class="w-full h-full object-contain p-1">
                                        <?php else: ?>
                                            <span class="w-full h-full bg-gradient-to-br <?= farlex_e($style['gradient']) ?> text-gold flex items-center justify-center">
                                                <i class="fa-solid <?= farlex_e($style['icon']) ?> text-base"></i>
                                            </span>
                                        <?php endif; ?>
                                    </a>
                                    <div class="min-w-0 max-w-xs">
                                        <a href="product-view.php?id=<?= rawurlencode((string) $p['id']) ?>" class="font-heading font-extrabold text-slate-900 hover:text-forest truncate block">
                                            <?= farlex_e((string) $p['name']) ?>
                                            <?php if (!empty($p['featured'])): ?>
                                                <i class="fa-solid fa-star text-amber-400 text-xs ml-1" title="Featured"></i>
                                            <?php endif; ?>
                                        </a>
                                        <div class="text-xs text-slate-500 truncate"><?= farlex_e((string) $p['comp']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg <?= farlex_e($style['badge']) ?>">
                                    <?= farlex_e((string) $p['category']) ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                                <?= farlex_e((string) $p['pack']) ?>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <form method="POST" action="index.php" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id" value="<?= farlex_e((string) $p['id']) ?>">
                                    <button type="submit" title="Click to toggle status"
                                            class="text-[11px] font-bold px-2.5 py-1 rounded-full inline-flex items-center gap-1.5 transition-colors <?= $isPub ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $isPub ? 'bg-emerald-500' : 'bg-amber-500' ?>"></span>
                                        <?= $isPub ? 'Published' : 'Draft' ?>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="product-view.php?id=<?= rawurlencode((string) $p['id']) ?>" title="View inside Backend"
                                       class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-forest hover:text-white text-slate-700 inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <a href="../product.php?slug=<?= rawurlencode((string) $p['slug']) ?><?= $isPub ? '' : '&preview=1' ?>" target="_blank" rel="noopener" title="Open Single Product Page"
                                       class="w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emeraldVet hover:text-white text-emeraldVet inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                    </a>
                                    <a href="product-form.php?id=<?= rawurlencode((string) $p['id']) ?>" title="Edit / Upload Image"
                                       class="w-8 h-8 rounded-lg bg-amber-50 hover:bg-gold hover:text-forest-dark text-amber-700 inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                    <form method="POST" action="index.php" class="inline" onsubmit="return confirm('Delete <?= farlex_e(addslashes((string) $p['name'])) ?> permanently?');">
                                        <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= farlex_e((string) $p['id']) ?>">
                                        <button type="submit" title="Delete Product"
                                                class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 inline-flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_render_footer(); ?>
