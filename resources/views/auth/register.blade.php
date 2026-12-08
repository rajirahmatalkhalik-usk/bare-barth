<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <title>{{ __('Register') }} | BARE BARTH</title>
</head>
<body class="min-h-screen md:h-screen flex font-sans antialiased md:overflow-hidden bg-[#DDE0D8] text-[#1A1A1A]">
    <div class="hidden md:block w-1/2 h-full relative bg-stone-900 overflow-hidden" data-aos="fade-right" data-aos-duration="1500">
        <img src="https://i.pinimg.com/736x/89/88/57/8988571b73b5d90a8f400921eb46675b.jpg" alt="{{ __('Perfume') }}" class="absolute inset-0 w-full h-full object-cover object-center cinematic-zoom">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="absolute bottom-12 left-10 text-white z-10">
            <h1 id="register-title" class="font-display text-5xl lg:text-6xl font-extrabold tracking-tighter uppercase leading-[0.9] flex flex-col"></h1>
        </div>
    </div>
    <div class="w-full md:w-1/2 min-h-screen md:min-h-0 md:h-full flex items-center justify-center px-6 py-12 sm:p-10 bg-[#DDE0D8] overflow-y-auto" data-aos="fade-left" data-aos-duration="1500">
        <div class="w-full max-w-md py-10">
            <a href="{{ route('home') }}" class="font-display font-bold text-2xl sm:text-3xl tracking-[0.15em] block text-center mb-8">BARE BARTH©</a>
            @include('partials.lang-switch', ['class' => 'justify-center -mt-4 mb-8 text-black'])
            <h2 class="font-display font-bold text-2xl text-center mb-8 uppercase tracking-widest">{{ __('CREATE ACCOUNT') }}</h2>
            <form action="{{ route('register.process') }}" method="POST">
                @csrf
                <input type="hidden" name="guest_cart" id="guest_cart">
                <script>
                    // Bawa isi keranjang tamu agar digabung ke keranjang akun setelah login
                    document.currentScript.closest('form').addEventListener('submit', function () {
                        document.getElementById('guest_cart').value = localStorage.getItem('bb_cart') || '';
                    });
                </script>
                <div class="mb-4">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2 font-bold font-display">{{ __('Full Name') }}</label>
                    <input type="text" name="name" required class="w-full border-b border-black/20 bg-transparent py-3 text-base focus:outline-none focus:border-black transition font-sans">
                </div>
                <div class="mb-4">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2 font-bold font-display">{{ __('Email') }}</label>
                    <input type="email" name="email" required class="w-full border-b border-black/20 bg-transparent py-3 text-base focus:outline-none focus:border-black transition font-sans">
                </div>
                <div class="mb-8">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2 font-bold font-display">{{ __('Password') }}</label>
                    <input type="password" name="password" required class="w-full border-b border-black/20 bg-transparent py-3 text-base focus:outline-none focus:border-black transition font-sans">
                </div>
                <button type="submit" class="w-full bg-black text-white py-4 text-[10px] uppercase tracking-widest font-bold font-display hover:bg-gray-800 transition">{{ __('Create Account') }}</button>
            </form>
            <p class="text-center text-xs mt-8 text-gray-500 font-sans">{{ __('Already have an account?') }} <a href="{{ route('login') }}" class="text-black font-bold hover:underline">{{ __('Log in here') }}</a></p>
            <p class="text-center mt-4"><a href="{{ route('home') }}" class="text-[10px] uppercase tracking-widest font-bold text-gray-500 hover:text-black transition"><i class="fa-solid fa-arrow-left mr-1"></i> {{ __('Back to Store') }}</a></p>
        </div>
    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
    @include('partials.js-i18n')
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
