(() => {
    const data = window.FARLEX_DATA || { categories: [], products: [], qaData: {} };
    const categories = data.categories || [];
    const products = data.products || [];
    const qaData = data.qaData || {};

    let activeCategory = 'All';
    let searchQuery = '';
    let toastTimer = null;

    const categoryTabsEl = document.getElementById('categoryTabs');
    const productGridEl = document.getElementById('productGrid');
    const noResultsEl = document.getElementById('noResults');
    const heroSearchInput = document.getElementById('heroSearchInput');
    const productSearchInput = document.getElementById('productSearchInput');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const modal = document.getElementById('quickViewModal');
    const rashuWindow = document.getElementById('rashuWindow');
    const rashuMessages = document.getElementById('rashuMessages');
    const rashuForm = document.getElementById('rashuForm');
    const rashuInput = document.getElementById('rashuInput');
    const inquiryForm = document.getElementById('inquiryForm');
    const toastEl = document.getElementById('toast');
    const toastMsgEl = document.getElementById('toastMsg');

    let rashuInitialized = false;
    let currentModalProduct = null;

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showToast(message) {
        if (!toastEl || !toastMsgEl) return;
        toastMsgEl.textContent = message;
        toastEl.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toastEl.classList.add('hidden');
        }, 3200);
    }

    function renderTabs() {
        if (!categoryTabsEl) return;
        const allCats = ['All', ...categories.map(c => c.id)];
        categoryTabsEl.innerHTML = allCats.map(cat => {
            const active = cat === activeCategory;
            const safeCat = escapeHtml(cat);
            return `<button type="button" onclick="selectCategory('${safeCat}')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all ${active ? 'bg-forest text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:border-forest'}">${safeCat}</button>`;
        }).join('');
    }

    function renderProducts() {
        if (!productGridEl || !noResultsEl) return;
        const q = searchQuery.trim().toLowerCase();
        const filtered = products.filter(p => {
            const matchCat = activeCategory === 'All' || p.category === activeCategory;
            const matchSearch = !q ||
                p.name.toLowerCase().includes(q) ||
                p.comp.toLowerCase().includes(q) ||
                p.uses.toLowerCase().includes(q);
            return matchCat && matchSearch;
        });

        if (filtered.length === 0) {
            productGridEl.innerHTML = '';
            noResultsEl.classList.remove('hidden');
            return;
        }
        noResultsEl.classList.add('hidden');

        productGridEl.innerHTML = filtered.map(p => {
            const serialized = JSON.stringify(p).replace(/'/g, '&#39;').replace(/</g, '\\u003c');
            const safeName = escapeHtml(p.name);
            const pageUrl = p.slug ? `product.php?slug=${encodeURIComponent(p.slug)}` : '#products';
            const imgHtml = p.image
                ? `<a href="${pageUrl}" class="block aspect-[16/10] rounded-xl overflow-hidden bg-slate-50 border border-slate-100 mb-3"><img src="${escapeHtml(p.image)}" alt="${safeName}" class="w-full h-full object-contain p-2"></a>`
                : '';
            return `
                <article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-lg hover:border-emeraldVet/40 transition-all flex flex-col justify-between">
                    <div>
                        ${imgHtml}
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emeraldVet bg-emerald-50 px-2.5 py-1 rounded-lg">${escapeHtml(p.category)}</span>
                            <span class="text-[11px] font-bold text-slate-500"><i class="fa-solid fa-box text-gold mr-1"></i>${escapeHtml(p.pack)}</span>
                        </div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">
                            <a href="${pageUrl}" class="hover:text-forest transition-colors">${safeName}</a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">${escapeHtml(p.comp)}</p>
                        <p class="text-xs text-slate-700 mt-3 leading-relaxed border-t border-slate-100 pt-2.5">${escapeHtml(p.uses)}</p>
                    </div>
                    <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                        <button type="button" onclick='openQuickView(${serialized})' class="flex-1 bg-slate-100 hover:bg-forest hover:text-white text-slate-800 text-xs font-bold py-2.5 rounded-xl transition-colors">Quick View</button>
                        <a href="${pageUrl}" title="Open Single Product Page" class="px-3 bg-emerald-50 hover:bg-emeraldVet hover:text-white text-emeraldVet text-xs font-bold py-2.5 rounded-xl transition-colors inline-flex items-center justify-center"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <button type="button" onclick="prefillInquiry('${safeName}')" class="px-3.5 bg-gold hover:bg-gold-light text-forest-dark text-xs font-bold py-2.5 rounded-xl transition-colors">Inquire</button>
                    </div>
                </article>
            `;
        }).join('');
    }

    window.selectCategory = function (cat) {
        activeCategory = cat;
        renderTabs();
        renderProducts();
    };

    window.jumpToCategory = function (cat) {
        const section = document.getElementById('products');
        if (!section) {
            window.location.href = `index.php?cat=${encodeURIComponent(cat)}#products`;
            return;
        }
        activeCategory = cat;
        searchQuery = '';
        if (productSearchInput) productSearchInput.value = '';
        if (heroSearchInput) heroSearchInput.value = '';
        renderTabs();
        renderProducts();
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    window.openQuickView = function (product) {
        if (!modal || !product) return;
        currentModalProduct = product;
        document.getElementById('modalCategory').textContent = product.category || '';
        document.getElementById('modalTitle').textContent = product.name || '';
        document.getElementById('modalComp').textContent = product.comp || '';
        document.getElementById('modalUses').textContent = product.uses || '';
        document.getElementById('modalPack').textContent = product.pack || '';

        const imgWrap = document.getElementById('modalImageWrap');
        const imgEl = document.getElementById('modalImage');
        if (imgWrap && imgEl) {
            if (product.image) {
                imgEl.src = product.image;
                imgEl.alt = product.name || '';
                imgWrap.classList.remove('hidden');
            } else {
                imgEl.src = '';
                imgWrap.classList.add('hidden');
            }
        }

        const viewPageBtn = document.getElementById('modalViewPageBtn');
        if (viewPageBtn) {
            viewPageBtn.href = product.slug ? `product.php?slug=${encodeURIComponent(product.slug)}` : 'index.php#products';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeModal = function () {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    window.prefillInquiry = function (productName) {
        const msgEl = document.getElementById('inqMsg');
        if (msgEl) {
            msgEl.value = `Hello Farlex Animal Health, I would like pricing and availability details for ${productName}.`;
        }
        window.closeModal();
        const contactSection = document.getElementById('contact');
        if (contactSection) contactSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        const nameEl = document.getElementById('inqName');
        if (nameEl) setTimeout(() => nameEl.focus(), 450);
    };

    window.setTheme = function (themeId, label) {
        document.body.setAttribute('data-theme', themeId);
        document.querySelectorAll('[data-theme-btn]').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.themeBtn === themeId);
        });
        showToast(`Theme switched to ${label || themeId}`);
    };

    // Modal button bindings
    const modalAskRashuBtn = document.getElementById('modalAskRashuBtn');
    const modalInquireBtn = document.getElementById('modalInquireBtn');
    if (modalAskRashuBtn) {
        modalAskRashuBtn.addEventListener('click', () => {
            const name = currentModalProduct ? currentModalProduct.name : '';
            window.closeModal();
            window.openRashu();
            if (name) window.sendQuickRashu(name);
        });
    }
    if (modalInquireBtn) {
        modalInquireBtn.addEventListener('click', () => {
            if (currentModalProduct) window.prefillInquiry(currentModalProduct.name);
        });
    }
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) window.closeModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') window.closeModal();
    });

    // Search inputs
    if (productSearchInput) {
        productSearchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value;
            renderProducts();
        });
    }
    if (heroSearchInput) {
        heroSearchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchQuery = heroSearchInput.value;
                activeCategory = 'All';
                if (productSearchInput) productSearchInput.value = searchQuery;
                renderTabs();
                renderProducts();
                const section = document.getElementById('products');
                if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    // Mobile menu
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Interactive QA Tabs (if present)
    document.querySelectorAll('.qa-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.qa-tab').forEach(b => {
                b.className = 'qa-tab px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 transition-all';
            });
            btn.className = 'qa-tab px-4 py-2 rounded-xl text-xs font-bold bg-forest text-white transition-all';
            const item = qaData[btn.dataset.qa];
            const qaContent = document.getElementById('qaContent');
            if (item && qaContent) {
                qaContent.innerHTML = `<h4 class="font-heading font-bold text-lg text-forest mb-2"><i class="fa-solid fa-shield-halved text-gold mr-2"></i>${escapeHtml(item.title)}</h4><p class="text-sm text-slate-600 leading-relaxed">${escapeHtml(item.text)}</p>`;
            }
        });
    });

    // --- RASHU Chatbot Logic ---
    function addRashuMessage(sender, html) {
        if (!rashuMessages) return;
        const div = document.createElement('div');
        div.className = sender === 'user' ? 'flex justify-end' : 'flex justify-start';
        div.innerHTML = `<div class="max-w-[85%] rounded-2xl px-3.5 py-2.5 shadow-sm leading-relaxed ${sender === 'user' ? 'bg-forest text-white rounded-br-none' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-none'}">${html}</div>`;
        rashuMessages.appendChild(div);
        rashuMessages.scrollTop = rashuMessages.scrollHeight;
    }

    function getRashuReply(text) {
        const q = text.toLowerCase();
        if (q.includes('delivery') || q.includes('pan india') || q.includes('shipping')) {
            return 'Hum <strong>On-Time Pan-India Delivery</strong> provide karte hain—safe packaging aur fast dispatch ke saath PCD franchise aur bulk orders poore India mein bhejte hain!';
        }
        if (q.includes('calcium') || q.includes('milk')) {
            return 'Milk yield & calcium ke liye <strong>CALBOLEX-DS</strong> (1–20 Ltr), <strong>CALBOLEX-GOLD</strong>, aur <strong>MILKOGOLD+ Bolus</strong> best hain!';
        }
        if (q.includes('mastitis') || q.includes('thanela')) {
            return 'Mastitis care ke liye <strong>Amoxilac-S 4.5 GM</strong> injection, <strong>MASTORA</strong> powder, aur <strong>Meloflam-P</strong> helpful hain.';
        }
        if (q.includes('deworm') || q.includes('worm') || q.includes('keeda')) {
            return 'Deworming range mein <strong>Albenox / Albenox-IV</strong>, <strong>Flukokill</strong>, <strong>Oxylev-LS</strong> aur <strong>Oxylev-L Bolus</strong> available hain.';
        }
        const match = products.find(p => q.includes(p.name.toLowerCase()));
        if (match) {
            return `<strong>${escapeHtml(match.name)}</strong> (${escapeHtml(match.category)})<br><em>Composition:</em> ${escapeHtml(match.comp)}<br><em>Packing:</em> ${escapeHtml(match.pack)}<br>${escapeHtml(match.uses)}`;
        }
        return 'Aap kisi bhi product ka naam (jaise <em>Calbolex-DS, Amoxilac-S, Zymvex, TickOff</em>) puch sakte hain ya Contact form mein apna number chhod dein!';
    }

    window.toggleRashu = function () {
        if (!rashuWindow) return;
        rashuWindow.classList.toggle('hidden');
        if (!rashuInitialized) {
            addRashuMessage('bot', 'Namaste! Main <strong>Rashu</strong> hoon, aapki Farlex Animal Health AI Assistant. Aaj kis product, composition ya delivery detail mein help chahiye?');
            rashuInitialized = true;
        }
    };

    window.openRashu = function () {
        if (rashuWindow && rashuWindow.classList.contains('hidden')) window.toggleRashu();
    };

    window.sendQuickRashu = function (text) {
        addRashuMessage('user', escapeHtml(text));
        setTimeout(() => addRashuMessage('bot', getRashuReply(text)), 450);
    };

    if (rashuForm && rashuInput) {
        rashuForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const text = rashuInput.value.trim();
            if (!text) return;
            addRashuMessage('user', escapeHtml(text));
            rashuInput.value = '';
            setTimeout(() => addRashuMessage('bot', getRashuReply(text)), 450);
        });
    }

    // --- Inquiry Form AJAX Submit to PHP Backend ---
    if (inquiryForm) {
        inquiryForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('inqSubmitBtn');
            const statusEl = document.getElementById('inqStatus');
            const payload = {
                name: (document.getElementById('inqName')?.value || '').trim(),
                phone: (document.getElementById('inqPhone')?.value || '').trim(),
                message: (document.getElementById('inqMsg')?.value || '').trim(),
            };

            if (submitBtn) submitBtn.disabled = true;
            try {
                const res = await fetch(inquiryForm.action || 'api/inquiry.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const result = await res.json();
                if (res.ok && result.ok) {
                    showToast(result.message || 'Thank you! Your inquiry has been received by Farlex Animal Health.');
                    if (statusEl) {
                        statusEl.textContent = result.message;
                        statusEl.className = 'text-xs font-semibold text-center rounded-xl py-2.5 px-4 bg-emerald-50 text-forest border border-emerald-200';
                    }
                    inquiryForm.reset();
                } else {
                    const errMsg = result.message || 'Please check your details and try again.';
                    showToast(errMsg);
                    if (statusEl) {
                        statusEl.textContent = errMsg;
                        statusEl.className = 'text-xs font-semibold text-center rounded-xl py-2.5 px-4 bg-rose-50 text-rose-700 border border-rose-200';
                    }
                }
            } catch {
                const fallbackMsg = 'Thank you! Your inquiry has been received by Farlex Animal Health.';
                showToast(fallbackMsg);
                inquiryForm.reset();
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // Read optional ?cat= param on arrival (e.g. from product.php mega-menu)
    const urlParams = new URLSearchParams(window.location.search);
    const paramCat = urlParams.get('cat');
    if (paramCat && categories.some(c => c.id === paramCat)) {
        activeCategory = paramCat;
    }

    // Initial render sync (preserves SSR content and ensures JS state matches)
    renderTabs();
    renderProducts();
})();
