@extends('admin.layouts.app')

@section('title', 'Produk')
@section('page-title', 'Produk')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <form action="{{ route('admin.products') }}" method="GET" class="flex flex-1 max-w-xl gap-2">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama / nomor produk" class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2.5 text-base sm:text-sm focus:outline-none focus:border-black bg-white">
            </div>
            <button class="bg-black text-white px-4 rounded-lg text-xs font-bold uppercase tracking-wider">Cari</button>
        </form>
        <a href="{{ route('admin.product.create') }}" class="inline-flex items-center justify-center gap-2 bg-black text-white px-5 py-3 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-gray-800 transition"><i class="fa-solid fa-plus"></i> Tambah Produk</a>
    </div>

    <div class="flex gap-2 mb-4 overflow-x-auto">
        @foreach(['' => 'Semua', 'low' => 'Stok Menipis', 'featured' => 'Signature'] as $key => $label)
            <a href="{{ route('admin.products', array_filter(['filter' => $key, 'q' => $search])) }}" class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-bold border {{ ($filter ?? '') === $key ? 'bg-black text-white border-black' : 'bg-white text-gray-600 border-gray-200 hover:border-black' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        @if($products->isEmpty())
            <p class="px-6 py-10 text-center text-gray-500 text-sm">Tidak ada produk yang cocok.</p>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach($products as $product)
                    <li class="flex items-center gap-4 px-4 sm:px-6 py-4 hover:bg-gray-50 transition">
                        <div class="w-12 h-14 product-stage rounded-lg flex items-center justify-center shrink-0 overflow-hidden [&_svg]:w-10 [&_svg]:h-12">
                            @include('partials.bottle', ['theme' => $product->theme])
                        </div>
                        <div class="flex-1 min-w-0 grid grid-cols-1 md:grid-cols-12 md:items-center gap-x-4 gap-y-1">
                            <div class="md:col-span-5 min-w-0">
                                <p class="font-semibold text-black truncate">
                                    <span class="text-gray-400 font-normal">{{ $product->number }}</span> {{ $product->name }}
                                    @if($product->is_featured)<i class="fa-solid fa-star text-[10px] text-yellow-500 ml-1" title="Signature"></i>@endif
                                </p>
                                <p class="text-xs text-gray-500">{{ $product->familyLabel() }} · {{ $product->gender }}</p>
                            </div>
                            <p class="md:col-span-3 text-sm font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <div class="md:col-span-2">
                                @if($product->stock == 0)
                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Habis</span>
                                @elseif($product->stock <= \App\Models\Product::LOW_STOCK)
                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full">Stok {{ $product->stock }}</span>
                                @else
                                    <span class="text-xs text-gray-600">Stok {{ $product->stock }}</span>
                                @endif
                            </div>
                            <p class="md:col-span-2 text-xs text-gray-500">{{ (int) $product->sold }} terjual</p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <a href="{{ route('product.detail', $product->id) }}" target="_blank" aria-label="Lihat di toko" class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-black hover:bg-gray-100"><i class="fa-solid fa-arrow-up-right-from-square text-xs"></i></a>
                            <a href="{{ route('admin.product.edit', $product->id) }}" class="px-3 py-2 rounded-lg text-xs font-bold border border-gray-200 hover:border-black">Edit</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
