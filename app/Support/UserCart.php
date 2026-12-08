<?php

namespace App\Support;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Keranjang milik akun (tersimpan di database), sehingga isi "Your Bag"
 * akun A tidak pernah terlihat oleh akun B di browser yang sama.
 */
class UserCart
{
    /** Isi keranjang dalam format yang dipakai JavaScript: {id, title, price, qty, stock, theme}. */
    public static function items(User $user): array
    {
        return $user->cartItems()
            ->with('product')
            ->orderBy('id')
            ->get()
            ->filter(fn (CartItem $item) => $item->product !== null)
            ->map(fn (CartItem $item) => [
                'id' => $item->product->id,
                'title' => $item->product->name,
                'price' => (int) $item->product->price,
                'qty' => (int) $item->qty,
                'stock' => (int) $item->product->stock,
                'theme' => $item->product->theme ?: 'sage',
            ])
            ->values()
            ->all();
    }

    /** Ganti seluruh isi keranjang dengan daftar baru (dipakai saat pembeli mengubah keranjang). */
    public static function replace(User $user, array $rawItems): void
    {
        $wanted = self::normalize($rawItems);

        DB::transaction(function () use ($user, $wanted) {
            $user->cartItems()->whereNotIn('product_id', array_keys($wanted) ?: [0])->delete();
            foreach ($wanted as $productId => $qty) {
                CartItem::updateOrCreate(['user_id' => $user->id, 'product_id' => $productId], ['qty' => $qty]);
            }
        });
    }

    /** Tambahkan isi keranjang tamu ke keranjang akun (dipakai saat login / daftar). */
    public static function merge(User $user, array $rawItems): void
    {
        $incoming = self::normalize($rawItems, clampToStock: false);
        if (! $incoming) return;

        DB::transaction(function () use ($user, $incoming) {
            $stocks = Product::whereIn('id', array_keys($incoming))->pluck('stock', 'id');
            foreach ($incoming as $productId => $qty) {
                $stock = (int) ($stocks[$productId] ?? 0);
                if ($stock < 1) continue;
                $item = CartItem::firstOrNew(['user_id' => $user->id, 'product_id' => $productId]);
                $item->qty = min($stock, (int) $item->qty + $qty);
                $item->save();
            }
        });
    }

    /** Hapus produk yang baru saja dipesan dari keranjang. */
    public static function removeProducts(User $user, array $productIds): void
    {
        $user->cartItems()->whereIn('product_id', $productIds)->delete();
    }

    /** @return array<int,int> product_id => qty (hanya produk yang ada & stok tersedia) */
    private static function normalize(array $rawItems, bool $clampToStock = true): array
    {
        $qtyById = [];
        foreach (array_slice($rawItems, 0, 100) as $item) {
            $id = (int) ($item['product_id'] ?? $item['id'] ?? 0);
            $qty = (int) ($item['qty'] ?? 0);
            if ($id > 0 && $qty > 0) $qtyById[$id] = ($qtyById[$id] ?? 0) + $qty;
        }
        if (! $qtyById) return [];

        $stocks = Product::whereIn('id', array_keys($qtyById))->pluck('stock', 'id');
        $result = [];
        foreach ($qtyById as $id => $qty) {
            if (! $stocks->has($id)) continue;
            $stock = (int) $stocks[$id];
            if ($clampToStock) {
                if ($stock < 1) continue;
                $qty = min($qty, $stock);
            }
            $result[$id] = min($qty, 999);
        }
        return $result;
    }
}
