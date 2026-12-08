<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <title>@yield('title', __('Luxury Perfumes')) | BARE BARTH</title>
    @stack('head')
</head>
<body data-auth="{{ auth()->check() ? 1 : 0 }}" data-free-shipping="{{ \App\Support\Shipping::FREE_THRESHOLD }}" class="font-sans antialiased overflow-x-hidden min-h-screen flex flex-col @yield('body-class', 'bg-[#DDE0D8] text-[#1A1A1A]')">

    {{-- ANNOUNCEMENT BAR --}}
    <div class="bg-[#1A1A1A] text-[#DDE0D8] text-[10px] uppercase tracking-[0.2em] text-center px-4 py-2">
        {{ __('Free shipping on orders over Rp :amount', ['amount' => number_format(\App\Support\Shipping::FREE_THRESHOLD, 0, ',', '.')]) }}
        <span class="hidden sm:inline">&nbsp;·&nbsp; {{ __('100% Authentic') }} &nbsp;·&nbsp; {{ __('Secure Payment') }}</span>
    </div>

    @include('partials.navbar')

    <main class="flex-1 w-full">
        @if(session('success') || session('error') || $errors->any())
            <div class="max-w-[1800px] mx-auto px-4 sm:px-6 md:px-12 pt-6">
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-lg px-4 py-3 flex items-start gap-2"><i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span></div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3 flex items-start gap-2"><i class="fa-solid fa-circle-exclamation mt-0.5"></i><span>{{ session('error') }}</span></div>
                @endif
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
                        <ul class="list-disc pl-5 space-y-0.5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
            </div>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.store-overlays')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 50 });</script>
    @auth
        {{-- Keranjang milik akun ini (dari database). Keranjang tamu di browser tidak dipakai saat login. --}}
        <script>window.BB_CART = @js(\App\Support\UserCart::items(auth()->user()));</script>
    @endauth
    @include('partials.js-i18n')
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
