@extends('layouts.app')

@section('title', 'Checkout - ElectroMart')

@section('content')
@if (session('success'))
<div class="bg-green-500 text-white p-4 rounded-lg mb-6">
    {{ session('success') }}
    @if (session('order_id'))
    <br><small>Order ID: #{{ session('order_id') }}</small>
    @endif
</div>
@endif
@if (session('error'))
<div class="bg-red-500 text-white p-4 rounded-lg mb-6">
    {{ session('error') }}
</div>
@endif
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('cart') }}" class="text-gray-500 hover:text-secondary">Cart</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">Checkout</span>
        </nav>
    </div>
</div>

<!-- Checkout Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Checkout</h1>

        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Contact Info -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6"><i class="fas fa-user text-secondary mr-3"></i> Contact Information</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="email">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full px-4 py-3 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('email') ring-2 ring-red-200 @enderror" placeholder="your@email.com">
                                @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6"><i class="fas fa-shipping-fast text-secondary mr-3"></i> Shipping Address</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="firstName">First Name <span class="text-red-500">*</span></label>
                                <input type="text" id="firstName" name="firstName" value="{{ old('firstName', explode(' ', $user->name ?? '')[0] ?? '') }}" required class="w-full px-4 py-3 border {{ $errors->has('firstName') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('firstName') ring-2 ring-red-200 @enderror">
                                @error('firstName')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="lastName">Last Name <span class="text-red-500">*</span></label>
                                <input type="text" id="lastName" name="lastName" value="{{ old('lastName', explode(' ', $user->name ?? '')[1] ?? '') }}" required class="w-full px-4 py-3 border {{ $errors->has('lastName') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('lastName') ring-2 ring-red-200 @enderror">
                                @error('lastName')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="address">Street Address <span class="text-red-500">*</span></label>
                                <input type="text" id="address" name="address" value="{{ old('address') }}" required class="w-full px-4 py-3 border {{ $errors->has('address') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('address') ring-2 ring-red-200 @enderror">
                                @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="city">City <span class="text-red-500">*</span></label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" required class="w-full px-4 py-3 border {{ $errors->has('city') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('city') ring-2 ring-red-200 @enderror">
                                @error('city')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="zipCode">ZIP Code <span class="text-red-500">*</span></label>
                                <input type="text" id="zipCode" name="zipCode" value="{{ old('zipCode') }}" required class="w-full px-4 py-3 border {{ $errors->has('zipCode') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('zipCode') ring-2 ring-red-200 @enderror">
                                @error('zipCode')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6"><i class="fas fa-credit-card text-secondary mr-3"></i> Payment Method</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="cardNumber">Card Number <span class="text-red-500">*</span></label>
                                <input type="text" id="cardNumber" name="cardNumber" value="{{ old('cardNumber') }}" required class="w-full px-4 py-3 border {{ $errors->has('cardNumber') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('cardNumber') ring-2 ring-red-200 @enderror" placeholder="1234 5678 9012 3456">
                                @error('cardNumber')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="cardName">Name on Card <span class="text-red-500">*</span></label>
                                <input type="text" id="cardName" name="cardName" value="{{ old('cardName') }}" required class="w-full px-4 py-3 border {{ $errors->has('cardName') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('cardName') ring-2 ring-red-200 @enderror">
                                @error('cardName')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2" for="cardExpiry">Expiration Date <span class="text-red-500">*</span></label>
                                    <input type="text" id="cardExpiry" name="cardExpiry" value="{{ old('cardExpiry') }}" required class="w-full px-4 py-3 border {{ $errors->has('cardExpiry') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('cardExpiry') ring-2 ring-red-200 @enderror" placeholder="MM/YY">
                                    @error('cardExpiry')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2" for="cardCVV">CVV <span class="text-red-500">*</span></label>
                                    <input type="text" id="cardCVV" name="cardCVV" value="{{ old('cardCVV') }}" required class="w-full px-4 py-3 border {{ $errors->has('cardCVV') ? 'border-red-500' : 'border-gray-200' }} rounded-lg focus:outline-none focus:border-secondary @error('cardCVV') ring-2 ring-red-200 @enderror" placeholder="123">
                                    @error('cardCVV')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div>
                    <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Order Summary ({{ $cartItems->count() }} Items)</h2>
                        <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">
                            @forelse($cartItems as $item)
                            <div class="flex gap-3 p-2 bg-gray-50 rounded-lg">
                                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    <img src="{{ asset('storage/' . ($item->product->primary_image ?? $item->product->image ?? 'images/products/default.png')) }}"
                                        alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('product.show', $item->product->id) }}" class="font-semibold text-gray-800 text-sm hover:text-secondary truncate block">{{ $item->product->name }}</a>
                                    <div class="flex justify-between mt-1 items-center">
                                        <span class="text-gray-500 text-xs">Qty: {{ $item->quantity }}</span>
                                        <span class="font-semibold text-primary">₹{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">No items in cart</p>
                            @endforelse
                        </div>
                        <div class="border-t pt-4 space-y-3">
                            <div class="flex justify-between text-gray-600"><span>Subtotal</span><span>₹{{ number_format($subtotal, 2) }}</span></div>
                            <div class="flex justify-between text-gray-600"><span>Shipping</span><span class="{{ $shipping == 0 ? 'text-green-600' : 'text-gray-800' }}"> {{ $shipping == 0 ? 'FREE' : '₹' . number_format($shipping, 2) }}</span></div>
                            <div class="flex justify-between text-gray-600"><span>Tax (10%)</span><span>₹{{ number_format($tax, 2) }}</span></div>
                            <div class="border-t pt-3 flex justify-between text-xl font-bold text-gray-900"><span>Total</span><span class="text-primary text-2xl">₹{{ number_format($grandTotal, 2) }}</span></div>
                        </div>
                        <button type="submit" class="w-full bg-secondary hover:bg-blue-700 text-white font-semibold py-4 rounded-xl mt-6 transition">
                            <i class="fas fa-lock mr-2"></i> Place Order Securely
                        </button>
        </form>
    </div>
    </div>
    </div>
    </div>
</section>
@endsection