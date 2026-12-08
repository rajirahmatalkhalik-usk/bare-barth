@extends('layouts.store')

@section('title', __('Order #:id', ['id' => $order->id]))

@section('content')
    <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 md:px-12 py-10 md:py-16">

        <!-- Header Pesanan -->
        <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-black/10 pb-6 mb-8 gap-4" data-aos="fade-up">
            <div>
                <a href="{{ route('user.orders') }}" class="text-[10px] uppercase tracking-widest font-bold text-gray-500 hover:text-black mb-3 inline-block transition">
                    <i class="fa-solid fa-arrow-left mr-2"></i> {{ __('Back to Orders') }}
                </a>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold uppercase tracking-tight font-display">{{ __('Order #:id', ['id' => $order->id]) }}</h1>
            </div>

            <!-- Status Badge Global -->
            <div>
                @if($order->status == 'pending')
                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest border border-yellow-200 inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> {{ __('Awaiting Payment') }}
                    </span>
                @elseif($order->status == 'success')
                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest border border-green-200 inline-flex items-center gap-2">
                        <i class="fa-solid fa-check-circle"></i> {{ __('Paid / Processing') }}
                    </span>
                @elseif($order->status == 'shipped')
                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest border border-blue-200 inline-flex items-center gap-2">
                        <i class="fa-solid fa-truck"></i> {{ __('In Transit') }}
                    </span>
                @elseif($order->status == 'failed')
                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest border border-red-200 inline-flex items-center gap-2">
                        <i class="fa-solid fa-ban"></i> {{ __('Cancelled') }}
                    </span>
                @elseif($order->status == 'completed')
                    <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest border border-gray-200 inline-flex items-center gap-2">
                        <i class="fa-solid fa-box-open"></i> {{ __('Completed') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-start">

            <!-- KOLOM KIRI: TIMELINE PROGRES & ALAMAT -->
            <div class="lg:col-span-2 space-y-6">

                <!-- CARD: PRODUK -->
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5" data-aos="fade-up">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-4 border-b pb-3">{{ __('Products (:count)', ['count' => $order->items->sum('qty')]) }}</h2>
                    <div class="divide-y divide-gray-100">
                        @forelse($order->items as $item)
                            <div class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                                <div class="w-14 h-16 product-stage rounded-lg flex items-center justify-center shrink-0 overflow-hidden [&_svg]:w-12 [&_svg]:h-14">
                                    @include('partials.bottle', ['theme' => $item->product_theme ?? 'sage'])
                                </div>
                                <div class="flex-1 min-w-0">
                                    @if($item->product_id)
                                        <a href="{{ route('product.detail', $item->product_id) }}" class="font-bold text-sm hover:underline">{{ $item->product_name }}</a>
                                    @else
                                        <p class="font-bold text-sm">{{ $item->product_name }}</p>
                                    @endif
                                    <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    @if($order->status === 'completed' && $item->product_id)
                                        <a href="{{ route('product.detail', $item->product_id) }}#reviews" class="text-[10px] uppercase tracking-widest font-bold underline mt-1 inline-block">{{ __('Write a Review') }}</a>
                                    @endif
                                </div>
                                <p class="font-bold text-sm whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">{{ __('Product details are not available for older orders.') }}</p>
                        @endforelse
                    </div>
                </div>

                <!-- CARD: PROGRES PESANAN -->
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-6 border-b pb-3">{{ __('Order Status') }}</h2>

                    <!-- TIMELINE CONTAINER -->
                    <div class="relative pl-6 space-y-8 before:absolute before:inset-0 before:ml-[11px] before:-translate-x-px before:h-full before:w-0.5 before:bg-gray-200">

                        <!-- Step 1: Pesanan Dibuat (Selalu Nyala) -->
                        <div class="relative flex items-center justify-between group">
                            <div class="flex items-center justify-center w-6 h-6 rounded-full border-2 border-black bg-black text-white shrink-0 shadow z-10">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </div>
                            <div class="w-[calc(100%-2.5rem)] pl-4">
                                <div class="font-bold text-sm text-black">{{ __('Order Placed') }}</div>
                                <!-- Tanggal asli pembuatan pesanan -->
                                <div class="text-[10px] text-gray-500">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</div>
                            </div>
                        </div>

                        <!-- Step 2: Pembayaran Diterima -->
                        <div class="relative flex items-center justify-between group">
                            <div class="flex items-center justify-center w-6 h-6 rounded-full border-2 {{ in_array($order->status, ['success', 'shipped', 'completed']) ? 'border-black bg-black text-white' : 'border-gray-300 bg-white text-gray-300' }} shrink-0 shadow z-10">
                                <i class="fa-solid fa-wallet text-[10px]"></i>
                            </div>
                            <div class="w-[calc(100%-2.5rem)] pl-4">
                                <div class="font-bold text-sm {{ in_array($order->status, ['success', 'shipped', 'completed']) ? 'text-black' : 'text-gray-400' }}">{{ __('Payment Received') }}</div>
                                <!-- Tanggal update (jika sudah lunas) -->
                                <div class="text-[10px] text-gray-500">
                                    @if(in_array($order->status, ['success', 'shipped', 'completed']))
                                        {{ $order->updated_at->translatedFormat('d M Y, H:i') }}
                                    @else
                                        {{ __('Awaiting verification') }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Dikirim -->
                        <div class="relative flex items-center justify-between group">
                            <div class="flex items-center justify-center w-6 h-6 rounded-full border-2 {{ in_array($order->status, ['shipped', 'completed']) ? 'border-black bg-black text-white' : 'border-gray-300 bg-white text-gray-300' }} shrink-0 shadow z-10">
                                <i class="fa-solid fa-truck text-[10px]"></i>
                            </div>
                            <div class="w-[calc(100%-2.5rem)] pl-4">
                                <div class="font-bold text-sm {{ in_array($order->status, ['shipped', 'completed']) ? 'text-black' : 'text-gray-400' }}">{{ __('In Transit') }}</div>
                                <!-- Tanggal update (jika sudah dikirim) -->
                                <div class="text-[10px] text-gray-500">
                                    @if(in_array($order->status, ['shipped', 'completed']))
                                        {{ $order->updated_at->translatedFormat('d M Y, H:i') }}
                                    @else
                                        {{ __('Awaiting processing') }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Selesai -->
                        <div class="relative flex items-center justify-between group">
                            <div class="flex items-center justify-center w-6 h-6 rounded-full border-2 {{ $order->status == 'completed' ? 'border-black bg-black text-white' : 'border-gray-300 bg-white text-gray-300' }} shrink-0 shadow z-10">
                                <i class="fa-solid fa-box-open text-[10px]"></i>
                            </div>
                            <div class="w-[calc(100%-2.5rem)] pl-4">
                                <div class="font-bold text-sm {{ $order->status == 'completed' ? 'text-black' : 'text-gray-400' }}">{{ __('Order Completed') }}</div>
                                <!-- Tanggal update (jika sudah selesai) -->
                                <div class="text-[10px] text-gray-500">
                                    @if($order->status == 'completed')
                                        {{ $order->updated_at->translatedFormat('d M Y, H:i') }}
                                    @else
                                        {{ __('Awaiting delivery confirmation') }}
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- CARD: ALAMAT PENGIRIMAN -->
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5" data-aos="fade-up" data-aos-delay="200">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-4 border-b pb-2">{{ __('Shipping Details') }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">{{ __('Recipient') }}</p>
                            <p class="font-bold text-sm">{{ $order->recipient_name ?? $order->user->name ?? Auth::user()->name }}</p>
                            @if($order->phone)<p class="text-xs text-gray-600">{{ $order->phone }}</p>@endif
                            <p class="text-xs text-gray-600 mt-2 leading-relaxed">{{ $order->shipping_address }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">{{ __('Shipping Method') }}</p>
                            <p class="font-bold text-sm">{{ $order->shipping }}</p>
                            <p class="text-xs text-gray-600 mt-2">{{ __('Delivery estimate depends on the courier.') }}</p>
                            @if($order->notes)
                                <p class="text-xs text-gray-500 mt-3"><span class="font-bold">{{ __('Notes:') }}</span> {{ $order->notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: RINCIAN BIAYA & AKSI -->
            <div class="lg:col-span-1 space-y-6">

                <!-- RINCIAN BIAYA -->
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5" data-aos="fade-up" data-aos-delay="300">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-4 border-b pb-2">{{ __('Summary') }}</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('Products Subtotal') }}</span>
                            <span>Rp {{ number_format($order->subtotal ?: $order->items->sum('subtotal'), 0, ',', '.') }}</span>
                        </div>
                        @if($order->discount)
                            <div class="flex justify-between text-green-700">
                                <span>{{ __('Voucher') }} {{ $order->voucher_code }}</span>
                                <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-gray-600">
                            <span>{{ __('Shipping Cost') }}</span>
                            <span>{{ $order->shipping_cost ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : __('FREE') }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg pt-3 border-t border-black/10 mt-2 text-black">
                            <span>{{ __('Total') }}</span>
                            <span>Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- AKSI & BUKTI -->
                @if($order->status == 'pending')
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5" data-aos="fade-up" data-aos-delay="400">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-4 border-b pb-2">{{ __('Payment') }}</h2>

                    @if($order->snap_token)
                    <a href="{{ route('checkout.payment', $order->id) }}" class="block w-full text-center bg-black text-white px-4 py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-gray-800 transition rounded-lg mb-4">
                        {{ __('Pay via Midtrans') }}
                    </a>
                    @endif

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-[10px] text-gray-500 mb-2 leading-relaxed">{{ __('Paid manually? Upload your proof of transfer here.') }}</p>
                        <form action="{{ route('user.order.upload-proof', $order->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-2">
                            @csrf
                            <input type="file" name="payment_proof" required accept="image/*" class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-bold file:bg-black file:text-white hover:file:bg-gray-800 cursor-pointer bg-white border border-gray-300 rounded p-1">
                            <button type="submit" class="bg-gray-200 text-black px-3 py-2.5 rounded text-[10px] font-bold uppercase tracking-widest hover:bg-gray-300 transition">{{ __('Upload') }}</button>
                        </form>
                    </div>
                </div>
                @endif

                @if($order->status == 'pending')
                    <form action="{{ route('user.order.cancel', $order->id) }}" method="POST" onsubmit="return confirm(@js(__('Cancel this order? The stock will be returned.')));">
                        @csrf
                        <button type="submit" class="w-full border border-red-300 text-red-600 py-3 rounded-lg text-[10px] uppercase tracking-widest font-bold hover:bg-red-50 transition">{{ __('Cancel Order') }}</button>
                    </form>
                @endif

                @if($order->status == 'shipped')
                    <form action="{{ route('user.order.complete', $order->id) }}" method="POST" onsubmit="return confirm(@js(__('Confirm that you have received this order?')));">
                        @csrf
                        <button type="submit" class="w-full bg-black text-white py-4 rounded-lg text-[10px] uppercase tracking-widest font-bold hover:bg-gray-800 transition"><i class="fa-solid fa-box-open mr-1"></i> {{ __('Order Received') }}</button>
                    </form>
                @endif

                @if($order->payment_proof)
                <div class="bg-white p-5 md:p-8 rounded-xl shadow-sm border border-black/5" data-aos="fade-up" data-aos-delay="400">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-4 border-b pb-2">{{ __('Proof of Transfer') }}</h2>
                    <img src="{{ asset('storage/'.$order->payment_proof) }}" alt="{{ __('Proof of Transfer') }}" class="w-full rounded-lg border border-gray-200 shadow-sm">
                </div>
                @endif

            </div>
        </div>
    </div>
@endsection
