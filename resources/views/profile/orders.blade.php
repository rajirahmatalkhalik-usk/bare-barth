@extends('layouts.store')

@section('title', __('Order History'))

@section('content')
    <div class="max-w-4xl mx-auto py-10 md:py-20 px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-black/10 pb-4 mb-6 md:mb-8">
            <h1 class="font-display text-2xl sm:text-3xl font-bold uppercase">{{ __('Order History') }}</h1>
            <a href="{{ route('profile') }}" class="self-start sm:self-auto text-[10px] uppercase font-bold tracking-widest border border-black px-4 py-2 hover:bg-black hover:text-white transition">{{ __('My Profile') }}</a>
        </div>

        @if($orders->isEmpty())
            <div class="bg-white rounded-xl border border-black/5 text-center py-16 px-6">
                <i class="fa-solid fa-receipt text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 font-bold">{{ __('No orders yet.') }}</p>
                <a href="{{ route('shop') }}" class="inline-block mt-6 bg-black text-white px-6 py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-gray-800 transition">{{ __('Start Shopping') }}</a>
            </div>
        @else
            {{-- MOBILE: KARTU --}}
            <div class="space-y-3 md:hidden">
                @foreach($orders as $order)
                    <a href="{{ route('user.order.detail', $order->id) }}" class="block bg-white rounded-xl border border-black/5 shadow-sm p-4 active:bg-gray-50">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <span class="font-bold">#{{ $order->id }}</span>
                            @include('partials.order-status', ['status' => $order->status])
                        </div>
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-gray-400">{{ $order->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-xs text-gray-600 truncate max-w-[200px]">{{ $order->items->pluck('product_name')->implode(', ') ?: '—' }}</p>
                                <p class="font-bold text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            </div>
                            <span class="text-[10px] uppercase font-bold tracking-widest">{{ __('Details') }} <i class="fa-solid fa-arrow-right ml-1"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- DESKTOP: TABEL --}}
            <div class="hidden md:block bg-white rounded-xl shadow-sm border border-black/5 overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr class="text-gray-500 uppercase text-[10px] tracking-widest">
                            <th class="p-4 font-bold">{{ __('Order ID') }}</th>
                            <th class="p-4 font-bold">{{ __('Date') }}</th>
                            <th class="p-4 font-bold">{{ __('Products') }}</th>
                            <th class="p-4 font-bold">{{ __('Total') }}</th>
                            <th class="p-4 font-bold">{{ __('Status') }}</th>
                            <th class="p-4 font-bold text-right">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-bold">#{{ $order->id }}</td>
                                <td class="p-4">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                                <td class="p-4 text-gray-600 max-w-[220px] truncate">{{ $order->items->pluck('product_name')->implode(', ') ?: '—' }}</td>
                                <td class="p-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="p-4">@include('partials.order-status', ['status' => $order->status])</td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('user.order.detail', $order->id) }}" class="text-[10px] uppercase font-bold text-black border-b border-black pb-0.5 hover:opacity-50 transition">{{ __('View Details') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
