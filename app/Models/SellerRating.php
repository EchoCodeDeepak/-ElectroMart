<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerRating extends Model
{
    protected $fillable = [
        'seller_id',
        'order_id',
        'customer_id',
        'rating',
        'comment',
        'categories',
        'is_verified_purchase',
    ];

    protected $casts = [
        'categories' => 'array',
        'is_verified_purchase' => 'boolean',
    ];

    /**
     * Get the seller being rated
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class, 'seller_id');
    }

    /**
     * Get the customer who left the review
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Scope to get ratings >= provided value
     */
    public function scopeRatingGte($query, $rating)
    {
        return $query->where('rating', '>=', $rating);
    }

    /**
     * Scope to get verified purchase ratings
     */
    public function scopeVerifiedPurchase($query)
    {
        return $query->where('is_verified_purchase', true);
    }
}
