<?php

namespace App\Http\View\Composers;

use App\Models\Cart;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class NavbarComposer
{
    public function compose(View $view): void
    {
        $cartCount = 0;
        $wishlistCount = 0;

        if (Auth::check()) {
            $userId = Auth::id();

            $cartCount = Cache::remember("cart_count_{$userId}", 60, function () use ($userId) {
                return Cart::where('user_id', $userId)->sum('quantity');
            });

            $wishlistCount = Cache::remember("wishlist_count_{$userId}", 60, function () use ($userId) {
                return Wishlist::where('user_id', $userId)->count();
            });
        }

        $view->with([
            'navbar_cart_count' => $cartCount,
            'navbar_wishlist_count' => $wishlistCount,
        ]);
    }
}
