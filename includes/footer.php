<?php
declare(strict_types=1);
/** @var array $site */
?>
<!-- Corporate Footer -->
<footer class="bg-forest-dark text-white pt-14 pb-24 sm:pb-16 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Col 1: Brand & Social -->
            <div class="space-y-4">
                <?= render_farlex_logo('footer') ?>
                <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed">
                    Endowed in <?= htmlspecialchars($site['established'], ENT_QUOTES, 'UTF-8') ?>, Farlex Pharmaceuticals Pvt. Ltd is a reputed supplier of high-quality veterinary &amp; pharmaceutical medicines across India.
                </p>
                <div class="flex items-center gap-2.5 pt-1">
                    <a href="#" aria-label="Facebook" class="w-8 h-8 rounded-full bg-white/10 hover:bg-gold hover:text-forest-dark flex items-center justify-center transition-colors"><i class="fa-brands fa-facebook-f text-xs"></i></a>
                    <a href="#" aria-label="Instagram" class="w-8 h-8 rounded-full bg-white/10 hover:bg-gold hover:text-forest-dark flex items-center justify-center transition-colors"><i class="fa-brands fa-instagram text-xs"></i></a>
                    <a href="#" aria-label="LinkedIn" class="w-8 h-8 rounded-full bg-white/10 hover:bg-gold hover:text-forest-dark flex items-center justify-center transition-colors"><i class="fa-brands fa-linkedin-in text-xs"></i></a>
                    <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp_number'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" aria-label="WhatsApp" class="w-8 h-8 rounded-full bg-white/10 hover:bg-gold hover:text-forest-dark flex items-center justify-center transition-colors"><i class="fa-brands fa-whatsapp text-xs"></i></a>
                </div>
            </div>

            <!-- Col 2: Contact Us -->
            <div>
                <h3 class="font-heading font-bold text-base text-white mb-4">Contact Us</h3>
                <ul class="space-y-3 text-xs sm:text-sm text-emerald-100/85">
                    <li class="flex items-center gap-3"><i class="fa-solid fa-envelope text-gold w-4"></i><a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>" class="hover:text-gold transition-colors"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a></li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-mobile-screen-button text-gold w-4"></i><a href="tel:<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>" class="hover:text-gold transition-colors">Call: <?= htmlspecialchars($site['phone_display'], ENT_QUOTES, 'UTF-8') ?></a></li>
                    <li class="flex items-start gap-3"><i class="fa-solid fa-location-dot text-gold w-4 mt-1"></i><span><?= htmlspecialchars($site['address'], ENT_QUOTES, 'UTF-8') ?></span></li>
                </ul>
            </div>

            <!-- Col 3: Quick Links -->
            <div>
                <h3 class="font-heading font-bold text-base text-white mb-4">Quick Links</h3>
                <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-100/85">
                    <li><a href="index.php#about" class="hover:text-gold transition-colors">About us</a></li>
                    <li><a href="index.php#products" class="hover:text-gold transition-colors">Product Portfolio</a></li>
                    <li><a href="index.php#gallery" class="hover:text-gold transition-colors">Product Gallery</a></li>
                    <li><a href="index.php#contact" class="hover:text-gold transition-colors">PCD Franchise Opportunity</a></li>
                    <li><a href="index.php#contact" class="hover:text-gold transition-colors">Contact us</a></li>
                    <li><a href="admin/login.php" class="hover:text-gold transition-colors inline-flex items-center gap-1.5 text-gold/90"><i class="fa-solid fa-shield-halved text-[10px]"></i> Admin CMS</a></li>
                </ul>
            </div>

            <!-- Col 4: Reach Us Map -->
            <div>
                <h3 class="font-heading font-bold text-base text-white mb-4">Reach Us</h3>
                <div class="h-40 rounded-2xl overflow-hidden border border-white/20 bg-white/5 shadow-inner">
                    <iframe
                        title="Farlex Pharmaceuticals Panchkula Location"
                        src="<?= htmlspecialchars($site['map_embed_url'], ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-white/10 text-center text-xs text-emerald-100/70">
            &copy; <?= htmlspecialchars($site['year'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($site['company_legal'], ENT_QUOTES, 'UTF-8') ?>. All rights reserved.
        </div>
    </div>
</footer>
