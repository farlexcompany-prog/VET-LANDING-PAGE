<?php
declare(strict_types=1);

$site = require __DIR__ . '/config/site.php';
$catalog = require __DIR__ . '/data/catalog.php';
require_once __DIR__ . '/includes/logo.php';
require_once __DIR__ . '/includes/repository.php';

$publishedProducts = farlex_get_published_products();
$categoryCounts = farlex_category_counts($publishedProducts);
$catalog['products'] = $publishedProducts;
$prefillProduct = trim((string) ($_GET['inquire'] ?? ''));
$prefillMessage = $prefillProduct !== ''
    ? 'Hello Farlex Animal Health, I would like pricing and availability details for ' . $prefillProduct . '.'
    : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($site['title'], ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="Farlex Animal Health (A Division of Farlex Pharmaceuticals Pvt. Ltd.) — Complete veterinary product catalogue covering Feed Liquids, Feed Powders, Injections, Bolus, Sprays & Ointments, Pets & Soaps, Deworming, and Poultry formulations.">

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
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

    <!-- Custom Theme & Component Styles -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased" data-theme="forest">

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main>
        <!-- Hero Section -->
        <section id="home" class="hero-bg text-white relative overflow-hidden">
            <img src="<?= htmlspecialchars($site['images']['hero'], ENT_QUOTES, 'UTF-8') ?>"
                 onerror="this.onerror=null;this.style.display='none';"
                 alt="Healthy dairy cattle on a green farm"
                 class="absolute inset-0 w-full h-full object-cover opacity-65 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-[var(--color-primary-dark)]/65 via-[var(--color-primary)]/40 to-[var(--color-primary-dark)]/50 pointer-events-none"></div>
            <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 28px 28px;"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative z-10">
                <div class="grid lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-6">
                        <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-gold animate-pulse"></span>
                            <?= htmlspecialchars($site['division_label'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-6xl leading-[1.1] tracking-tight text-white">
                            Committed to Your Health. <span class="text-white not-italic">Inspired by Trust, Driven by Excellence.</span>
                        </h1>
                        <p class="text-base sm:text-lg text-emerald-50/90 max-w-2xl leading-relaxed">
                            Dedicated to Animal Well-Being. Browse the complete 20-page <strong>Farlex Animal Health Product Catalogue</strong> covering Feed Liquids, Feed Powders, Injections, Bolus, Sprays &amp; Ointments, Pets &amp; Soaps, Deworming, and Poultry formulations in English &amp; Hindi.
                        </p>
                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <a href="#products" class="inline-flex items-center gap-2.5 bg-gold hover:bg-gold-light text-forest-dark font-bold px-7 py-3.5 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                                View Digital Catalogue
                                <i class="fa-solid fa-book-open"></i>
                            </a>
                            <div class="inline-flex items-center gap-2.5 bg-white/10 border border-white/25 text-white text-sm font-semibold px-5 py-3.5 rounded-xl backdrop-blur-sm">
                                <i class="fa-solid fa-truck-fast text-gold"></i>
                                <?= htmlspecialchars($site['delivery_tagline'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-6 sm:p-7 shadow-2xl space-y-5">
                            <div class="flex items-center justify-between">
                                <h2 class="font-heading font-bold text-lg text-white">Quick Product Finder</h2>
                                <span class="text-xs font-semibold bg-gold text-forest-dark px-2.5 py-1 rounded-lg"><?= count($catalog['categories']) ?> Ranges</span>
                            </div>
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-emerald-200"></i>
                                <input id="heroSearchInput" type="text" placeholder="Search Calbolex, Amoxilac, Zymvex..." class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-white/95 text-slate-900 placeholder-slate-500 font-medium focus:outline-none focus:ring-2 focus:ring-gold">
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="jumpToCategory('Feed Liquid')" class="text-xs font-semibold bg-white/15 hover:bg-gold hover:text-forest-dark px-3 py-1.5 rounded-lg transition-colors">Feed Liquid</button>
                                <button type="button" onclick="jumpToCategory('Injections')" class="text-xs font-semibold bg-white/15 hover:bg-gold hover:text-forest-dark px-3 py-1.5 rounded-lg transition-colors">Injections</button>
                                <button type="button" onclick="jumpToCategory('Bolus')" class="text-xs font-semibold bg-white/15 hover:bg-gold hover:text-forest-dark px-3 py-1.5 rounded-lg transition-colors">Bolus</button>
                                <button type="button" onclick="jumpToCategory('Poultry')" class="text-xs font-semibold bg-white/15 hover:bg-gold hover:text-forest-dark px-3 py-1.5 rounded-lg transition-colors">Poultry</button>
                            </div>
                            <div class="bg-emeraldVet/60 rounded-2xl p-3.5 flex items-center gap-3 border border-emerald-400/20">
                                <div class="w-9 h-9 rounded-xl bg-gold flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-truck-fast text-forest-dark"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-white"><?= htmlspecialchars($site['delivery_tagline'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="text-[11px] text-emerald-100/80">Fast dispatch across India • PCD &amp; Bulk orders ready.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Infinite Marquee Ticker Strip -->
            <div class="bg-forest-dark/90 border-t border-white/10 py-3 overflow-hidden">
                <div class="animate-marquee flex items-center gap-8 text-xs sm:text-sm font-semibold text-emerald-50/90 uppercase tracking-wider">
                    <?php for ($loop = 0; $loop < 2; $loop++): ?>
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-certificate text-gold"></i> ISO 9001:2015 Certified</span>
                        <span class="text-gold/50">•</span>
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-flask text-gold"></i> WHO-GMP &amp; GLP Compliant</span>
                        <span class="text-gold/50">•</span>
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-truck-fast text-gold"></i> On-Time Pan-India Delivery</span>
                        <span class="text-gold/50">•</span>
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-shield-dog text-gold"></i> Livestock, Poultry &amp; Pets</span>
                        <span class="text-gold/50">•</span>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="about" class="py-16 sm:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
                <!-- Company Profile -->
                <div class="grid lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5">
                        <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200 aspect-[4/3]">
                            <img src="<?= htmlspecialchars($site['images']['about_profile'], ENT_QUOTES, 'UTF-8') ?>"
                                 onerror="this.onerror=null;this.src='<?= htmlspecialchars($site['images']['about_profile_fallback'], ENT_QUOTES, 'UTF-8') ?>';"
                                 alt="Farlex Animal Health veterinary care"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-sm rounded-2xl p-3.5 flex items-center gap-3 shadow-lg">
                                <div class="w-10 h-10 rounded-xl bg-forest text-gold flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-award text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-heading font-extrabold text-sm text-slate-900">Est. <?= htmlspecialchars($site['established'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="text-xs font-semibold text-emeraldVet">ISO 9001:2015 • WHO-GMP</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-emeraldVet">About Farlex Animal Health</span>
                        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 leading-tight">
                            Advancing Livestock, Poultry &amp; Companion Animal Wellness
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Farlex Animal Health (a specialized veterinary division of Farlex Pharmaceuticals) is committed to advancing livestock, poultry, and companion animal wellness across India. Operating under strict ISO 9001:2015, WHO-GMP, and GLP standards, we formulate dependable medicines, chelated supplements, and herbal care products trusted by veterinarians and dairy farmers alike.
                        </p>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            From monopoly-based PCD franchise partnerships to reliable pan-India supply, our focus stays on transparent ethics, strong clinical efficacy, and timely support for every partner in our network.
                        </p>
                    </div>
                </div>

                <!-- Mission, Vision & Values -->
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 rounded-2xl bg-forest text-gold flex items-center justify-center mb-4">
                            <i class="fa-solid fa-bullseye text-xl"></i>
                        </div>
                        <h3 class="font-heading font-extrabold text-xl text-slate-900 mb-2">Our Mission</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            To make safe, science-backed veterinary formulations accessible and affordable for farmers, clinics, and pet parents—driving healthier herds and stronger livelihoods.
                        </p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 rounded-2xl bg-forest text-gold flex items-center justify-center mb-4">
                            <i class="fa-solid fa-eye text-xl"></i>
                        </div>
                        <h3 class="font-heading font-extrabold text-xl text-slate-900 mb-2">Our Vision</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            To be India’s most respected animal healthcare partner by continuously innovating in nutrition, therapeutics, and preventive veterinary science.
                        </p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 rounded-2xl bg-forest text-gold flex items-center justify-center mb-4">
                            <i class="fa-solid fa-ribbon text-xl"></i>
                        </div>
                        <h3 class="font-heading font-extrabold text-xl text-slate-900 mb-2">Our Values</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Integrity, compassion for animals, consistent formulation quality, and long-term trust with our veterinary doctors, distributors, and farmers.
                        </p>
                    </div>
                </div>

                <!-- Quality Assured Products Banner -->
                <div class="bg-forest text-white rounded-3xl p-8 sm:p-10 shadow-xl grid lg:grid-cols-12 gap-8 items-center relative overflow-hidden">
                    <div class="lg:col-span-5 grid grid-cols-3 gap-3 sm:gap-4">
                        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex flex-col items-center justify-center text-center gap-2 hover:bg-white/15 transition-colors">
                            <i class="fa-solid fa-shield-halved text-gold text-2xl"></i>
                            <span class="text-xs font-bold">Guarantee</span>
                        </div>
                        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex flex-col items-center justify-center text-center gap-2 hover:bg-white/15 transition-colors">
                            <i class="fa-solid fa-clipboard-check text-gold text-2xl"></i>
                            <span class="text-xs font-bold">Standard</span>
                        </div>
                        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex flex-col items-center justify-center text-center gap-2 hover:bg-white/15 transition-colors">
                            <i class="fa-solid fa-chart-line text-gold text-2xl"></i>
                            <span class="text-xs font-bold">Improvement</span>
                        </div>
                        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex flex-col items-center justify-center text-center gap-2 hover:bg-white/15 transition-colors">
                            <i class="fa-solid fa-handshake text-gold text-2xl"></i>
                            <span class="text-xs font-bold">Service</span>
                        </div>
                        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex flex-col items-center justify-center text-center gap-2 hover:bg-white/15 transition-colors">
                            <i class="fa-solid fa-thumbs-up text-gold text-2xl"></i>
                            <span class="text-xs font-bold">Satisfaction</span>
                        </div>
                        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex flex-col items-center justify-center text-center gap-2 hover:bg-white/15 transition-colors">
                            <i class="fa-solid fa-users text-gold text-2xl"></i>
                            <span class="text-xs font-bold">Partner Focus</span>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-4">
                        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/20 text-gold text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                            <i class="fa-solid fa-flask"></i> WHO-GMP &amp; GLP Compliant
                        </span>
                        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-white leading-tight">
                            Quality Assured Products at Farlex Animal Health
                        </h2>
                        <p class="text-sm sm:text-base text-emerald-50/90 leading-relaxed">
                            Every veterinary tonic, bolus, injectable, and feed supplement undergoes rigorous multi-stage quality checks—from raw material sourcing to finished batch release. Our quality assurance team ensures consistent potency, zero contamination, and complete regulatory compliance so every dose delivers dependable field results.
                        </p>
                    </div>
                </div>

                <!-- Team & Infrastructure -->
                <div class="grid md:grid-cols-2 gap-6">
                    <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition-all">
                        <div class="aspect-[16/9] overflow-hidden bg-slate-100">
                            <img src="<?= htmlspecialchars($site['images']['team'], ENT_QUOTES, 'UTF-8') ?>"
                                 onerror="this.onerror=null;this.src='<?= htmlspecialchars($site['images']['team_fallback'], ENT_QUOTES, 'UTF-8') ?>';"
                                 alt="Farlex Animal Health Professional Team"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-6 sm:p-7">
                            <h3 class="font-heading font-extrabold text-2xl text-slate-900 mb-2">Professional Team</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Our dedicated team of veterinary scientists, pharmacists, quality analysts, and regional support executives works together to formulate effective solutions and guide our franchise partners with timely product training and assistance.
                            </p>
                        </div>
                    </article>

                    <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition-all">
                        <div class="aspect-[16/9] overflow-hidden bg-slate-100">
                            <img src="<?= htmlspecialchars($site['images']['infrastructure'], ENT_QUOTES, 'UTF-8') ?>"
                                 onerror="this.onerror=null;this.src='<?= htmlspecialchars($site['images']['infrastructure_fallback'], ENT_QUOTES, 'UTF-8') ?>';"
                                 alt="Farlex Animal Health Modern Infrastructure"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-6 sm:p-7">
                            <h3 class="font-heading font-extrabold text-2xl text-slate-900 mb-2">Our Infrastructure</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Backed by modern manufacturing facilities, automated packaging lines, and climate-controlled warehousing, our infrastructure supports large-scale production across liquids, powders, injectables, and bolus ranges with rapid Pan-India dispatch.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Veterinary Product Portfolio -->
        <section id="products" class="py-16 sm:py-20 bg-slate-100/90 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-emeraldVet">Complete Range</span>
                        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mt-1">Veterinary Product Portfolio</h2>
                    </div>
                    <div class="relative w-full md:w-80">
                        <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input id="productSearchInput" type="text" placeholder="Filter by brand or salt..." class="w-full pl-10 pr-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-forest">
                    </div>
                </div>

                <!-- Category Filter Tabs -->
                <div id="categoryTabs" class="flex flex-wrap gap-2 mb-8">
                    <button type="button" onclick="selectCategory('All')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all bg-forest text-white shadow-md">All</button>
                    <?php foreach ($catalog['categories'] as $cat): ?>
                        <button type="button" onclick="selectCategory('<?= htmlspecialchars($cat['id'], ENT_QUOTES, 'UTF-8') ?>')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-slate-700 border border-slate-200 hover:border-forest">
                            <?= htmlspecialchars($cat['id'], ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Products Grid (Server-side rendered for instant load & SEO; enhanced live by JS) -->
                <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php foreach ($catalog['products'] as $p): ?>
                        <article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-lg hover:border-emeraldVet/40 transition-all flex flex-col justify-between">
                            <div>
                                <?php if (!empty($p['image'])): ?>
                                    <a href="product.php?slug=<?= rawurlencode((string) $p['slug']) ?>" class="block aspect-[16/10] rounded-xl overflow-hidden bg-slate-50 border border-slate-100 mb-3">
                                        <img src="<?= htmlspecialchars((string) $p['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $p['name'], ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full object-contain p-2">
                                    </a>
                                <?php endif; ?>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-emeraldVet bg-emerald-50 px-2.5 py-1 rounded-lg"><?= htmlspecialchars($p['category'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="text-[11px] font-bold text-slate-500"><i class="fa-solid fa-box text-gold mr-1"></i><?= htmlspecialchars($p['pack'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <h3 class="font-heading font-extrabold text-lg text-slate-900">
                                    <a href="product.php?slug=<?= rawurlencode((string) $p['slug']) ?>" class="hover:text-forest transition-colors">
                                        <?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 mt-1.5 line-clamp-2"><?= htmlspecialchars($p['comp'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="text-xs text-slate-700 mt-3 leading-relaxed border-t border-slate-100 pt-2.5"><?= htmlspecialchars($p['uses'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                                <button type="button" onclick='openQuickView(<?= htmlspecialchars(json_encode($p, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>)' class="flex-1 bg-slate-100 hover:bg-forest hover:text-white text-slate-800 text-xs font-bold py-2.5 rounded-xl transition-colors">Quick View</button>
                                <a href="product.php?slug=<?= rawurlencode((string) $p['slug']) ?>" title="Open Single Product Page" class="px-3 bg-emerald-50 hover:bg-emeraldVet hover:text-white text-emeraldVet text-xs font-bold py-2.5 rounded-xl transition-colors inline-flex items-center justify-center"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                <button type="button" onclick="prefillInquiry('<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>')" class="px-3.5 bg-gold hover:bg-gold-light text-forest-dark text-xs font-bold py-2.5 rounded-xl transition-colors">Inquire</button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- No Results Empty State -->
                <div id="noResults" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-200">
                    <i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3"></i>
                    <h3 class="font-heading font-bold text-lg text-slate-800">No matching products found</h3>
                    <p class="text-sm text-slate-500 mt-1">Try clearing your search or selecting another category.</p>
                </div>
            </div>
        </section>

        <!-- Product Gallery -->
        <section id="gallery" class="py-16 bg-white border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-emeraldVet">Visual Showcase</span>
                        <h2 class="font-heading font-extrabold text-3xl text-slate-900 mt-1">Product Gallery</h2>
                    </div>
                    <p class="text-sm text-slate-600">Explore our wide range of WHO-GMP certified veterinary formulations.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($catalog['gallery'] as $card): ?>
                        <div onclick="jumpToCategory('<?= htmlspecialchars($card['category'], ENT_QUOTES, 'UTF-8') ?>')" class="group cursor-pointer rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 shadow-sm hover:shadow-xl transition-all">
                            <div class="aspect-[16/10] bg-gradient-to-br <?= htmlspecialchars($card['gradient'], ENT_QUOTES, 'UTF-8') ?> flex flex-col items-center justify-center p-6 text-white relative overflow-hidden">
                                <i class="fa-solid <?= htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8') ?> text-5xl <?= htmlspecialchars($card['icon_color'], ENT_QUOTES, 'UTF-8') ?> mb-3 group-hover:scale-110 transition-transform"></i>
                                <span class="font-heading font-bold text-lg text-center"><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="text-xs <?= htmlspecialchars($card['sub_color'], ENT_QUOTES, 'UTF-8') ?> mt-1 text-center"><?= htmlspecialchars($card['subtitle'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Logistics Partner -->
        <section class="py-12 bg-slate-100/90 border-y border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 text-center mb-8">Logistics Partner</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 items-center">
                    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col items-center justify-center h-24 hover:shadow-md transition-shadow">
                        <div class="font-heading font-black text-xl tracking-tight"><span class="text-slate-900 italic">TCI</span> <span class="text-sky-600 italic">XPS</span></div>
                        <div class="text-[9px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Express Distribution</div>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col items-center justify-center h-24 hover:shadow-md transition-shadow">
                        <div class="font-heading font-black text-2xl text-teal-700 tracking-wide">GATI</div>
                        <div class="text-[9px] font-bold text-amber-600 uppercase tracking-wider mt-0.5">All-India Cargo</div>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col items-center justify-center h-24 hover:shadow-md transition-shadow">
                        <div class="font-heading font-black text-2xl text-blue-900 tracking-tight italic">DTDC</div>
                        <div class="text-[9px] font-bold text-red-600 uppercase tracking-wider mt-0.5">Delivering Value</div>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col items-center justify-center h-24 hover:shadow-md transition-shadow">
                        <div class="font-heading font-black text-xl text-slate-900 leading-none">VRL</div>
                        <div class="text-[10px] font-extrabold text-slate-800 uppercase tracking-wide mt-1">VRL Logistics Ltd</div>
                        <div class="text-[8px] text-slate-500 italic">The name you can trust</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact & Inquiry Section -->
        <section id="contact" class="py-16 sm:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-5 space-y-6">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-emeraldVet">Partner With Us</span>
                            <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mt-1 leading-tight">
                                Get Product Rates &amp; Franchise Details
                            </h2>
                            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                                Looking for PCD veterinary franchise, bulk institutional supply, or product samples? Send us your inquiry for fast dispatch across India.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-forest transition-colors">
                                <div class="w-11 h-11 rounded-xl bg-forest text-gold flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-envelope text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Email</div>
                                    <div class="text-sm font-bold text-slate-900"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </a>

                            <a href="tel:<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-forest transition-colors">
                                <div class="w-11 h-11 rounded-xl bg-forest text-gold flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-phone text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Call / WhatsApp</div>
                                    <div class="text-sm font-bold text-slate-900"><?= htmlspecialchars($site['phone_display'], ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </a>

                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                <div class="w-11 h-11 rounded-xl bg-forest text-gold flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-location-dot text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Head Office</div>
                                    <div class="text-sm font-bold text-slate-900 leading-snug"><?= htmlspecialchars($site['address'], ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <form id="inquiryForm" action="api/inquiry.php" method="POST" class="bg-slate-50 rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="inqName" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Your Name</label>
                                    <input id="inqName" name="name" type="text" required placeholder="Dr. / Mr. / Ms. Full Name" class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-forest">
                                </div>
                                <div>
                                    <label for="inqPhone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Phone / WhatsApp</label>
                                    <input id="inqPhone" name="phone" type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-forest">
                                </div>
                            </div>
                            <div>
                                <label for="inqMsg" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Product / Inquiry Details</label>
                                <textarea id="inqMsg" name="message" rows="5" placeholder="Mention products (e.g. Calbolex-DS, Amoxilac-S), city, and whether you need PCD franchise or bulk order..." class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-forest resize-y"><?= htmlspecialchars($prefillMessage, ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                            <button id="inqSubmitBtn" type="submit" class="w-full bg-forest hover:bg-emeraldVet text-white font-bold text-sm py-3.5 rounded-xl shadow-md hover:shadow-lg inline-flex items-center justify-center gap-2 transition-all">
                                <i class="fa-solid fa-paper-plane text-gold"></i>
                                <span>Send Inquiry</span>
                            </button>
                            <p id="inqStatus" class="hidden text-xs font-semibold text-center rounded-xl py-2.5 px-4"></p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <?php require __DIR__ . '/includes/modals-and-widgets.php'; ?>

    <!-- Hydrate catalog data from PHP to JS -->
    <script>
        window.FARLEX_DATA = <?= json_encode([
            'categories' => $catalog['categories'],
            'products' => $catalog['products'],
            'qaData' => $catalog['qa_data'],
        ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="assets/js/app.js"></script>
</body>
</html>
