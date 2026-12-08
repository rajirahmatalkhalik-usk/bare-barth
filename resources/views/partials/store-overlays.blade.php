{{-- MODAL QUICK VIEW --}}
<div id="product-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-end sm:items-center justify-center sm:p-4 modal-hidden" onclick="if (event.target === this) closeModal()">
    <div class="bg-[#DDE0D8] max-w-2xl w-full max-h-[92vh] overflow-y-auto rounded-t-2xl sm:rounded-xl shadow-2xl relative border border-black/20 modal-content">
        <button type="button" onclick="closeModal()" aria-label="{{ __('Close') }}" class="absolute top-3 right-3 sm:top-4 sm:right-4 text-black text-xl hover:opacity-50 z-10 bg-white/60 w-9 h-9 rounded-full flex items-center justify-center transition-transform hover:rotate-90"><i class="fa-solid fa-xmark"></i></button>
        <div class="p-5 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 items-center">
            <div id="modal-bottle-container" class="product-stage p-6 rounded-lg flex items-center justify-center h-56 sm:h-80"></div>
            <div class="modal-text">
                <span id="modal-num" class="text-xs font-display text-black/50 tracking-widest">001</span>
                <h3 id="modal-title" class="font-display text-2xl sm:text-3xl font-bold tracking-wider mt-1 mb-2">TITLE</h3>
                <p id="modal-price" class="font-display text-xl font-bold mb-2 text-black">Rp 0</p>
                <p id="modal-stock" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-4 sm:mb-6">{{ __('In stock: :count', ['count' => 0]) }}</p>
                <p id="modal-desc" class="text-sm text-black/70 leading-relaxed mb-5">{{ __('Description') }}</p>
                <div id="modal-notes" class="space-y-1.5 border-t border-black/10 pt-4 mb-6 hidden"></div>
                <button type="button" id="modal-add-btn" class="w-full bg-black text-white py-4 text-xs tracking-widest uppercase font-display hover:bg-stone-800 transition">{{ __('Add to Shopping Bag') }}</button>
                <a id="modal-detail-link" href="#" class="block text-center mt-3 text-[10px] uppercase tracking-widest font-bold text-black/60 hover:text-black underline underline-offset-4">{{ __('View Full Details') }}</a>
            </div>
        </div>
    </div>
</div>

{{-- CART DRAWER --}}
<div id="cart-drawer" class="fixed inset-0 z-50 pointer-events-none">
    <div id="cart-backdrop" onclick="toggleCart()" class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300 pointer-events-none"></div>
    <div id="cart-panel" class="absolute top-0 right-0 w-full sm:max-w-md h-full bg-[#DDE0D8] shadow-2xl transform translate-x-full transition-transform duration-300 pointer-events-auto flex flex-col">
        <div class="flex items-center justify-between border-b border-black/10 px-5 sm:px-6 h-16 shrink-0">
            <h3 class="font-bold text-lg tracking-widest font-display">{{ __('YOUR BAG') }}</h3>
            <button type="button" onclick="toggleCart()" aria-label="{{ __('Close bag') }}" class="w-10 h-10 -mr-2 flex items-center justify-center text-lg hover:opacity-50"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div id="cart-free-shipping" class="hidden px-5 sm:px-6 py-3 border-b border-black/10 bg-white/40">
            <p data-text class="text-[11px] text-black/70 mb-2"></p>
            <div class="h-1 bg-black/10 rounded-full overflow-hidden"><div data-bar class="h-full bg-black transition-all duration-500" style="width:0%"></div></div>
        </div>
        <div id="cart-items" class="flex-1 overflow-y-auto px-5 sm:px-6 py-4 space-y-2">
            <p class="text-xs text-black/50 tracking-wider uppercase text-center py-8">{{ __('Your shopping bag is empty.') }}</p>
        </div>
        <div class="border-t border-black/10 px-5 sm:px-6 py-5 shrink-0">
            <div class="flex justify-between font-bold text-sm mb-4 font-display"><span>{{ __('TOTAL') }}</span><span id="cart-total">Rp 0</span></div>
            <p class="text-[10px] text-black/50 mb-3">{{ __('Shipping & vouchers are calculated at checkout.') }}</p>
            <button type="button" onclick="checkout()" class="w-full bg-black text-white py-4 text-xs tracking-[0.2em] uppercase font-bold hover:bg-stone-800 transition font-display">{{ __('Proceed to Checkout') }}</button>
        </div>
    </div>
</div>
