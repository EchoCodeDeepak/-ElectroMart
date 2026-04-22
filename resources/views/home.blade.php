@extends('layouts.app')

@section('title', 'ElectroMart - Premium Electronics & Components Store')

@section('content')

<!-- Hero Section with Search -->
<section class=" bg-gradient-to-br from-primary  to-dark relative overflow-hidden">
    {{-- Include Hero 1 --}}
    @include('heroes.hero-2-slider')

</section>

<!-- Featured Categories Section - Carousel -->
<section class="section-block bg-white">
    <div class="site-container">
        <div class="mb-12 text-center">
            <h2 class="mb-3 text-3xl font-bold text-slate-900 md:text-4xl">Shop by Category</h2>
            <p class="mx-auto max-w-2xl text-base text-slate-600 md:text-lg">Find everything you need for your electronics projects</p>
        </div>

        @php
        $categoryIconMap = [
        'Healthcare Industry' => 'fa-kit-medical',
        'Information Technology' => 'fa-laptop-code',
        'Education & Research' => 'fa-graduation-cap',
        'Finance & Banking' => 'fa-building-columns',
        'Manufacturing & Automation' => 'fa-gears',
        'Telecommunications' => 'fa-tower-cell',
        'Agriculture' => 'fa-seedling',
        'Real Estate & Smart Buildings' => 'fa-building',
        'E-commerce & Retail' => 'fa-cart-shopping',
        'Hospitality & Tourism' => 'fa-hotel',
        ];

        $categoryGradients = [
        'from-primary to-slate-800',
        'from-secondary to-blue-700',
        'from-accent to-emerald-700',
        'from-slate-700 to-slate-900',
        'from-blue-700 to-indigo-700',
        'from-emerald-700 to-teal-700',
        ];
        @endphp

        <div class="relative px-1 sm:px-6">
            <div class="swiper categories-swiper">
                <div class="swiper-wrapper pb-2">
                    @forelse($categories as $index => $category)
                    <div class="swiper-slide !h-auto">
                        <a href="{{ route('shop') }}?category={{ $category->id }}" class="group block h-full">
                            <article class="flex h-full min-h-[220px] w-full flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                                <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br {{ $categoryGradients[$index % count($categoryGradients)] }} text-white shadow-md">
                                    <i class="fa-solid {{ $categoryIconMap[$category->name] ?? 'fa-box' }} text-2xl"></i>
                                </div>
                                <h3 class="mb-2 min-h-[3.4rem] max-w-[15rem] text-base font-semibold leading-7 text-slate-900 md:text-lg"
                                    style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                    {{ $category->name }}
                                </h3>
                                <p class="text-sm text-slate-500">{{ $category->products->count() }} items</p>
                            </article>
                        </a>
                    </div>
                    @empty
                    <div class="swiper-slide">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">
                            Categories are currently unavailable.
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>

            <button type="button" class="categories-button-prev absolute left-0 top-1/2 z-10 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-secondary lg:flex" aria-label="Previous categories">
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </button>
            <button type="button" class="categories-button-next absolute right-0 top-1/2 z-10 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-secondary lg:flex" aria-label="Next categories">
                <i class="fa-solid fa-chevron-right text-sm"></i>
            </button>

            <div class="categories-pagination mt-8 flex justify-center"></div>
        </div>
    </div>
</section>

<!-- Swiper JS Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categoriesRoot = document.querySelector('.categories-swiper');
        if (!categoriesRoot) return;

        new Swiper(categoriesRoot, {
            slidesPerView: 1.2,
            spaceBetween: 14,
            loop: false,
            speed: 550,
            grabCursor: true,
            watchSlidesProgress: true,
            autoplay: {
                delay: 3800,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                480: {
                    slidesPerView: 1.7,
                    spaceBetween: 14,
                },
                640: {
                    slidesPerView: 2.2,
                    spaceBetween: 16,
                },
                768: {
                    slidesPerView: 3.1,
                    spaceBetween: 18,
                },
                1024: {
                    slidesPerView: 4.1,
                    spaceBetween: 20,
                },
                1280: {
                    slidesPerView: 5.1,
                    spaceBetween: 20,
                },
                1536: {
                    slidesPerView: 6,
                    spaceBetween: 22,
                },
            },
            navigation: {
                nextEl: '.categories-button-next',
                prevEl: '.categories-button-prev',
            },
            pagination: {
                el: '.categories-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            a11y: {
                enabled: true,
            },
        });
    });
</script>

<!-- Featured Products Section -->
<section id="featured" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-16">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Featured Products</h2>
                <p class="text-gray-600 text-lg">Handpicked bestsellers and new arrivals</p>
            </div>
            <a href="{{ route('shop') }}" class="text-secondary font-semibold hover:text-blue-700 transition flex items-center gap-2">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($featured_products as $product)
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
                            {{ $product->category->name ?? 'Product' }}
                        </span>
                    </div>

                    <!-- Name -->
                    <a href="{{ route('product.show', $product->id) }}" class="block">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 hover:text-secondary transition">
                            {{ $product->name }}
                        </h3>
                    </a>

                    <!-- Description -->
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
            @empty
            <div class="col-span-4 text-center py-12">
                <p class="text-gray-500 text-lg">No featured products available</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose ElectroMart?</h2>
            <p class="text-gray-600 text-lg">The trusted choice for professionals and makers</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-2xl">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">Fast Shipping</h3>
                <p class="text-gray-600">Free shipping on orders over $50. Same-day dispatch available.</p>
            </div>

            <!-- Feature 2 -->
            <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white text-2xl">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">Secure & Safe</h3>
                <p class="text-gray-600">100% secure checkout with SSL encryption and buyer protection.</p>
            </div>

            <!-- Feature 3 -->
            <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center text-white text-2xl">
                    <i class="fas fa-undo"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">Easy Returns</h3>
                <p class="text-gray-600">30-day money-back guarantee. No questions asked.</p>
            </div>

            <!-- Feature 4 -->
            <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center text-white text-2xl">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">Expert Support</h3>
                <p class="text-gray-600">24/7 customer support from electronics experts.</p>
            </div>
        </div>
    </div>
</section>

<!-- Special Offer Banner -->
<section class="py-20 bg-gradient-to-r from-secondary to-blue-700">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left: Text Content -->
            <div class="text-white">
                <div class="inline-block bg-white/20 px-4 py-2 rounded-full text-sm font-medium mb-6 backdrop-blur-md">
                    <i class="fas fa-fire mr-2"></i> Limited Time Offer
                </div>
                <h2 class="text-5xl font-bold mb-6">Special Electronics Bundle Sale</h2>
                <p class="text-xl text-blue-100 mb-8">Get exclusive discounts on starter kits, bulk orders, and our best-selling microcontrollers!</p>

                <div class="flex flex-wrap gap-6 mb-10">
                    <div class="bg-white/20 backdrop-blur-md rounded-lg px-6 py-4">
                        <div class="text-4xl font-bold">30%</div>
                        <div class="text-blue-200 text-sm">Electronics Kits</div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-md rounded-lg px-6 py-4">
                        <div class="text-4xl font-bold">25%</div>
                        <div class="text-blue-200 text-sm">Bulk Orders</div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-md rounded-lg px-6 py-4">
                        <div class="text-4xl font-bold">FREE</div>
                        <div class="text-blue-200 text-sm">Shipping</div>
                    </div>
                </div>

                <a href="{{ route('shop') }}" class="inline-block px-8 py-4 bg-white text-secondary font-bold rounded-lg hover:bg-gray-100 transition transform hover:scale-105">
                    <i class="fas fa-shopping-bag mr-2"></i> Shop Special Offers
                </a>
            </div>

            <!-- Right: Image -->
            <div class="hidden md:block">
                <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&h=500&fit=crop"
                    alt="Special Offer" class="w-full rounded-2xl shadow-2xl">
            </div>
        </div>
    </div>
</section>

<!-- Customer Testimonials -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Trusted by Makers & Engineers</h2>
            <p class="text-gray-600 text-lg">Join thousands of satisfied customers</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition">
                <div class="flex text-yellow-400 text-sm mb-4">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="text-gray-600 mb-6">"Excellent quality components and reliable service. I've been ordering from ElectroMart for 2 years and never had an issue."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold">JD</div>
                    <div class="ml-4">
                        <h4 class="font-semibold text-gray-900">John Davis</h4>
                        <p class="text-gray-500 text-sm">Hardware Engineer</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition">
                <div class="flex text-yellow-400 text-sm mb-4">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="text-gray-600 mb-6">"Fast shipping, great prices, and authentic products. The best online electronics store I've found. Highly recommended!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-400 to-pink-600 flex items-center justify-center text-white font-bold">SL</div>
                    <div class="ml-4">
                        <h4 class="font-semibold text-gray-900">Sarah Lee</h4>
                        <p class="text-gray-500 text-sm">IoT Developer</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition">
                <div class="flex text-yellow-400 text-sm mb-4">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="text-gray-600 mb-6">"Perfect for my projects! Amazing collection of sensors and microcontrollers. The customer support team is super helpful."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white font-bold">MZ</div>
                    <div class="ml-4">
                        <h4 class="font-semibold text-gray-900">Mike Zhang</h4>
                        <p class="text-gray-500 text-sm">Maker & Student</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Signup -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Stay Updated</h2>
            <p class="text-gray-600 text-lg mb-8">Subscribe to get exclusive deals, new product launches, and electronics tips.</p>

            <form class="flex flex-col sm:flex-row gap-4">
                <input type="email" placeholder="Enter your email address"
                    class="flex-1 px-6 py-4 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-secondary">
                <button type="submit" class="px-8 py-4 bg-secondary text-white font-bold rounded-lg hover:bg-blue-700 transition whitespace-nowrap">
                    Subscribe
                </button>
            </form>
            <p class="text-gray-500 text-sm mt-4">We respect your privacy. Unsubscribe at any time.</p>
        </div>
    </div>
</section>

@endsection