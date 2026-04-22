<?php

namespace App\Services;

use App\Models\SellerActivityLog;
use App\Models\SellerProfile;
use Illuminate\Support\Facades\Auth;

class SellerAuditService
{
    /**
     * Log a seller activity
     */
    public static function log(
        SellerProfile $seller,
        string $action,
        ?string $modelType = null,
        ?int $modelId = null,
        ?array $changes = null
    ): void {
        SellerActivityLog::logActivity(
            $seller->id,
            $action,
            $modelType,
            $modelId,
            $changes
        );
    }

    /**
     * Log login activity
     */
    public static function logLogin(SellerProfile $seller): void
    {
        self::log($seller, 'seller_login');
    }

    /**
     * Log product creation
     */
    public static function logProductCreated(SellerProfile $seller, int $productId, array $data): void
    {
        self::log($seller, 'product_created', 'Product', $productId, $data);
    }

    /**
     * Log product update
     */
    public static function logProductUpdated(SellerProfile $seller, int $productId, array $changes): void
    {
        self::log($seller, 'product_updated', 'Product', $productId, $changes);
    }

    /**
     * Log product deletion
     */
    public static function logProductDeleted(SellerProfile $seller, int $productId): void
    {
        self::log($seller, 'product_deleted', 'Product', $productId);
    }

    /**
     * Log order shipped
     */
    public static function logOrderShipped(SellerProfile $seller, int $orderId): void
    {
        self::log($seller, 'order_shipped', 'Order', $orderId);
    }

    /**
     * Log withdrawal requested
     */
    public static function logWithdrawalRequested(SellerProfile $seller, int $withdrawalId, float $amount): void
    {
        self::log($seller, 'withdrawal_requested', 'SellerWithdrawal', $withdrawalId, ['amount' => $amount]);
    }

    /**
     * Log profile updated
     */
    public static function logProfileUpdated(SellerProfile $seller, array $changes): void
    {
        self::log($seller, 'profile_updated', 'SellerProfile', $seller->id, $changes);
    }

    /**
     * Log document uploaded
     */
    public static function logDocumentUploaded(SellerProfile $seller, int $documentId, string $documentType): void
    {
        self::log($seller, 'document_uploaded', 'SellerDocument', $documentId, ['type' => $documentType]);
    }

    /**
     * Get recent activity for seller
     */
    public static function getRecentActivity(SellerProfile $seller, int $limit = 20)
    {
        return $seller->activityLogs()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
