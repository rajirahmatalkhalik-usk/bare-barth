<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <title>{{ __('Payment') }} | BARE BARTH</title>
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen flex items-center justify-center px-4 py-8 sm:p-6">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-lg w-full border border-black/5 p-6 sm:p-8 md:p-10 relative">

        <a href="{{ route('user.orders') }}" class="absolute top-6 right-6 text-gray-400 hover:text-black transition text-xl">
            <i class="fa-solid fa-xmark"></i>
        </a>

        <div class="text-center mb-8 mt-2">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mb-2">{{ __('Complete Your Payment') }}</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold uppercase tracking-tight font-display">{{ __('Order #:id', ['id' => $order->id]) }}</h1>
        </div>

        <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 mb-6">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">{{ __('Items Purchased') }}</p>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex items-center gap-3 border-b border-gray-200 pb-3 last:border-0 last:pb-0">
                        <div class="w-12 h-16 product-stage rounded flex items-center justify-center p-1 shrink-0 overflow-hidden [&_svg]:w-10 [&_svg]:h-14">
                            @include('partials.bottle', ['theme' => $item->product_theme ?? 'sage'])
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-sm text-black truncate">{{ $item->product_name }}</h4>
                            <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="text-sm font-bold whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-gray-200 mt-3 pt-3 space-y-1 text-xs text-gray-600">
                <div class="flex justify-between"><span>{{ __('Subtotal') }}</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                @if($order->discount)
                    <div class="flex justify-between text-green-700"><span>{{ __('Voucher') }} {{ $order->voucher_code }}</span><span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
                @endif
                <div class="flex justify-between"><span>{{ __('Shipping') }} ({{ $order->shipping }})</span><span>{{ $order->shipping_cost ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : __('FREE') }}</span></div>
            </div>
        </div>

        <div class="text-center mb-8 bg-[#DDE0D8]/50 p-6 rounded-xl border border-black/10">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Amount Due') }}</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1A1A1A] break-words">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h2>
        </div>

        <button id="pay-button" class="w-full bg-[#1A1A1A] text-white py-4 text-xs uppercase tracking-[0.2em] font-bold rounded-xl hover:bg-gray-800 transition shadow-lg shadow-black/20 mb-4 flex items-center justify-center gap-2">
            <i class="fa-solid fa-shield-halved text-gray-400"></i> {{ __('Pay Now') }}
        </button>

        <a href="{{ route('user.order.detail', $order->id) }}" class="block text-center text-[10px] uppercase tracking-widest font-bold text-gray-500 hover:text-black mb-4">{{ __('Pay later / manual transfer') }}</a>

        <p class="text-center text-[10px] text-gray-400 leading-relaxed">
            {!! __('Payments are securely processed by :provider.', ['provider' => '<strong>Midtrans</strong>']) !!}
        </p>
    </div>

    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function(){
            snap.pay('{{ $order->snap_token }}', {
                onSuccess: function(result){
                    // ARAHKAN KE HALAMAN SUKSES (BUKAN KE DETAIL PESANAN)
                    window.location.href = "{{ route('checkout.success', $order->id) }}";
                },
                onPending: function(result){
                    // ARAHKAN KE HALAMAN SUKSES JUGA
                    window.location.href = "{{ route('checkout.success', $order->id) }}";
                },
                onError: function(result){
                    alert(@js(__('Payment failed!')));
                }
            });
        };
    </script>
</body>
</html>
