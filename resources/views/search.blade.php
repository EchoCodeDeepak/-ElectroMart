@extends('layouts.app')

@section('title', 'Search Results - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">Search Results</span>
        </nav>
    </div>
</div>

<!-- Search Hero -->
<section class="py-12 bg-gradient-to-r from-primary to-dark">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Search Results</h1>
        <p class="text-gray-300 text-lg">
            @if($results->count() > 0)
            Found {{ $results->count() }} results for "{{ $query }}"
            @else
            No results found for "{{ $query }}"
            @endif
        </p>
    </div>
</section>

<!-- Main Content -->
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        <!-- Search Form -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <form action="{{ route('shop') }}" method="GET" class="flex">
                <input type="text" name="search" placeholder="Search products..."
                    value="{{ $query }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-secondary">
                <button type="submit" class="px-6 py-3 bg-secondary text-white rounded-r-lg hover:bg-blue-700 transition">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <!-- Results -->
        @if($results->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($results as $product)
            <div class="bg-white rounded-lg shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <!-- Product Image -->
                <div class="relative h-48 bg-gray-100 overflow-hidden">
                    <a href="{{ route('product.show', $product->id) }}" class="block h-full">
                        <img src="{{ asset('storage/' . ($product->primary_image ?? $product->image ?? 'images/products/default.png')) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </a>

                    <!-- Stock Badge -->
                    @if($product->stock > 0)
                    <div class="absolute top-3 left-3 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                        In Stock
                    </div>
                    @else
                    <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                        Out of Stock
                    </div>
                    @endif

                    <!-- Wishlist Button -->
                    <button class="absolute top-3 right-3 w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition shadow-md"
                        onclick="toggleWishlist({{ $product->id }})"
                        data-wishlist-btn-{{ $product->id }}>
                        <i class="fas fa-heart"></i>
                    </button>
                </div>

                <!-- Product Details -->
                <div class="p-4">
                    <!-- Category Tag -->
                    <div class="flex items-center gap-2 mb-2">
                        <span class="inline-block bg-secondary/10 text-secondary text-xs font-medium px-3 py-1 rounded-full">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                    </div>

                    <!-- Product Name -->
                    <a href="{{ route('product.show', $product->id) }}" class="block">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 hover:text-secondary transition">
                            {{ $product->name }}
                        </h3>
                    </a>

                    <!-- Product Description -->
                    <p class="text-gray-600 text-xs mb-3 line-clamp-2">
                        {{ Str::limit($product->description, 80) }}
                    </p>

                    <!-- Rating -->
                    <div class="flex items-center gap-1 mb-3">
                        <div class="flex text-yellow-400 text-xs">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="text-gray-500 text-xs ml-1">4.5 (12 reviews)</span>
                    </div>

                    <!-- Price and Action -->
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            @if($product->price)
                            <span class="text-2xl font-bold text-primary">₹{{ number_format($product->price, 2) }}</span>
                            @endif
                        </div>
                        <button class="bg-secondary hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2"
                            onclick="addToCart({{ $product->id }})"
                            {{ $product->stock <= 0 ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart"></i>
                            <span class="hidden sm:inline text-sm">Add</span>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">No Results Found</h3>
            <p class="text-gray-500 mb-6">We couldn't find any products matching "{{ $query }}"</p>
            <a href="{{ route('shop') }}" class="inline-block px-8 py-3 bg-secondary text-white rounded-lg hover:bg-blue-700 transition">
                Browse All Products
            </a>
        </div>
        @endif
    </div>
</section>

<script>
    function toggleWishlist(productId) {
        fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const btn = document.querySelector(`[data-wishlist-btn-${productId}]`);
                    if (btn) {
                        btn.classList.toggle('text-red-500');
                    }
                }
            });
    }

    function addToCart(productId) {
        fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product added to cart!');
                }
            });
    }
</script>
@endsection