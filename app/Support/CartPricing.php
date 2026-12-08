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
            throw ValidationException::withMessages(['items' => 'Keranjang Anda kosong.']);
        }

        $query = Product::whereIn('id', array_keys($qtyById));
        if ($lock) $query->lockForUpdate();
        $products = $query->get()->keyBy('id');

        $lines = [];
        $subtotal = 0;
        foreach ($qtyById as $id => $qty) {
            $product = $products->get($id);
            if (! $product) {
                throw ValidationException::withMessages(['items' => 'Salah satu produk di keranjang sudah tidak tersedia.']);
            }
            if ($product->stock < $qty) {
                throw ValidationException::withMessages([
                    'items' => $product->stock > 0
                        ? "Stok {$product->name} tersisa {$product->stock}."
                        : "{$product->name} sedang habis.",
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
            throw ValidationException::withMessages(['voucher_code' => 'Kode voucher tidak ditemukan.']);
        }
        if ($error = $voucher->validationError($subtotal)) {
            throw ValidationException::withMessages(['voucher_code' => $error]);
        }

        return ['voucher' => $voucher, 'discount' => $voucher->discountFor($subtotal)];
    }
}
