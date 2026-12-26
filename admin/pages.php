<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
farlex_require_admin();

$products = farlex_get_all_products();
$categories = farlex_get_categories();
$q = trim((string) ($_GET['q'] ?? ''));
$catFilter = trim((string) ($_GET['category'] ?? ''));

$sitePages = [
    ['title' => 'Home / Hero Section', 'path' => '../index.php#home', 'icon' => 'fa-house', 'desc' => 'Hero banner, Quick Product Finder & marquee ticker'],
    ['title' => 'About Us & Company Profile', 'path' => '../index.php#about', 'icon' => 'fa-building', 'desc' => 'Profile, Mission, Vision, Values, Quality & Team'],
    ['title' => 'Veterinary Product Portfolio', 'path' => '../index.php#products', 'icon' => 'fa-boxes-stacked', 'desc' => 'All published products with live search & category filter'],
    ['title' => 'Product Gallery', 'path' => '../index.php#gallery', 'icon' => 'fa-images', 'desc' => '6 category showcase cards'],
    ['title' => 'Contact & Inquiry Form', 'path' => '../index.php#contact', 'icon' => 'fa-envelope', 'desc' => 'Rate inquiry & PCD franchise lead form'],
    ['title' => 'Full Landing Page (Top)', 'path' => '../index.php', 'icon' => 'fa-globe', 'desc' => 'Complete public website view'],
];

$filteredProducts = array_values(array_filter($products, static function (array $p) use ($q, $catFilter): bool {
    if ($catFilter !== '' && ($p['category'] ?? '') !== $catFilter) {
        return false;
    }
    if ($q !== '') {
        $hay = strtolower(($p['name'] ?? '') . ' ' . ($p['slug'] ?? '') . ' ' . ($p['category'] ?? ''));
        if (!str_contains($hay, strtolower($q))) {
            return false;
        }
    }
    return true;
}));

admin_render_header('Website Pages Directory', 'pages');
?>

<!-- Main Website Pages & Sections -->
<section class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="font-heading font-extrabold text-lg text-slate-900">Main Website Pages &amp; Sections</h2>
            <p class="text-xs text-slate-500">Jump straight to any section on the live website from here.</p>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($sitePages as $page): ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-forest hover:shadow-md transition-all flex flex-col justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <span class="w-10 h-10 rounded-xl bg-emerald-50 text-forest flex items-center justify-center shrink-0">
                        <i class="fa-solid <?= farlex_e($page['icon']) ?>"></i>
                    </span>
                    <div>
                        <h3 class="font-heading font-extrabold text-sm text-slate-900"><?= farlex_e($page['title']) ?></h3>
                        <p class="text-xs text-slate-500 mt-1"><?= farlex_e($page['desc']) ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="openPagePreview('<?= farlex_e($page['path']) ?>', '<?= farlex_e(addslashes($page['title'])) ?>')"
                            class="flex-1 bg-slate-100 hover:bg-forest hover:text-white text-slate-800 text-xs font-bold py-2 rounded-xl transition-colors">
                        <i class="fa-solid fa-eye mr-1"></i> Preview Here
                    </button>
                    <a href="<?= farlex_e($page['path']) ?>" target="_blank" rel="noopener"
                       class="px-3.5 bg-emerald-50 hover:bg-emeraldVet hover:text-white text-emeraldVet text-xs font-bold py-2 rounded-xl transition-colors inline-flex items-center gap-1">
                        Open <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Inline Preview Panel -->
<section id="previewPanel" class="hidden mb-8 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-bold text-slate-800">
            <i class="fa-solid fa-desktop text-emeraldVet"></i>
            <span id="previewTitle">Page Preview</span>
        </div>
        <div class="flex items-center gap-2">
            <a id="previewOpenLink" href="../index.php" target="_blank" rel="noopener" class="text-xs font-bold text-forest hover:text-emeraldVet">Open New Tab</a>
            <button type="button" onclick="closePagePreview()" class="w-7 h-7 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 flex items-center justify-center">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
    </div>
    <iframe id="previewFrame" src="about:blank" title="Website Page Preview" class="w-full h-[600px] border-0 bg-white"></iframe>
</section>

<!-- All Single Product Pages -->
<section class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading font-extrabold text-lg text-slate-900">All Single Product Pages (<?= count($filteredProducts) ?>)</h2>
            <p class="text-xs text-slate-500">Every product has its own public URL (`product.php?slug=...`) and backend view.</p>
        </div>
        <form method="GET" action="pages.php" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="<?= farlex_e($q) ?>" placeholder="Search product page..."
                   class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-forest">
            <select name="category" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-forest">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= farlex_e((string) $cat['id']) ?>" <?= $catFilter === $cat['id'] ? 'selected' : '' ?>><?= farlex_e((string) $cat['id']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-forest hover:bg-emeraldVet text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">Go</button>
        </form>
    </div>

    <div class="divide-y divide-slate-100">
        <?php foreach ($filteredProducts as $p): ?>
            <?php
            $isPub = ($p['status'] ?? 'published') === 'published';
            $liveUrl = '../product.php?slug=' . rawurlencode((string) $p['slug']) . ($isPub ? '' : '&preview=1');
            ?>
            <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 transition-colors">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-heading font-extrabold text-sm text-slate-900"><?= farlex_e((string) $p['name']) ?></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-lg bg-emerald-50 text-emeraldVet"><?= farlex_e((string) $p['category']) ?></span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full <?= $isPub ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>"><?= $isPub ? 'Published' : 'Draft' ?></span>
                    </div>
                    <div class="text-[11px] font-mono text-slate-400 mt-0.5 truncate">product.php?slug=<?= farlex_e((string) $p['slug']) ?></div>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" onclick="openPagePreview('<?= farlex_e($liveUrl) ?>', '<?= farlex_e(addslashes((string) $p['name'])) ?>')"
                            class="text-xs font-bold bg-slate-100 hover:bg-forest hover:text-white text-slate-700 px-3 py-1.5 rounded-lg transition-colors">
                        <i class="fa-solid fa-eye mr-1"></i> Preview
                    </button>
                    <a href="product-view.php?id=<?= rawurlencode((string) $p['id']) ?>"
                       class="text-xs font-bold bg-amber-50 hover:bg-gold hover:text-forest-dark text-amber-800 px-3 py-1.5 rounded-lg transition-colors">
                        Backend
                    </a>
                    <a href="<?= farlex_e($liveUrl) ?>" target="_blank" rel="noopener"
                       class="text-xs font-bold bg-emerald-50 hover:bg-emeraldVet hover:text-white text-emeraldVet px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1">
                        Open <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
function openPagePreview(url, title) {
    const panel = document.getElementById('previewPanel');
    const frame = document.getElementById('previewFrame');
    document.getElementById('previewTitle').textContent = title;
    document.getElementById('previewOpenLink').href = url;
    frame.src = url;
    panel.classList.remove('hidden');
    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function closePagePreview() {
    document.getElementById('previewPanel').classList.add('hidden');
    document.getElementById('previewFrame').src = 'about:blank';
}
</script>

<?php admin_render_footer(); ?>
