<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'shop_name',
        'shop_slug',
        'description',
        'logo_path',
        'banner_path',
        'category_id',
        'city',
        'state',
        'country',
        'phone',
        'rating',
        'total_reviews',
        'is_verified',
        'verification_status',
        'business_registration_number',
        'tax_id',
        'commission_rate',
        'is_active',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'commission_rate' => 'decimal:2',
        'rating' => 'decimal:1',
    ];

    /**
     * Get the user associated with this seller profile
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the seller's products
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id', 'user_id');
    }

    /**
     * Get the seller's earnings
     */
    public function earnings(): HasMany
    {
        return $this->hasMany(SellerEarning::class, 'seller_id');
    }

    /**
     * Get the seller's withdrawal requests
     */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(SellerWithdrawal::class, 'seller_id');
    }

    /**
     * Get the seller's ratings
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(SellerRating::class, 'seller_id');
    }

    /**
     * Get the seller's documents
     */
    public function documents(): HasMany
    {
        return $this->hasMany(SellerDocument::class, 'seller_id');
    }

    /**
     * Get the seller's activity logs
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(SellerActivityLog::class, 'seller_id');
    }

    /**
     * Get the category this seller primarily sells in
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get total available balance for withdrawal
     */
    public function getAvailableBalance(): float
    {
        $completedEarnings = $this->earnings()
            ->where('status', 'completed')
            ->sum('net_amount');

        $withdrawnAmount = $this->withdrawals()
            ->whereIn('status', ['approved', 'processing', 'completed'])
            ->sum('amount');

        return $completedEarnings - $withdrawnAmount;
    }

    /**
     * Get total earnings this month
     */
    public function getTotalEarningsThisMonth(): float
    {
        return $this->earnings()
            ->where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('net_amount');
    }

    /**
     * Get pending products count
     */
    public function getPendingProductsCount(): int
    {
        return $this->products()
            ->where('approval_status', 'pending')
            ->count();
    }

    /**
     * Get total products count
     */
    public function getTotalProductsCount(): int
    {
        return $this->products()->count();
    }

    /**
     * Check if seller is verified
     */
    public function isVerified(): bool
    {
        return $this->is_verified && $this->verification_status === 'approved';
    }

    /**
     * Check if seller is active
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Update seller rating based on latest reviews
     */
    public function updateRating(): void
    {
        $avgRating = $this->ratings()->avg('rating');
        $totalReviews = $this->ratings()->count();

        $this->update([
            'rating' => $avgRating ?? 0,
            'total_reviews' => $totalReviews,
        ]);
    }
}
