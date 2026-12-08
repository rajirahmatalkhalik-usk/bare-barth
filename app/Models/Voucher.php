<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'description', 'type', 'value', 'min_purchase', 'max_discount',
        'usage_limit', 'used_count', 'expires_at', 'is_active',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function setCodeAttribute($value): void
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    /**
     * Mengembalikan pesan error jika voucher tidak bisa dipakai, atau null jika valid.
     */
    public function validationError(int $subtotal): ?string
    {
        if (! $this->is_active) return __('This voucher is no longer active.');
        if ($this->expires_at && $this->expires_at->isPast()) return __('This voucher has expired.');
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) return __('This voucher has been fully redeemed.');
        if ($subtotal < $this->min_purchase) {
            return __('A minimum purchase of Rp :amount is required for this voucher.', ['amount' => number_format($this->min_purchase, 0, ',', '.')]);
        }
        return null;
    }

    public function discountFor(int $subtotal): int
    {
        $discount = $this->type === 'percent'
            ? intdiv($subtotal * $this->value, 100)
            : $this->value;

        if ($this->max_discount) $discount = min($discount, $this->max_discount);

        return min($discount, $subtotal);
    }

    public function label(): string
    {
        return $this->type === 'percent'
            ? $this->value . '%'
            : 'Rp ' . number_format($this->value, 0, ',', '.');
    }
}
