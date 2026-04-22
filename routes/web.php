<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\AdminSearchController;

// Home Page
Route::get('/', function () {
    $categories = \App\Models\Category::with('products')->get();
    $featured_products = \App\Models\Product::with('category')
        ->orderBy('price', 'desc')
        ->limit(4)
        ->get();
    $all_products_count = \App\Models\Product::count();
    return view('home', compact('categories', 'featured_products', 'all_products_count'));
})->name('home');

// Shop Page - All Categories
Route::get('/shop', [ProductController::class, 'index'])->name('shop');

// Product Details Page - Dynamic
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Live Search API
Route::get('/api/search', [ProductController::class, 'liveSearch'])->name('api.search');

// Search Results Page
Route::get('/search', [ProductController::class, 'search'])->name('search');

// Cart Routes
Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{cart}', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [\App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::get('/api/cart', [\App\Http\Controllers\CartController::class, 'cartItems'])->name('api.cart');
Route::get('/api/cart/count', [\App\Http\Controllers\CartController::class, 'getCount'])->name('cart.count');

// Wishlist Routes
Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/add', [\App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
Route::delete('/wishlist/{wishlist}', [\App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
Route::post('/wishlist/toggle', [\App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::get('/api/wishlist/check/{product}', [\App\Http\Controllers\WishlistController::class, 'check'])->name('wishlist.check');
Route::get('/api/wishlist/count', [\App\Http\Controllers\WishlistController::class, 'getCount'])->name('wishlist.count');

// Notification Routes
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/all', [NotificationController::class, 'showAll'])->name('notifications.all');
    Route::get('/api/notifications/unread', [NotificationController::class, 'unread'])->name('api.notifications.unread');
    Route::get('/api/notifications/count', [NotificationController::class, 'unreadCount'])->name('api.notifications.count');
    Route::post('/api/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('api.notifications.read');
    Route::post('/api/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('api.notifications.read-all');
    Route::delete('/api/notifications/{id}', [NotificationController::class, 'destroy'])->name('api.notifications.destroy');
    Route::delete('/api/notifications/clear-read', [NotificationController::class, 'clearRead'])->name('api.notifications.clear-read');
    Route::delete('/api/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('api.notifications.clear-all');
});

// Checkout Routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [\App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');
});

// Login Page
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');

// Register Page
Route::get('/register', [\App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register');

// Logout
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\AuthController::class, 'profile'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/change-password', [\App\Http\Controllers\AuthController::class, 'showChangePassword'])->name('profile.change-password');
    Route::post('/profile/change-password', [\App\Http\Controllers\AuthController::class, 'changePassword'])->name('profile.change-password.update');
});

// Order Tracking Routes
Route::middleware('auth')->group(function () {
    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [\App\Http\Controllers\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{id}/return', [\App\Http\Controllers\OrderController::class, 'return'])->name('orders.return');
    // Route::get('/api/orders/{id}/tracking', [\App\Http\Controllers\OrderController::class, 'tracking'])->name('orders.tracking');
    Route::get('/orders/{id}/tracking', [\App\Http\Controllers\OrderController::class, 'tracking'])->name('orders.tracking');
});

// About Page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Contact Page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard - requires view dashboard permission
    Route::middleware('has_permission:view dashboard')->get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Roles management - requires role management permissions
    Route::middleware('has_permission:view roles,create role,edit role,delete role')->group(function () {
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        Route::post('/roles/{role}/assign-user', [RoleController::class, 'assignUser'])->name('roles.assignUser');
    });

    // Users management - requires user management permissions
    Route::middleware('has_permission:view users,create user,edit user,delete user')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Product management - requires product management permissions
    Route::middleware('has_permission:view products,create product,edit product,delete product')->resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::middleware('has_permission:view products,create product,edit product,delete product')->group(function () {
        Route::delete('products/{product}/images/{image}', [\App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('products.images.destroy');
        Route::post('products/{product}/images/{image}/primary', [\App\Http\Controllers\Admin\ProductController::class, 'setPrimaryImage'])->name('products.images.primary');
    });

    // Category management - requires category management permissions
    Route::middleware('has_permission:view categories,create category,edit category,delete category')->resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Order management - requires order management permissions
    Route::middleware('has_permission:view orders,update order')->resource('orders', \App\Http\Controllers\Admin\OrderController::class)->except(['create', 'store']);

    // Hero Banner management - requires banner management permissions
    Route::middleware('has_permission:view banner,create banner,edit banner,delete banner')->resource('hero-banners', \App\Http\Controllers\Admin\HeroBannerController::class);
    Route::middleware('has_permission:view banner,create banner,edit banner,delete banner')->group(function () {
        Route::post('hero-banners/{heroBanner}/toggle', [\App\Http\Controllers\Admin\HeroBannerController::class, 'toggleStatus'])->name('hero-banners.toggle');
        Route::post('hero-banners/{heroBanner}/duplicate', [\App\Http\Controllers\Admin\HeroBannerController::class, 'duplicate'])->name('hero-banners.duplicate');
        Route::post('hero-banners/positions', [\App\Http\Controllers\Admin\HeroBannerController::class, 'updatePositions'])->name('hero-banners.positions');
        Route::post('hero-banners/bulk-delete', [\App\Http\Controllers\Admin\HeroBannerController::class, 'bulkDelete'])->name('hero-banners.bulk-delete');
    });

    // Admin Search - requires view dashboard permission (basic admin access)
    Route::middleware('has_permission:view dashboard')->get('/search', [AdminSearchController::class, 'search'])->name('search');

    // Vendor Requests Management - requires vendor request permissions
    Route::middleware('has_permission:view vendor requests,approve vendor requests,reject vendor requests')->group(function () {
        Route::resource('vendor-requests', \App\Http\Controllers\Admin\VendorRequestController::class)->only(['index', 'show']);
        Route::post('vendor-requests/{vendorRequest}/approve', [\App\Http\Controllers\Admin\VendorRequestController::class, 'approve'])->name('vendor-requests.approve');
        Route::post('vendor-requests/{vendorRequest}/reject', [\App\Http\Controllers\Admin\VendorRequestController::class, 'reject'])->name('vendor-requests.reject');
    });
});

// Public Vendor Routes
Route::get('/become-seller', [\App\Http\Controllers\VendorController::class, 'create'])->name('vendor.create');
Route::post('/become-seller', [\App\Http\Controllers\VendorController::class, 'store'])->name('vendor.store');

// ===== PHASE 2: SELLER ROUTES =====
Route::middleware(['auth', \App\Http\Middleware\EnsureSellerAccess::class])->prefix('seller')->name('seller.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Seller\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [\App\Http\Controllers\Seller\DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/dashboard/chart-data', [\App\Http\Controllers\Seller\DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    
    // Products Management
    Route::resource('products', \App\Http\Controllers\Seller\ProductController::class)->middleware('verify.product.ownership');
    Route::delete('products/{product}/images/{image}', [\App\Http\Controllers\Seller\ProductController::class, 'deleteImage'])->name('products.images.destroy')->middleware('verify.product.ownership');
    Route::post('products/{product}/images/{image}/primary', [\App\Http\Controllers\Seller\ProductController::class, 'setPrimaryImage'])->name('products.images.primary')->middleware('verify.product.ownership');
    Route::post('products/{product}/status', [\App\Http\Controllers\Seller\ProductController::class, 'updateStatus'])->name('products.update-status')->middleware('verify.product.ownership');
    
    // Orders Management
    Route::resource('orders', \App\Http\Controllers\Seller\OrderController::class)->only(['index', 'show']);
    Route::post('orders/{order}/status', [\App\Http\Controllers\Seller\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('orders/{order}/invoice', [\App\Http\Controllers\Seller\OrderController::class, 'invoice'])->name('orders.invoice');
    
    // Earnings
    Route::get('earnings', [\App\Http\Controllers\Seller\EarningsController::class, 'index'])->name('earnings.index');
    Route::get('earnings/reports', [\App\Http\Controllers\Seller\EarningsController::class, 'reports'])->name('earnings.reports');
    Route::get('earnings/data', [\App\Http\Controllers\Seller\EarningsController::class, 'getData'])->name('earnings.data');
    
    // Withdrawals
    Route::get('withdrawals', [\App\Http\Controllers\Seller\WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::get('withdrawals/request-form', [\App\Http\Controllers\Seller\WithdrawalController::class, 'requestForm'])->name('withdrawals.request-form');
    Route::post('withdrawals', [\App\Http\Controllers\Seller\WithdrawalController::class, 'store'])->name('withdrawals.store');
    Route::get('withdrawals/{withdrawal}', [\App\Http\Controllers\Seller\WithdrawalController::class, 'show'])->name('withdrawals.show');
    
    // Profile Management
    Route::get('profile', [\App\Http\Controllers\Seller\ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [\App\Http\Controllers\Seller\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile/update', [\App\Http\Controllers\Seller\ProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/bank-details', [\App\Http\Controllers\Seller\ProfileController::class, 'bankDetails'])->name('profile.bank-details');
    Route::post('profile/bank-details', [\App\Http\Controllers\Seller\ProfileController::class, 'updateBankDetails'])->name('profile.update-bank-details');
    Route::get('profile/documents', [\App\Http\Controllers\Seller\ProfileController::class, 'documents'])->name('profile.documents');
    Route::post('profile/documents', [\App\Http\Controllers\Seller\ProfileController::class, 'uploadDocument'])->name('profile.upload-document');
    Route::delete('profile/documents/{document}', [\App\Http\Controllers\Seller\ProfileController::class, 'deleteDocument'])->name('profile.delete-document');
});

// ===== PHASE 2: ADMIN SELLER MANAGEMENT ROUTES =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Product Approval Management
    Route::get('products/pending', [\App\Http\Controllers\Admin\ProductApprovalController::class, 'index'])->name('products.pending');
    Route::get('products/{product}/review', [\App\Http\Controllers\Admin\ProductApprovalController::class, 'show'])->name('products.show');
    Route::post('products/{product}/approve', [\App\Http\Controllers\Admin\ProductApprovalController::class, 'approve'])->name('products.approve');
    Route::post('products/{product}/reject', [\App\Http\Controllers\Admin\ProductApprovalController::class, 'reject'])->name('products.reject');
    
    // Seller Management
    Route::get('sellers', [\App\Http\Controllers\Admin\SellerManagementController::class, 'index'])->name('sellers.index');
    Route::get('sellers/{seller}', [\App\Http\Controllers\Admin\SellerManagementController::class, 'show'])->name('sellers.show');
    Route::get('sellers/{seller}/review', [\App\Http\Controllers\Admin\SellerManagementController::class, 'review'])->name('sellers.review');
    Route::post('sellers/{seller}/verify', [\App\Http\Controllers\Admin\SellerManagementController::class, 'verify'])->name('sellers.verify');
    Route::post('sellers/{seller}/reject', [\App\Http\Controllers\Admin\SellerManagementController::class, 'reject'])->name('sellers.reject');
    Route::post('sellers/{seller}/toggle-status', [\App\Http\Controllers\Admin\SellerManagementController::class, 'toggleStatus'])->name('sellers.toggle-status');
    Route::post('sellers/documents/{document}/approve', [\App\Http\Controllers\Admin\SellerManagementController::class, 'approveDocument'])->name('sellers.documents.approve');
    Route::post('sellers/documents/{document}/reject', [\App\Http\Controllers\Admin\SellerManagementController::class, 'rejectDocument'])->name('sellers.documents.reject');
    
    // Withdrawal Management
    Route::get('withdrawals/pending', [\App\Http\Controllers\Admin\WithdrawalApprovalController::class, 'index'])->name('withdrawals.index');
    Route::get('withdrawals/{withdrawal}', [\App\Http\Controllers\Admin\WithdrawalApprovalController::class, 'show'])->name('withdrawals.show');
    Route::post('withdrawals/{withdrawal}/approve', [\App\Http\Controllers\Admin\WithdrawalApprovalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('withdrawals/{withdrawal}/reject', [\App\Http\Controllers\Admin\WithdrawalApprovalController::class, 'reject'])->name('withdrawals.reject');
});

// Hero Examples Page
Route::get('/heroes', function () {
    return view('heroes.index');
})->name('heroes');

// FAQ Page
Route::get('/faq', function () {
    return view('faq');
})->name('faq');

// Privacy Policy Page
Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');
