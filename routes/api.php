<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;

/*
|--------------------------------------------------------------------------
| API Routes
|-------------------------------------------------------------------------- 
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/global-search', [App\Http\Controllers\Api\ProductController::class, 'globalSearch'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('carts', CartController::class)->shallow();
    Route::delete('carts/clear', [CartController::class, 'clear']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn(Request $request) => $request->user());

    // Products
    Route::apiResource('products', ProductController::class);
    Route::get('/products/{product}/reviews', [ProductController::class, 'reviews']);

    // Orders
    // Route::apiResource('orders', OrderController::class);
    // Route::post('/orders/{order}/pay', [OrderController::class, 'payWithRazorpay']);
});
