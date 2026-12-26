<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_admin();

$categories = farlex_get_categories();
$id = trim((string) ($_GET['id'] ?? $_POST['id'] ?? ''));
$existing = $id !== '' ? farlex_find_product_by_id($id) : null;
$isEdit = $existing !== null;

if ($id !== '' && !$isEdit && $_SERVER['REQUEST_METHOD'] === 'GET') {
    farlex_flash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

$form = $existing ?? [
    'id' => '',
    'slug' => '',
    'name' => '',
    'category' => 'Feed Liquid',
    'comp' => '',
    'uses' => '',
    'pack' => '',
    'description' => '',
    'image' => '',
    'featured' => false,
    'status' => 'published',
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!farlex_verify_csrf(is_string($token) ? $token : null)) {
        $error = 'Security token expired. Please try again.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Feed Liquid'));
        $comp = trim((string) ($_POST['comp'] ?? ''));
        $uses = trim((string) ($_POST['uses'] ?? ''));
        $pack = trim((string) ($_POST['pack'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $featured = isset($_POST['featured']);
        $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        $removeImage = isset($_POST['remove_image']);

        $validCats = array_column($categories, 'id');
        if (!in_array($category, $validCats, true)) {
            $category = (string) ($validCats[0] ?? 'Feed Liquid');
        }

        $form = [
            'id' => $id,
            'slug' => $slug,
            'name' => $name,
            'category' => $category,
            'comp' => $comp,
            'uses' => $uses,
            'pack' => $pack,
            'description' => $description,
            'image' => (string) ($existing['image'] ?? ''),
            'featured' => $featured,
            'status' => $status,
        ];

        if ($name === '' || $comp === '' || $pack === '') {
            $error = 'Product Name, Composition, and Packing are required.';
        } else {
            try {
                $imagePath = (string) ($existing['image'] ?? '');
                $uploaded = isset($_FILES['image']) ? farlex_handle_image_upload($_FILES['image']) : null;
                if ($uploaded !== null) {
                    if ($imagePath !== '') {
                        farlex_delete_uploaded_image($imagePath);
                    }
                    $imagePath = $uploaded;
                } elseif ($removeImage && $imagePath !== '') {
                    farlex_delete_uploaded_image($imagePath);
                    $imagePath = '';
                }

                $saved = farlex_save_product([
                    'name' => $name,
                    'slug' => $slug,
                    'category' => $category,
                    'comp' => $comp,
                    'uses' => $uses,
                    'pack' => $pack,
                    'description' => $description,
                    'image' => $imagePath,
                    'featured' => $featured,
                    'status' => $status,
                ], $isEdit ? $id : null);

                farlex_flash('success', ($isEdit ? 'Updated ' : 'Uploaded ') . $saved['name'] . ' successfully.');
                header('Location: product-view.php?id=' . rawurlencode((string) $saved['id']));
                exit;
            } catch (Throwable $e) {
                $error = $e->getMessage();
            }
        }
    }
}

$csrf = farlex_csrf_token();
admin_render_header($isEdit ? 'Edit Product' : 'Upload New Product', $isEdit ? 'products' : 'add');
?>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="index.php" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-forest">
        <i class="fa-solid fa-arrow-left"></i> Back to Products
    </a>
    <?php if ($isEdit): ?>
        <div class="flex items-center gap-2">
            <a href="product-view.php?id=<?= rawurlencode((string) $form['id']) ?>" class="inline-flex items-center gap-1.5 text-xs font-bold bg-white border border-slate-200 hover:border-forest text-slate-700 px-3 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-eye text-emeraldVet"></i> Backend View
            </a>
            <a href="../product.php?slug=<?= rawurlencode((string) $form['slug']) ?>&preview=1" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-bold bg-emerald-50 hover:bg-emeraldVet hover:text-white text-emeraldVet px-3 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if ($error !== ''): ?>
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold rounded-2xl px-4 py-3.5 flex items-center gap-2.5">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?= farlex_e($error) ?></span>
    </div>
<?php endif; ?>

<form method="POST" action="product-form.php<?= $isEdit ? '?id=' . rawurlencode((string) $form['id']) : '' ?>" enctype="multipart/form-data" class="grid lg:grid-cols-12 gap-6 items-start">
    <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
    <input type="hidden" name="id" value="<?= farlex_e((string) $form['id']) ?>">

    <!-- Left Column: Product Details -->
    <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="font-heading font-extrabold text-xl text-slate-900">
                <?= $isEdit ? 'Edit Product Information' : 'New Product Details' ?>
            </h2>
            <p class="text-xs text-slate-500 mt-1">All published products update instantly on the landing page and single product page.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Product Name <span class="text-rose-500">*</span></label>
                <input id="name" name="name" type="text" required value="<?= farlex_e((string) $form['name']) ?>" placeholder="e.g. CALBOLEX-DS"
                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>
            <div>
                <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Category <span class="text-rose-500">*</span></label>
                <select id="category" name="category" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= farlex_e((string) $cat['id']) ?>" <?= $form['category'] === $cat['id'] ? 'selected' : '' ?>>
                            <?= farlex_e((string) $cat['id']) ?> — <?= farlex_e((string) $cat['hindi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="pack" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Packing Available <span class="text-rose-500">*</span></label>
                <input id="pack" name="pack" type="text" required value="<?= farlex_e((string) $form['pack']) ?>" placeholder="e.g. 500 ml, 1 Ltr, 5 Ltr"
                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>
            <div>
                <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">URL Slug <span class="text-slate-400 font-normal normal-case">(optional, auto-generated)</span></label>
                <input id="slug" name="slug" type="text" value="<?= farlex_e((string) $form['slug']) ?>" placeholder="e.g. calbolex-ds"
                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest">
            </div>
        </div>

        <div>
            <label for="comp" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Composition <span class="text-rose-500">*</span></label>
            <textarea id="comp" name="comp" rows="2" required placeholder="e.g. Advance Chelated Minerals, Vitamins & Milk Enhancer Liquid Calcium"
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest"><?= farlex_e((string) $form['comp']) ?></textarea>
        </div>

        <div>
            <label for="uses" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Indications &amp; Uses (English / हिंदी)</label>
            <textarea id="uses" name="uses" rows="3" placeholder="English description. / हिंदी उपयोग विवरण।"
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest"><?= farlex_e((string) $form['uses']) ?></textarea>
        </div>

        <div>
            <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Full Single-Page Description / Dosage Notes <span class="text-slate-400 font-normal normal-case">(optional)</span></label>
            <textarea id="description" name="description" rows="4" placeholder="Extra dosage guidance, storage instructions, or benefits shown on the dedicated single product page..."
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest"><?= farlex_e((string) $form['description']) ?></textarea>
        </div>
    </div>

    <!-- Right Column: Image Upload & Publishing -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Image Upload Box -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="font-heading font-extrabold text-base text-slate-900">Product Image</h3>

            <div id="imagePreviewWrap" class="aspect-square rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center overflow-hidden p-3 relative">
                <?php if (!empty($form['image'])): ?>
                    <img id="imagePreview" src="../<?= farlex_e((string) $form['image']) ?>" alt="Preview" class="w-full h-full object-contain rounded-xl">
                    <div id="imagePlaceholder" class="hidden text-center text-slate-400">
                        <i class="fa-solid fa-cloud-arrow-up text-3xl mb-2"></i>
                        <div class="text-xs font-semibold">JPG, PNG, WebP or GIF (max 5 MB)</div>
                    </div>
                <?php else: ?>
                    <img id="imagePreview" src="" alt="Preview" class="hidden w-full h-full object-contain rounded-xl">
                    <div id="imagePlaceholder" class="text-center text-slate-400 px-4">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl text-emeraldVet/60 mb-2"></i>
                        <div class="text-xs font-bold text-slate-600">Upload product photo</div>
                        <div class="text-[11px] text-slate-400 mt-1">JPG, PNG, WebP or GIF • Max 5 MB</div>
                    </div>
                <?php endif; ?>
            </div>

            <label class="block w-full text-center bg-emerald-50 hover:bg-emerald-100 text-forest font-bold text-xs py-3 px-4 rounded-xl cursor-pointer transition-colors border border-emerald-200">
                <i class="fa-solid fa-upload mr-1.5"></i> Choose Image File
                <input id="imageInput" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden">
            </label>

            <?php if (!empty($form['image'])): ?>
                <label class="flex items-center gap-2 text-xs font-semibold text-rose-600 cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                    Remove current image
                </label>
            <?php endif; ?>
        </div>

        <!-- Publishing Controls -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="font-heading font-extrabold text-base text-slate-900">Publishing</h3>

            <div>
                <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Visibility Status</label>
                <select id="status" name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-forest">
                    <option value="published" <?= ($form['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published (Visible on site)</option>
                    <option value="draft" <?= ($form['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Hidden from public)</option>
                </select>
            </div>

            <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input type="checkbox" name="featured" value="1" <?= !empty($form['featured']) ? 'checked' : '' ?> class="w-4 h-4 rounded border-slate-300 text-forest focus:ring-forest">
                <span>
                    <span class="block text-xs font-bold text-slate-800">Mark as Featured</span>
                    <span class="block text-[11px] text-slate-500">Highlights with a star badge</span>
                </span>
            </label>

            <button type="submit" class="w-full bg-forest hover:bg-emeraldVet text-white font-bold text-sm py-3.5 rounded-xl shadow-md hover:shadow-lg flex items-center justify-center gap-2 transition-all">
                <i class="fa-solid fa-floppy-disk text-gold"></i>
                <?= $isEdit ? 'Save Changes' : 'Upload Product' ?>
            </button>

            <a href="index.php" class="block text-center text-xs font-bold text-slate-500 hover:text-slate-800 py-1">Cancel</a>
        </div>
    </div>
</form>

<script>
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');
const imagePlaceholder = document.getElementById('imagePlaceholder');

if (imageInput) {
    imageInput.addEventListener('change', () => {
        const file = imageInput.files && imageInput.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.src = e.target.result;
            imagePreview.classList.remove('hidden');
            if (imagePlaceholder) imagePlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });
}
</script>

<?php admin_render_footer(); ?>
