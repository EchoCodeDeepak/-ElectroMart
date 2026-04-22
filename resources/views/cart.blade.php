@extends('layouts.app')

@section('title', 'Shopping Cart - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">Shopping Cart</span>
        </nav>
    </div>
</div>

<!-- Cart Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Shopping Cart ({{ $cartItems->count() }} Items)</h1>

        @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                <div class="bg-white rounded-2xl shadow-md p-6 cart-item" data-cart-id="{{ $item->id }}" data-product-price="{{ $item->product->price }}">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="w-full sm:w-32 h-32 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="{{ asset('storage/' . ($item->product->primary_image ?? $item->product->image ?? 'images/products/default.png')) }}" 
                                alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <div>
                                    <a href="{{ route('product.show', $item->product->id) }}" class="font-semibold text-gray-800 mb-1 hover:text-secondary transition">{{ $item->product->name }}</a>
                                    <p class="text-gray-500 text-sm">{{ $item->product->category->name ?? 'Product' }}</p>
                                </div>
                                <button class="text-gray-400 hover:text-red-500 transition remove-cart-btn" data-cart-id="{{ $item->id }}">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex items-center border border-gray-200 rounded-lg">
                                    <button class="px-3 py-2 text-gray-600 hover:text-secondary qty-minus" data-cart-id="{{ $item->id }}">
                                        <i class="fas fa-minus text-sm"></i>
                                    </button>
                                    <input type="text" value="{{ $item->quantity }}" class="w-12 text-center border-none focus:outline-none text-sm qty-input" data-cart-id="{{ $item->id }}" readonly>
                                    <button class="px-3 py-2 text-gray-600 hover:text-secondary qty-plus" data-cart-id="{{ $item->id }}">
                                        <i class="fas fa-plus text-sm"></i>
                                    </button>
                                </div>
                                <div class="text-right">
                                    <div class="text-xl font-bold text-primary item-total">₹{{ number_format($item->product->price * $item->quantity, 2) }}</div>
                                    <div class="text-sm text-gray-400">@ ₹{{ number_format($item->product->price, 2) }} each</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <a href="{{ route('shop') }}" class="inline-flex items-center text-secondary font-medium hover:text-blue-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
                </a>
            </div>

            <!-- Order Summary -->
            <div>
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Order Summary</h2>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold text-gray-800" id="subtotal">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-semibold {{ $shipping == 0 ? 'text-green-600' : 'text-gray-800' }}" id="shipping">
                                {{ $shipping == 0 ? 'FREE' : '₹' . number_format($shipping, 2) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax (10%)</span>
                            <span class="font-semibold text-gray-800" id="tax">₹{{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="border-t pt-4 flex justify-between">
                            <span class="text-lg font-bold text-gray-800">Total</span>
                            <span class="text-lg font-bold text-primary" id="grand-total">₹{{ number_format($grandTotal, 2) }}</span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="flex gap-2">
                            <input type="text" placeholder="Coupon code" class="flex-1 px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary text-sm" id="coupon-code">
                            <button class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-700 transition">Apply</button>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="block w-full bg-secondary hover:bg-blue-700 text-white font-semibold py-4 rounded-xl text-center transition">
                        Proceed to Checkout
                    </a>

                    <button class="w-full mt-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-xl transition clear-cart-btn">
                        Clear Cart
                    </button>

                    <div class="mt-6 flex justify-center gap-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/48px-Visa_Inc._logo.svg.png" alt="Visa" class="h-6">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/48px-Mastercard-logo.svg.png" alt="Mastercard" class="h-6">
                    </div>
                </div>
            </div>
        </div>
        @else
        <!-- Empty Cart -->
        <div class="text-center py-16">
            <div class="mb-6">
                <i class="fas fa-shopping-cart text-6xl text-gray-300"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-600 mb-4">Your cart is empty</h2>
            <p class="text-gray-500 mb-8">Start shopping to add items to your cart!</p>
            <a href="{{ route('shop') }}" class="inline-block bg-secondary hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg transition">
                <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Cart Update Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Quantity Plus Button
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartId = this.getAttribute('data-cart-id');
                const input = document.querySelector(`input.qty-input[data-cart-id="${cartId}"]`);
                const newQty = parseInt(input.value) + 1;
                updateQuantity(cartId, newQty);
            });
        });

        // Quantity Minus Button
        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartId = this.getAttribute('data-cart-id');
                const input = document.querySelector(`input.qty-input[data-cart-id="${cartId}"]`);
                const newQty = Math.max(1, parseInt(input.value) - 1);
                updateQuantity(cartId, newQty);
            });
        });

        // Remove from Cart
        document.querySelectorAll('.remove-cart-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartId = this.getAttribute('data-cart-id');
                removeFromCart(cartId);
            });
        });

        // Clear Cart
        document.querySelector('.clear-cart-btn')?.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your entire cart?')) {
                clearCart();
            }
        });
    });

    function updateQuantity(cartId, quantity) {
        fetch(`/cart/${cartId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            // Update quantity input
            document.querySelector(`input.qty-input[data-cart-id="${cartId}"]`).value = quantity;
            
            // Update item total
            const item = document.querySelector(`.cart-item[data-cart-id="${cartId}"]`);
            const price = parseFloat(item.getAttribute('data-product-price'));
            const itemTotal = price * quantity;
            item.querySelector('.item-total').textContent = '$' + itemTotal.toFixed(2);

            // Update order summary
            updateOrderSummary(data.total, data.shipping, data.tax, data.grandTotal);
        });
    }

    function removeFromCart(cartId) {
        if (confirm('Remove this item from cart?')) {
            fetch(`/cart/${cartId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                // Remove item from DOM
                document.querySelector(`.cart-item[data-cart-id="${cartId}"]`).remove();
                
                // Update counter
                updateCartCount(data.cartCount);
                
                // Show notification
                showNotification('Item removed from cart');

                // Reload if cart is empty
                if (document.querySelectorAll('.cart-item').length === 0) {
                    setTimeout(() => location.reload(), 500);
                }
            });
        }
    }

    function clearCart() {
        fetch('/cart/clear', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            showNotification(data.message);
            location.reload();
        });
    }

    function updateOrderSummary(total, shipping, tax, grandTotal) {
        document.getElementById('subtotal').textContent = '$' + total.toFixed(2);
        document.getElementById('shipping').textContent = shipping === 0 ? 'FREE' : '$' + shipping.toFixed(2);
        document.getElementById('shipping').className = shipping === 0 ? 'font-semibold text-green-600' : 'font-semibold text-gray-800';
        document.getElementById('tax').textContent = '$' + tax.toFixed(2);
        document.getElementById('grand-total').textContent = '$' + grandTotal.toFixed(2);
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
