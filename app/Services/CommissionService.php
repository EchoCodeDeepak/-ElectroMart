<?php

namespace App\Services;

use App\Models\SellerEarning;
use App\Models\SellerProfile;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;

class CommissionService
{
    /**
     * Calculate commission for an order
     */
    public function calculateCommission(Order $order): void
    {
        foreach ($order->orderItems as $orderItem) {
            if (!$orderItem->product->seller_id) {
                continue; // Skip if no seller
            }

            $seller = SellerProfile::where('user_id', $orderItem->product->seller_id)->first();
            if (!$seller) {
                continue;
            }

            $grossAmount = $orderItem->price * $orderItem->quantity;
            $commissionRate = $seller->commission_rate;
            $commissionAmount = $grossAmount * ($commissionRate / 100);
            $netAmount = $grossAmount - $commissionAmount;

            SellerEarning::create([
                'seller_id' => $seller->id,
                'order_id' => $order->id,
                'order_item_id' => $orderItem->id,
                'gross_amount' => $grossAmount,
                'commission_amount' => $commissionAmount,
                'net_amount' => $netAmount,
                'commission_rate' => $commissionRate,
                'status' => 'pending',
            ]);
        }
    }

    /**
     * Get commission amount for a seller and amount
     */
    public function getCommissionAmount($grossAmount, $commissionRate): float
    {
        return $grossAmount * ($commissionRate / 100);
    }

    /**
     * Get net amount after commission
     */
    public function getNetAmount($grossAmount, $commissionRate): float
    {
        $commissionAmount = $this->getCommissionAmount($grossAmount, $commissionRate);
        return $grossAmount - $commissionAmount;
    }

    /**
     * Process earnings when order is delivered
     */
    public function processOrderDeliveryEarnings(Order $order): void
    {
        $order->sellerEarnings()
            ->where('status', 'pending')
            ->update(['status' => 'completed']);
    }

    /**
     * Reverse earnings (for cancelled orders)
     */
    public function reverseOrderEarnings(Order $order): void
    {
        $order->sellerEarnings()
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->update(['status' => 'failed']);
    }

    /**
     * Get total earnings for a seller (completed only)
     */
    public function getTotalEarnings(SellerProfile $seller): float
    {
        return $seller->earnings()
            ->where('status', 'completed')
            ->sum('net_amount');
    }

    /**
     * Get earnings for a date range
     */
    public function getEarningsByDateRange(SellerProfile $seller, $from, $to): float
    {
        return $seller->earnings()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->sum('net_amount');
    }

    /**
     * Get pending earnings (not yet paid out)
     */
    public function getPendingEarnings(SellerProfile $seller): float
    {
        return $seller->earnings()
            ->whereIn('status', ['pending', 'processing'])
            ->sum('net_amount');
    }

    /**
     * Get total commission collected from a seller
     */
    public function getTotalCommissionCollected(SellerProfile $seller): float
    {
        return $seller->earnings()
            ->where('status', 'completed')
            ->sum('commission_amount');
    }

    /**
     * Get admin commission for date range
     */
    public function getAdminCommissionByDateRange($from, $to): float
    {
        return SellerEarning::where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->sum('commission_amount');
    }

    /**
     * Get earnings summary for seller
     */
    public function getEarningsSummary(SellerProfile $seller): array
    {
        return [
            'total_earned' => $this->getTotalEarnings($seller),
            'pending' => $this->getPendingEarnings($seller),
            'month_earnings' => $this->getEarningsByDateRange(
                $seller,
                now()->startOfMonth(),
                now()->endOfMonth()
            ),
            'available_balance' => $seller->getAvailableBalance(),
            'total_withdrawn' => $seller->withdrawals()
                ->where('status', 'completed')
                ->sum('amount'),
            'commission_paid' => $this->getTotalCommissionCollected($seller),
        ];
    }
}
