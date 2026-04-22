@extends('layouts.app')

@section('title', 'Dashboard - ElectroMart')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-home mr-2"></i>Back to Store
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h2>
                    <p class="text-gray-600 mt-1">
                        @if(auth()->user()->hasRole('admin'))
                            Manage your e-commerce platform and oversee all operations.
                        @elseif(auth()->user()->hasRole('Seller'))
                            Manage your products and track your sales performance.
                        @else
                            Access your account features and manage your orders.
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">
                        @if(auth()->user()->hasRole('admin'))
                            Administrator Account
                        @elseif(auth()->user()->hasRole('Seller'))
                            Seller Account
                        @else
                            Customer Account
                        @endif
                    </p>
                    <p class="text-lg font-semibold text-green-600">Active</p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            @if(auth()->user()->hasRole('Seller'))
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-box text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Products</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->products()->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Approved Products</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->products()->where('status', 'approved')->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Pending Products</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->products()->where('status', 'pending')->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-shopping-cart text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Orders</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->products()->with('orderItems')->get()->sum(function($product) { return $product->orderItems->sum('quantity'); }) }}</p>
                        </div>
                    </div>
                </div>
            @elseif(auth()->user()->hasRole('admin'))
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-box text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Products</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Product::count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-users text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Users</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-shopping-cart text-yellow-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Orders</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Order::count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-store text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Active Sellers</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\User::role('Seller')->count() }}</p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Customer stats -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-shopping-cart text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">My Orders</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->orders()->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-heart text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Wishlist Items</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->wishlists()->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-star text-yellow-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Reviews Given</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->reviews()->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-envelope text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Notifications</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->notifications()->count() }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @if(auth()->user()->hasRole('Seller'))
                    <a href="{{ route('seller.products.create') }}"
                       class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <div class="p-2 bg-blue-100 rounded-lg mr-3">
                            <i class="fas fa-plus text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Add New Product</p>
                            <p class="text-sm text-gray-600">List a new product for sale</p>
                        </div>
                    </a>

                    <a href="{{ route('seller.products.index') }}"
                       class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <i class="fas fa-box text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Manage Products</p>
                            <p class="text-sm text-gray-600">View and edit your products</p>
                        </div>
                    </a>

                    <a href="#"
                       class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <div class="p-2 bg-purple-100 rounded-lg mr-3">
                            <i class="fas fa-chart-bar text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Sales Analytics</p>
                            <p class="text-sm text-gray-600">View your sales performance</p>
                        </div>
                    </a>
                @elseif(auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.products.index') }}"
                       class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <div class="p-2 bg-blue-100 rounded-lg mr-3">
                            <i class="fas fa-box text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Manage Products</p>
                            <p class="text-sm text-gray-600">View all products</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                       class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <i class="fas fa-shopping-cart text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Manage Orders</p>
                            <p class="text-sm text-gray-600">View all orders</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <div class="p-2 bg-purple-100 rounded-lg mr-3">
                            <i class="fas fa-users text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Manage Users</p>
                            <p class="text-sm text-gray-600">View all users</p>
                        </div>
                    </a>
                @else
                    <a href="{{ route('orders.index') }}"
                       class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <div class="p-2 bg-blue-100 rounded-lg mr-3">
                            <i class="fas fa-shopping-cart text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">My Orders</p>
                            <p class="text-sm text-gray-600">View your order history</p>
                        </div>
                    </a>

                    <a href="{{ route('wishlist') }}"
                       class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <i class="fas fa-heart text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">My Wishlist</p>
                            <p class="text-sm text-gray-600">View saved items</p>
                        </div>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <div class="p-2 bg-purple-100 rounded-lg mr-3">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">My Profile</p>
                            <p class="text-sm text-gray-600">Update your information</p>
                        </div>
                    </a>
                @endif
            </div>
        </div>

        @if(auth()->user()->hasRole('Seller'))
            <!-- Recent Products -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Your Recent Products</h3>
                    <a href="{{ route('seller.products.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All Products <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                @if(auth()->user()->products()->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach(auth()->user()->products()->latest()->take(6) as $product)
                            <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                 class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</h4>
                                        <p class="text-sm text-gray-500">${{ number_format($product->price, 2) }}</p>
                                        <p class="text-xs text-gray-500">Stock: {{ $product->stock }}</p>
                                        <div class="mt-2">
                                            @if($product->status === 'approved')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                                    Approved
                                                </span>
                                            @elseif($product->status === 'pending')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                                                    Pending Review
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">
                                                    Rejected
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-box text-3xl text-gray-400"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No products yet</h3>
                        <p class="text-gray-600 mb-4">Start selling by adding your first product</p>
                        <a href="{{ route('seller.products.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Add Your First Product
                        </a>
                    </div>
                @endif
            </div>
        @elseif(auth()->user()->hasRole('admin'))
            <!-- Admin Recent Activity -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Recent Activity</h3>
                <div class="space-y-4">
                    <div class="flex items-center space-x-4">
                        <div class="p-2 bg-blue-100 rounded-lg">
                            <i class="fas fa-user-plus text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">New user registered</p>
                            <p class="text-xs text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="p-2 bg-green-100 rounded-lg">
                            <i class="fas fa-shopping-cart text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">New order placed</p>
                            <p class="text-xs text-gray-500">4 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="p-2 bg-yellow-100 rounded-lg">
                            <i class="fas fa-store text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">New seller approved</p>
                            <p class="text-xs text-gray-500">1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Customer Recent Orders -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                    <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All Orders <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                @if(auth()->user()->orders()->count() > 0)
                    <div class="space-y-4">
                        @foreach(auth()->user()->orders()->latest()->take(5) as $order)
                            <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900">Order #{{ $order->id }}</h4>
                                        <p class="text-sm text-gray-500">${{ number_format($order->total_amount, 2) }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold
                                            @if($order->status === 'delivered') text-green-800 bg-green-100
                                            @elseif($order->status === 'shipped') text-blue-800 bg-blue-100
                                            @elseif($order->status === 'processing') text-yellow-800 bg-yellow-100
                                            @else text-gray-800 bg-gray-100 @endif rounded-full">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-shopping-cart text-3xl text-gray-400"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h3>
                        <p class="text-gray-600 mb-4">Start shopping to see your orders here</p>
                        <a href="{{ route('shop') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="fas fa-store mr-2"></i>Start Shopping
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection