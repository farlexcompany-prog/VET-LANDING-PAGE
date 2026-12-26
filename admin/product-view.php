<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_admin();

$id = trim((string) ($_GET['id'] ?? ''));
$product = $id !== '' ? farlex_find_product_by_id($id) : null;

if ($product === null) {
    farlex_flash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

$style = farlex_category_style((string) $product['category']);
$isPub = ($product['status'] ?? 'published') === 'published';
$liveUrl = '../product.php?slug=' . rawurlencode((string) $product['slug']) . ($isPub ? '' : '&preview=1');
$csrf = farlex_csrf_token();

admin_render_header('Product View: ' . $product['name'], 'products');
?>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="index.php" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-forest">
        <i class="fa-solid fa-arrow-left"></i> Back to Products
    </a>
    <div class="flex flex-wrap items-center gap-2">
        <a href="<?= farlex_e($liveUrl) ?>" target="_blank" rel="noopener"
           class="inline-flex items-center gap-1.5 text-xs font-bold bg-emerald-50 hover:bg-emeraldVet hover:text-white text-emeraldVet px-3.5 py-2 rounded-xl border border-emerald-200 transition-colors">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Public Single Page
        </a>
        <a href="product-form.php?id=<?= rawurlencode((string) $product['id']) ?>"
           class="inline-flex items-center gap-1.5 text-xs font-bold bg-gold hover:bg-gold-light text-forest-dark px-3.5 py-2 rounded-xl transition-colors">
            <i class="fa-solid fa-pen"></i> Edit / Upload Image
        </a>
        <form method="POST" action="index.php" class="inline" onsubmit="return confirm('Delete this product permanently?');">
            <input type="hidden" name="csrf_token" value="<?= farlex_e($csrf) ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= farlex_e((string) $product['id']) ?>">
            <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-bold bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 px-3.5 py-2 rounded-xl border border-rose-200 transition-colors">
                <i class="fa-solid fa-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

<!-- Backend Single Product Card -->
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid lg:grid-cols-12 mb-6">
    <div class="lg:col-span-4 bg-slate-50 border-b lg:border-b-0 lg:border-r border-slate-200 p-6 flex items-center justify-center">
        <?php if (!empty($product['image'])): ?>
            <div class="w-full aspect-square rounded-2xl overflow-hidden bg-white border border-slate-200 flex items-center justify-center">
                <img src="../<?= farlex_e((string) $product['image']) ?>" alt="<?= farlex_e((string) $product['name']) ?>" class="w-full h-full object-contain p-3">
            </div>
        <?php else: ?>
            <div class="w-full aspect-square rounded-2xl bg-gradient-to-br <?= farlex_e($style['gradient']) ?> text-white flex flex-col items-center justify-center p-6 text-center">
                <i class="fa-solid <?= farlex_e($style['icon']) ?> text-5xl text-gold mb-3"></i>
                <div class="font-heading font-extrabold text-xl"><?= farlex_e((string) $product['name']) ?></div>
                <div class="text-xs text-white/80 mt-2">No custom image uploaded yet</div>
                <a href="product-form.php?id=<?= rawurlencode((string) $product['id']) ?>" class="mt-4 bg-white/15 hover:bg-gold hover:text-forest-dark text-xs font-bold px-3.5 py-2 rounded-xl transition-colors">
                    <i class="fa-solid fa-upload mr-1"></i> Upload Photo
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="lg:col-span-8 p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold px-3 py-1 rounded-lg <?= farlex_e($style['badge']) ?>"><?= farlex_e((string) $product['category']) ?></span>
            <span class="text-xs font-bold px-3 py-1 rounded-full <?= $isPub ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                <?= $isPub ? 'Published' : 'Draft (Hidden)' ?>
            </span>
            <?php if (!empty($product['featured'])): ?>
                <span class="text-xs font-bold px-3 py-1 rounded-lg bg-amber-100 text-amber-800">
                    <i class="fa-solid fa-star text-amber-500 mr-1"></i> Featured
                </span>
            <?php endif; ?>
        </div>

        <h2 class="font-heading font-extrabold text-3xl text-slate-900"><?= farlex_e((string) $product['name']) ?></h2>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Product ID</div>
                <div class="text-sm font-mono font-bold text-slate-800 mt-0.5"><?= farlex_e((string) $product['id']) ?></div>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Single Page URL</div>
                <a href="<?= farlex_e($liveUrl) ?>" target="_blank" rel="noopener" class="text-sm font-mono font-bold text-emeraldVet hover:underline mt-0.5 block truncate">
                    product.php?slug=<?= farlex_e((string) $product['slug']) ?>
                </a>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Packing Available</div>
                <div class="text-sm font-bold text-forest mt-0.5"><?= farlex_e((string) $product['pack']) ?></div>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Last Updated (UTC)</div>
                <div class="text-sm font-semibold text-slate-700 mt-0.5"><?= farlex_e(substr((string) ($product['updated_at'] ?? ''), 0, 19)) ?></div>
            </div>
        </div>

        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Composition</div>
            <p class="text-sm font-semibold text-slate-900 bg-slate-50 border border-slate-200 rounded-xl p-3.5"><?= farlex_e((string) $product['comp']) ?></p>
        </div>

        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Indications &amp; Uses (English / हिंदी)</div>
            <p class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3.5 leading-relaxed"><?= farlex_e((string) $product['uses']) ?></p>
        </div>

        <?php if (!empty($product['description'])): ?>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Detailed Description</div>
                <p class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3.5 leading-relaxed whitespace-pre-line"><?= farlex_e((string) $product['description']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Embedded Single Product Page Live Preview -->
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
            <i class="fa-solid fa-desktop text-emeraldVet"></i>
            Live Single Page Preview
            <span class="text-[11px] font-mono text-slate-400 hidden sm:inline">product.php?slug=<?= farlex_e((string) $product['slug']) ?></span>
        </div>
        <a href="<?= farlex_e($liveUrl) ?>" target="_blank" rel="noopener" class="text-xs font-bold text-forest hover:text-emeraldVet inline-flex items-center gap-1">
            Full Screen <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
        </a>
    </div>
    <iframe src="<?= farlex_e($liveUrl) ?>" title="Live Single Product Page Preview" class="w-full h-[680px] border-0 bg-white"></iframe>
</div>

<?php admin_render_footer(); ?>
