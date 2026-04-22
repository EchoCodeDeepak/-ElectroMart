<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SellerProductAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $product = $request->route('product');

        if ($product instanceof Product) {
            $user = auth()->user();
            
            if (!$user->isAdmin() && $product->seller_id !== $user->id) {
                abort(403, 'You are not authorized to access this product.');
            }
        }

        return $next($request);
    }
}
