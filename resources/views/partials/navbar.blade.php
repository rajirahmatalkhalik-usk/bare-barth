@php
    $navLinks = [
        ['route' => 'home',     'label' => __('Home')],
        ['route' => 'essences', 'label' => __('Essences')],
        ['route' => 'ritual',   'label' => __('Ritual')],
        ['route' => 'origin',   'label' => __('Origin')],
        ['route' => 'journal',  'label' => __('Journal')],
        ['route' => 'shop',     'label' => __('Shop')],
    ];
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
@endphp

<header id="site-header" class="sticky top-0 z-40 bg-[#DDE0D8]/95 backdrop-blur border-b border-black/10">
    <div class="max-w-[1800px] mx-auto h-16 lg:h-[72px] px-4 md:px-8 flex items-center justify-between gap-4">

        {{-- KIRI: HAMBURGER (MOBILE) + LOGO --}}
        <div class="flex items-center gap-3 lg:flex-1 lg:basis-0">
            <button type="button" onclick="toggleMobileNav()" aria-label="{{ __('Open menu') }}" aria-controls="mobile-nav" aria-expanded="false"
                    id="mobile-nav-button" class="lg:hidden -ml-2 w-10 h-10 flex items-center justify-center text-black hover:opacity-60 transition">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
            <a href="{{ route('home') }}" class="font-display font-bold text-xl md:text-2xl tracking-[0.15em] text-black hover:opacity-70 transition">BARE</a>
        </div>

        {{-- TENGAH: NAVIGASI (DESKTOP) --}}
        <nav class="hidden lg:flex shrink-0 justify-center items-center gap-1 xl:gap-2 text-[10px] tracking-[0.2em] font-medium uppercase font-display">
            @foreach($navLinks as $link)
                @if(!$loop->first)<span class="text-black/20">|</span>@endif
                <a href="{{ route($link['route']) }}"
                   class="px-2 py-1 transition {{ request()->routeIs($link['route']) ? 'text-black font-bold' : 'text-black/60 hover:text-black' }}">{{ $link['label'] }}</a>
            @endforeach
        </nav>

        {{-- KANAN: AKUN, KERANJANG, LOGO --}}
        <div class="flex items-center justify-end gap-2 lg:gap-3 lg:flex-1 lg:basis-0">
            <div class="hidden lg:flex items-center gap-3">
                @include('partials.lang-switch', ['class' => 'text-black mr-1'])
                @auth
                    @if($isAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="text-[10px] uppercase font-bold tracking-widest border border-black px-3 py-1.5 text-black hover:bg-black hover:text-white transition whitespace-nowrap">{{ __('Admin') }}</a>
                        <button type="button" onclick="openLogoutModal()" class="text-[10px] uppercase font-bold tracking-widest text-red-600 hover:opacity-50 transition whitespace-nowrap">{{ __('Logout') }}</button>
                    @else
                        <a href="{{ route('favorites.index') }}" aria-label="{{ __('Favorites') }}" title="{{ __('Favorites') }}" class="w-10 h-10 flex items-center justify-center hover:opacity-60 transition {{ request()->routeIs('favorites.*') ? 'text-black' : 'text-black/80' }}">
                            <i class="{{ request()->routeIs('favorites.*') ? 'fa-solid' : 'fa-regular' }} fa-heart text-lg"></i>
                        </a>
                        {{-- MENU AKUN (DROPDOWN) --}}
                        <div class="relative" id="account-menu">
                            <button type="button" onclick="toggleAccountMenu()" aria-haspopup="true" aria-expanded="false" id="account-menu-button" aria-label="{{ __('Account menu') }}"
                                    class="w-10 h-10 flex items-center justify-center hover:opacity-60 transition">
                                <i class="fa-regular fa-user text-lg text-black"></i>
                            </button>
                            <div id="account-menu-panel" class="hidden absolute right-0 top-full mt-2 w-56 bg-[#DDE0D8] border border-black/10 rounded-xl shadow-xl py-2 z-50">
                                <p class="px-4 pt-1 pb-3 mb-1 border-b border-black/10 text-xs text-black/60">{{ __('Hello,') }} <span class="font-bold text-black">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 20) }}</span></p>
                                <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-[11px] uppercase font-bold tracking-widest text-black hover:bg-black/5"><i class="fa-regular fa-user w-4"></i> {{ __('Profile') }}</a>
                                <a href="{{ route('user.orders') }}" class="flex items-center gap-3 px-4 py-2.5 text-[11px] uppercase font-bold tracking-widest text-black hover:bg-black/5"><i class="fa-solid fa-receipt w-4"></i> {{ __('Orders') }}</a>
                                <a href="{{ route('favorites.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[11px] uppercase font-bold tracking-widest text-black hover:bg-black/5"><i class="fa-regular fa-heart w-4"></i> {{ __('Favorites') }}</a>
                                <button type="button" onclick="toggleAccountMenu(false); openLogoutModal()" class="w-full mt-1 pt-3 border-t border-black/10 flex items-center gap-3 px-4 py-2.5 text-[11px] uppercase font-bold tracking-widest text-red-600 hover:bg-red-50"><i class="fa-solid fa-right-from-bracket w-4"></i> {{ __('Logout') }}</button>
                            </div>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-[10px] uppercase font-bold tracking-widest border border-black px-3 py-1.5 text-black hover:bg-black hover:text-white transition whitespace-nowrap">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="text-[10px] uppercase font-bold tracking-widest bg-black text-white border border-black px-3 py-1.5 hover:bg-gray-800 transition whitespace-nowrap">{{ __('Register') }}</a>
                @endauth
            </div>

            @unless($isAdmin)
                <button type="button" onclick="toggleCart()" aria-label="{{ __('Open bag') }}" class="relative w-10 h-10 flex items-center justify-center hover:opacity-70 transition">
                    <i class="fa-solid fa-bag-shopping text-lg text-black"></i>
                    <span id="cart-count" class="hidden absolute top-1 right-0.5 bg-black text-white text-[9px] min-w-4 h-4 px-1 rounded-full flex items-center justify-center font-bold">0</span>
                </button>
            @endunless

            <a href="{{ route('home') }}" class="hidden sm:inline lg:hidden xl:inline font-display font-bold text-xl lg:text-2xl tracking-[0.15em] text-black whitespace-nowrap">BARTH©</a>
        </div>
    </div>
</header>

{{-- MENU MOBILE (SLIDE DARI KIRI) --}}
<div id="mobile-nav" class="fixed inset-0 z-[60] lg:hidden pointer-events-none" aria-hidden="true">
    <div id="mobile-nav-backdrop" onclick="toggleMobileNav(false)" class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300"></div>
    <aside id="mobile-nav-panel" class="absolute top-0 left-0 h-full w-[85%] max-w-sm bg-[#DDE0D8] shadow-2xl flex flex-col -translate-x-full transition-transform duration-300">
        <div class="h-16 px-5 flex items-center justify-between border-b border-black/10">
            <span class="font-display font-bold text-xl tracking-[0.15em]">BARE BARTH©</span>
            <button type="button" onclick="toggleMobileNav(false)" aria-label="{{ __('Close menu') }}" class="w-10 h-10 -mr-2 flex items-center justify-center text-lg hover:opacity-60"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <nav class="flex-1 overflow-y-auto px-5 py-6">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-black/40 mb-3">{{ __('Menu') }}</p>
            <ul class="font-display uppercase">
                @foreach($navLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" class="flex items-center justify-between py-3 border-b border-black/10 text-lg tracking-widest {{ request()->routeIs($link['route']) ? 'font-bold text-black' : 'text-black/70' }}">
                            {{ $link['label'] }} <i class="fa-solid fa-arrow-right text-xs text-black/30"></i>
                        </a>
                    </li>
                @endforeach
            </ul>

            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-black/40 mt-8 mb-3">{{ __('Language') }}</p>
            @include('partials.lang-switch', ['class' => 'text-black text-xs'])

            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-black/40 mt-8 mb-3">{{ __('Account') }}</p>
            @auth
                <p class="text-sm mb-4">{{ __('Hello,') }} <span class="font-bold">{{ auth()->user()->name }}</span></p>
                <div class="grid gap-2">
                    @if($isAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 border border-black text-xs font-bold uppercase tracking-widest"><i class="fa-solid fa-gauge w-4"></i> {{ __('Admin Dashboard') }}</a>
                    @else
                        <a href="{{ route('favorites.index') }}" class="flex items-center gap-3 px-4 py-3 bg-white/60 text-xs font-bold uppercase tracking-widest"><i class="fa-regular fa-heart w-4"></i> {{ __('Favorites') }}</a>
                        <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 bg-white/60 text-xs font-bold uppercase tracking-widest"><i class="fa-regular fa-user w-4"></i> {{ __('Profile') }}</a>
                        <a href="{{ route('user.orders') }}" class="flex items-center gap-3 px-4 py-3 bg-white/60 text-xs font-bold uppercase tracking-widest"><i class="fa-solid fa-receipt w-4"></i> {{ __('Orders') }}</a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="text-center text-xs uppercase font-bold tracking-widest border border-black py-3">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="text-center text-xs uppercase font-bold tracking-widest bg-black text-white py-3">{{ __('Register') }}</a>
                </div>
            @endauth
        </nav>

        @auth
            <div class="p-5 border-t border-black/10">
                <button type="button" onclick="toggleMobileNav(false); openLogoutModal()" class="w-full py-3 text-xs uppercase font-bold tracking-widest text-red-600 border border-red-600/40 hover:bg-red-600 hover:text-white transition">{{ __('Logout') }}</button>
            </div>
        @endauth
    </aside>
</div>

{{-- MODAL KONFIRMASI LOGOUT --}}
<div id="logout-modal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
    <div id="logout-backdrop" class="absolute inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>
    <div id="logout-box" class="relative bg-[#DDE0D8] max-w-sm w-full rounded-2xl shadow-2xl border border-black/10 p-6 sm:p-8 text-center transform scale-90 opacity-0 transition-all duration-300 ease-out">
        <div class="mx-auto w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-6">
            <i class="fa-solid fa-right-from-bracket text-2xl text-red-600"></i>
        </div>
        <h3 class="font-display text-2xl font-bold mb-2 text-[#1A1A1A]">{{ __('Confirm Logout') }}</h3>
        <p class="text-sm text-gray-600 mb-8 leading-relaxed">{!! __('Are you sure you want to log out of your :brand account?', ['brand' => '<span class="font-bold">BARE BARTH</span>']) !!}</p>
        <div class="flex gap-3">
            <button type="button" onclick="closeLogoutModal()" class="flex-1 border border-black text-black py-3 text-[10px] uppercase tracking-widest font-bold rounded-lg hover:bg-gray-200 transition">{{ __('Cancel') }}</button>
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full bg-black text-white py-3 text-[10px] uppercase tracking-widest font-bold rounded-lg hover:bg-red-700 transition">{{ __('Yes, log out') }}</button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleMobileNav(force) {
        const wrap = document.getElementById('mobile-nav');
        const panel = document.getElementById('mobile-nav-panel');
        const backdrop = document.getElementById('mobile-nav-backdrop');
        const button = document.getElementById('mobile-nav-button');
        if (!wrap) return;
        const open = typeof force === 'boolean' ? force : panel.classList.contains('-translate-x-full');
        wrap.classList.toggle('pointer-events-none', !open);
        panel.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('opacity-0', !open);
        document.body.classList.toggle('overflow-hidden', open);
        wrap.setAttribute('aria-hidden', String(!open));
        if (button) button.setAttribute('aria-expanded', String(open));
    }

    function toggleAccountMenu(force) {
        const panel = document.getElementById('account-menu-panel');
        if (!panel) return;
        const open = typeof force === 'boolean' ? force : panel.classList.contains('hidden');
        panel.classList.toggle('hidden', !open);
        document.getElementById('account-menu-button').setAttribute('aria-expanded', String(open));
    }
    document.addEventListener('click', (e) => {
        const menu = document.getElementById('account-menu');
        if (menu && !menu.contains(e.target)) toggleAccountMenu(false);
    });

    function openLogoutModal() {
        const modal = document.getElementById('logout-modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            document.getElementById('logout-backdrop').classList.replace('opacity-0', 'opacity-100');
            const box = document.getElementById('logout-box');
            box.classList.remove('scale-90', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeLogoutModal() {
        const modal = document.getElementById('logout-modal');
        if (!modal) return;
        document.getElementById('logout-backdrop').classList.replace('opacity-100', 'opacity-0');
        const box = document.getElementById('logout-box');
        box.classList.remove('scale-100', 'opacity-100');
        box.classList.add('scale-90', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300);
    }

    document.addEventListener('click', (e) => {
        if (e.target === document.getElementById('logout-backdrop')) closeLogoutModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const modal = document.getElementById('logout-modal');
        if (modal && !modal.classList.contains('hidden')) closeLogoutModal();
        toggleMobileNav(false);
        toggleAccountMenu(false);
    });
</script>
