# 🚀 Phase 2: Controllers & Views Implementation Guide

## Starting Point: Seller Dashboard

The seller dashboard is the entry point for all sellers. Start here!

---

## Step 1: Create DashboardController

Create file: `app/Http/Controllers/Seller/DashboardController.php`

```php
<?php

namespace App\Http\Controllers\Seller;

use App\Models\SellerProfile;
use App\Services\CommissionService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    /**
     * Display seller dashboard
     */
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        $stats = [
            'total_products' => $seller->products()->count(),
            'active_products' => $seller->products()->where('status', 'active')->count(),
            'pending_approval' => $seller->getPendingProductsCount(),
            'total_orders' => $seller->products()
                ->with('orderItems.order')
                ->get()
                ->pluck('orderItems.*.order')
                ->flatten()
                ->unique()
                ->count(),
            'pending_orders' => $seller->products()
                ->whereHasIn('orderItems.order', function ($q) {
                    $q->whereNotIn('status', ['delivered', 'cancelled']);
                })
                ->count(),
            'this_month_earnings' => $seller->getTotalEarningsThisMonth(),
            'available_balance' => $seller->getAvailableBalance(),
            'seller_rating' => $seller->rating,
            'total_reviews' => $seller->total_reviews,
        ];

        // Recent orders
        $recentOrders = $seller->products()
            ->whereHas('orderItems.order')
            ->with('orderItems.order')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('seller.dashboard', compact('seller', 'stats', 'recentOrders'));
    }

    /**
     * Get dashboard data via API (for charts)
     */
    public function getStats(Request $request)
    {
        $seller = auth()->user()->seller;

        return response()->json($this->commissionService->getEarningsSummary($seller));
    }

    /**
     * Get chart data for sales trends
     */
    public function getChartData(Request $request)
    {
        $seller = auth()->user()->seller;
        $days = $request->get('days', 30);
        $from = now()->subDays($days)->startOfDay();
        $to = now()->endOfDay();

        // Sales trend
        $salesTrend = $seller->earnings()
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, SUM(gross_amount) as total')
            ->groupBy('date')
            ->get();

        // Order status breakdown
        $orderStatuses = $seller->products()
            ->with('orderItems.order')
            ->get()
            ->pluck('orderItems.*.order')
            ->flatten()
            ->unique()
            ->countBy('status');

        // Top products
        $topProducts = $seller->products()
            ->with(['orderItems' => function ($q) {
                $q->whereBetween('created_at', [$from, $to]);
            }])
            ->withCount(['orderItems as sales_count' => function ($q) use ($from, $to) {
                $q->whereBetween('created_at', [$from, $to]);
            }])
            ->orderBy('sales_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'sales_trend' => $salesTrend,
            'order_statuses' => $orderStatuses,
            'top_products' => $topProducts,
        ]);
    }
}
```

---

## Step 2: Create Dashboard Blade Template

Create file: `resources/views/seller/dashboard.blade.php`

```blade
@extends('seller.layout')

@section('title', 'Seller Dashboard')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Welcome back, {{ auth()->user()->name }}!</p>
        </div>
        <a href="{{ route('seller.products.create') }}" class="btn-primary">
            <i class="fas fa-plus mr-2"></i> Add New Product
        </a>
    </div>

    <!-- Main Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Products</p>
                        <p class="text-2xl font-bold">{{ $stats['total_products'] }}</p>
                    </div>
                    <i class="fas fa-box text-blue-500 text-3xl opacity-20"></i>
                </div>
                <p class="text-xs text-green-600 mt-2">
                    <i class="fas fa-check-circle"></i>
                    {{ $stats['active_products'] }} active
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Orders</p>
                        <p class="text-2xl font-bold">{{ $stats['total_orders'] }}</p>
                    </div>
                    <i class="fas fa-shopping-cart text-orange-500 text-3xl opacity-20"></i>
                </div>
                <p class="text-xs text-orange-600 mt-2">
                    <i class="fas fa-spinner"></i>
                    {{ $stats['pending_orders'] }} pending
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">This Month's Earnings</p>
                        <p class="text-2xl font-bold">₹{{ number_format($stats['this_month_earnings'], 2) }}</p>
                    </div>
                    <i class="fas fa-rupee-sign text-green-500 text-3xl opacity-20"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Available Balance</p>
                        <p class="text-2xl font-bold">₹{{ number_format($stats['available_balance'], 2) }}</p>
                    </div>
                    <i class="fas fa-wallet text-purple-500 text-3xl opacity-20"></i>
                </div>
                <p class="text-xs">
                    <a href="{{ route('seller.withdrawals.request-form') }}" class="text-purple-600 hover:underline">
                        Request Withdrawal
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- Seller Rating -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8">
        <div class="card">
            <div class="card-body">
                <p class="text-sm text-gray-500 mb-2">Seller Rating</p>
                <div class="flex items-center gap-3">
                    <div class="text-3xl font-bold">{{ $seller->rating }}</div>
                    <div class="flex text-yellow-400">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($seller->rating))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">{{ $seller->total_reviews }} reviews</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <p class="text-sm text-gray-500 mb-2">Pending Approval</p>
                <div class="text-3xl font-bold">{{ $stats['pending_approval'] }}</div>
                <p class="text-xs text-orange-600 mt-2">
                    <a href="{{ route('seller.products.index', ['status' => 'pending']) }}" class="hover:underline">
                        View pending products
                    </a>
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <p class="text-sm text-gray-500 mb-2">Verification Status</p>
                <div class="flex items-center gap-2">
                    @if($seller->isVerified())
                        <span class="badge badge-success">
                            <i class="fas fa-check-circle"></i> Verified
                        </span>
                    @else
                        <span class="badge badge-warning">
                            <i class="fas fa-hourglass"></i> {{ ucfirst($seller->verification_status) }}
                        </span>
                    @endif
                </div>
                @if(!$seller->isVerified())
                    <p class="text-xs text-orange-600 mt-2">
                        <a href="{{ route('seller.profile.documents') }}" class="hover:underline">
                            Complete verification
                        </a>
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Sales Trend Chart -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-lg font-bold mb-4">Sales Trend (Last 30 Days)</h2>
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Order Status Breakdown -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-lg font-bold mb-4">Order Status Breakdown</h2>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-bold">Recent Orders</h2>
            <a href="{{ route('seller.orders.index') }}" class="text-blue-600 hover:underline">View all</a>
        </div>
        <div class="card-body">
            @if($recentOrders->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b">
                            <tr>
                                <th class="text-left py-2">Order ID</th>
                                <th class="text-left py-2">Customer</th>
                                <th class="text-left py-2">Amount</th>
                                <th class="text-left py-2">Status</th>
                                <th class="text-left py-2">Date</th>
                                <th class="text-right py-2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3">{{ $order->id }}</td>
                                    <td class="py-3">{{ $order->user->name }}</td>
                                    <td class="py-3">₹{{ number_format($order->total_amount, 2) }}</td>
                                    <td class="py-3">
                                        <span class="badge badge-{{ $order->status }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="text-right py-3">
                                        <a href="{{ route('seller.orders.show', $order) }}" class="text-blue-600 hover:underline">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-gray-500 py-8">No orders yet</p>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load chart data via API
    fetch('{{ route("seller.chart-data") }}?days=30')
        .then(response => response.json())
        .then(data => {
            // Sales Chart
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: data.sales_trend.map(d => d.date),
                    datasets: [{
                        label: 'Daily Sales',
                        data: data.sales_trend.map(d => d.total),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } }
                }
            });

            // Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(data.order_statuses),
                    datasets: [{
                        data: Object.values(data.order_statuses),
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        });
});
</script>
@endsection
```

---

## Step 3: Create Seller Layout

Create file: `resources/views/seller/layout.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Seller Hub</h2>
            <p class="text-sm text-gray-600">{{ auth()->user()->seller->shop_name ?? 'My Shop' }}</p>
        </div>

        <nav class="p-4">
            <a href="{{ route('seller.dashboard') }}" class="nav-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('seller.products.index') }}" class="nav-link {{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Products
            </a>
            <a href="{{ route('seller.orders.index') }}" class="nav-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
            <a href="{{ route('seller.earnings.index') }}" class="nav-link {{ request()->routeIs('seller.earnings.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Earnings
            </a>
            <a href="{{ route('seller.withdrawals.index') }}" class="nav-link {{ request()->routeIs('seller.withdrawals.*') ? 'active' : '' }}">
                <i class="fas fa-wallet"></i> Withdrawals
            </a>
            <a href="{{ route('seller.profile.show') }}" class="nav-link {{ request()->routeIs('seller.profile.*') ? 'active' : '' }}">
                <i class="fas fa-user"></i> Profile
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-auto">
        <div class="p-8">
            @if ($errors->any())
                <div class="alert alert-error mb-6">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<style>
.nav-link {
    @apply block px-4 py-2 rounded text-gray-700 hover:bg-gray-100 transition mb-2;
}

.nav-link.active {
    @apply bg-blue-500 text-white;
}

.alert-error {
    @apply bg-red-50 border border-red-200 rounded p-4 text-red-800;
}

.alert-success {
    @apply bg-green-50 border border-green-200 rounded p-4 text-green-800;
}
</style>
@endsection
```

---

## Step 4: Register in AuthServiceProvider

Update `app/Providers/AuthServiceProvider.php`:

```php
protected $policies = [
    \App\Models\Product::class => \App\Policies\ProductPolicy::class,
    \App\Models\SellerProfile::class => \App\Policies\SellerPolicy::class,
];
```

---

## Step 5: Register Middleware in Kernel

Update `app/Http/Kernel.php`:

```php
protected $routeMiddleware = [
    // ... existing middleware
    'seller.access' => \App\Http\Middleware\EnsureSellerAccess::class,
    'seller.resource' => \App\Http\Middleware\VerifySellerResourceOwnership::class,
];
```

---

## Step 6: Include Seller Routes

Update `routes/web.php`:

```php
require base_path('routes/seller.php');
```

---

## Testing Checklist

```
✓ Navigate to /seller/dashboard while seller
✓ Dashboard loads with correct stats
✓ Charts render properly
✓ Recent orders display
✓ Navigation links work
✓ Non-sellers redirected to home
✓ Inactive sellers shown error
✓ Stats calculate correctly
✓ All amounts format as currency
```

---

## Next Steps After Dashboard

1. **ProductController** - CRUD operations for products
2. **OrderController** - View & manage seller's orders  
3. **EarningsController** - Show earnings history & reports
4. **WithdrawalController** - Payout requests
5. **ProfileController** - Seller profile management

---

**ETA to Complete Phase 2:** 3-5 days working full-time

Good luck! 🚀
