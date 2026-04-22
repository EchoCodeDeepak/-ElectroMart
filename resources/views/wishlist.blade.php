@extends('layouts.app')

@section('title', 'My Wishlist - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">My Wishlist</span>
        </nav>
    </div>
</div>

<!-- Wishlist Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">My Wishlist ({{ $wishlistItems->count() }} Items)</h1>

        @if($wishlistItems->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($wishlistItems as $item)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <!-- Product Image -->
                    <div class="relative h-56 bg-gray-100 overflow-hidden group">
                        <a href="{{ route('product.show', $item->product->id) }}" class="block h-full">
                            <img src="{{ asset('storage/' . ($item->product->primary_image ?? $item->product->image ?? 'images/products/default.png')) }}" 
                                alt="{{ $item->product->name }}" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </a>

                        <!-- Stock Badge -->
                        <div class="absolute top-4 left-4">
                            @if($item->product->stock > 0)
                            <span class="inline-block bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">In Stock</span>
                            @else
                            <span class="inline-block bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">Out of Stock</span>
                            @endif
                        </div>

                        <!-- Remove from Wishlist -->
                        <button class="absolute top-4 right-4 w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition shadow-md remove-wishlist-btn" 
                            data-wishlist-id="{{ $item->id }}" data-product-id="{{ $item->product->id }}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>

                    <!-- Product Details -->
                    <div class="p-5">
                        <!-- Category Tag -->
                        <div class="inline-block bg-secondary/10 text-secondary text-xs font-medium px-3 py-1 rounded-full mb-3">
                            {{ $item->product->category->name ?? 'Product' }}
                        </div>

                        <!-- Name -->
                        <a href="{{ route('product.show', $item->product->id) }}" class="block">
                            <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2 hover:text-secondary transition">{{ $item->product->name }}</h3>
                        </a>

                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex gap-2">
                                <span class="text-lg font-bold text-primary">₹{{ number_format($item->product->price, 2) }}</span>
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <button class="w-full bg-secondary hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition add-to-cart-btn" 
                            data-product-id="{{ $item->product->id }}" 
                            {{ $item->product->stock == 0 ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="mb-6">
                    <i class="fas fa-heart text-6xl text-gray-300"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-600 mb-4">Your wishlist is empty</h2>
                <p class="text-gray-500 mb-8">Start adding items to your wishlist to save them for later!</p>
                <a href="{{ route('shop') }}" class="inline-block bg-secondary hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg transition">
                    <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
                </a>
            </div>
        @endif
    </div>
</section>

<!-- JavaScript for Wishlist Actions -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Remove from Wishlist
        const removeButtons = document.querySelectorAll('.remove-wishlist-btn');
        removeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const wishlistId = this.getAttribute('data-wishlist-id');
                removeFromWishlist(wishlistId);
            });
        });

        // Add to Cart from Wishlist
        const addCartButtons = document.querySelectorAll('.add-to-cart-btn');
        addCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                addToCart(productId, 1);
            });
        });
    });

    function removeFromWishlist(wishlistId) {
        if (confirm('Are you sure you want to remove this item from your wishlist?')) {
            fetch(`/wishlist/${wishlistId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success !== false) {
                    // Remove item from DOM
                    event.target.closest('.bg-white').remove();
                    // Show success message
                    showNotification(data.message || 'Removed from wishlist');
                    // Reload page if wishlist is empty
                    const remaining = document.querySelectorAll('.bg-white.rounded-lg').length;
                    if (remaining === 0) {
                        location.reload();
                    }
                }
            });
        }
    }

    function addToCart(productId, quantity) {
        fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message || 'Added to cart');
                updateCartCount(data.cartCount);
            } else if (data.redirect) {
                window.location.href = data.redirect;
            }
        });
    }

    function updateCartCount(count) {
        const cartBadge = document.querySelector('[data-cart-count]');
        if (cartBadge) {
            cartBadge.textContent = count;
        }
    }

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
        notification.textContent = message;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }
</script>
@endsection
