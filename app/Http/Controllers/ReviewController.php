<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $product_id)
    {
        // 1. Validasi (Tambahkan validasi image)
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        \App\Models\Product::findOrFail($product_id);

        if (Review::where('product_id', $product_id)->where('user_id', Auth::id())->exists()) {
            return back()->with('error', __('You have already reviewed this product.'));
        }

        // 2. Proses Upload Foto (Jika ada)
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan ke folder storage/app/public/reviews
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        // 3. Simpan ke Database
        $review = Review::create([
            'product_id' => $product_id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'image' => $imagePath, // Simpan path gambar
        ]);

        // 4. Respon
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'review' => [
                    'name' => Auth::user()->name,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'image' => $imagePath ? asset('storage/' . $imagePath) : null, // Kirim URL gambar
                    'date' => $review->created_at->translatedFormat('d M Y'),
                ]
            ]);
        }

        return back()->with('success', __('Review added successfully!'));
    }
}
