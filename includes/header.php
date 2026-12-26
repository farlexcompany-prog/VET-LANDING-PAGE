<?php
declare(strict_types=1);
/** @var array $site */
/** @var array $catalog */
$isHomePage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php') === 'index.php';
$navPrefix = $isHomePage ? '' : 'index.php';
$liveProductCount = isset($publishedProducts) ? count($publishedProducts) : count($catalog['products']);
?>
<!-- Top Announcement Bar -->
<div class="bg-forest-dark text-white text-xs sm:text-sm py-2 px-4 text-center border-b border-white/10 no-print">
    <span class="inline-flex items-center gap-2 font-medium">
        <i class="fa-solid fa-truck-fast text-gold"></i>
        <?= htmlspecialchars($site['certifications'], ENT_QUOTES, 'UTF-8') ?> &nbsp;•&nbsp; <?= htmlspecialchars($site['delivery_tagline'], ENT_QUOTES, 'UTF-8') ?>
    </span>
</div>

<!-- Sticky Navigation Header -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-sm no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <!-- Brand Logo -->
        <a href="<?= $navPrefix !== '' ? $navPrefix : '#home' ?>" class="flex items-center shrink-0 focus:outline-none">
            <?= render_farlex_logo('header') ?>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-6 lg:gap-7" aria-label="Main Navigation">
            <a href="<?= $navPrefix ?>#about" class="text-sm font-semibold text-slate-700 hover:text-forest transition-colors">About Us</a>

            <!-- Products Hover Mega-Menu -->
            <div class="relative group py-2">
                <a href="<?= $navPrefix ?>#products" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-700 group-hover:text-forest transition-colors">
                    Products
                    <i class="fa-solid fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </a>
                <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 absolute left-1/2 -translate-x-1/2 top-full pt-3 w-[780px] lg:w-[860px] z-50">
                    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 p-6 grid grid-cols-12 gap-6">
                        <div class="col-span-8 flex flex-col justify-between">
                            <div class="grid grid-cols-3 gap-3">
                                <?php foreach ($catalog['mega_menu'] as $item): ?>
                                    <button type="button" onclick="jumpToCategory('<?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>')" class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200/80 hover:border-forest hover:bg-emerald-50/40 transition-all text-left group/card">
                                        <div class="w-11 h-11 rounded-xl <?= htmlspecialchars($item['bg'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8') ?> flex items-center justify-center shrink-0">
                                            <i class="fa-solid <?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?> text-lg"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 text-xs group-hover/card:text-forest"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></div>
                                            <div class="text-[11px] text-slate-500"><?= htmlspecialchars($item['subtitle'], ENT_QUOTES, 'UTF-8') ?> <i class="fa-solid fa-arrow-right text-[9px] ml-0.5"></i></div>
                                        </div>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                                <a href="<?= $navPrefix ?>#products" class="text-xs font-bold text-forest hover:text-emeraldVet inline-flex items-center gap-1.5">
                                    Browse the full catalogue <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                                <span class="text-[11px] text-slate-400 font-medium"><?= $liveProductCount ?> Products • <?= count($catalog['categories']) ?> Ranges</span>
                            </div>
                        </div>

                        <!-- Mega Menu Dark CTA Card -->
                        <div class="col-span-4 rounded-2xl bg-gradient-to-br from-forest to-forest-dark text-white p-5 flex flex-col justify-between relative overflow-hidden">
                            <div class="space-y-2 relative z-10">
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-gold bg-white/10 px-2.5 py-1 rounded-full">
                                    <i class="fa-solid fa-file-pdf"></i> Product List
                                </span>
                                <h4 class="font-heading font-extrabold text-lg leading-snug">Get our complete veterinary product list</h4>
                                <p class="text-xs text-emerald-100/80 leading-relaxed">Save or print the full English &amp; Hindi digital catalogue instantly.</p>
                            </div>
                            <button type="button" onclick="window.print()" class="mt-4 w-full inline-flex items-center justify-center gap-2 bg-gold hover:bg-gold-light text-forest-dark font-bold text-xs py-2.5 px-4 rounded-xl transition-colors relative z-10">
                                <i class="fa-solid fa-download"></i>
                                Download / Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <a href="<?= $navPrefix ?>#products" class="text-sm font-semibold text-slate-700 hover:text-forest transition-colors">Catalogue</a>
            <a href="<?= $navPrefix ?>#gallery" class="text-sm font-semibold text-slate-700 hover:text-forest transition-colors">Gallery</a>
            <a href="<?= $navPrefix ?>#contact" class="text-sm font-semibold text-slate-700 hover:text-forest transition-colors">Contact</a>

            <!-- Call Pill -->
            <a href="tel:<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center gap-2.5 bg-slate-100 hover:bg-emerald-50 border border-slate-200 hover:border-emeraldVet/40 px-3.5 py-2 rounded-full transition-colors">
                <span class="w-7 h-7 rounded-full bg-forest text-white flex items-center justify-center text-xs">
                    <i class="fa-solid fa-phone"></i>
                </span>
                <span class="leading-tight">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Call Us</span>
                    <span class="block text-xs font-extrabold text-slate-900"><?= htmlspecialchars($site['phone_display'], ENT_QUOTES, 'UTF-8') ?></span>
                </span>
            </a>

            <!-- Enquire Now CTA -->
            <a href="<?= $navPrefix ?>#contact" class="inline-flex items-center gap-2 bg-forest hover:bg-emeraldVet text-white text-xs font-bold px-5 py-3 rounded-xl shadow-md hover:shadow-lg transition-all">
                <i class="fa-solid fa-paper-plane text-gold"></i>
                Enquire Now
            </a>
        </nav>

        <!-- Mobile Menu Button -->
        <button id="mobileMenuBtn" type="button" aria-label="Toggle Menu" aria-expanded="false" class="md:hidden w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-100">
            <i class="fa-solid fa-bars text-lg"></i>
        </button>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-4 space-y-2 shadow-lg">
        <a href="<?= $navPrefix ?>#about" class="mobile-nav-link block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-forest">About Us</a>
        <a href="<?= $navPrefix ?>#products" class="mobile-nav-link block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-forest">Products</a>
        <a href="<?= $navPrefix ?>#gallery" class="mobile-nav-link block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-forest">Gallery</a>
        <a href="<?= $navPrefix ?>#contact" class="mobile-nav-link block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-forest">Contact</a>
        <button type="button" onclick="window.print()" class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-semibold text-forest bg-emerald-50 hover:bg-emerald-100 flex items-center gap-2">
            <i class="fa-solid fa-download"></i>
            Print Catalogue
        </button>
    </div>
</header>
