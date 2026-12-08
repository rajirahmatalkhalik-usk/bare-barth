<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /** Scent family yang tersedia (kunci => label). */
    public const FAMILIES = [
        'woody'   => 'Woody',
        'amber'   => 'Amber',
        'floral'  => 'Floral',
        'citrus'  => 'Citrus',
        'mineral' => 'Mineral',
        'spicy'   => 'Spicy',
        'musk'    => 'Musk',
    ];

    public const LOW_STOCK = 5;

    protected $fillable = [
        'name', 'price', 'description', 'top_notes', 'heart_notes', 'base_notes',
        'category', 'theme', 'number', 'stock', 'is_featured', 'gender',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function familyLabel(): string
    {
        return self::FAMILIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function hasNotes(): bool
    {
        return $this->top_notes || $this->heart_notes || $this->base_notes;
    }

    /** Jumlah terjual dari pesanan yang tidak gagal. */
    public function scopeWithSold($query)
    {
        return $query->withSum(['orderItems as sold' => function ($q) {
            $q->whereHas('order', fn ($o) => $o->where('status', '!=', 'failed'));
        }], 'qty');
    }

    public function scopeWithRating($query)
    {
        return $query->withAvg('reviews as rating_avg', 'rating')->withCount('reviews');
    }
}
