<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Seller\DashboardController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\OrderController;
use App\Http\Controllers\Seller\WithdrawalController;
use App\Http\Controllers\Seller\ProfileController;
use App\Http\Controllers\Seller\EarningsController;

/**
 * Seller Routes
 * All routes require seller role and verified seller profile
 */
Route::middleware(['auth', 'seller.access'])->prefix('seller')->name('seller.')->group(function () {
    
    /**
     * Dashboard & Analytics
     */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/stats', [DashboardController::class, 'getStats'])->name('stats');
    Route::get('/api/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('chart-data');

    /**
     * Products Management
     */
    Route::middleware('seller.resource')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        
        // Product images
        Route::post('/products/{product}/images', [ProductController::class, 'uploadImages'])->name('products.images.upload');
        Route::delete('/products/{product}/images/{image}', [ProductController::class, 'deleteImage'])->name('products.images.destroy');
        Route::post('/products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('products.images.primary');
        
        // Product status
        Route::patch('/products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.status');

        /**
         * Orders Management
         */
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
        
        /**
         * Earnings & Analytics
         */
        Route::get('/earnings', [EarningsController::class, 'index'])->name('earnings.index');
        Route::get('/earnings/reports', [EarningsController::class, 'reports'])->name('earnings.reports');
        Route::get('/api/earnings/data', [EarningsController::class, 'getData'])->name('earnings.data');
        
        /**
         * Withdrawals/Payouts
         */
        Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::get('/withdrawals/request', [WithdrawalController::class, 'requestForm'])->name('withdrawals.request-form');
        Route::post('/withdrawals/request', [WithdrawalController::class, 'store'])->name('withdrawals.store');
        Route::get('/withdrawals/{withdrawal}', [WithdrawalController::class, 'show'])->name('withdrawals.show');
        
        /**
         * Profile Management
         */
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        
        // Bank details for payouts
        Route::get('/profile/bank-details', [ProfileController::class, 'bankDetails'])->name('profile.bank-details');
        Route::put('/profile/bank-details', [ProfileController::class, 'updateBankDetails'])->name('profile.bank-details.update');
        
        // Documents/Verification
        Route::get('/profile/documents', [ProfileController::class, 'documents'])->name('profile.documents');
        Route::post('/profile/documents', [ProfileController::class, 'uploadDocument'])->name('profile.documents.upload');
        Route::delete('/profile/documents/{document}', [ProfileController::class, 'deleteDocument'])->name('profile.documents.destroy');
    });
});
