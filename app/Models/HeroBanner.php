<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeroBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'category',
        'badge_text',
        'price',
        'old_price',
        'discount',
        'button_text',
        'button_link',
        'product_id',
        'start_time',
        'end_time',
        'status',
        'position',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'discount' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'position' => 'integer',
    ];

    /**
     * Get the product associated with the banner.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope for active banners.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for currently scheduled banners.
     */
    public function scopeScheduled($query)
    {
        $now = now();
        return $query->where(function ($q) use ($now) {
            $q->whereNull('start_time')
                ->orWhere('start_time', '<=', $now);
        })->where(function ($q) use ($now) {
            $q->whereNull('end_time')
                ->orWhere('end_time', '>=', $now);
        });
    }

    /**
     * Scope for available banners (active + scheduled).
     */
    public function scopeAvailable($query)
    {
        return $query->active()->scheduled();
    }

    /**
     * Scope ordered by position.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('position', 'asc');
    }

    /**
     * Check if banner is currently available.
     */
    public function isAvailable(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now();

        if ($this->start_time && $this->start_time > $now) {
            return false;
        }

        if ($this->end_time && $this->end_time < $now) {
            return false;
        }

        return true;
    }

    /**
     * Get time remaining until end.
     */
    public function getTimeRemaining(): ?array
    {
        if (!$this->end_time) {
            return null;
        }

        $diff = now()->diff($this->end_time);

        if ($diff->invert) {
            return null;
        }

        return [
            'days' => $diff->days,
            'hours' => $diff->h,
            'minutes' => $diff->i,
            'seconds' => $diff->s,
            'total_seconds' => ($diff->days * 86400) + ($diff->h * 3600) + ($diff->i * 60) + $diff->s,
        ];
    }

    /**
     * Calculate discount percentage.
     */
    public function calculateDiscount(): ?int
    {
        if (!$this->old_price || !$this->price || $this->old_price <= 0) {
            return null;
        }

        return round((($this->old_price - $this->price) / $this->old_price) * 100);
    }

    /**
     * Get the final discount (stored or calculated).
     */
    public function getDiscountPercent(): ?int
    {
        return $this->discount ?? $this->calculateDiscount();
    }
}
