<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'order_status_history';

    protected $fillable = [
        'order_id',
        'status',
        'message',
        'description',
        'location',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the order that owns this status history.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get icon for status.
     */
    public function getIconAttribute()
    {
        $icons = [
            'placed' => 'fa-shopping-cart',
            'confirmed' => 'fa-check-circle',
            'processing' => 'fa-cog',
            'packed' => 'fa-box',
            'shipped' => 'fa-truck',
            'out_for_delivery' => 'fa motorcycle',
            'delivered' => 'fa-home',
            'cancelled' => 'fa-times-circle',
            'returned' => 'fa-undo',
        ];

        return $icons[$this->status] ?? 'fa-circle';
    }

    /**
     * Get color for status.
     */
    public function getColorClassAttribute()
    {
        $colors = [
            'placed' => 'bg-blue-100 text-blue-600',
            'confirmed' => 'bg-blue-100 text-blue-600',
            'processing' => 'bg-indigo-100 text-indigo-600',
            'packed' => 'bg-purple-100 text-purple-600',
            'shipped' => 'bg-orange-100 text-orange-600',
            'out_for_delivery' => 'bg-yellow-100 text-yellow-600',
            'delivered' => 'bg-green-100 text-green-600',
            'cancelled' => 'bg-red-100 text-red-600',
            'returned' => 'bg-gray-100 text-gray-600',
        ];

        return $colors[$this->status] ?? 'bg-gray-100 text-gray-600';
    }

    /**
     * Get formatted status name.
     */
    public function getStatusNameAttribute()
    {
        $names = [
            'placed' => 'Order Placed',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'packed' => 'Packed',
            'shipped' => 'Shipped',
            'out_for_delivery' => 'Out for Delivery',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'returned' => 'Returned',
        ];

        return $names[$this->status] ?? ucfirst($this->status);
    }
}
