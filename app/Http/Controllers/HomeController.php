<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Best seller dari data penjualan; produk unggulan & terbaru sebagai pelengkap
        $products = Product::withSold()->withRating()
            ->orderByDesc('is_featured')
            ->orderByDesc('sold')
            ->latest()
            ->take(3)->get();

        $families = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')->pluck('total', 'category');

        return view('home', compact('products', 'families'));
    }

    public function shop(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'family' => 'nullable|array',
            'family.*' => 'string',
            'gender' => 'nullable|in:Male,Female,Unisex',
            'min' => 'nullable|integer|min:0',
            'max' => 'nullable|integer|min:0',
            'in_stock' => 'nullable|boolean',
            'sort' => 'nullable|in:featured,newest,price_asc,price_desc,bestseller,rating',
        ]);

        $sort = $filters['sort'] ?? 'featured';
        $families = array_values(array_intersect($filters['family'] ?? [], array_keys(Product::FAMILIES)));

        $query = Product::query()->withSold()->withRating()
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('top_notes', 'like', "%{$term}%")
                    ->orWhere('heart_notes', 'like', "%{$term}%")
                    ->orWhere('base_notes', 'like', "%{$term}%"));
            })
            ->when($families, fn ($q) => $q->whereIn('category', $families))
            ->when($filters['gender'] ?? null, fn ($q, $g) => $q->where('gender', $g))
            ->when(isset($filters['min']), fn ($q) => $q->where('price', '>=', $filters['min']))
            ->when(isset($filters['max']), fn ($q) => $q->where('price', '<=', $filters['max']))
            ->when($filters['in_stock'] ?? false, fn ($q) => $q->where('stock', '>', 0));

        match ($sort) {
            'newest'     => $query->latest(),
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'bestseller' => $query->orderByDesc('sold'),
            'rating'     => $query->orderByDesc('rating_avg'),
            default      => $query->orderByDesc('is_featured')->orderByDesc('stock')->orderBy('number'),
        };

        $products = $query->paginate(9)->withQueryString();
        $activeFilterCount = count($families) + (int) filled($filters['gender'] ?? null)
            + (int) (isset($filters['min']) || isset($filters['max'])) + (int) ($filters['in_stock'] ?? false);

        return view('shop', [
            'products' => $products,
            'filters' => $filters,
            'selectedFamilies' => $families,
            'sort' => $sort,
            'activeFilterCount' => $activeFilterCount,
        ]);
    }
}
