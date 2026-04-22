<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Create seller profile if missing
        if (!$user->seller) {
            $user->seller()->create([
                'shop_name' => $user->name . ' Shop',
                'status' => 'active',
            ]);
        }

        return $next($request);
    }
}
