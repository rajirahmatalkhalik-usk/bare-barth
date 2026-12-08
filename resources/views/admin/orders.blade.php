@extends('admin.layouts.app')

@section('title', 'Pesanan')
@section('page-title', 'Manajemen Pesanan')

@section('content')
    <div class="flex gap-2 mb-4 overflow-x-auto pb-1">
        <a href="{{ route('admin.orders') }}" class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-bold border {{ ! $status ? 'bg-black text-white border-black' : 'bg-white text-gray-600 border-gray-200 hover:border-black' }}">Semua ({{ $counts->sum() }})</a>
        @foreach(\App\Models\Order::statuses() as $key => $label)
            <a href="{{ route('admin.orders', ['status' => $key]) }}" class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-bold border {{ $status === $key ? 'bg-black text-white border-black' : 'bg-white text-gray-600 border-gray-200 hover:border-black' }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
        @endforeach
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        @if($orders->isEmpty())
            <p class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada pesanan masuk.</p>
        @else
            {{-- MOBILE --}}
            <ul class="divide-y divide-gray-100 md:hidden">
                @foreach($orders as $order)
                    <li class="p-4">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-black">#{{ $order->id }} · {{ $order->user->name ?? 'User Dihapus' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $order->user->email ?? '-' }}</p>
                            </div>
                            @include('admin.partials.status-badge', ['status' => $order->status])
                        </div>
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-gray-400">{{ $order->created_at->format('d M Y') }}</p>
                                <p class="font-bold text-black">Rp {{ number_format($order->total_price, 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">· {{ $order->items_count }} item</span></p>
                            </div>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="bg-black text-white px-4 py-2.5 text-[10px] font-bold uppercase tracking-wider hover:bg-gray-800 transition rounded-lg">Proses</a>
                        </div>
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
                            <th class="px-6 py-4 font-bold">Total Tagihan</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold">Tanggal</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-black">#{{ $order->id }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-black">{{ $order->user->name ?? 'User Dihapus' }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 font-semibold text-black">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">@include('admin.partials.status-badge', ['status' => $order->status])</td>
                                <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-block bg-black text-white px-4 py-2 text-[10px] font-bold uppercase tracking-wider hover:bg-gray-800 transition rounded-lg">Proses Pesanan</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
