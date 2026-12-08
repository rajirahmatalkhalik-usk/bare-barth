@extends('layouts.store')

@section('title', 'Checkout')

@php
    $input = 'w-full border-b border-black/20 bg-transparent py-2.5 focus:outline-none focus:border-black text-base sm:text-sm';
    $label = 'block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1';
@endphp

@section('content')
    <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 md:px-12 py-10 md:py-16">
        {{-- LANGKAH --}}
        <ol class="flex items-center gap-2 sm:gap-4 text-[10px] uppercase tracking-widest font-bold mb-8">
            <li class="text-black/40">Keranjang</li><li class="text-black/20">—</li>
            <li class="text-black">Pengiriman</li><li class="text-black/20">—</li>
            <li class="text-black/40">Pembayaran</li>
        </ol>
        <h1 class="text-2xl sm:text-3xl font-extrabold uppercase mb-6 md:mb-8 font-display">Checkout</h1>

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-start">
            @csrf
            <div id="item-inputs" class="hidden"></div>
            <input type="hidden" name="from_cart" value="{{ $directItem ? 0 : 1 }}">

            <div class="lg:col-span-2 space-y-6">
                {{-- ALAMAT --}}
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5">
                    <h2 class="font-bold text-sm uppercase tracking-wider mb-5 border-b pb-2 text-black font-display">1. Alamat Pengiriman</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                        <div>
                            <label for="name" class="{{ $label }}">Nama Penerima</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="phone" class="{{ $label }}">No. HP / WhatsApp</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx" class="{{ $input }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="street_address" class="{{ $label }}">Alamat Jalan</label>
                            <input type="text" id="street_address" name="street_address" value="{{ old('street_address', $user->full_address) }}" required autocomplete="street-address" placeholder="Nama jalan, nomor rumah, RT/RW" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="city" class="{{ $label }}">Kota / Kabupaten</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}" required autocomplete="address-level2" placeholder="Ketik kota Anda..." class="{{ $input }}">
                        </div>
                        <div>
                            <label for="postal_code" class="{{ $label }}">Kode Pos</label>
                            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" required autocomplete="postal-code" inputmode="numeric" class="{{ $input }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="{{ $label }}">Catatan untuk Kurir / Kartu Ucapan (Opsional)</label>
                            <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="Mis. titip ke satpam, atau pesan untuk hadiah" class="{{ $input }} resize-none">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- EKSPEDISI --}}
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5">
                    <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-black font-display">2. Pilih Ekspedisi</h2>
                    <div id="shipping-warning" class="bg-yellow-50 text-yellow-700 p-3 rounded text-xs border border-yellow-200">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i> Silakan isi <strong>Kota/Kabupaten</strong> terlebih dahulu.
                    </div>
                    <div id="shipping-options" class="grid grid-cols-1 sm:grid-cols-2 gap-3 hidden"></div>
                </div>
            </div>

            {{-- RINGKASAN --}}
            <div class="lg:col-span-1">
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5 lg:sticky lg:top-28">
                    <div class="flex items-end justify-between gap-3 mb-4 border-b pb-2">
                        <h2 class="font-bold text-sm uppercase tracking-wider text-black font-display">Ringkasan Pesanan</h2>
                        <span id="items-count" class="text-[10px] uppercase tracking-wider font-bold text-gray-500 whitespace-nowrap"></span>
                    </div>

                    <div id="checkout-items" class="divide-y divide-gray-100 mb-3 max-h-[420px] overflow-y-auto -mx-1 px-1">
                        <p class="text-center text-gray-500 text-sm py-4">Memuat produk...</p>
                    </div>
                    <p id="items-msg" class="hidden text-xs text-red-600 bg-red-50 border border-red-200 rounded px-3 py-2 mb-3"></p>

                    <div id="items-actions" class="flex flex-wrap gap-x-4 gap-y-2 mb-4 text-[10px] uppercase tracking-widest font-bold">
                        <button type="button" onclick="addMoreProducts()" class="border-b border-black pb-0.5 hover:opacity-50 transition"><i class="fa-solid fa-plus mr-1"></i> Tambah produk lain</button>
                        <button type="button" id="merge-cart-btn" onclick="mergeWithCart()" class="hidden border-b border-black pb-0.5 hover:opacity-50 transition"></button>
                    </div>

                    {{-- VOUCHER --}}
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <label for="voucher-input" class="{{ $label }}">Kode Voucher</label>
                        <div class="flex gap-2">
                            <input type="text" id="voucher-input" value="{{ old('voucher_code') }}" placeholder="MASUKKAN KODE" class="flex-1 min-w-0 border border-gray-300 rounded px-3 py-2 text-base sm:text-sm uppercase tracking-widest focus:outline-none focus:border-black">
                            <button type="button" id="voucher-btn" onclick="applyVoucher()" class="px-4 border border-black rounded text-[10px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition">Pakai</button>
                        </div>
                        <input type="hidden" name="voucher_code" id="voucher-code" value="{{ old('voucher_code') }}">
                        <p id="voucher-msg" class="text-xs mt-2 hidden"></p>
                    </div>

                    <div class="border-t border-gray-200 pt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600"><span>Subtotal</span><span id="subtotal-text">Rp 0</span></div>
                        <div id="discount-row" class="flex justify-between text-green-700 hidden"><span>Diskon <span id="discount-code"></span></span><span id="discount-text">- Rp 0</span></div>
                        <div class="flex justify-between text-gray-600"><span>Ongkos Kirim</span><span id="shipping-text">—</span></div>
                        <div class="flex justify-between font-bold text-lg pt-2 border-t border-gray-200 mt-2 text-black"><span>Total</span><span id="total-text">Rp 0</span></div>
                    </div>
                    <p id="free-shipping-hint" class="text-[11px] text-gray-500 mt-3"></p>

                    <button type="submit" id="submit-btn" class="w-full bg-black text-white py-4 text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-gray-800 transition mt-6 shadow-lg shadow-black/10 disabled:opacity-40 disabled:cursor-not-allowed" disabled>
                        Proses Pembayaran
                    </button>
                    <p class="text-[10px] text-center text-gray-400 mt-3"><i class="fa-solid fa-lock mr-1"></i> Harga & stok diverifikasi ulang saat pesanan dibuat.</p>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const SHIPPING = @js($shipping);
            const DIRECT = @js($directItem);
            const QUOTE_URL = @js(route('checkout.quote'));
            const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
            const $ = id => document.getElementById(id);
            const csrf = document.querySelector('meta[name="csrf-token"]').content;

            // Keranjang milik akun yang sedang login (dari database, sama dengan isi "Your Bag")
            const SERVER_CART = @js($cartItems);
            const readCart = () => window.bbCart ? window.bbCart.get() : SERVER_CART.slice();

            // Item: "Beli Sekarang" (satu produk) atau seluruh isi keranjang (banyak produk)
            let items = DIRECT
                ? [{ id: DIRECT.product_id, title: DIRECT.name, price: DIRECT.price, qty: DIRECT.qty, stock: DIRECT.stock, theme: DIRECT.theme }]
                : readCart();
            items = items.map(i => ({ id: Number(i.id), title: String(i.title), price: Number(i.price), qty: Math.max(1, Number(i.qty) || 1), stock: Number(i.stock) || 0, theme: i.theme || 'sage' }));

            const state = { subtotal: 0, discount: 0, voucher: null, courier: null, itemsError: null };

            function escapeHtml(text) { const d = document.createElement('div'); d.innerText = text ?? ''; return d.innerHTML; }

            const THEME_COLORS = { sage: '#7E7631', teal: '#3E6B65', amber: '#B0642A', orange: '#B0642A', obsidian: '#3B3732', emerald: '#2E6948', bronze: '#96773F', burgundy: '#6C1E2B', rosewood: '#9B4A4F', chestnut: '#6E4A33', sapphire: '#2F538F', charcoal: '#9C968A', plum: '#5B2A5B', caramel: '#C78A3E', forest: '#4E7A2C' };

            /** Simpan perubahan ke keranjang (hanya mode keranjang) & perbarui badge navbar. */
            function persist() {
                if (DIRECT) return;
                window.bbCart?.set(items); // disimpan ke akun & memperbarui badge / drawer
            }

            function renderItems() {
                const totalQty = items.reduce((s, i) => s + i.qty, 0);
                $('items-count').innerText = items.length ? `${items.length} produk · ${totalQty} pcs` : '';
                $('item-inputs').innerHTML = items.map((item, i) =>
                    `<input type="hidden" name="items[${i}][product_id]" value="${Number(item.id)}"><input type="hidden" name="items[${i}][qty]" value="${Number(item.qty)}">`).join('');
                state.subtotal = items.reduce((sum, item) => sum + item.price * item.qty, 0);

                // Mode "Beli Sekarang": tawarkan gabung dengan isi keranjang
                const others = DIRECT ? readCart().filter(c => Number(c.id) !== items[0]?.id) : [];
                $('merge-cart-btn').classList.toggle('hidden', !others.length);
                $('merge-cart-btn').innerHTML = `<i class="fa-solid fa-bag-shopping mr-1"></i> Gabung dengan keranjang (${others.length} produk)`;

                if (!items.length) {
                    $('checkout-items').innerHTML = `<div class="text-center py-6"><p class="text-gray-500 text-sm mb-4">Keranjang kosong.</p><a href="/shop" class="inline-block border border-black px-5 py-2 text-[10px] uppercase tracking-widest font-bold">Belanja Sekarang</a></div>`;
                    $('items-actions').classList.add('hidden');
                    return;
                }
                $('items-actions').classList.remove('hidden');
                $('checkout-items').innerHTML = items.map((item, i) => `
                    <div class="flex gap-3 py-3">
                        <a href="/product/${item.id}" class="w-12 h-14 rounded product-stage flex items-center justify-center shrink-0">
                            <span class="w-4 h-8 rounded-sm shadow-inner" style="background:${THEME_COLORS[item.theme] || THEME_COLORS.sage}"></span>
                        </a>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between gap-2">
                                <a href="/product/${item.id}" class="font-bold text-sm text-black truncate hover:underline">${escapeHtml(item.title)}</a>
                                <button type="button" onclick="removeCheckoutItem(${i})" aria-label="Hapus ${escapeHtml(item.title)}" class="text-gray-400 hover:text-red-600 shrink-0 w-6 h-6 -mr-1 -mt-0.5"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <p class="text-xs text-gray-500">${rupiah.format(item.price)} / pcs</p>
                            <div class="flex items-center justify-between gap-2 mt-2">
                                <div class="flex items-center border border-gray-300 rounded">
                                    <button type="button" onclick="setCheckoutQty(${i}, ${item.qty - 1})" aria-label="Kurangi" class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 ${item.qty <= 1 ? 'opacity-30 pointer-events-none' : ''}">-</button>
                                    <input type="number" min="1" max="${item.stock || ''}" value="${item.qty}" aria-label="Jumlah ${escapeHtml(item.title)}" onchange="setCheckoutQty(${i}, this.value)" class="w-10 h-8 text-center text-sm font-bold bg-transparent focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="button" onclick="setCheckoutQty(${i}, ${item.qty + 1})" aria-label="Tambah" class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 ${item.stock && item.qty >= item.stock ? 'opacity-30 pointer-events-none' : ''}">+</button>
                                </div>
                                <p class="font-bold text-sm text-black whitespace-nowrap">${rupiah.format(item.price * item.qty)}</p>
                            </div>
                            ${item.stock && item.stock <= 5 ? `<p class="text-[10px] text-red-600 mt-1">Sisa ${item.stock} stok</p>` : ''}
                        </div>
                    </div>`).join('');
            }

            function itemsMessage(text) {
                state.itemsError = text || null;
                $('items-msg').classList.toggle('hidden', !text);
                $('items-msg').innerHTML = text ? `<i class="fa-solid fa-circle-exclamation mr-1"></i>${escapeHtml(text)}` : '';
            }

            /** Hitung ulang di server: harga & stok terbaru, validasi voucher. */
            let quoteTimer = null, quoteSeq = 0;
            async function syncQuote() {
                if (!items.length) { state.discount = 0; itemsMessage(null); return renderShipping(); }
                const seq = ++quoteSeq;
                const code = state.voucher || '';
                try {
                    const res = await fetch(QUOTE_URL, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ items: items.map(i => ({ product_id: i.id, qty: i.qty })), voucher_code: code }),
                    });
                    const data = await res.json();
                    if (seq !== quoteSeq) return; // ada permintaan lebih baru
                    if (res.ok) {
                        itemsMessage(null);
                        data.items.forEach(fresh => {
                            const item = items.find(i => i.id === fresh.id);
                            if (item) Object.assign(item, { title: fresh.title, price: fresh.price, stock: fresh.stock, theme: fresh.theme });
                        });
                        persist();
                        renderItems();
                        state.subtotal = data.subtotal;
                        state.discount = data.discount;
                        if (code) voucherMessage(`<i class="fa-solid fa-circle-check mr-1"></i>Voucher ${escapeHtml(data.voucher.code)} (${escapeHtml(data.voucher.label)}) diterapkan.`, true);
                    } else if (data.errors?.voucher_code) {
                        // Voucher tidak berlaku (mis. minimal belanja tidak terpenuhi) → lepas & hitung ulang
                        state.voucher = null; state.discount = 0; $('voucher-code').value = '';
                        voucherMessage(`<i class="fa-solid fa-circle-xmark mr-1"></i>${escapeHtml(data.errors.voucher_code[0])}`, false);
                        return syncQuote();
                    } else {
                        itemsMessage(data.errors?.items?.[0] || data.message || 'Periksa kembali pesanan Anda.');
                    }
                } catch (e) {
                    if (seq === quoteSeq) itemsMessage('Gagal memperbarui ringkasan. Periksa koneksi Anda.');
                }
                renderShipping();
            }
            function queueQuote() { clearTimeout(quoteTimer); quoteTimer = setTimeout(syncQuote, 350); }

            window.setCheckoutQty = function (index, qty) {
                const item = items[index];
                if (!item) return;
                qty = Math.floor(Number(qty) || 1);
                if (qty < 1) qty = 1;
                if (item.stock && qty > item.stock) { qty = item.stock; window.showToast?.(`Stok ${item.title} tersisa ${item.stock}.`, 'error'); }
                item.qty = qty;
                persist(); renderItems(); renderShipping(); queueQuote();
            };

            window.removeCheckoutItem = function (index) {
                items.splice(index, 1);
                persist(); renderItems(); renderShipping(); queueQuote();
            };

            /** Masukkan item "Beli Sekarang" ke keranjang agar bisa digabung dengan produk lain. */
            async function moveDirectToCart() {
                const cart = readCart();
                items.forEach(item => {
                    const existing = cart.find(c => Number(c.id) === item.id);
                    if (existing) existing.qty = Math.min(item.stock || Infinity, Number(existing.qty) + item.qty);
                    else cart.push({ ...item });
                });
                if (window.bbCart) { window.bbCart.set(cart); await window.bbCart.flush(); }
            }
            window.addMoreProducts = async function () {
                if (DIRECT) await moveDirectToCart();
                else if (window.bbCart) await window.bbCart.flush();
                window.location.href = '/shop';
            };
            window.mergeWithCart = async function () {
                await moveDirectToCart();
                window.location.href = @js(route('checkout'));
            };

            function shippingCost(courierId) {
                const city = $('city').value.toLowerCase();
                let base = SHIPPING.defaultRate;
                for (const [keyword, rate] of Object.entries(SHIPPING.rates)) {
                    if (city.includes(keyword)) { base = rate; break; }
                }
                return base + SHIPPING.couriers[courierId].extra;
            }

            function isFree() { return state.subtotal - state.discount >= SHIPPING.freeThreshold; }

            function renderShipping() {
                const cityOk = $('city').value.trim().length >= 3;
                $('shipping-warning').classList.toggle('hidden', cityOk);
                $('shipping-options').classList.toggle('hidden', !cityOk);
                if (!cityOk) { state.courier = null; return renderTotals(); }

                if (!state.courier) state.courier = Object.keys(SHIPPING.couriers)[0];
                $('shipping-options').innerHTML = Object.entries(SHIPPING.couriers).map(([id, c]) => {
                    const checked = id === state.courier;
                    const cost = isFree() ? 0 : shippingCost(id);
                    return `
                        <label class="flex justify-between items-center gap-3 p-4 border ${checked ? 'border-black bg-gray-50' : 'border-gray-200'} rounded-lg cursor-pointer hover:bg-gray-50 transition">
                            <span class="flex items-center gap-3">
                                <input type="radio" name="courier" value="${id}" ${checked ? 'checked' : ''} class="accent-black w-4 h-4">
                                <span><span class="text-sm font-bold block text-black">${escapeHtml(c.name)}</span><span class="text-[10px] text-gray-500">${c.eta}</span></span>
                            </span>
                            <span class="text-sm font-bold text-black">${cost === 0 ? '<span class="text-green-700">GRATIS</span>' : rupiah.format(cost)}</span>
                        </label>`;
                }).join('');
                renderTotals();
            }

            function renderTotals() {
                const ship = state.courier ? (isFree() ? 0 : shippingCost(state.courier)) : null;
                $('subtotal-text').innerText = rupiah.format(state.subtotal);
                $('discount-row').classList.toggle('hidden', !state.discount);
                $('discount-text').innerText = '- ' + rupiah.format(state.discount);
                $('discount-code').innerText = state.voucher ? `(${state.voucher})` : '';
                $('shipping-text').innerHTML = ship === null ? '—' : (ship === 0 ? '<span class="text-green-700 font-semibold">GRATIS</span>' : rupiah.format(ship));
                $('total-text').innerText = rupiah.format(state.subtotal - state.discount + (ship || 0));

                const remaining = SHIPPING.freeThreshold - (state.subtotal - state.discount);
                $('free-shipping-hint').innerHTML = remaining > 0
                    ? `<i class="fa-solid fa-truck-fast mr-1"></i> Tambah ${rupiah.format(remaining)} lagi untuk gratis ongkir.`
                    : '<i class="fa-solid fa-truck-fast mr-1 text-green-700"></i> Pesanan Anda mendapat gratis ongkir.';
                $('submit-btn').disabled = !items.length || !state.courier || !!state.itemsError;
            }

            function voucherMessage(text, ok) {
                const el = $('voucher-msg');
                el.classList.remove('hidden', 'text-green-700', 'text-red-600');
                el.classList.add(ok ? 'text-green-700' : 'text-red-600');
                el.innerHTML = text;
            }

            window.applyVoucher = async function () {
                const code = $('voucher-input').value.trim().toUpperCase();
                state.voucher = code || null;
                $('voucher-code').value = code;
                if (!code) { state.discount = 0; $('voucher-msg').classList.add('hidden'); }
                $('voucher-btn').disabled = true;
                await syncQuote();
                $('voucher-btn').disabled = false;
            };

            $('voucher-input').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); applyVoucher(); } });
            $('city').addEventListener('input', renderShipping);
            $('shipping-options').addEventListener('change', e => {
                if (e.target.name === 'courier') { state.courier = e.target.value; renderShipping(); }
            });
            $('checkout-form').addEventListener('submit', function () {
                $('submit-btn').disabled = true;
                $('submit-btn').innerText = 'Memproses...';
            });

            renderItems();
            renderShipping();
            if ($('voucher-input').value) applyVoucher(); else syncQuote();
        });
    </script>
@endpush
