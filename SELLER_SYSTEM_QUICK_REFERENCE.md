# Seller System - Developer Quick Reference

## 🎯 Common Tasks

### Check if User is Seller
```php
if (Auth::user()->isSeller()) {
    // User is seller
}

// Get seller profile
$sellerProfile = Auth::user()->seller;
```

### Get Seller's Products
```php
$seller = Auth::user()->seller;
$products = $seller->products()->approved()->get();
$pendingProducts = $seller->products()->pending()->get();
```

### Calculate Commission
```php
use App\Services\CommissionService;

$commissionService = new CommissionService();

// For entire order
$commissionService->calculateCommission($order);

// Manual calculation
$grossAmount = 1000;
$rate = 10;
$commission = $commissionService->getCommissionAmount($grossAmount, $rate); // 100
$netAmount = $commissionService->getNetAmount($grossAmount, $rate); // 900
```

### Get Seller Earnings
```php
// All completed earnings
$earnings = $seller->earnings()->completed()->sum('net_amount');

// This month
$monthEarnings = $seller->getTotalEarningsThisMonth();

// Available balance for withdrawal
$balance = $seller->getAvailableBalance();
```

### Approve/Reject Product
```php
// Approve
$product->approve(auth()->id()); // Passes approver's user ID

// Reject
$product->reject('Images not clear', auth()->id());
```

### Log Activity
```php
use App\Services\SellerAuditService;

SellerAuditService::logProductCreated($seller, $product->id, [
    'name' => $product->name,
    'price' => $product->price,
]);
```

### Withdrawal Request Flow
```php
// Create withdrawal request
$withdrawal = $seller->withdrawals()->create([
    'amount' => 5000,
    'withdrawal_method' => 'bank_transfer',
    'bank_account_holder' => 'John Doe',
    'bank_account_number' => '1234567890',
    'bank_ifsc_code' => 'SBIN0001234',
]);

// Admin approves
$withdrawal->approve();

// Mark as processing
$withdrawal->markAsProcessing();

// Mark as completed
$withdrawal->markAsCompleted('TXN123456');
```

### Check Seller Permissions
```php
// In controller
$this->authorize('view', $product); // Uses ProductPolicy
$this->authorize('updateProfile', $seller); // Uses SellerPolicy

// In blade
@can('update', $product)
    <a href="{{ route('seller.products.edit', $product) }}">Edit</a>
@endcan
```

### Seller Rating
```php
// Create rating after order delivered
$rating = SellerRating::create([
    'seller_id' => $seller->id,
    'order_id' => $order->id,
    'customer_id' => $order->user_id,
    'rating' => 5,
    'comment' => 'Great seller!',
    'categories' => [
        'communication' => 5,
        'shipping' => 4,
        'product_quality' => 5,
    ],
]);

// Update seller's overall rating
$seller->updateRating();
```

---

## 📊 Query Examples

### Get Top Earning Sellers (This Month)
```php
$topSellers = SellerProfile::with(['earnings' => function($q) {
    $q->where('status', 'completed')
      ->whereMonth('created_at', now()->month);
}])
->get()
->map(function($seller) {
    return [
        'seller' => $seller->shop_name,
        'earnings' => $seller->earnings->sum('net_amount'),
    ];
})
->sortByDesc('earnings')
->take(10);
```

### Get Pending Withdrawal Requests
```php
$pendingWithdrawals = SellerWithdrawal::where('status', 'requested')
    ->with('seller')
    ->orderBy('requested_at', 'desc')
    ->get();
```

### Get Pending Product Approvals
```php
$pendingProducts = Product::pending()
    ->with(['seller', 'category'])
    ->orderBy('created_at', 'asc')
    ->paginate(20);
```

### Get Recent Seller Activity
```php
$activities = SellerActivityLog::where('seller_id', $seller->id)
    ->orderBy('created_at', 'desc')
    ->limit(50)
    ->get();
```

### Calculate Platform Commission (Last 30 Days)
```php
$platformCommission = SellerEarning::where('status', 'completed')
    ->where('created_at', '>=', now()->subDays(30))
    ->sum('commission_amount');
```

---

## 🛠️ Setup Checklist

### 1. Register Policies
In `app/Providers/AuthServiceProvider.php`:
```php
protected $policies = [
    \App\Models\Product::class => \App\Policies\ProductPolicy::class,
    \App\Models\SellerProfile::class => \App\Policies\SellerPolicy::class,
];
```

### 2. Register Middleware
In `app/Http/Kernel.php` (or route registrar):
```php
protected $routeMiddleware = [
    // ...
    'seller.access' => \App\Http\Middleware\EnsureSellerAccess::class,
    'seller.resource' => \App\Http\Middleware\VerifySellerResourceOwnership::class,
];
```

### 3. Load Seller Routes
In `routes/web.php`:
```php
require base_path('routes/seller.php');
// require base_path('routes/admin-seller.php'); // When ready
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Add Seller Permissions (if using Spatie)
```php
// In seeder or permission setup
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Create permissions
Permission::create(['name' => 'access seller dashboard', 'guard_name' => 'web']);
Permission::create(['name' => 'manage own products', 'guard_name' => 'web']);
Permission::create(['name' => 'view own orders', 'guard_name' => 'web']);
Permission::create(['name' => 'request withdrawal', 'guard_name' => 'web']);

// Assign to seller role
$sellerRole = Role::where('name', 'seller')->first();
$sellerRole->syncPermissions([
    'access seller dashboard',
    'manage own products',
    'view own orders',
    'request withdrawal',
]);
```

---

## 🔍 Debugging Tips

### Check Seller Profile
```php
$user = User::find(1);
dd($user->seller); // Should show SellerProfile or null

// If null, create it
$user->seller()->create([
    'shop_name' => 'My Shop',
    'shop_slug' => 'my-shop',
]);
```

### Verify Policy Authorization
```php
// In controller
$this->authorize('update', $product);

// Or manually
if (Gate::denies('update', $product)) {
    abort(403, 'This action is unauthorized.');
}
```

### Check Middleware Application
```php
// Test if middleware is applied
Route::get('/test', function() {
    dd(auth()->user()->seller);
})->middleware('seller.access');
```

### View Seller Earnings
```php
$seller = SellerProfile::find(1);
dd([
    'total' => $seller->earnings()->sum('net_amount'),
    'pending' => $seller->earnings()->where('status', 'pending')->sum('net_amount'),
    'completed' => $seller->earnings()->where('status', 'completed')->sum('net_amount'),
    'available_balance' => $seller->getAvailableBalance(),
]);
```

---

## 📝 Common Patterns

### Protect Seller Route
```php
Route::middleware(['auth', 'seller.access'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
```

### Verify Resource Ownership
```php
public function edit($productId)
{
    $product = Product::findOrFail($productId);
    $this->authorize('update', $product); // Automatic owner check
    
    return view('seller.products.edit', compact('product'));
}
```

### Create with Audit Log
```php
$product = $seller->products()->create($validated);
SellerAuditService::logProductCreated($seller, $product->id, $validated);
```

### Calculate Earnings on Order Delivery
```php
// In order status update to "delivered"
$order->addStatusHistory('delivered');

// Mark earnings as completed
$order->sellerEarnings()->update(['status' => 'completed']);

// Update seller rating
$seller->updateRating();
```

---

## ⚠️ Important Don'ts

❌ **DON'T** forget the seller_id filter
```php
// Bad
Product::where('name', 'like', $search)->get();

// Good
Product::where('seller_id', auth()->id())
    ->where('name', 'like', $search)
    ->get();
```

❌ **DON'T** skip authorization
```php
// Bad
$product = Product::find($id);
$product->update($data); // Anyone could do this

// Good
$this->authorize('update', $product);
$product->update($data);
```

❌ **DON'T** calculate commission on the frontend
```php
// Always calculate on backend where it can be audited
$commissionService->calculateCommission($order);
```

❌ **DON'T** store sensitive data unencrypted
```php
// Bad
$profile->bank_account_number = $request->account;

// Good (use encryption)
$profile->bank_account_number = encrypt($request->account);
```

---

## 🧪 Testing

### Test Seller Access
```php
$seller = User::factory()->create();
$seller->assignRole('seller');
$seller->seller()->create(['shop_name' => 'Test Shop', 'shop_slug' => 'test-shop']);

$this->actingAs($seller)
    ->get(route('seller.dashboard'))
    ->assertStatus(200);
```

### Test Authorization
```php
$seller1 = User::factory()->create();
$seller2 = User::factory()->create();

$product = Product::factory()->create(['seller_id' => $seller1->id]);

$this->actingAs($seller1)->delete(route('products.destroy', $product))->assertStatus(204);
$this->actingAs($seller2)->delete(route('products.destroy', $product))->assertStatus(403);
```

---

## 📚 Database Reference

### seller_profiles
```
id, user_id*, shop_name, shop_slug, description, logo_path, banner_path,
category_id*, city, state, country, phone, rating, total_reviews,
is_verified, verification_status, business_registration_number, tax_id,
commission_rate, is_active, timestamps
```

### seller_earnings
```
id, seller_id*, order_id*, order_item_id*, gross_amount, commission_amount,
net_amount, commission_rate, status, timestamps
```

### seller_withdrawals
```
id, seller_id*, amount, status, bank_account_holder, bank_account_number,
bank_ifsc_code, bank_name, withdrawal_method, transaction_id, rejection_reason,
requested_at, approved_at, completed_at, timestamps
```

### seller_ratings
```
id, seller_id*, order_id*, customer_id*, rating, comment, categories (JSON),
is_verified_purchase, timestamps
```

### seller_documents
```
id, seller_id*, document_type, document_path, document_number, verified_at,
verified_by*, rejection_reason, timestamps
```

### seller_activity_logs
```
id, seller_id*, action, model_type, model_id, changes (JSON),
ip_address, user_agent, created_at
```

---

## 📞 Getting Help

- **Models:** `app/Models/Seller*.php`
- **Services:** `app/Services/*.php`
- **Middleware:** `app/Http/Middleware/`
- **Policies:** `app/Policies/`
- **Routes:** `routes/seller.php`
- **Docs:** `SELLER_SYSTEM_IMPLEMENTATION.md` & `SELLER_SYSTEM_PHASE1_COMPLETE.md`
