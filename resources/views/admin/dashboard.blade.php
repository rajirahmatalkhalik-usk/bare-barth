@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Ringkasan')

@section('content')
    {{-- STATISTIK --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 lg:gap-6 mb-6 lg:mb-8">
        <div class="col-span-2 xl:col-span-1">
            @include('admin.partials.stat-card', ['label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($totalRevenue ?? 0, 0, ',', '.')])
        </div>
        @include('admin.partials.stat-card', ['label' => 'Bulan Ini', 'value' => 'Rp ' . number_format($revenueThisMonth ?? 0, 0, ',', '.')])
        @include('admin.partials.stat-card', ['label' => 'Total Pesanan', 'value' => $totalOrders ?? 0])
        <div class="col-span-2 xl:col-span-1">
            @include('admin.partials.stat-card', ['label' => 'Total Produk', 'value' => $totalProducts ?? 0])
        </div>
    </div>

    {{-- PERLU TINDAKAN --}}
    @if($pendingOrders || $toShip || $lowStock->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 lg:gap-6 mb-6 lg:mb-8">
            <a href="{{ route('admin.orders', ['status' => 'success']) }}" class="flex items-center gap-4 bg-white border border-gray-200 rounded-xl p-4 hover:border-black transition">
                <span class="w-11 h-11 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center"><i class="fa-solid fa-truck"></i></span>
                <span><span class="block text-2xl font-extrabold">{{ $toShip }}</span><span class="text-xs text-gray-500">Lunas, siap dikirim</span></span>
            </a>
            <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="flex items-center gap-4 bg-white border border-gray-200 rounded-xl p-4 hover:border-black transition">
                <span class="w-11 h-11 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center"><i class="fa-solid fa-hourglass-half"></i></span>
                <span><span class="block text-2xl font-extrabold">{{ $pendingOrders }}</span><span class="text-xs text-gray-500">Menunggu pembayaran</span></span>
            </a>
            <a href="{{ route('admin.products', ['filter' => 'low']) }}" class="flex items-center gap-4 bg-white border border-gray-200 rounded-xl p-4 hover:border-black transition">
                <span class="w-11 h-11 rounded-full bg-red-50 text-red-600 flex items-center justify-center"><i class="fa-solid fa-box-open"></i></span>
                <span><span class="block text-2xl font-extrabold">{{ $lowStock->count() }}</span><span class="text-xs text-gray-500">Produk stok menipis</span></span>
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 lg:gap-6 mb-6 lg:mb-8">
        {{-- BEST SELLER --}}
        <div class="xl:col-span-2 bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200"><h2 class="font-bold text-black text-sm uppercase tracking-wider">Produk Terlaris</h2></div>
            @if($bestSellers->isEmpty())
                <p class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada penjualan terbayar.</p>
            @else
                @php $maxSold = max(1, $bestSellers->max('sold')); @endphp
                <ul class="divide-y divide-gray-100">
                    @foreach($bestSellers as $row)
                        <li class="px-4 sm:px-6 py-3">
                            <div class="flex items-center justify-between gap-3 text-sm mb-1.5">
                                <span class="font-semibold truncate">{{ $loop->iteration }}. {{ $row->product_name }}</span>
                                <span class="text-gray-500 whitespace-nowrap">{{ $row->sold }} pcs · Rp {{ number_format($row->revenue, 0, ',', '.') }}</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-black rounded-full" style="width: {{ round($row->sold / $maxSold * 100) }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- STOK MENIPIS --}}
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="font-bold text-black text-sm uppercase tracking-wider">Stok Menipis</h2>
                <a href="{{ route('admin.products', ['filter' => 'low']) }}" class="text-xs font-semibold text-gray-500 hover:text-black">Semua &rarr;</a>
            </div>
            @if($lowStock->isEmpty())
                <p class="px-6 py-8 text-center text-gray-500 text-sm"><i class="fa-solid fa-circle-check text-green-600 mr-1"></i> Semua stok aman.</p>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach($lowStock as $product)
                        <li>
                            <a href="{{ route('admin.product.edit', $product->id) }}" class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3 hover:bg-gray-50">
                                <span class="text-sm font-semibold truncate">{{ $product->name }}</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $product->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-800' }}">{{ $product->stock == 0 ? 'Habis' : 'Sisa ' . $product->stock }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- PESANAN TERBARU --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-200 flex justify-between items-center gap-4">
            <h2 class="font-bold text-black text-sm uppercase tracking-wider">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders') }}" class="text-xs font-semibold text-gray-500 hover:text-black transition whitespace-nowrap">Lihat Semua &rarr;</a>
        </div>

        @if(($recentOrders ?? collect())->isEmpty())
            <p class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada pesanan.</p>
        @else
            {{-- MOBILE --}}
            <ul class="divide-y divide-gray-100 md:hidden">
                @foreach($recentOrders as $order)
                    <li>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="flex items-center justify-between gap-3 px-4 py-4 active:bg-gray-50">
                            <div class="min-w-0">
                                <p class="font-semibold text-black">#{{ $order->id }} <span class="font-normal text-gray-500">· {{ $order->user->name ?? 'User Dihapus' }}</span></p>
                                <p class="text-sm font-semibold text-black mt-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                @include('admin.partials.status-badge', ['status' => $order->status])
                                <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- DESKTOP --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 text-[10px] uppercase tracking-widest text-gray-500 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 font-bold">Order ID</th>
                            <th class="px-6 py-4 font-bold">Pembeli</th>
                            <th class="px-6 py-4 font-bold">Total</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-black">#{{ $order->id }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $order->user->name ?? 'User Dihapus' }}</td>
                                <td class="px-6 py-4 font-semibold text-black">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">@include('admin.partials.status-badge', ['status' => $order->status])</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-semibold text-black hover:underline">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
