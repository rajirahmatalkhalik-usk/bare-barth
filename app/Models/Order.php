<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending'   => 'Menunggu Pembayaran',
        'success'   => 'Lunas / Diproses',
        'shipped'   => 'Sedang Dikirim',
        'completed' => 'Selesai',
        'failed'    => 'Gagal / Dibatalkan',
    ];

    protected $fillable = [
        'user_id', 'recipient_name', 'phone', 'subtotal', 'discount', 'voucher_code',
        'total_price', 'status', 'stock_restored', 'shipping_address', 'shipping', 'courier',
        'shipping_cost', 'notes', 'snap_token', 'payment_proof',
    ];

    protected $casts = [
        'stock_restored' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Ubah status pesanan dan kembalikan stok sekali saja jika pesanan gagal/dibatalkan.
     */
    public function transitionTo(string $status): void
    {
        DB::transaction(function () use ($status) {
            $order = self::lockForUpdate()->find($this->id);

            if ($status === 'failed' && ! $order->stock_restored) {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('stock', $item->qty);
                    }
                }
                $order->stock_restored = true;
            }

            $order->status = $status;
            $order->save();
            $this->setRawAttributes($order->getAttributes(), true);
        });
    }
}
