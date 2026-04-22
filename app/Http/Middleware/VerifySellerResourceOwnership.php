<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySellerResourceOwnership
{
    /**
     * Handle an incoming request.
     * Verifies that the seller can only access their own resources
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isSeller()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $sellerProfile = $user->seller;

        // Check product ownership (if product parameter exists)
        if ($request->has('product')) {
            $productId = $request->route('product');
            $product = \App\Models\Product::find($productId);

            if (!$product || $product->seller_id !== $user->id) {
                return response()->json(['error' => 'You do not have access to this product'], 403);
            }
        }

        // Check order ownership (if order parameter exists)
        if ($request->has('order')) {
            $orderId = $request->route('order');
            $order = \App\Models\Order::with('orderItems')->find($orderId);

            if (!$order) {
                return response()->json(['error' => 'Order not found'], 404);
            }

            // Check if any order item belongs to this seller
            $sellerOrderItem = $order->orderItems()
                ->whereHas('product', function ($query) use ($user) {
                    $query->where('seller_id', $user->id);
                })
                ->exists();

            if (!$sellerOrderItem) {
                return response()->json(['error' => 'You do not have access to this order'], 403);
            }
        }

        // Store seller profile in request for use in controllers
        $request->merge(['seller' => $sellerProfile]);

        return $next($request);
    }
}
