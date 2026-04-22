@extends('admin.layout')

@section('content')
@php
$currencySymbol = '&#8377;';
$formatGrowth = function ($value) {
return number_format(abs($value), 1);
};
$isSeller = auth()->user()->hasRole('Seller');
$isAdmin = auth()->user()->hasRole('admin');
@endphp

<div class="space-y-8">
    <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-blue-700">
                    @if($isSeller)
                        Seller overview
                    @else
                        Admin overview
                    @endif
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    @if($isSeller)
                        Seller Dashboard
                    @else
                        ElectroMart dashboard
                    @endif
                </h1>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">
                    Welcome back, {{ Auth::user()->name }}.
                    @if($isSeller)
                        Here's a summary of your products and sales performance.
                    @else
                        Here's a real-time summary of sales, customers, orders, and inventory health.
                    @endif
                </p>
            </div>

            @if(!$isSeller)
            <div class="grid w-full gap-3 sm:grid-cols-3 xl:w-auto xl:min-w-[420px]">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">This Month</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{!! $currencySymbol !!}{{ number_format($totalRevenue, 2) }}</p>
                    <p class="mt-1 text-sm text-slate-500">All completed revenue</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">New Customers</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($newCustomersThisMonth) }}</p>
                    <p class="mt-1 text-sm text-slate-500">Joined this month</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Completion</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($orderCompletionRate, 1) }}%</p>
                    <p class="mt-1 text-sm text-slate-500">Orders marked completed</p>
                </div>
            </div>
            @else
            <div class="grid w-full gap-3 sm:grid-cols-3 xl:w-auto xl:min-w-[420px]">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Your Products</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ auth()->user()->products()->count() }}</p>
                    <p class="mt-1 text-sm text-slate-500">Total products listed</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Approved</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ auth()->user()->products()->where('status', 'approved')->count() }}</p>
                    <p class="mt-1 text-sm text-slate-500">Live on platform</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Pending</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ auth()->user()->products()->where('status', 'pending')->count() }}</p>
                    <p class="mt-1 text-sm text-slate-500">Awaiting approval</p>
                </div>
            </div>
            @endif
        </div>
    </section>

    <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Quick Actions</h2>
                <p class="mt-1 text-sm text-slate-500">Frequently used admin shortcuts for faster workflow.</p>
            </div>
            <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                <i class="fas fa-bolt"></i>
                Shortcuts
            </div>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @if($isSeller || auth()->user()->can('create product'))
            <a href="{{ route('admin.products.create') }}" class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-5 shadow-sm transition-all duration-300 hover:border-blue-200 hover:shadow-lg hover:shadow-blue-100/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-sky-600 text-lg text-white shadow-md shadow-blue-200 transition-transform duration-300 group-hover:scale-110">
                    <i class="fas fa-plus"></i>
                </div>
                <span class="text-sm font-semibold text-slate-700 transition-colors group-hover:text-blue-700">Add Product</span>
            </a>
            @endif

            @can('create category')
            <a href="{{ route('admin.categories.create') }}" class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-5 shadow-sm transition-all duration-300 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-100/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-lg text-white shadow-md shadow-emerald-200 transition-transform duration-300 group-hover:scale-110">
                    <i class="fas fa-folder-plus"></i>
                </div>
                <span class="text-sm font-semibold text-slate-700 transition-colors group-hover:text-emerald-700">Add Category</span>
            </a>
            @endcan

            @can('view orders')
            <a href="{{ route('admin.orders.index') }}" class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-5 shadow-sm transition-all duration-300 hover:border-violet-200 hover:shadow-lg hover:shadow-violet-100/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 text-lg text-white shadow-md shadow-violet-200 transition-transform duration-300 group-hover:scale-110">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <span class="text-sm font-semibold text-slate-700 transition-colors group-hover:text-violet-700">Manage Orders</span>
            </a>
            @endcan

            @can('create user')
            <a href="{{ route('admin.users.create') }}" class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-5 shadow-sm transition-all duration-300 hover:border-indigo-200 hover:shadow-lg hover:shadow-indigo-100/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-lg text-white shadow-md shadow-indigo-200 transition-transform duration-300 group-hover:scale-110">
                    <i class="fas fa-user-plus"></i>
                </div>
                <span class="text-sm font-semibold text-slate-700 transition-colors group-hover:text-indigo-700">New User</span>
            </a>
            @endcan

            @can('create role')
            <a href="{{ route('admin.roles.create') }}" class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-5 shadow-sm transition-all duration-300 hover:border-amber-200 hover:shadow-lg hover:shadow-amber-100/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 text-lg text-white shadow-md shadow-amber-200 transition-transform duration-300 group-hover:scale-110">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <span class="text-sm font-semibold text-slate-700 transition-colors group-hover:text-amber-700">New Role</span>
            </a>
            @endcan

            @can('create banner')
            <a href="{{ route('admin.hero-banners.create') }}" class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-5 shadow-sm transition-all duration-300 hover:border-rose-200 hover:shadow-lg hover:shadow-rose-100/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-rose-500 to-pink-600 text-lg text-white shadow-md shadow-rose-200 transition-transform duration-300 group-hover:scale-110">
                    <i class="fas fa-image"></i>
                </div>
                <span class="text-sm font-semibold text-slate-700 transition-colors group-hover:text-rose-700">New Banner</span>
            </a>
            @endcan
        </div>
    </section>

    <section class="grid grid-cols-1 gap-5 md:grid-cols-2 2xl:grid-cols-4">
        @if(!$isSeller)
        @can('view orders')
        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Total Orders</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalOrders) }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $orderGrowth >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        <i class="fas {{ $orderGrowth >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $formatGrowth($orderGrowth) }}% vs last month
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-sky-600 text-xl text-white shadow-lg shadow-blue-200">
                    <i class="fas fa-cart-shopping"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>Pending: {{ number_format($pendingOrders) }}</span>
                <a href="{{ route('admin.orders.index') }}" class="font-semibold text-blue-600 transition hover:text-blue-700">Manage</a>
            </div>
        </div>
        @endcan

        @can('view users')
        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Customers</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalUsers) }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $userGrowth >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        <i class="fas {{ $userGrowth >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $formatGrowth($userGrowth) }}% vs last month
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-xl text-white shadow-lg shadow-indigo-200">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>New this month: {{ number_format($newCustomersThisMonth) }}</span>
                <a href="{{ route('admin.users.index') }}" class="font-semibold text-blue-600 transition hover:text-blue-700">View</a>
            </div>
        </div>
        @endcan

        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Revenue</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{!! $currencySymbol !!}{{ number_format($totalRevenue, 2) }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $revenueGrowth >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        <i class="fas {{ $revenueGrowth >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $formatGrowth($revenueGrowth) }}% vs last month
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-xl text-white shadow-lg shadow-emerald-200">
                    <i class="fas fa-indian-rupee-sign"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>Avg order: {!! $currencySymbol !!}{{ number_format($averageOrderValue, 2) }}</span>
                <span class="font-semibold text-slate-700">{{ number_format($completedOrders) }} completed</span>
            </div>
        </div>

        @can('manage_products')
        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Products</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalProducts) }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $productGrowth >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        <i class="fas {{ $productGrowth >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $formatGrowth($productGrowth) }}% vs last month
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-xl text-white shadow-lg shadow-amber-200">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>{{ number_format($totalCategories) }} categories</span>
                <span class="font-semibold {{ $lowStockProducts > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                    {{ number_format($lowStockProducts) }} low stock
                </span>
            </div>
        </div>
        @endcan
        @else
        <!-- Seller Stats -->
        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Your Products</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{{ auth()->user()->products()->count() }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold bg-blue-50 text-blue-700">
                        <i class="fas fa-box"></i>
                        Total Listed
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-sky-600 text-xl text-white shadow-lg shadow-blue-200">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>Approved: {{ auth()->user()->products()->where('status', 'approved')->count() }}</span>
                <a href="{{ route('admin.products.index') }}" class="font-semibold text-blue-600 transition hover:text-blue-700">Manage</a>
            </div>
        </div>

        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Product Status</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{{ auth()->user()->products()->where('status', 'approved')->count() }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700">
                        <i class="fas fa-check-circle"></i>
                        Approved
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-xl text-white shadow-lg shadow-emerald-200">
                    <i class="fas fa-check"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>Pending: {{ auth()->user()->products()->where('status', 'pending')->count() }}</span>
                <span class="font-semibold text-amber-700">{{ auth()->user()->products()->where('status', 'rejected')->count() }} rejected</span>
            </div>
        </div>

        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Total Sales</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{{ auth()->user()->products()->with('orderItems')->get()->sum(function($product) { return $product->orderItems->sum('quantity'); }) }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold bg-purple-50 text-purple-700">
                        <i class="fas fa-shopping-cart"></i>
                        Units Sold
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-500 to-violet-600 text-xl text-white shadow-lg shadow-purple-200">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>Revenue: {!! $currencySymbol !!}{{ number_format(auth()->user()->products()->with('orderItems')->get()->sum(function($product) { return $product->orderItems->sum(function($item) { return $item->quantity * $item->price; }); }), 2) }}</span>
                <span class="font-semibold text-slate-700">View Analytics</span>
            </div>
        </div>

        <div class="stat-card card-hover rounded-[24px] p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500">Stock Levels</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-900">{{ auth()->user()->products()->sum('stock') }}</h2>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold bg-amber-50 text-amber-700">
                        <i class="fas fa-warehouse"></i>
                        Total Stock
                    </p>
                </div>
                <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-xl text-white shadow-lg shadow-amber-200">
                    <i class="fas fa-cubes"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-500">
                <span>Low stock: {{ auth()->user()->products()->where('stock', '<', 10)->count() }}</span>
                <span class="font-semibold {{ auth()->user()->products()->where('stock', '<', 10)->count() > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                    {{ auth()->user()->products()->where('stock', '<', 10)->count() }} items
                </span>
            </div>
        </div>
        @endif
    </section>

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-[1.6fr,1fr]">
        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Sales performance</h2>
                    <p class="mt-1 text-sm text-slate-500">Daily orders and revenue for the last 7 days.</p>
                </div>
                <div class="inline-flex rounded-full bg-slate-100 p-1 text-xs font-semibold text-slate-600">
                    <span class="rounded-full bg-white px-3 py-1 shadow-sm">Live data</span>
                </div>
            </div>
            <div class="mt-6 h-[320px] sm:h-[360px]">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Revenue by category</h2>
                    <p class="mt-1 text-sm text-slate-500">Top performing categories from completed orders.</p>
                </div>
                <div class="rounded-2xl bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                    Top 5
                </div>
            </div>
            <div class="relative mt-6 h-[320px]">
                <canvas id="revenueChart"></canvas>
                <div id="revenueChartEmpty" class="absolute inset-0 hidden items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 text-center">
                    <div>
                        <i class="fas fa-chart-pie text-3xl text-slate-300"></i>
                        <p class="mt-3 text-sm font-semibold text-slate-700">No category revenue data yet</p>
                        <p class="mt-1 text-xs text-slate-500">Completed orders are needed to display this chart.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-[1.4fr,1fr]">
        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Operational snapshot</h2>
                    <p class="mt-1 text-sm text-slate-500">Quick visibility into fulfillment and catalog health.</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">Open catalog</a>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">Pending orders</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($pendingOrders) }}</p>
                    <p class="mt-2 text-sm text-slate-500">Orders still waiting for processing.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">Low-stock products</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($lowStockProducts) }}</p>
                    <p class="mt-2 text-sm text-slate-500">Products with stock level at or below 10.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">Completed orders</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($completedOrders) }}</p>
                    <p class="mt-2 text-sm text-slate-500">Successfully fulfilled transactions.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">Average order value</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{!! $currencySymbol !!}{{ number_format($averageOrderValue, 2) }}</p>
                    <p class="mt-2 text-sm text-slate-500">Revenue per completed order.</p>
                </div>
            </div>
        </div>

        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Top products</h2>
                    <p class="mt-1 text-sm text-slate-500">Based on total order item count.</p>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                @forelse($topProducts as $index => $product)
                <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-slate-900 text-sm font-bold text-white">
                            {{ $index + 1 }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $product->name }}</p>
                            <p class="text-xs text-slate-500">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-slate-900">{{ number_format($product->order_items_count) }}</p>
                        <p class="text-xs text-slate-500">order items</p>
                    </div>
                </div>
                @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <i class="fas fa-box-open text-3xl text-slate-300"></i>
                    <p class="mt-3 text-sm text-slate-500">No top products data available yet.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Recent orders</h2>
                    <p class="mt-1 text-sm text-slate-500">Latest customer purchases and current statuses.</p>
                </div>
                @can('manage_orders')
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">View all</a>
                @endcan
            </div>

            <div class="mt-6 space-y-3">
                @forelse($recentOrders as $order)
                <div class="table-row rounded-2xl border border-slate-200 p-4">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-slate-900">Order #{{ $order->id }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $order->user->name ?? 'Unknown customer' }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                        <div class="flex items-center gap-3 sm:text-right">
                            <div>
                                <p class="font-semibold text-slate-900">{!! $currencySymbol !!}{{ number_format($order->total_amount, 2) }}</p>
                                <p class="text-xs text-slate-500">Total amount</p>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                    @if($order->status === 'completed') bg-emerald-50 text-emerald-700
                                    @elseif($order->status === 'pending') bg-amber-50 text-amber-700
                                    @elseif($order->status === 'cancelled') bg-rose-50 text-rose-700
                                    @else bg-slate-100 text-slate-700 @endif">
                                {{ ucfirst($order->status ?? 'pending') }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <i class="fas fa-shopping-bag text-3xl text-slate-300"></i>
                    <p class="mt-3 text-sm text-slate-500">No recent orders available.</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Recent users</h2>
                    <p class="mt-1 text-sm text-slate-500">Latest signups and verification status.</p>
                </div>
                @can('view_users')
                <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">View all</a>
                @endcan
            </div>

            <div class="mt-6 space-y-3">
                @forelse($recentUsers as $user)
                <div class="table-row rounded-2xl border border-slate-200 p-4">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-sm font-bold text-white">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-slate-900">{{ $user->name }}</p>
                                <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="sm:text-right">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $user->email_verified_at ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                            </span>
                            <p class="mt-2 text-xs text-slate-400">{{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <i class="fas fa-users text-3xl text-slate-300"></i>
                    <p class="mt-3 text-sm text-slate-500">No recent users available.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Recent activity</h2>
                <p class="mt-1 text-sm text-slate-500">A simple, dynamic feed driven by new orders and signups.</p>
            </div>
            <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                <span class="status-dot inline-block h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                Live updates
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            @forelse($recentOrders->take(3) as $order)
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                        <i class="fas fa-cart-shopping"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-900">New order received</p>
                        <p class="mt-1 text-sm text-slate-500">Order #{{ $order->id }} from {{ $order->user->name ?? 'Unknown customer' }}</p>
                        <p class="mt-2 text-xs text-slate-400">{{ $order->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center lg:col-span-2">
                <i class="fas fa-clock-rotate-left text-3xl text-slate-300"></i>
                <p class="mt-3 text-sm text-slate-500">No recent activity yet.</p>
            </div>
            @endforelse

            @foreach($recentUsers->take(2) as $user)
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-900">New user registered</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $user->name }} created a new account</p>
                        <p class="mt-2 text-xs text-slate-400">{{ $user->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>

<script>
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        const salesData = @json($chartData);

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: salesData.map(item => item.date),
                datasets: [{
                        label: 'Orders',
                        data: salesData.map(item => item.orders),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Revenue',
                        data: salesData.map(item => item.revenue),
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.12)',
                        tension: 0.35,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 10,
                            color: '#475569',
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.18)'
                        },
                        ticks: {
                            color: '#64748b',
                            precision: 0,
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b',
                            callback: function(value) {
                                return 'Rs ' + Number(value).toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b'
                        }
                    }
                }
            }
        });
    }

    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const categoryData = @json($categoryRevenueData);
        const revenueChartEmpty = document.getElementById('revenueChartEmpty');

        if (!categoryData.length || categoryData.every(item => Number(item.revenue) <= 0)) {
            revenueCtx.style.display = 'none';
            if (revenueChartEmpty) {
                revenueChartEmpty.classList.remove('hidden');
                revenueChartEmpty.classList.add('flex');
            }
        } else {
            if (revenueChartEmpty) {
                revenueChartEmpty.classList.add('hidden');
                revenueChartEmpty.classList.remove('flex');
            }

            new Chart(revenueCtx, {
                type: 'doughnut',
                data: {
                    labels: categoryData.map(item => item.name),
                    datasets: [{
                        data: categoryData.map(item => item.revenue),
                        backgroundColor: ['#2563eb', '#0f766e', '#f59e0b', '#7c3aed', '#ec4899'],
                        borderColor: '#ffffff',
                        borderWidth: 4,
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 10,
                                color: '#475569',
                                padding: 16,
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': Rs ' + Number(context.raw).toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }
    }
</script>
@endsection