<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Determine if the user can view any products (list products)
     */
    public function viewAny(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isSeller()) {
            $sellerProfile = $user->seller;
            return $sellerProfile && $sellerProfile->isActive();
        }

        return false;
    }

    /**
     * Determine if the seller can view the product
     */
    public function view(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isSeller()) {
            return $product->seller_id === $user->id;
        }

        return false;
    }

    /**
     * Determine if the seller can create products
     */
    public function create(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (!$user->isSeller()) {
            return false;
        }

        $sellerProfile = $user->seller;
        if (!$sellerProfile || !$sellerProfile->isActive()) {
            return false;
        }

        return true;
    }

    /**
     * Determine if the seller can update the product
     */
    public function update(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($product->seller_id !== $user->id) {
            return false;
        }

        if ($product->isRejected()) {
            return false;
        }

        $sellerProfile = $user->seller;
        return $sellerProfile && $sellerProfile->isActive();
    }

    /**
     * Determine if the seller can delete the product
     */
    public function delete(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($product->seller_id !== $user->id) {
            return false;
        }

        return $product->isPending() || $product->isRejected();
    }

    /**
     * Determine if seller can view analytics/earnings for this product
     */
    public function viewEarnings(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $product->seller_id === $user->id;
    }

    /**
     * Determine if admin can approve product
     */
    public function approve(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if admin can reject product
     */
    public function reject(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if admin can force-delete any product
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if admin can restore product
     */
    public function restore(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }
}
