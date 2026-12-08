@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . $order->id)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6 items-start">

        <!-- Kolom Kiri: Info Pembeli & Pesanan -->
        <div class="lg:col-span-2 space-y-4 lg:space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6 relative">
                <div class="flex flex-wrap justify-between items-start gap-2 mb-4 border-b pb-4">
                    <h2 class="font-bold text-lg text-black font-display">Informasi Pembeli</h2>
                    @if($order->status == 'success')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Lunas</span>
                    @elseif($order->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Menunggu Verifikasi</span>
                    @elseif($order->status == 'shipped')
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Dikirim</span>
                    @elseif($order->status == 'completed')
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Selesai</span>
                    @else
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Dibatalkan</span>
                    @endif
                </div>
                <p class="text-sm mb-2"><strong>Akun:</strong> {{ $order->user->name ?? 'User Dihapus' }}</p>
                @if($order->recipient_name)<p class="text-sm mb-2"><strong>Penerima:</strong> {{ $order->recipient_name }} @if($order->phone)· <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $order->phone)) }}" target="_blank" class="underline">{{ $order->phone }}</a>@endif</p>@endif
                <p class="text-sm mb-2 break-words"><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
                <p class="text-sm mb-2"><strong>Tanggal Order:</strong> {{ $order->created_at->format('d F Y, H:i') }}</p>
                <hr class="my-4">
                <p class="text-sm mb-2"><strong>Alamat Pengiriman:</strong><br> {{ $order->shipping_address }}</p>
                <!-- MENGGUNAKAN 'shipping' -->
                <p class="text-sm"><strong>Metode Pengiriman:</strong><br> {{ $order->shipping }}</p>
                @if($order->notes)<p class="text-sm mt-2 bg-yellow-50 border border-yellow-200 rounded-lg p-3"><strong>Catatan Pembeli:</strong><br> {{ $order->notes }}</p>@endif
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6">
                <h2 class="font-bold text-lg mb-4 border-b pb-4 text-black font-display">Produk Dipesan</h2>
                <div class="divide-y divide-gray-100 mb-4">
                    @forelse($order->items as $item)
                        <div class="flex items-center gap-3 py-3 first:pt-0">
                            <div class="w-11 h-12 product-stage rounded-lg flex items-center justify-center shrink-0 overflow-hidden [&_svg]:w-9 [&_svg]:h-11">
                                @include('partials.bottle', ['theme' => $item->product_theme ?? 'sage'])
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-sm truncate">{{ $item->product_number }} {{ $item->product_name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-semibold text-sm whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 py-2">Pesanan lama tanpa rincian produk.</p>
                    @endforelse
                </div>
                <div class="border-t pt-4 space-y-2 text-sm text-gray-600">
                    <div class="flex justify-between"><span>Subtotal Produk</span><span>Rp {{ number_format($order->subtotal ?: $order->items->sum('subtotal'), 0, ',', '.') }}</span></div>
                    @if($order->discount)
                        <div class="flex justify-between text-green-700"><span>Voucher {{ $order->voucher_code }}</span><span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Biaya Pengiriman</span><span>{{ $order->shipping_cost ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'GRATIS' }}</span></div>
                </div>
                <div class="flex justify-between gap-3 font-bold text-lg sm:text-xl mt-4 border-t pt-4 text-black"><span>Total Tagihan</span><span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></div>
            </div>
        </div>

        <!-- Kolom Kanan: Bukti Pembayaran & Form Status -->
        <div class="space-y-4 lg:space-y-6">
            <!-- Bukti Transfer -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6">
                <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-gray-700">Bukti Pembayaran</h2>
                @if($order->payment_proof)
                    <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank">
                        <img src="{{ asset('storage/'.$order->payment_proof) }}" alt="Bukti pembayaran" class="w-full max-h-[60vh] object-contain bg-gray-50 rounded-lg border border-gray-300 mb-4 hover:opacity-80 transition cursor-pointer" title="Klik untuk memperbesar">
                    </a>
                    <p class="text-[10px] text-green-600 font-bold text-center mb-2"><i class="fa-solid fa-check-circle"></i> Pembeli sudah mengunggah bukti</p>
                @else
                    <div class="w-full h-32 bg-gray-100 rounded-lg border border-dashed border-gray-300 flex items-center justify-center mb-4">
                        <p class="text-xs text-gray-400 italic text-center px-4">Pembeli belum mengunggah bukti transfer.</p>
                    </div>
                @endif
            </div>

            <!-- Form Ubah Status -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6">
                <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-gray-700">Proses Pesanan</h2>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Ubah Status Menjadi:</label>
                    <select name="status" class="w-full border border-gray-300 p-3 rounded-lg text-base sm:text-sm mb-4 focus:outline-none focus:border-black bg-gray-50">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran / Verifikasi</option>
                        <option value="success" {{ $order->status == 'success' ? 'selected' : '' }}>Lunas (Pembayaran Sesuai)</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Sedang Dikirim</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Pesanan Selesai</option>
                        <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Gagal / Batal (stok dikembalikan)</option>
                    </select>
                    <button type="submit" class="w-full bg-black text-white py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition shadow-lg">
                        Simpan Status
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-gray-500 hover:text-black transition flex items-center justify-center">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection
