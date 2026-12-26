<?php
declare(strict_types=1);
/** @var array $site */
?>
<!-- Quick-View Modal -->
<div id="quickViewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 no-print" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden">
        <div class="bg-forest text-white p-6 flex items-start justify-between gap-4">
            <div>
                <span id="modalCategory" class="text-[11px] font-bold uppercase tracking-widest text-gold bg-white/10 px-2.5 py-1 rounded-lg"></span>
                <h3 id="modalTitle" class="font-heading font-extrabold text-2xl mt-2"></h3>
            </div>
            <button type="button" onclick="closeModal()" aria-label="Close modal" class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors shrink-0">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div id="modalImageWrap" class="hidden w-full h-44 rounded-2xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center">
                <img id="modalImage" src="" alt="" class="w-full h-full object-contain p-2">
            </div>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Composition</div>
                <p id="modalComp" class="text-sm font-semibold text-slate-900 mt-1"></p>
            </div>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Indications &amp; Uses (English / हिंदी)</div>
                <p id="modalUses" class="text-sm text-slate-700 mt-1 leading-relaxed"></p>
            </div>
            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Packing Available</span>
                <span id="modalPack" class="text-sm font-extrabold text-forest"></span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 pt-2">
                <a id="modalViewPageBtn" href="index.php#products" class="w-full bg-forest hover:bg-emeraldVet text-white text-xs font-bold py-3 rounded-xl inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square text-gold"></i> View Full Product Page
                </a>
                <button type="button" id="modalAskRashuBtn" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold py-3 rounded-xl inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-solid fa-robot text-emeraldVet"></i> Ask Rashu
                </button>
                <button type="button" id="modalInquireBtn" class="flex-1 bg-gold hover:bg-gold-light text-forest-dark text-xs font-bold py-3 rounded-xl inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-solid fa-paper-plane"></i> Inquire Now
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Floating AI Chatbot: Rashu -->
<div class="fixed bottom-5 right-5 z-50 no-print flex flex-col items-end gap-3">
    <div id="rashuWindow" class="hidden w-[330px] sm:w-[360px] bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="bg-forest text-white px-4 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-full bg-gold text-forest-dark flex items-center justify-center font-bold">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div>
                    <div class="font-heading font-bold text-sm leading-tight">Rashu • AI Assistant</div>
                    <div class="text-[11px] text-emerald-100 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Online • Farlex Animal Health
                    </div>
                </div>
            </div>
            <button type="button" onclick="toggleRashu()" aria-label="Close Rashu" class="w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="rashuMessages" class="h-64 overflow-y-auto p-3.5 space-y-2.5 bg-slate-50 text-xs"></div>

        <div class="px-3 py-2 bg-white border-t border-slate-100 flex flex-wrap gap-1.5">
            <button type="button" onclick="sendQuickRashu('Calcium Tonic')" class="text-[11px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-forest px-2.5 py-1 rounded-full transition-colors">Calcium Tonic</button>
            <button type="button" onclick="sendQuickRashu('Mastitis')" class="text-[11px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-forest px-2.5 py-1 rounded-full transition-colors">Mastitis</button>
            <button type="button" onclick="sendQuickRashu('Deworming')" class="text-[11px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-forest px-2.5 py-1 rounded-full transition-colors">Deworming</button>
            <button type="button" onclick="sendQuickRashu('Pan-India Delivery')" class="text-[11px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-forest px-2.5 py-1 rounded-full transition-colors">Pan-India Delivery</button>
        </div>

        <form id="rashuForm" class="p-2.5 bg-white border-t border-slate-200 flex items-center gap-2">
            <input id="rashuInput" type="text" placeholder="Ask about any product..." class="flex-1 text-xs bg-slate-100 rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-forest">
            <button type="submit" aria-label="Send message" class="w-9 h-9 rounded-xl bg-forest hover:bg-emeraldVet text-white flex items-center justify-center transition-colors shrink-0">
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </form>
    </div>

    <button type="button" onclick="toggleRashu()" class="bg-forest hover:bg-emeraldVet text-white font-bold text-xs sm:text-sm px-4 py-3 rounded-full shadow-2xl border border-white/20 inline-flex items-center gap-2 transition-transform hover:scale-105">
        <i class="fa-solid fa-comment-dots text-gold text-base"></i>
        <span>Chat with Rashu</span>
    </button>
</div>

<!-- Floating Quick Action Dock (Bottom Center) -->
<div class="fixed bottom-5 left-1/2 -translate-x-1/2 z-40 no-print max-w-[95vw]">
    <div class="bg-white/95 backdrop-blur-md border border-slate-200 rounded-full shadow-2xl p-1.5 flex items-center gap-1.5 overflow-x-auto">
        <a href="tel:<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center gap-1.5 bg-[#0b1f3a] hover:bg-slate-800 text-white text-xs font-bold px-3.5 sm:px-4 py-2.5 rounded-full whitespace-nowrap transition-transform hover:scale-105">
            <i class="fa-solid fa-phone"></i>
            <span>Call Now</span>
        </a>
        <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp_number'], ENT_QUOTES, 'UTF-8') ?>?text=<?= rawurlencode($site['whatsapp_prefill']) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-bold px-3.5 sm:px-4 py-2.5 rounded-full whitespace-nowrap transition-transform hover:scale-105">
            <i class="fa-brands fa-whatsapp text-sm"></i>
            <span>WhatsApp</span>
        </a>
        <button type="button" onclick="window.print()" class="hidden sm:inline-flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold px-4 py-2.5 rounded-full whitespace-nowrap transition-colors">
            <i class="fa-solid fa-download text-emeraldVet"></i>
            <span>Product List</span>
        </button>
        <a href="#contact" class="inline-flex items-center gap-1.5 bg-forest hover:bg-emeraldVet text-white text-xs font-bold px-3.5 sm:px-4 py-2.5 rounded-full whitespace-nowrap transition-transform hover:scale-105">
            <i class="fa-solid fa-paper-plane text-gold"></i>
            <span>Enquiry</span>
        </a>
    </div>
</div>

<!-- Floating Theme Switcher (Bottom Left) -->
<div class="fixed bottom-5 left-5 z-40 no-print hidden lg:flex items-center gap-1.5 bg-white/95 backdrop-blur-md border border-slate-200 rounded-full shadow-xl px-2.5 py-2" title="Switch Theme">
    <?php foreach ($site['themes'] as $idx => $theme): ?>
        <button type="button"
                onclick="setTheme('<?= htmlspecialchars($theme['id'], ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars($theme['label'], ENT_QUOTES, 'UTF-8') ?>')"
                data-theme-btn="<?= htmlspecialchars($theme['id'], ENT_QUOTES, 'UTF-8') ?>"
                aria-label="<?= htmlspecialchars($theme['label'], ENT_QUOTES, 'UTF-8') ?> theme"
                title="<?= htmlspecialchars($theme['label'], ENT_QUOTES, 'UTF-8') ?>"
                class="theme-btn <?= $idx === 0 ? 'active' : '' ?> w-5 h-5 rounded-full transition-transform hover:scale-110"
                style="background-color: <?= htmlspecialchars($theme['swatch'], ENT_QUOTES, 'UTF-8') ?>;">
        </button>
    <?php endforeach; ?>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed top-24 right-5 z-50 hidden no-print bg-slate-900 text-white text-xs sm:text-sm font-semibold px-4 py-3 rounded-2xl shadow-2xl border border-white/10 flex items-center gap-2.5 max-w-sm">
    <i class="fa-solid fa-circle-check text-gold text-base"></i>
    <span id="toastMsg">Done!</span>
</div>
