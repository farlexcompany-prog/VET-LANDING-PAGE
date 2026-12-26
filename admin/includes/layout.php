<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/repository.php';
require_once dirname(__DIR__, 2) . '/includes/logo.php';

function admin_render_header(string $title, string $activeNav = 'products'): void
{
    $flash = farlex_flash();
    $inquiryCount = count(farlex_get_inquiries());
    $productCount = count(farlex_get_all_products());
    $userCount = count(farlex_get_admin_users());
    $currentUser = farlex_current_admin_user();
    $username = (string) ($currentUser['username'] ?? 'admin');
    $fullName = (string) ($currentUser['full_name'] ?? $username);
    $isSuper = ($currentUser['role'] ?? '') === 'super_admin';
    $navItems = [
        ['id' => 'products', 'href' => 'index.php', 'label' => 'Products', 'icon' => 'fa-boxes-stacked', 'badge' => (string) $productCount],
        ['id' => 'add', 'href' => 'product-form.php', 'label' => 'Upload Product', 'icon' => 'fa-cloud-arrow-up', 'badge' => ''],
        ['id' => 'import', 'href' => 'import.php', 'label' => 'CSV Sheet Import', 'icon' => 'fa-file-csv', 'badge' => ''],
        ['id' => 'pages', 'href' => 'pages.php', 'label' => 'Website Pages', 'icon' => 'fa-sitemap', 'badge' => ''],
        ['id' => 'inquiries', 'href' => 'inquiries.php', 'label' => 'Inquiries', 'icon' => 'fa-envelope-open-text', 'badge' => (string) $inquiryCount],
    ];
    if ($isSuper) {
        $navItems[] = ['id' => 'users', 'href' => 'users.php', 'label' => 'Admin Users', 'icon' => 'fa-user-shield', 'badge' => (string) $userCount];
    }
    $navItems[] = ['id' => 'settings', 'href' => 'settings.php', 'label' => 'Settings', 'icon' => 'fa-gear', 'badge' => ''];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= farlex_e($title) ?> | Farlex Admin CMS</title>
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
                        forest: { DEFAULT: '#064e3b', dark: '#022c22' },
                        emeraldVet: '#047857',
                        gold: { DEFAULT: '#d4af37', light: '#f3d77c' },
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen">
    <div class="min-h-screen flex">
        <!-- Sidebar (Desktop) -->
        <aside class="hidden lg:flex lg:flex-col w-64 bg-forest-dark text-white shrink-0 border-r border-white/10">
            <div class="p-5 border-b border-white/10">
                <a href="index.php" class="block">
                    <?= render_farlex_logo('footer') ?>
                </a>
                <div class="mt-3 text-[11px] font-bold uppercase tracking-widest text-gold flex items-center gap-1.5">
                    <i class="fa-solid fa-shield-halved"></i> Admin CMS Portal
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1.5" aria-label="Admin Navigation">
                <?php foreach ($navItems as $item): ?>
                    <?php $isActive = $item['id'] === $activeNav; ?>
                    <a href="<?= farlex_e($item['href']) ?>"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $isActive ? 'bg-gold text-forest-dark shadow-sm' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' ?>">
                        <span class="inline-flex items-center gap-3">
                            <i class="fa-solid <?= farlex_e($item['icon']) ?> w-4 text-center"></i>
                            <?= farlex_e($item['label']) ?>
                        </span>
                        <?php if ($item['badge'] !== ''): ?>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full <?= $isActive ? 'bg-forest-dark/15 text-forest-dark' : 'bg-white/15 text-white' ?>">
                                <?= farlex_e($item['badge']) ?>
                            </span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>

                <div class="pt-4 mt-4 border-t border-white/10 space-y-1.5">
                    <a href="../index.php" target="_blank" rel="noopener"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-emerald-100/85 hover:bg-white/10 hover:text-white transition-colors">
                        <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center text-gold"></i>
                        View Live Website
                    </a>
                    <a href="logout.php"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-rose-200 hover:bg-rose-500/20 hover:text-white transition-colors">
                        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                        Logout
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-white/10 text-xs text-emerald-100/75 space-y-1">
                <div class="font-bold text-white truncate"><?= farlex_e($fullName) ?></div>
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-[11px] truncate">@<?= farlex_e($username) ?></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full <?= $isSuper ? 'bg-gold/20 text-gold' : 'bg-white/15 text-emerald-100' ?>">
                        <?= $isSuper ? 'Super Admin' : 'Editor' ?>
                    </span>
                </div>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
                <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" onclick="document.getElementById('adminMobileNav').classList.toggle('hidden')"
                                aria-label="Toggle Menu"
                                class="lg:hidden w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-100">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <h1 class="font-heading font-extrabold text-lg sm:text-xl text-slate-900 truncate"><?= farlex_e($title) ?></h1>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <a href="import.php"
                           class="hidden md:inline-flex items-center gap-1.5 text-xs font-bold text-forest bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-2 rounded-lg transition-colors">
                            <i class="fa-solid fa-file-csv text-emeraldVet"></i> CSV Import
                        </a>
                        <a href="../index.php" target="_blank" rel="noopener"
                           class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-forest bg-slate-100 hover:bg-emerald-50 px-3 py-2 rounded-lg transition-colors">
                            <i class="fa-solid fa-globe text-emeraldVet"></i> Live Site
                        </a>
                        <a href="product-form.php"
                           class="inline-flex items-center gap-1.5 text-xs font-bold bg-forest hover:bg-emeraldVet text-white px-3.5 py-2 rounded-lg shadow-sm transition-colors">
                            <i class="fa-solid fa-plus text-gold"></i> Upload Product
                        </a>
                    </div>
                </div>
                <!-- Mobile Nav -->
                <div id="adminMobileNav" class="hidden lg:hidden border-t border-slate-200 bg-forest-dark text-white px-4 py-3 space-y-1">
                    <?php foreach ($navItems as $item): ?>
                        <a href="<?= farlex_e($item['href']) ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold <?= $item['id'] === $activeNav ? 'bg-gold text-forest-dark' : 'text-emerald-100 hover:bg-white/10' ?>">
                            <i class="fa-solid <?= farlex_e($item['icon']) ?> w-4 text-center"></i>
                            <?= farlex_e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="../index.php" target="_blank" rel="noopener" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold text-emerald-100 hover:bg-white/10">
                        <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center text-gold"></i> View Live Website
                    </a>
                    <a href="logout.php" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold text-rose-200 hover:bg-rose-500/20">
                        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Logout
                    </a>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <?php if ($flash !== null): ?>
                    <?php
                    $isErr = ($flash['type'] ?? '') === 'error';
                    $cls = $isErr ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-forest';
                    $icon = $isErr ? 'fa-circle-exclamation text-rose-600' : 'fa-circle-check text-emeraldVet';
                    ?>
                    <div class="mb-6 rounded-2xl border px-4 py-3.5 text-sm font-semibold flex items-center gap-2.5 <?= $cls ?>">
                        <i class="fa-solid <?= $icon ?> text-base"></i>
                        <span><?= farlex_e((string) $flash['message']) ?></span>
                    </div>
                <?php endif; ?>
    <?php
}

function admin_render_footer(): void
{
    ?>
            </main>
            <footer class="px-6 py-4 border-t border-slate-200 bg-white text-center text-xs text-slate-500">
                Farlex Animal Health • Admin CMS Portal
            </footer>
        </div>
    </div>
</body>
</html>
    <?php
}
