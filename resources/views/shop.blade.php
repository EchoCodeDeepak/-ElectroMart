@extends('layouts.app')

@section('title', 'Shop - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">Shop</span>
        </nav>
    </div>
</div>

<!-- Categories Hero -->
<section class="py-12 bg-gradient-to-r from-primary to-dark">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Browse Electronics & Components</h1>
        <p class="text-gray-300 text-lg">Explore our complete catalog of high-quality products</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        <!-- Search and Filter Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <form action="{{ route('shop') }}" method="GET" class="flex">
                        <input type="text" name="search" placeholder="Search products..." 
                            value="{{ request('search') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-secondary">
                        <button type="submit" class="px-6 py-3 bg-secondary text-white rounded-r-lg hover:bg-blue-700 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Category Filter -->
                <div>
                    <select id="category-filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary" onchange="filterByCategory(this.value)">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->products->count() }})
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Sort -->
                <div>
                    <select id="sort-filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary" onchange="sortProducts(this.value)">
                        <option value="newest">Newest First</option>
                        <option value="price-low" {{ request('sort') == 'price-low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price-high" {{ request('sort') == 'price-high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="popular">Most Popular</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Category Overview -->
        <!-- <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse by Category</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                <a href="#category-{{ $category->id }}" class="group">
                    <div class="bg-white rounded-lg shadow-sm p-4 text-center hover:shadow-md transition cursor-pointer">
                        <div class="w-12 h-12 mx-auto mb-3 bg-secondary/10 rounded-full flex items-center justify-center group-hover:bg-secondary/20 transition">
                            <i class="fas fa-box text-secondary text-lg"></i>
                        </div>
                        <h3 class="font-semibold text-sm text-gray-800 mb-1">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $category->products->count() }} items</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div> -->

        <!-- Products by Category -->
        @forelse($categories as $category)
            @if($category->products->count() > 0)
            <div class="mb-16" id="category-{{ $category->id }}">
                <!-- Category Header -->
                <div class="flex items-center justify-between mb-8 pb-4 border-b-2 border-secondary">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h2>
                        <p class="text-gray-600 mt-1">{{ $category->products->count() }} products available</p>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($category->products as $product)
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
                                    {{ $category->name }}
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
            </div>
            @endif
        @empty
            <div class="text-center py-16">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">No Products Found</h3>
                <p class="text-gray-500">We couldn't find any products matching your search.</p>
                <a href="{{ route('shop') }}" class="inline-block mt-6 px-8 py-3 bg-secondary text-white rounded-lg hover:bg-blue-700 transition">
                    Browse All Products
                </a>
            </div>
        @endforelse
    </div>
</section>

<script>
function filterByCategory(categoryId) {
    if(categoryId) {
        window.location.href = `{{ route('shop') }}?category=${categoryId}`;
    } else {
        window.location.href = `{{ route('shop') }}`;
    }
}

function sortProducts(sortValue) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortValue);
    window.location.href = url.toString();
}
</script>
@endsection