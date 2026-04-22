<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerActivityLog extends Model
{
    protected $table = 'seller_activity_logs';

    protected $fillable = [
        'seller_id',
        'action',
        'model_type',
        'model_id',
        'changes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    public $timestamps = false;

    /**
     * Get the seller
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class, 'seller_id');
    }

    /**
     * Log an activity for a seller
     */
    public static function logActivity($sellerId, $action, $modelType = null, $modelId = null, $changes = null): void
    {
        self::create([
            'seller_id' => $sellerId,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'changes' => $changes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
