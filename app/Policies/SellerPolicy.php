<?php

namespace App\Policies;

use App\Models\SellerProfile;
use App\Models\User;

class SellerPolicy
{
    /**
     * Determine if seller can view their own profile
     */
    public function viewProfile(User $user, SellerProfile $seller): bool
    {
        return $seller->user_id === $user->id || $user->isAdmin();
    }

    /**
     * Determine if seller can edit their own profile
     */
    public function updateProfile(User $user, SellerProfile $seller): bool
    {
        return $seller->user_id === $user->id;
    }

    /**
     * Determine if seller can view their earnings
     */
    public function viewEarnings(User $user, SellerProfile $seller): bool
    {
        return $seller->user_id === $user->id;
    }

    /**
     * Determine if seller can request withdrawal
     */
    public function requestWithdrawal(User $user, SellerProfile $seller): bool
    {
        if ($seller->user_id !== $user->id) {
            return false;
        }

        return $seller->isActive() && $seller->isVerified();
    }

    /**
     * Determine if seller can view their withdrawals
     */
    public function viewWithdrawals(User $user, SellerProfile $seller): bool
    {
        return $seller->user_id === $user->id;
    }

    /**
     * Determine if seller can upload documents
     */
    public function uploadDocuments(User $user, SellerProfile $seller): bool
    {
        return $seller->user_id === $user->id;
    }

    /**
     * Determine if seller can view their orders
     */
    public function viewOrders(User $user, SellerProfile $seller): bool
    {
        return $seller->user_id === $user->id;
    }

    /**
     * Determine if admin can verify seller documents
     */
    public function verifyDocuments(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if admin can approve seller withdrawals
     */
    public function approveWithdrawal(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if admin can suspend/activate seller
     */
    public function toggleSellerStatus(User $user): bool
    {
        return $user->isAdmin();
    }
}
