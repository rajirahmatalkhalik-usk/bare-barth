<footer class="bg-stone-900 text-white border-t border-white/10 pt-12 pb-8 md:pt-16 px-6 lg:px-12">
    <div class="max-w-[1800px] mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        <div>
            <h4 class="font-display font-bold text-xl tracking-widest mb-4">BARE BARTH©</h4>
            <p class="text-xs text-stone-400 leading-relaxed font-light">
                {{ __('High-end botanical fragrance house crafting slow-distilled mineral scents for contemporary living.') }}
            </p>
        </div>
        <div>
            <h5 class="font-display text-xs tracking-widest uppercase text-stone-400 mb-4 font-bold">{{ __('Navigation') }}</h5>
            <ul class="space-y-3 text-xs font-light text-stone-300 tracking-wider">
                <li><a href="{{ route('essences') }}" class="hover:text-white transition">{{ __('Essences Collection') }}</a></li>
                <li><a href="{{ route('ritual') }}" class="hover:text-white transition">{{ __('The Daily Ritual') }}</a></li>
                <li><a href="{{ route('origin') }}" class="hover:text-white transition">{{ __('Botanical Origins') }}</a></li>
                <li><a href="{{ route('journal') }}" class="hover:text-white transition">{{ __('Journal & Press') }}</a></li>
            </ul>
        </div>
        <div>
            <h5 class="font-display text-xs tracking-widest uppercase text-stone-400 mb-4 font-bold">{{ __('Client Care') }}</h5>
            <ul class="space-y-3 text-xs font-light text-stone-300 tracking-wider">
                <li><a href="#" class="hover:text-white transition">{{ __('Shipping & Returns') }}</a></li>
                <li><a href="#" class="hover:text-white transition">{{ __('Sample Sets') }}</a></li>
                <li><a href="#" class="hover:text-white transition">{{ __('Contact Atelier') }}</a></li>
                <li><a href="#" class="hover:text-white transition">{{ __('Stockists') }}</a></li>
            </ul>
        </div>
        <div>
            <h5 class="font-display text-xs tracking-widest uppercase text-stone-400 mb-4 font-bold">{{ __('Newsletter') }}</h5>
            <p class="text-xs text-stone-400 mb-4">{{ __('Receive private invitations to limited batch releases.') }}</p>
            <form onsubmit="event.preventDefault(); alert(@js(__('Thank you for joining BARE BARTH.')));" class="flex gap-3 border-b border-white/40 pb-2">
                <input type="email" placeholder="{{ __('ENTER YOUR EMAIL') }}" class="bg-transparent text-xs text-white placeholder:text-stone-500 focus:outline-none w-full min-w-0 tracking-widest uppercase py-1">
                <button type="submit" class="text-xs uppercase font-bold tracking-widest hover:text-stone-400">{{ __('Join') }}</button>
            </form>
        </div>
    </div>
    <div class="max-w-[1800px] mx-auto border-t border-white/10 mt-10 md:mt-12 pt-8 flex flex-col sm:flex-row gap-2 justify-between text-[10px] text-stone-500 tracking-widest uppercase">
        <p>© 2026 BARE BARTH INC. {{ __('ALL RIGHTS RESERVED.') }}</p>
        <p>{{ __('DESIGNED FOR UAS E-COMMERCE LARAVEL PROJECT') }}</p>
    </div>
</footer>
