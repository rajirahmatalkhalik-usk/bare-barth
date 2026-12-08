<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Validation\ValidationException;

/**
 * Menghitung isi keranjang dari database (bukan dari harga yang dikirim browser).
 */
class CartPricing
{
    /**
     * @param  array<int, array{product_id:int|string, qty:int|string}>  $rawItems
     * @return array{lines: array<int, array>, subtotal: int}
     */
    public static function lines(array $rawItems, bool $lock = false): array
    {
        // Gabungkan item dengan produk yang sama
        $qtyById = [];
        foreach ($rawItems as $item) {
            $id = (int) ($item['product_id'] ?? 0);
            $qty = (int) ($item['qty'] ?? 0);
            if ($id > 0 && $qty > 0) $qtyById[$id] = ($qtyById[$id] ?? 0) + $qty;
        }

        if (! $qtyById) {
            throw ValidationException::withMessages(['items' => __('Your cart is empty.')]);
        }

        $query = Product::whereIn('id', array_keys($qtyById));
        if ($lock) $query->lockForUpdate();
        $products = $query->get()->keyBy('id');

        $lines = [];
        $subtotal = 0;
        foreach ($qtyById as $id => $qty) {
            $product = $products->get($id);
            if (! $product) {
                throw ValidationException::withMessages(['items' => __('One of the products in your cart is no longer available.')]);
            }
            if ($product->stock < $qty) {
                throw ValidationException::withMessages([
                    'items' => $product->stock > 0
                        ? __('Only :count of :name left in stock.', ['count' => $product->stock, 'name' => $product->name])
                        : __(':name is out of stock.', ['name' => $product->name]),
                ]);
            }
            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;
            $lines[] = ['product' => $product, 'qty' => $qty, 'subtotal' => $lineTotal];
        }

        return ['lines' => $lines, 'subtotal' => $subtotal];
    }

    /**
     * @return array{voucher: ?Voucher, discount: int}
     */
    public static function voucher(?string $code, int $subtotal, bool $lock = false): array
    {
        $code = strtoupper(trim((string) $code));
        if ($code === '') return ['voucher' => null, 'discount' => 0];

        $query = Voucher::where('code', $code);
        if ($lock) $query->lockForUpdate();
        $voucher = $query->first();

        if (! $voucher) {
            throw ValidationException::withMessages(['voucher_code' => __('Voucher code not found.')]);
        }
        if ($error = $voucher->validationError($subtotal)) {
            throw ValidationException::withMessages(['voucher_code' => $error]);
        }

        return ['voucher' => $voucher, 'discount' => $voucher->discountFor($subtotal)];
    }
}
