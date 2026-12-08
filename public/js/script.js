// ==========================================
// SCRIPT.JS — BARE BARTH (FINAL V13)
// ==========================================

/**
 * Terjemahan teks JavaScript. Kunci = teks English; kamus diisi server (partials/js-i18n).
 * t('Only :count left in stock.', { count: 3 })
 */
window.t = function (key, replace = {}) {
    let text = (window.BB_I18N && window.BB_I18N[key]) || key;
    Object.entries(replace).forEach(([k, v]) => { text = text.split(':' + k).join(v); });
    return text;
};

document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // 0. FUNGSI NOTIFIKASI TOAST
    // ==========================================
    function showToast(message, type = 'success') {
        const existingToast = document.getElementById('toast-notification');
        if (existingToast) existingToast.remove();

        const toast = document.createElement('div');
        toast.id = 'toast-notification';

        let icon = 'fa-check-circle';
        if (type === 'error') icon = 'fa-circle-exclamation';

        toast.innerHTML = `
            <i class="fa-solid ${icon}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(toast);

        setTimeout(() => { toast.classList.add('show'); }, 50);

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    }

    // ==========================================
    // 1. LOGIKA KERANJANG BELANJA (CART)
    // ==========================================
    // - Tamu (belum login): keranjang disimpan di localStorage browser.
    // - Sudah login: keranjang milik AKUN, disimpan di database (window.BB_CART dari server).
    //   Keranjang tamu digabung ke akun saat login, lalu dihapus dari browser,
    //   sehingga isi keranjang akun A tidak pernah terlihat di akun B.
    // Item: { id, title, price, qty, stock, theme }. Harga final tetap dihitung ulang di server.
    const CART_KEY = 'bb_cart';
    const IS_AUTH = document.body.dataset.auth === '1' && Array.isArray(window.BB_CART);
    const FREE_SHIPPING = Number(document.body.dataset.freeShipping || 0);
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
    const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });

    const normalizeItems = list => (Array.isArray(list) ? list : [])
        .filter(item => item && item.id)
        .map(item => ({ id: Number(item.id), title: String(item.title), price: Number(item.price), qty: Math.max(1, Number(item.qty) || 1), stock: Number(item.stock), theme: item.theme || 'sage' }));

    let cart = [];
    if (IS_AUTH) {
        cart = normalizeItems(window.BB_CART);
        // Sisa keranjang tamu sudah digabung saat login — jangan sampai terbawa ke akun lain
        localStorage.removeItem(CART_KEY);
    } else {
        try { cart = normalizeItems(JSON.parse(localStorage.getItem(CART_KEY) || '[]')); } catch (e) { cart = []; }
    }

    let syncTimer = null;
    let syncPromise = Promise.resolve();

    /** Kirim seluruh isi keranjang ke server (khusus akun yang login). */
    function syncToServer() {
        clearTimeout(syncTimer);
        const payload = { items: cart.map(item => ({ product_id: item.id, qty: item.qty })) };
        syncPromise = fetch('/cart/sync', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload),
            keepalive: true,
        }).then(res => res.ok ? res.json() : null).then(data => {
            if (!data) return;
            // Perbarui harga/stok terbaru dari server tanpa mengubah jumlah yang sedang diedit
            const fresh = normalizeItems(data.items);
            if (fresh.length !== cart.length) { cart = fresh; renderCart(); return; }
            fresh.forEach(f => { const c = cart.find(i => i.id === f.id); if (c) Object.assign(c, { price: f.price, stock: f.stock, title: f.title }); });
            renderCart();
        }).catch(() => {});
        return syncPromise;
    }

    function saveCart() {
        if (IS_AUTH) {
            clearTimeout(syncTimer);
            syncTimer = setTimeout(syncToServer, 400);
        } else {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        }
    }

    /** Simpan sekarang juga (mis. sebelum pindah halaman). */
    function flushCart() {
        if (!IS_AUTH) { saveCart(); return Promise.resolve(); }
        return syncToServer();
    }

    // Jangan sampai perubahan terakhir hilang saat pengguna menutup / pindah halaman
    window.addEventListener('pagehide', () => { if (IS_AUTH && syncTimer) syncToServer(); });

    /** addToCart({id, name, price, stock, theme}, qty) — juga menerima format lama (title, price, stock). */
    function addToCart(product, qtyOrPrice, legacyStock) {
        if (typeof product !== 'object') {
            showToast(t('Please open the product page to add it to your bag.'), 'error');
            return;
        }
        const qty = Math.max(1, Number(qtyOrPrice) || 1);
        const existing = cart.find(item => item.id === Number(product.id));
        const currentQty = existing ? existing.qty : 0;

        if (currentQty + qty > product.stock) {
            showToast(product.stock > currentQty ? t('Only :count left in stock.', { count: product.stock }) : t('Not enough stock!'), 'error');
            return;
        }

        if (existing) {
            existing.qty += qty;
            existing.price = Number(product.price);
            existing.stock = Number(product.stock);
        } else {
            cart.push({ id: Number(product.id), title: product.name, price: Number(product.price), qty, stock: Number(product.stock), theme: product.theme || 'sage' });
        }
        updateCartUI();
        toggleCart(true);
    }

    function updateCartUI() {
        saveCart();
        renderCart();
    }

    function renderCart() {
        const countEl = document.getElementById('cart-count');
        const itemsEl = document.getElementById('cart-items');
        const totalEl = document.getElementById('cart-total');
        const progressEl = document.getElementById('cart-free-shipping');

        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

        if (countEl) {
            countEl.innerText = totalQty;
            countEl.classList.toggle('hidden', totalQty === 0);
        }
        if (totalEl) totalEl.innerText = rupiah.format(totalPrice);

        if (progressEl && FREE_SHIPPING > 0) {
            const remaining = FREE_SHIPPING - totalPrice;
            const percent = Math.min(100, Math.round((totalPrice / FREE_SHIPPING) * 100));
            progressEl.classList.toggle('hidden', cart.length === 0);
            progressEl.querySelector('[data-text]').innerHTML = remaining > 0
                ? t('Add <strong>:amount</strong> more for <strong>free shipping</strong>.', { amount: rupiah.format(remaining) })
                : '<i class="fa-solid fa-truck-fast mr-1"></i> ' + t('Congratulations! Your order ships <strong>free</strong>.');
            progressEl.querySelector('[data-bar]').style.width = percent + '%';
        }

        if (!itemsEl) return;

        if (cart.length === 0) {
            itemsEl.innerHTML = `
                <div class="text-center py-14">
                    <i class="fa-solid fa-bag-shopping text-4xl text-black/15 mb-4"></i>
                    <p class="text-xs text-black/50 tracking-wider uppercase mb-6">${t('Your shopping bag is empty.')}</p>
                    <a href="/shop" class="inline-block border border-black px-6 py-2.5 text-[10px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition">${t('Explore Collection')}</a>
                </div>`;
            return;
        }

        itemsEl.innerHTML = cart.map((item, index) => `
            <div class="flex items-center gap-3 bg-white/50 p-3 rounded">
                <a href="/product/${item.id}" class="w-12 h-14 rounded product-stage flex items-center justify-center shrink-0 overflow-hidden">
                    <span class="w-4 h-9 rounded-sm shadow-inner" style="background: ${themeColor(item.theme)}"></span>
                </a>
                <div class="min-w-0 flex-1">
                    <a href="/product/${item.id}" class="block text-xs font-bold tracking-wider truncate" style="font-family: Syne;">${escapeHtml(item.title)}</a>
                    <p class="text-[10px] text-black/60">${rupiah.format(item.price)}</p>
                    <div class="flex items-center gap-1.5 mt-1.5">
                        <button onclick="changeQty(${index}, -1)" aria-label="${t('Decrease')}" class="w-7 h-7 bg-black/10 text-sm font-bold rounded flex items-center justify-center hover:bg-black/20">-</button>
                        <span class="text-xs font-bold w-6 text-center">${item.qty}</span>
                        <button onclick="changeQty(${index}, 1)" aria-label="${t('Increase')}" class="w-7 h-7 bg-black/10 text-sm font-bold rounded flex items-center justify-center hover:bg-black/20 ${item.qty >= item.stock ? 'opacity-40' : ''}">+</button>
                    </div>
                </div>
                <div class="flex flex-col items-end justify-between self-stretch shrink-0">
                    <button onclick="removeItem(${index})" aria-label="${t('Remove')}" class="w-7 h-7 -mr-1 text-black/40 hover:text-red-600 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
                    <span class="text-xs font-bold">${rupiah.format(item.price * item.qty)}</span>
                </div>
            </div>
        `).join('');
    }

    const THEME_COLORS = {
        sage: '#A1B39E', teal: '#3E6B65', amber: '#B25E38', orange: '#B25E38', obsidian: '#3D4040',
        emerald: '#2E6948', bronze: '#8C7853', burgundy: '#6C1E2B', rosewood: '#65000B', chestnut: '#5C4033',
        sapphire: '#154487', charcoal: '#36454F', plum: '#4B1E4B', caramel: '#AF6E4D', forest: '#228B22',
    };
    function themeColor(theme) { return THEME_COLORS[theme] || THEME_COLORS.sage; }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.innerText = text ?? '';
        return div.innerHTML;
    }

    function changeQty(index, delta) {
        if (!cart[index]) return;
        if (delta > 0 && cart[index].qty >= cart[index].stock) return showToast(t('Only :count left in stock.', { count: cart[index].stock }), 'error');
        cart[index].qty += delta;
        if (cart[index].qty <= 0) cart.splice(index, 1);
        updateCartUI();
    }

    function removeItem(index) { cart.splice(index, 1); updateCartUI(); }

    function clearCart() { cart = []; updateCartUI(); }

    function toggleCart(forceOpen = false) {
        const drawer = document.getElementById('cart-drawer');
        const panel = document.getElementById('cart-panel');
        const backdrop = document.getElementById('cart-backdrop');
        if (!drawer || !panel || !backdrop) return;
        const isOpen = !panel.classList.contains('translate-x-full');
        if (forceOpen || !isOpen) {
            drawer.classList.remove('pointer-events-none');
            panel.classList.remove('translate-x-full');
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
            document.body.classList.add('overflow-hidden');
        } else {
            document.body.classList.remove('overflow-hidden');
            panel.classList.add('translate-x-full');
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0');
            setTimeout(() => { drawer.classList.add('pointer-events-none'); }, 300);
        }
    }

    async function checkout() {
        if (cart.length === 0) return showToast(t('Your bag is empty!'), 'error');
        await flushCart();
        window.location.href = '/checkout';
    }

    /** API kecil untuk halaman checkout: baca & ubah keranjang yang sama dengan "Your Bag". */
    window.bbCart = {
        isAuth: IS_AUTH,
        get: () => cart.map(item => ({ ...item })),
        set(items) { cart = normalizeItems(items); updateCartUI(); },
        flush: flushCart,
    };

    // ==========================================
    // 2. QUICK VIEW
    // ==========================================
    function openModal(cardEl, product) {
        if (!document.getElementById('modal-title') || typeof product !== 'object') return;
        document.getElementById('modal-title').innerText = product.name;
        document.getElementById('modal-desc').innerText = product.description || '';
        document.getElementById('modal-num').innerText = product.number || '';
        document.getElementById('modal-stock').innerText = product.stock > 0 ? t('In stock: :count', { count: product.stock }) : t('Out of stock');
        document.getElementById('modal-price').innerText = rupiah.format(product.price);
        const detailLink = document.getElementById('modal-detail-link');
        if (detailLink) detailLink.href = '/product/' + product.id;

        const notesEl = document.getElementById('modal-notes');
        if (notesEl) {
            const notes = [[t('Top'), product.top_notes], [t('Heart'), product.heart_notes], [t('Base'), product.base_notes]].filter(n => n[1]);
            notesEl.innerHTML = notes.map(([label, value]) => `<div class="flex gap-3 text-xs"><span class="w-12 shrink-0 font-bold uppercase tracking-widest text-[10px] text-black/40 pt-0.5">${label}</span><span class="text-black/70">${escapeHtml(value)}</span></div>`).join('');
            notesEl.classList.toggle('hidden', notes.length === 0);
        }

        const modalBtn = document.getElementById('modal-add-btn');
        modalBtn.onclick = function () { addToCart(product, 1); closeModal(); };
        modalBtn.disabled = product.stock <= 0;
        modalBtn.innerText = product.stock > 0 ? t('Add to Shopping Bag') : t('Out of Stock');
        modalBtn.classList.toggle('bg-gray-400', product.stock <= 0);
        modalBtn.classList.toggle('cursor-not-allowed', product.stock <= 0);

        const container = document.getElementById('modal-bottle-container');
        const originalSvg = cardEl && cardEl.querySelector('.glass-bottle');
        if (container && originalSvg) {
            container.innerHTML = '';
            const clone = originalSvg.cloneNode(true);
            clone.classList.remove('w-48', 'h-64');
            clone.classList.add('w-40', 'h-56', 'modal-bottle');
            container.appendChild(clone);
        }
        const modal = document.getElementById('product-modal');
        if (modal) { modal.classList.remove('hidden'); modal.classList.remove('modal-hidden'); modal.classList.add('flex'); }
    }

    function closeModal() {
        const modal = document.getElementById('product-modal');
        if (modal) {
            modal.classList.add('modal-hidden');
            setTimeout(() => { modal.classList.remove('flex'); modal.classList.add('hidden'); }, 300);
        }
    }

    // ==========================================
    // 3. RATING BINTANG (HALAMAN DETAIL)
    // ==========================================
    const detailStars = document.querySelectorAll('#star-rating i');
    const ratingInput = document.getElementById('rating-value');

    if (detailStars.length > 0 && ratingInput) {
        detailStars.forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                ratingInput.value = value;

                detailStars.forEach(s => {
                    s.classList.remove('fa-solid', 'active');
                    s.classList.add('fa-regular', 'text-gray-300');
                });

                for (let i = 0; i < value; i++) {
                    detailStars[i].classList.remove('fa-regular', 'text-gray-300');
                    detailStars[i].classList.add('fa-solid', 'active');
                }
            });
        });
    }

    // ==========================================
    // 4. VALIDASI FORM ULASAN (dikirim normal, halaman dimuat ulang)
    // ==========================================
    const detailReviewForm = document.querySelector('form[action*="/review/"]');
    if (detailReviewForm) {
        detailReviewForm.addEventListener('submit', function (e) {
            const rating = this.querySelector('input[name="rating"]');
            if (!rating || !rating.value) {
                e.preventDefault();
                showToast(t('Please select a star rating first!'), 'error');
                return;
            }
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerText = t('Sending...');
        });
    }

    // ==========================================
    // 5. FUNGSI TOGGLE FAVORIT (WISHLIST)
    // ==========================================
    window.toggleFavorite = async function(productId, btnElement) {
        try {
            // Ambil CSRF Token dari meta tag di head
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (!csrfToken) return;

            const response = await fetch("/favorites/toggle", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ product_id: productId })
            });

            if (!response.ok) {
                if (response.status === 401 || response.status === 419) {
                    showToast(t('Please log in to save favorites.'), 'error');
                    setTimeout(() => { window.location.href = '/login'; }, 1200);
                    return;
                }
                throw new Error('Network response was not ok');
            }

            const data = await response.json();
            const icon = btnElement.querySelector('i');

            if (data.status === 'added') {
                icon.classList.remove('fa-regular', 'text-gray-400');
                icon.classList.add('fa-solid', 'text-red-500');
                showToast(t('Added to favorites!'));
            } else {
                icon.classList.remove('fa-solid', 'text-red-500');
                icon.classList.add('fa-regular', 'text-gray-400');
                showToast(t('Removed from favorites.'), 'info');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast(t('Could not update favorites. Please try again.'), 'error');
        }
    };

    // ==========================================
    // 6. ANIMASI TEKS
    // ==========================================
    const titleEl = document.getElementById("typewriter-hero-title");
    if (titleEl) {
        const lines = [t("THE"), t("ESSENCE"), t("OF"), t("PRESENCE.")];
        lines.forEach((txt) => {
            const div = document.createElement("div");
            div.classList.add("tw-line");
            div.textContent = txt;
            titleEl.appendChild(div);
        });
    }

    const heroTextEl = document.getElementById("typewriter-hero");
    if (heroTextEl) {
        const text = t("BRINGING CLARITY AND CONNECTION BACK TO YOUR EVERYDAY RITUAL.");
        let index = 0;
        heroTextEl.innerText = "";
        heroTextEl.classList.add("typing-active");
        function typeHeroText() {
            if (index < text.length) {
                heroTextEl.innerText += text.charAt(index);
                index++;
                setTimeout(typeHeroText, 30);
            } else {
                heroTextEl.classList.remove("typing-active");
            }
        }
        setTimeout(typeHeroText, 3200);
    }

    const ritualTitleElement = document.getElementById("ritual-title");
    if (ritualTitleElement) {
        const text = ritualTitleElement.innerText.trim();
        ritualTitleElement.innerHTML = "";
        text.split("").forEach((char, index) => {
            if (char === " ") {
                ritualTitleElement.innerHTML += "&nbsp;";
            } else {
                const span = document.createElement("span");
                span.innerText = char;
                span.classList.add("wind-letter");
                span.style.animationDelay = `${index * 0.08}s`;
                ritualTitleElement.appendChild(span);
            }
        });
    }

    const originTitleElement = document.getElementById("origin-title");
    if (originTitleElement) {
        const text = originTitleElement.innerText.trim();
        originTitleElement.innerHTML = "";
        text.split("").forEach((char, index) => {
            if (char === " ") {
                originTitleElement.innerHTML += "&nbsp;";
            } else {
                const span = document.createElement("span");
                span.innerText = char;
                span.classList.add("earth-text");
                span.style.animationDelay = `${index * 0.1}s`;
                originTitleElement.appendChild(span);
            }
        });
    }

    const shopTextEl = document.getElementById("typewriter-text");
    if (shopTextEl) {
        const text = t("ALL PRODUCTS");
        let index = 0;
        shopTextEl.innerText = "";
        function typeShopText() {
            if (index < text.length) {
                shopTextEl.innerText += text.charAt(index);
                index++;
                setTimeout(typeShopText, 150);
            }
        }
        typeShopText();
    }

    const essencesTitle = document.getElementById("essences-title");
    if (essencesTitle) {
        const text = t("ESSENCES");
        essencesTitle.innerHTML = "";
        text.split("").forEach((char, index) => {
            const span = document.createElement("span");
            span.innerText = char;
            span.classList.add("reveal-letter");
            span.style.animationDelay = `${0.5 + (index * 0.15)}s`;
            essencesTitle.appendChild(span);
        });
    }

    const journalTitle = document.getElementById("journal-title");
    if (journalTitle) {
        const text = t("JOURNAL");
        journalTitle.innerHTML = "";
        text.split("").forEach((char, index) => {
            const span = document.createElement("span");
            span.innerText = char;
            span.classList.add("reveal-letter");
            span.style.animationDelay = `${0.2 + (index * 0.1)}s`;
            journalTitle.appendChild(span);
        });
    }

    // ==========================================
    // 7. EXPOSE FUNCTIONS
    // ==========================================
    window.addToCart        = addToCart;
    window.updateCartUI     = updateCartUI;
    window.changeQty        = changeQty;
    window.removeItem       = removeItem;
    window.toggleCart       = toggleCart;
    window.checkout         = checkout;
    window.openModal        = openModal;
    window.closeModal       = closeModal;
    window.clearCart        = clearCart;
    window.showToast        = showToast;

    renderCart();

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        closeModal();
        const panel = document.getElementById('cart-panel');
        if (panel && !panel.classList.contains('translate-x-full')) toggleCart();
    });

    console.log("✅ script.js berhasil dimuat & siap.");
});
