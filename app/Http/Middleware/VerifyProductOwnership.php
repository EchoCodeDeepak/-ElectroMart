<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyProductOwnership
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $productId = $request->route('product');

        if ($productId && $productId instanceof \App\Models\Product) {
            $product = $productId;
        } else {
            $product = \App\Models\Product::find($productId);
        }

        if ($product) {
            if ($user->isAdmin()) {
                return $next($request);
            }

            if ($user->isSeller() && $product->seller_id === $user->id) {
                return $next($request);
            }

            if ($product->seller_id !== $user->id) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'You do not have permission to access this product'], 403);
                }

                abort(403, 'You do not have permission to access this product.');
            }
        }

        return $next($request);
    }
}