<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'invoice_number',
        'estimated_delivery',
        'shipping_address',
        'tracking_number',
        'shipping_method',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'estimated_delivery' => 'date',
    ];

    /**
     * Status flow configuration
     */
    const STATUS_FLOW = [
        'placed' => ['step' => 1, 'name' => 'Order Placed', 'icon' => 'fa-shopping-cart'],
        'confirmed' => ['step' => 2, 'name' => 'Confirmed', 'icon' => 'fa-check-circle'],
        'processing' => ['step' => 3, 'name' => 'Processing', 'icon' => 'fa-cog'],
        'packed' => ['step' => 4, 'name' => 'Packed', 'icon' => 'fa-box'],
        'shipped' => ['step' => 5, 'name' => 'Shipped', 'icon' => 'fa-truck'],
        'out_for_delivery' => ['step' => 6, 'name' => 'Out for Delivery', 'icon' => 'fa-shipping-fast'],
        'delivered' => ['step' => 7, 'name' => 'Delivered', 'icon' => 'fa-home'],
    ];

    const CANCELLABLE_STATUSES = ['placed', 'confirmed', 'processing'];
    const RETURNABLE_STATUSES = ['delivered'];

    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order items.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the payment.
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the status history.
     */
    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get seller earnings for this order
     */
    public function sellerEarnings()
    {
        return $this->hasMany(SellerEarning::class, 'order_id');
    }

    /**
     * Get current step number in the order flow.
     */
    public function getCurrentStepAttribute()
    {
        $config = self::STATUS_FLOW[$this->status] ?? null;
        return $config ? $config['step'] : 0;
    }

    /**
     * Check if order can be cancelled.
     */
    public function canCancel()
    {
        return in_array($this->status, self::CANCELLABLE_STATUSES);
    }

    /**
     * Check if order can be returned.
     */
    public function canReturn()
    {
        return $this->status === 'delivered';
    }

    /**
     * Check if order is delivered.
     */
    public function isDelivered()
    {
        return $this->status === 'delivered';
    }

    /**
     * Check if order is cancelled.
     */
    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    /**
     * Get delivery progress percentage.
     */
    public function getDeliveryProgressAttribute()
    {
        $currentStep = $this->current_step;
        $totalSteps = 7;
        return $currentStep > 0 ? ($currentStep / $totalSteps) * 100 : 0;
    }

    /**
     * Get estimated delivery date based on status.
     */
    public function getEstimatedDeliveryDateAttribute()
    {
        if ($this->estimated_delivery) {
            return $this->estimated_delivery;
        }

        // Calculate based on status
        $daysMap = [
            'placed' => 7,
            'confirmed' => 6,
            'processing' => 5,
            'packed' => 4,
            'shipped' => 3,
            'out_for_delivery' => 1,
        ];

        $days = $daysMap[$this->status] ?? 5;
        return now()->addDays($days)->format('M d, Y');
    }

    /**
     * Get status message based on current status.
     */
    public function getStatusMessageAttribute()
    {
        $messages = [
            'placed' => 'Your order has been placed successfully!',
            'confirmed' => 'Your order has been confirmed and will be processed soon.',
            'processing' => 'Your order is being processed.',
            'packed' => 'Your order has been packed and ready for shipment.',
            'shipped' => 'Your order has been shipped and is on its way!',
            'out_for_delivery' => 'Your order is out for delivery today!',
            'delivered' => 'Your order has been delivered. Enjoy your purchase!',
            'cancelled' => 'This order has been cancelled.',
            'returned' => 'Return request has been initiated.',
        ];

        return $messages[$this->status] ?? 'Order status updated.';
    }

    /**
     * Add status history entry.
     */
    public function addStatusHistory($status, $message = null, $description = null, $location = null)
    {
        return $this->statusHistory()->create([
            'status' => $status,
            'message' => $message,
            'description' => $description,
            'location' => $location,
        ]);
    }

    /**
     * Scope for active orders (not cancelled/delivered).
     */
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['delivered', 'cancelled', 'returned']);
    }

    /**
     * Scope for orders by user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
