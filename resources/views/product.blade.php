@extends('layouts.app')

@section('title', $product['name'] . ' - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('shop') }}" class="text-gray-500 hover:text-secondary">Shop</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('shop') }}#{{ $product['categorySlug'] }}" class="text-gray-500 hover:text-secondary">{{ $product['category'] }}</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">{{ $product['name'] }}</span>
        </nav>
    </div>
</div>

<!-- Product Details -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Image Gallery -->
            <div>
                <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-4">
                    <img id="mainImage" src="{{ $product['images'][0] }}" alt="{{ $product['name'] }}" class="w-full h-[400px] lg:h-[500px] object-cover">
                </div>
                <div class="grid grid-cols-4 gap-4">
                    @foreach($product['images'] as $index => $image)
                    <button class="thumb-btn border-2 {{ $index === 0 ? 'border-secondary' : 'border-gray-200' }} rounded-lg overflow-hidden opacity-60 hover:opacity-100 transition" onclick="changeImage(this, '{{ $image }}')">
                        <img src="{{ $image }}" alt="View {{ $index + 1 }}" class="w-full h-20 object-cover">
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Product Info -->
            <div>
                <div class="bg-white rounded-2xl shadow-md p-6 lg:p-8">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="bg-secondary text-white text-xs font-bold px-2 py-1 rounded">NEW</span>
                        @if($product['inStock'])
                        <span class="bg-accent text-white text-xs font-bold px-2 py-1 rounded">IN STOCK</span>
                        @else
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">OUT OF STOCK</span>
                        @endif
                    </div>

                    <p class="text-secondary text-sm font-medium mb-2">{{ $product['subcategory'] }}</p>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">{{ $product['name'] }}</h1>
                    <p class="text-gray-500 mb-4">{{ $product['category'] }}</p>

                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400 text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <=floor($product['rating']))
                                <i class="fas fa-star"></i>
                                @elseif($i - 0.5 <= $product['rating'])
                                    <i class="fas fa-star-half-alt"></i>
                                    @else
                                    <i class="far fa-star"></i>
                                    @endif
                                    @endfor
                        </div>
                        <span class="text-gray-500 text-sm ml-2">({{ $product['reviews'] }} Reviews)</span>
                    </div>

                    <div class="mb-6">
                        <span class="text-3xl font-bold text-primary">₹{{ number_format($product['price'], 2) }}</span>
                        @if($product['price'] < $product['originalPrice'])
                            <span class="text-lg text-gray-400 line-through ml-3">₹{{ number_format($product['originalPrice'], 2) }}</span>
                            <span class="ml-3 bg-red-100 text-red-600 text-sm font-semibold px-2 py-1 rounded">Save ₹{{ number_format($product['originalPrice'] - $product['price'], 2) }}</span>
                            @endif
                    </div>

                    <p class="text-gray-600 mb-6">{{ $product['description'] }}</p>

                    <!-- Key Features -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-800 mb-3">Key Features</h4>
                        <ul class="space-y-2">
                            @foreach($product['features'] as $feature)
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-secondary mr-3"></i>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Quantity & Add to Cart -->
                    <div class="flex flex-col sm:flex-row gap-4 mb-6">
                        <div class="flex items-center border border-gray-200 rounded-lg">
                            <button class="px-4 py-3 text-gray-600 hover:text-secondary transition" onclick="decreaseQty()"><i class="fas fa-minus"></i></button>
                            <input type="text" id="quantity" value="1" class="w-16 text-center border-none focus:outline-none font-semibold">
                            <button class="px-4 py-3 text-gray-600 hover:text-secondary transition" onclick="increaseQty()"><i class="fas fa-plus"></i></button>
                        </div>
                        <button class="flex-1 bg-secondary hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition flex items-center justify-center">
                            <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                        </button>
                        <button class="w-14 h-14 border-2 border-gray-200 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-500 hover:border-red-500 transition">
                            <i class="fas fa-heart text-xl"></i>
                        </button>
                    </div>

                    <!-- Delivery Info -->
                    <div class="border-t border-gray-200 pt-6 space-y-4">
                        <div class="flex items-center text-gray-600"><i class="fas fa-shipping-fast w-6 text-secondary"></i><span>Free shipping on orders over $50</span></div>
                        <div class="flex items-center text-gray-600"><i class="fas fa-undo w-6 text-secondary"></i><span>30-day return policy</span></div>
                        <div class="flex items-center text-gray-600"><i class="fas fa-shield-alt w-6 text-secondary"></i><span>1-year warranty included</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Specifications -->
        <div class="mt-12 bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="text-xl font-bold text-gray-800">Technical Specifications</h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($product['specifications'] as $key => $value)
                <div class="flex justify-between py-3 px-4 bg-gray-50 rounded">
                    <span class="text-gray-500">{{ $key }}</span>
                    <span class="font-semibold text-gray-800">{{ $value }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Related Products -->
        <div class="mt-12">
            <h3 class="text-2xl font-bold text-gray-800 mb-8">More Products in {{ $product['category'] }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(array_slice($categories[$product['categorySlug']]['products'], 0, 4) as $relatedProduct)
                @if($relatedProduct['id'] !== $product['id'])
                <div class="product-card bg-white rounded-2xl shadow-md overflow-hidden transition-all duration-300 group">
                    <div class="relative">
                        <a href="{{ route('product.show', $relatedProduct['id']) }}">
                            <img src="{{ $relatedProduct['images'][0] }}" alt="{{ $relatedProduct['name'] }}" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300">
                        </a>
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition shadow-md">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    <div class="p-5">
                        <p class="text-secondary text-xs font-medium mb-1">{{ $relatedProduct['subcategory'] }}</p>
                        <a href="{{ route('product.show', $relatedProduct['id']) }}">
                            <h3 class="font-semibold text-gray-800 mb-1 group-hover:text-secondary transition line-clamp-2">{{ $relatedProduct['name'] }}</h3>
                        </a>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-lg font-bold text-primary">${{ number_format($relatedProduct['price'], 2) }}</span>
                            </div>
                            <button class="bg-secondary hover:bg-blue-700 text-white w-8 h-8 rounded-lg flex items-center justify-center transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    function changeImage(button, src) {
        document.getElementById('mainImage').src = src;
        document.querySelectorAll('.thumb-btn').forEach(btn => {
            btn.classList.remove('border-secondary');
            btn.classList.add('border-gray-200');
        });
        button.classList.remove('border-gray-200');
        button.classList.add('border-secondary');
    }

    function increaseQty() {
        let qty = parseInt(document.getElementById('quantity').value);
        document.getElementById('quantity').value = qty + 1;
    }

    function decreaseQty() {
        let qty = parseInt(document.getElementById('quantity').value);
        if (qty > 1) document.getElementById('quantity').value = qty - 1;
    }
</script>
@endsection