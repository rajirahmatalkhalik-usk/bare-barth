@extends('admin.layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('content')
    @include('admin.partials.product-form', [
        'product' => $product,
        'action' => route('admin.product.store'),
        'submitLabel' => 'Simpan Produk',
    ])
@endsection
