<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <title>{{ __('Payment Successful') }} | BARE BARTH</title>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen flex items-center justify-center px-4 py-8 sm:p-6">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-md w-full border border-black/5 p-6 sm:p-10 text-center relative">

        <!-- Ikon Sukses (Animasi) -->
        <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
            <i class="fa-solid fa-check-circle text-5xl text-green-500"></i>
        </div>

        <h1 class="text-2xl sm:text-3xl font-extrabold uppercase tracking-tight mb-3 font-display">{!! __('Payment<br>Successful') !!}</h1>
        <p class="text-sm text-gray-500 leading-relaxed mb-8">
            {{ __('Thank you! We have received the payment for your order. Please wait for the Admin to confirm and ship it.') }}
        </p>

        <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 mb-8">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">{{ __('Order Number') }}</p>
            <p class="text-lg font-bold text-black">#{{ $order_id }}</p>
        </div>

        <!-- Tombol Aksi -->
        <a href="{{ route('home') }}" class="block w-full bg-[#1A1A1A] text-white py-4 text-xs uppercase tracking-[0.2em] font-bold rounded-xl hover:bg-gray-800 transition shadow-lg mb-3">
            {{ __('Back to Home') }}
        </a>

        <a href="{{ route('user.orders') }}" class="block w-full bg-transparent border border-gray-300 text-gray-600 py-4 text-xs uppercase tracking-[0.2em] font-bold rounded-xl hover:bg-gray-50 transition">
            {{ __('View My Orders') }}
        </a>

    </div>

</body>
</html>
