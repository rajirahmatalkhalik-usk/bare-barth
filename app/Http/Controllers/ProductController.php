<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::withSold()->findOrFail($id);
        $reviews = Review::with('user')->where('product_id', $id)->latest()->get();
        $avgRating = $reviews->avg('rating');

        // Distribusi bintang 5..1
        $distribution = collect(range(5, 1))->mapWithKeys(fn ($star) => [$star => $reviews->where('rating', $star)->count()]);

        // Pembeli terverifikasi (punya pesanan terbayar untuk produk ini)
        $verifiedUserIds = \App\Models\OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn ($q) => $q->whereIn('status', ['success', 'shipped', 'completed']))
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->pluck('orders.user_id')->unique()->all();

        $related = Product::withRating()
            ->whereKeyNot($product->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 WHEN gender = ? THEN 1 ELSE 2 END', [$product->category, $product->gender])
            ->orderByDesc('stock')
            ->take(3)->get();

        $hasReviewed = auth()->check() && $reviews->contains('user_id', auth()->id());

        return view('product-detail', compact(
            'product', 'reviews', 'avgRating', 'distribution', 'verifiedUserIds', 'related', 'hasReviewed'
        ));
    }
}
