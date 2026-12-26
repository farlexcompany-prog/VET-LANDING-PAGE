<?php
declare(strict_types=1);

$site = require __DIR__ . '/config/site.php';
$catalog = require __DIR__ . '/data/catalog.php';
require_once __DIR__ . '/includes/logo.php';
require_once __DIR__ . '/includes/repository.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$isAdminPreview = farlex_is_admin_logged_in() && isset($_GET['preview']);
$product = $slug !== '' ? farlex_find_product_by_slug($slug, $isAdminPreview) : null;

if ($product === null) {
    http_response_code(404);
}

$allPublished = farlex_get_published_products();
$related = [];
if ($product !== null) {
    foreach ($allPublished as $item) {
        if (($item['id'] ?? '') !== ($product['id'] ?? '') && ($item['category'] ?? '') === ($product['category'] ?? '')) {
            $related[] = $item;
        }
    }
    $related = array_slice($related, 0, 3);
}

$pageTitle = $product !== null
    ? $product['name'] . ' | ' . $site['site_name']
    : 'Product Not Found | ' . $site['site_name'];
$catStyle = $product !== null ? farlex_category_style((string) $product['category']) : farlex_category_style('');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= farlex_e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        forest: {
                            DEFAULT: 'var(--color-primary)',
                            dark: 'var(--color-primary-dark)',
                        },
                        emeraldVet: 'var(--color-secondary)',
                        gold: {
                            DEFAULT: 'var(--color-accent)',
                            light: 'var(--color-accent-light)',
                        },
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased" data-theme="forest">

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="min-h-[65vh]">
        <?php if ($product === null): ?>
            <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-10 space-y-5">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-forest flex items-center justify-center mx-auto">
                        <i class="fa-solid fa-box-open text-3xl"></i>
                    </div>
                    <h1 class="font-heading font-extrabold text-3xl text-slate-900">Product Not Found</h1>
                    <p class="text-sm text-slate-600">The veterinary product you are looking for does not exist or is currently unpublished.</p>
                    <a href="index.php#products" class="inline-flex items-center gap-2 bg-forest hover:bg-emeraldVet text-white font-bold text-sm px-6 py-3 rounded-xl transition-colors">
                        <i class="fa-solid fa-arrow-left"></i> Back to Product Catalogue
                    </a>
                </div>
            </section>
        <?php else: ?>
            <?php if (($product['status'] ?? 'published') !== 'published'): ?>
                <div class="bg-amber-500 text-slate-950 text-xs font-bold py-2 px-4 text-center no-print">
                    <i class="fa-solid fa-eye-slash mr-1.5"></i> Admin Preview — This product is currently set to <strong>Draft</strong> and hidden from the public catalogue.
                </div>
            <?php endif; ?>

            <!-- Breadcrumb Bar -->
            <div class="bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs font-semibold text-slate-500">
                    <nav class="flex items-center gap-2 flex-wrap" aria-label="Breadcrumb">
                        <a href="index.php" class="hover:text-forest">Home</a>
                        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
                        <a href="index.php#products" class="hover:text-forest">Products</a>
                        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
                        <span class="text-emeraldVet"><?= farlex_e((string) $product['category']) ?></span>
                        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
                        <span class="text-slate-900 font-bold"><?= farlex_e((string) $product['name']) ?></span>
                    </nav>
                    <div class="flex items-center gap-2 no-print">
                        <?php if (farlex_is_admin_logged_in()): ?>
                            <a href="admin/product-form.php?id=<?= rawurlencode((string) $product['id']) ?>" class="inline-flex items-center gap-1.5 bg-forest text-white px-3 py-1.5 rounded-lg hover:bg-emeraldVet transition-colors">
                                <i class="fa-solid fa-pen-to-square text-gold"></i> Edit in Admin
                            </a>
                            <a href="admin/product-view.php?id=<?= rawurlencode((string) $product['id']) ?>" class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg hover:bg-slate-200 transition-colors">
                                <i class="fa-solid fa-gauge"></i> Backend View
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Single Product Hero Details -->
            <section class="py-12 sm:py-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid lg:grid-cols-12">
                        <!-- Visual / Image Column -->
                        <div class="lg:col-span-5 bg-slate-50 border-b lg:border-b-0 lg:border-r border-slate-200 flex items-center justify-center p-6 sm:p-8">
                            <?php if (!empty($product['image'])): ?>
                                <div class="w-full aspect-square max-w-md rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm flex items-center justify-center">
                                    <img src="<?= farlex_e((string) $product['image']) ?>"
                                         alt="<?= farlex_e((string) $product['name']) ?>"
                                         class="w-full h-full object-contain p-3">
                                </div>
                            <?php else: ?>
                                <div class="w-full aspect-square max-w-md rounded-2xl bg-gradient-to-br <?= farlex_e($catStyle['gradient']) ?> text-white flex flex-col items-center justify-center p-8 text-center shadow-lg">
                                    <i class="fa-solid <?= farlex_e($catStyle['icon']) ?> text-6xl text-gold mb-4"></i>
                                    <span class="font-heading font-extrabold text-2xl"><?= farlex_e((string) $product['name']) ?></span>
                                    <span class="text-xs font-semibold uppercase tracking-widest text-white/80 mt-2"><?= farlex_e((string) $product['category']) ?></span>
                                    <span class="mt-4 inline-flex items-center gap-1.5 bg-white/15 px-3 py-1 rounded-full text-xs font-bold">
                                        <i class="fa-solid fa-box text-gold"></i> <?= farlex_e((string) $product['pack']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Details Column -->
                        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between gap-6">
                            <div class="space-y-5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-lg <?= farlex_e($catStyle['badge']) ?>">
                                        <?= farlex_e((string) $product['category']) ?>
                                    </span>
                                    <?php if (!empty($product['featured'])): ?>
                                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-lg bg-amber-100 text-amber-800">
                                            <i class="fa-solid fa-star text-amber-500 mr-1"></i> Featured
                                        </span>
                                    <?php endif; ?>
                                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-lg">
                                        ISO 9001:2015 • WHO-GMP
                                    </span>
                                </div>

                                <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 leading-tight">
                                    <?= farlex_e((string) $product['name']) ?>
                                </h1>

                                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Composition</div>
                                    <p class="text-sm sm:text-base font-semibold text-slate-900 mt-1"><?= farlex_e((string) $product['comp']) ?></p>
                                </div>

                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Indications &amp; Uses (English / हिंदी)</div>
                                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed"><?= farlex_e((string) $product['uses']) ?></p>
                                </div>

                                <?php if (!empty($product['description'])): ?>
                                    <div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Detailed Description</div>
                                        <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"><?= farlex_e((string) $product['description']) ?></p>
                                    </div>
                                <?php endif; ?>

                                <div class="flex items-center justify-between bg-emerald-50/70 border border-emerald-200 rounded-2xl px-5 py-3.5">
                                    <span class="text-xs font-bold text-forest uppercase tracking-wider"><i class="fa-solid fa-box text-gold mr-1.5"></i>Packing Available</span>
                                    <span class="text-sm sm:text-base font-extrabold text-forest"><?= farlex_e((string) $product['pack']) ?></span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-3 no-print">
                                <a href="https://wa.me/<?= farlex_e($site['whatsapp_number']) ?>?text=<?= rawurlencode('Hello Farlex Animal Health, I would like pricing and availability for ' . $product['name'] . ' (' . $product['pack'] . ').') ?>"
                                   target="_blank" rel="noopener"
                                   class="flex-1 min-w-[160px] bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-sm py-3.5 px-5 rounded-xl inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
                                    <i class="fa-brands fa-whatsapp text-lg"></i> WhatsApp Inquiry
                                </a>
                                <a href="index.php?inquire=<?= rawurlencode((string) $product['name']) ?>#contact"
                                   class="flex-1 min-w-[160px] bg-gold hover:bg-gold-light text-forest-dark font-bold text-sm py-3.5 px-5 rounded-xl inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
                                    <i class="fa-solid fa-paper-plane"></i> Request Rates
                                </a>
                                <button type="button" onclick="window.print()"
                                        class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-sm py-3.5 px-5 rounded-xl inline-flex items-center justify-center gap-2 transition-colors">
                                    <i class="fa-solid fa-print"></i> Print Sheet
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Related Products -->
            <?php if (!empty($related)): ?>
                <section class="pb-16">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex items-end justify-between gap-4 mb-6">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-emeraldVet">Same Range</span>
                                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 mt-1">Related <?= farlex_e((string) $product['category']) ?></h2>
                            </div>
                            <a href="index.php#products" class="text-xs font-bold text-forest hover:text-emeraldVet inline-flex items-center gap-1.5">
                                Full Catalogue <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <?php foreach ($related as $rel): ?>
                                <article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-lg hover:border-emeraldVet/40 transition-all flex flex-col justify-between">
                                    <div>
                                        <?php if (!empty($rel['image'])): ?>
                                            <a href="product.php?slug=<?= rawurlencode((string) $rel['slug']) ?>" class="block aspect-[16/10] rounded-xl overflow-hidden bg-slate-50 border border-slate-100 mb-3">
                                                <img src="<?= farlex_e((string) $rel['image']) ?>" alt="<?= farlex_e((string) $rel['name']) ?>" class="w-full h-full object-contain p-2">
                                            </a>
                                        <?php endif; ?>
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-emeraldVet bg-emerald-50 px-2.5 py-1 rounded-lg"><?= farlex_e((string) $rel['category']) ?></span>
                                            <span class="text-[11px] font-bold text-slate-500"><i class="fa-solid fa-box text-gold mr-1"></i><?= farlex_e((string) $rel['pack']) ?></span>
                                        </div>
                                        <h3 class="font-heading font-extrabold text-lg text-slate-900"><?= farlex_e((string) $rel['name']) ?></h3>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?= farlex_e((string) $rel['comp']) ?></p>
                                    </div>
                                    <a href="product.php?slug=<?= rawurlencode((string) $rel['slug']) ?>" class="mt-4 w-full bg-slate-100 hover:bg-forest hover:text-white text-slate-800 text-xs font-bold py-2.5 rounded-xl text-center transition-colors">
                                        View Product Page
                                    </a>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <?php require __DIR__ . '/includes/modals-and-widgets.php'; ?>

    <script>
        window.FARLEX_DATA = <?= json_encode([
            'categories' => farlex_get_categories(),
            'products' => $allPublished,
            'qaData' => $catalog['qa_data'],
        ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="assets/js/app.js"></script>
</body>
</html>
