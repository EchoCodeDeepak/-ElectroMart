<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Show wishlist page
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $wishlistItems = Wishlist::where('user_id', Auth::id())
            ->with('product')
            ->get();

        return view('wishlist', compact('wishlistItems'));
    }

    // Add to wishlist (AJAX)
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login first', 'redirect' => route('login')], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        // Check if product already in wishlist
        $wishlistItem = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($wishlistItem) {
            // Already in wishlist
            return response()->json([
                'message' => 'Product already in wishlist',
                'success' => false,
            ]);
        }

        // Create new wishlist item
        Wishlist::create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        $wishlistCount = Wishlist::where('user_id', $userId)->count();

        return response()->json([
            'message' => 'Product added to wishlist',
            'wishlistCount' => $wishlistCount,
            'success' => true,
        ]);
    }

    // Remove from wishlist
    public function remove(Wishlist $wishlist)
    {
        if (!Auth::check() || $wishlist->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $wishlist->delete();

        $wishlistCount = Wishlist::where('user_id', Auth::id())->count();

        return response()->json([
            'message' => 'Product removed from wishlist',
            'wishlistCount' => $wishlistCount,
        ]);
    }

    // Toggle wishlist (add if not exist, remove if exists)
    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login first', 'redirect' => route('login')], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        $wishlistItem = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($wishlistItem) {
            // Remove from wishlist
            $wishlistItem->delete();
            $message = 'Removed from wishlist';
            $inWishlist = false;
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
            $message = 'Added to wishlist';
            $inWishlist = true;
        }

        $wishlistCount = Wishlist::where('user_id', $userId)->count();

        return response()->json([
            'message' => $message,
            'wishlistCount' => $wishlistCount,
            'inWishlist' => $inWishlist,
            'success' => true,
        ]);
    }

    // Check if product in wishlist
    public function check($productId)
    {
        if (!Auth::check()) {
            return response()->json(['inWishlist' => false]);
        }

        $inWishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->exists();

        return response()->json(['inWishlist' => $inWishlist]);
    }

    // Get wishlist count for navbar
    public function getCount()
    {
        $count = 0;
        if (Auth::check()) {
            $count = Wishlist::where('user_id', Auth::id())->count();
        }
        return response()->json(['count' => $count]);
    }
}
