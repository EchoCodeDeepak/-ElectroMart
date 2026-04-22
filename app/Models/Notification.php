<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
        'read_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'notifiable_id');
    }

    /**
     * Mark the notification as read.
     */
    public function markAsRead()
    {
        if (is_null($this->read_at)) {
            $this->update(['read_at' => now()]);
        }
    }

    /**
     * Get notification icon based on type.
     */
    public function getIconAttribute()
    {
        $icons = [
            'order' => 'fa-shopping-bag',
            'payment' => 'fa-credit-card',
            'shipping' => 'fa-truck',
            'promo' => 'fa-tag',
            'alert' => 'fa-exclamation-circle',
            'message' => 'fa-envelope',
            'review' => 'fa-star',
            'wishlist' => 'fa-heart',
            'default' => 'fa-bell',
        ];

        return $icons[$this->type] ?? $icons['default'];
    }

    /**
     * Get notification color based on type.
     */
    public function getColorAttribute()
    {
        $colors = [
            'order' => 'text-green-600 bg-green-100',
            'payment' => 'text-blue-600 bg-blue-100',
            'shipping' => 'text-purple-600 bg-purple-100',
            'promo' => 'text-orange-600 bg-orange-100',
            'alert' => 'text-red-600 bg-red-100',
            'message' => 'text-indigo-600 bg-indigo-100',
            'review' => 'text-yellow-600 bg-yellow-100',
            'wishlist' => 'text-pink-600 bg-pink-100',
            'default' => 'text-gray-600 bg-gray-100',
        ];

        return $colors[$this->type] ?? $colors['default'];
    }

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope a query to only include read notifications.
     */
    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }
}
