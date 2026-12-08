@extends('admin.layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
    @include('admin.partials.product-form', [
        'product' => $product,
        'action' => route('admin.product.update', $product->id),
        'submitLabel' => 'Perbarui Produk',
    ])

    <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}? Riwayat pesanan tetap tersimpan.');" class="mt-6 xl:w-1/3 xl:ml-auto">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full border border-red-300 text-red-600 py-3 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-red-50 transition"><i class="fa-regular fa-trash-can mr-1"></i> Hapus Produk</button>
    </form>
@endsection
