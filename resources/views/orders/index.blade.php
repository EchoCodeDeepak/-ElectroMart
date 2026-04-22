@extends('layouts.app')

@section('title', 'My Orders - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">My Orders</span>
        </nav>
    </div>
</div>

<!-- Orders Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">My Orders</h1>
                <p class="text-gray-600 mt-2">Track and manage your orders</p>
            </div>
        </div>

        <!-- Orders List -->
        @forelse($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6 hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Order Info -->
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            @if($order->orderItems->first()?->product?->image)
                            <img src="{{ asset('storage/' . $order->orderItems->first()->product->image) }}" alt="" class="w-full h-full object-cover rounded-xl">
                            @else
                            <i class="fas fa-box text-gray-400 text-2xl"></i>
                            @endif
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">Order #{{ $order->id }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('M d, Y • h:i A') }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $order->orderItems->count() }} item(s) • ₹{{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                            @if($order->status === 'delivered') bg-green-100 text-green-800
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                            @elseif($order->status === 'returned') bg-yellow-100 text-yellow-800
                            @elseif($order->status === 'shipped') bg-orange-100 text-orange-800
                            @else bg-blue-100 text-blue-800 @endif">
                            @if($order->status === 'delivered')
                            <i class="fas fa-check-circle mr-2"></i>
                            @elseif($order->status === 'cancelled')
                            <i class="fas fa-times-circle mr-2"></i>
                            @elseif($order->status === 'shipped')
                            <i class="fas fa-truck mr-2"></i>
                            @else
                            <i class="fas fa-circle-notch fa-spin mr-2"></i>
                            @endif
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                        <a href="{{ route('orders.show', $order->id) }}" class="px-6 py-2.5 bg-secondary text-white rounded-lg hover:bg-blue-700 transition font-medium">
                            <i class="fas fa-eye mr-2"></i>Track Order
                        </a>
                    </div>
                </div>

                <!-- Progress Bar (for active orders) -->
                @if(!in_array($order->status, ['delivered', 'cancelled', 'returned']))
                <div class="mt-6">
                    <div class="flex justify-between text-xs text-gray-500 mb-2">
                        <span>Placed</span>
                        <span>Shipped</span>
                        <span>Delivered</span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-secondary to-green-500 rounded-full transition-all duration-500" style="width: {{ $order->delivery_progress }}%"></div>
                    </div>
                    @if($order->status !== 'shipped' && $order->status !== 'delivered')
                    <p class="text-sm text-gray-600 mt-2">Expected delivery by {{ $order->estimated_delivery_date }}</p>
                    @endif
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shopping-bag text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">No Orders Yet</h3>
            <p class="text-gray-500 mb-6">You haven't placed any orders yet. Start shopping to see your orders here.</p>
            <a href="{{ route('shop') }}" class="inline-flex items-center px-6 py-3 bg-secondary text-white rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-shopping-cart mr-2"></i>Start Shopping
            </a>
        </div>
        @endforelse

        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</section>
@endsection