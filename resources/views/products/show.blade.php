@extends('layouts.app')

@section('title', $product->name . ' - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('shop') }}" class="text-gray-500 hover:text-secondary">Shop</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('shop') }}?category={{ $product->category_id }}" class="text-gray-500 hover:text-secondary">{{ $product->category->name }}</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">{{ $product->name }}</span>
        </nav>
    </div>
</div>

<!-- Product Detail Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Image Gallery -->
            <div class="space-y-4">
                <!-- Main Image Display -->
                <div class="relative bg-gray-100 rounded-xl overflow-hidden group" id="main-image-container">
                    @php
                    $allImages = $product->images;
                    $displayImage = $allImages->count() > 0
                        ? $allImages->first()->image_path
                        : ($product->primary_image ?? $product->image ?? 'images/products/default.png');
                    $imageCount = $allImages->count();
                    $hasImages = $imageCount > 0;
                    @endphp

                    <img src="{{ asset('storage/' . $displayImage) }}"
                        alt="{{ $product->name }}"
                        class="w-full h-[500px] object-cover cursor-zoom-in transition-transform duration-300 hover:scale-105"
                        id="main-image"
                        data-current-index="0">

                    <!-- Image Counter Badge -->
                    <div class="absolute top-4 right-4 bg-black/60 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm font-medium flex items-center gap-2">
                        <i class="fas fa-images"></i>
                        <span id="image-counter">1 / {{ $imageCount > 0 ? $imageCount : 1 }}</span>
                    </div>

                    <!-- Navigation Arrows -->
                    <button onclick="prevImage()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/90 backdrop-blur-sm rounded-full shadow-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-white hover:scale-110 z-10" id="prev-btn">
                        <i class="fas fa-chevron-left text-gray-800 text-lg"></i>
                    </button>
                    <button onclick="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/90 backdrop-blur-sm rounded-full shadow-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-white hover:scale-110 z-10" id="next-btn">
                        <i class="fas fa-chevron-right text-gray-800 text-lg"></i>
                    </button>

                    <!-- Zoom Hint -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-black/60 backdrop-blur-sm text-white px-4 py-2 rounded-full text-xs font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center gap-2">
                        <i class="fas fa-search-plus"></i>
                        <span>Click to zoom</span>
                    </div>
                </div>

                <!-- Thumbnail Gallery -->
                @if($hasImages)
                <div class="relative">
                    <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide" id="thumbnail-container">
                        @foreach($allImages as $index => $image)
                        <button onclick="setMainImage({{ $index }})"
                            class="flex-shrink-0 w-24 h-24 rounded-lg overflow-hidden border-2 transition-all duration-200 hover:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/50 thumbnail-btn {{ $index === 0 ? 'border-secondary' : 'border-transparent' }}"
                            data-index="{{ $index }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                alt="Product thumbnail {{ $index + 1 }}"
                                class="w-full h-full object-cover">
                            @if($image->is_primary)
                            <span class="absolute top-2 left-2 bg-secondary text-white text-xs px-2 py-0.5 rounded-full">Main</span>
                            @endif
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                <!-- Category Badge -->
                <div class="inline-block bg-secondary/10 text-secondary text-sm font-medium px-4 py-1 rounded-full mb-4">
                    {{ $product->category->name }}
                </div>

                <!-- Title -->
                <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>

                <!-- Rating -->
                <div class="flex items-center gap-2 mb-6">
                    <div class="flex text-yellow-400">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <span class="text-gray-600">({{ rand(50, 500) }} reviews)</span>
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <div class="text-4xl font-bold text-primary mb-2">₹{{ number_format($product->price, 2) }}</div>
                    @if($product->original_price)
                    <div class="text-lg text-gray-400 line-through">₹{{ number_format($product->original_price, 2) }}</div>
                    @endif
                </div>

                <!-- Description -->
                <p class="text-gray-700 mb-8 leading-relaxed">{{ $product->description }}</p>

                <!-- Stock Status -->
                <div class="mb-8">
                    @if($product->stock > 0)
                    <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-lg font-medium">
                        <i class="fas fa-check-circle mr-2"></i> In Stock ({{ $product->stock }} available)
                    </span>
                    @else
                    <span class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-lg font-medium">
                        <i class="fas fa-times-circle mr-2"></i> Out of Stock
                    </span>
                    @endif
                </div>

                <!-- Quantity Selector -->
                <div class="flex items-center gap-4 mb-8">
                    <label class="text-gray-700 font-semibold">Quantity:</label>
                    <div class="flex items-center border border-gray-300 rounded-lg">
                        <button class="px-4 py-2 text-gray-600 hover:text-secondary" onclick="decreaseQty()">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock }}"
                            class="w-16 text-center border-none focus:outline-none text-lg">
                        <button class="px-4 py-2 text-gray-600 hover:text-secondary" onclick="increaseQty()">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col gap-4 mb-8">
                    <button class="w-full bg-secondary hover:bg-blue-700 text-white font-bold py-4 rounded-lg transition add-to-cart-btn"
                        onclick="addToCart({{ $product->id }})"
                        {{ $product->stock == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                    </button>
                    <button class="w-full border-2 border-secondary text-secondary hover:bg-secondary hover:text-white font-bold py-4 rounded-lg transition wishlist-btn"
                        onclick="toggleWishlist({{ $product->id }})">
                        <i class="fas fa-heart mr-2"></i> <span class="wishlist-text">Add to Wishlist</span>
                    </button>
                </div>

                <!-- Product Details -->
                <div class="border-t pt-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">Product Details</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">SKU:</span>
                            <span class="text-gray-800 font-medium">{{ $product->sku ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Category:</span>
                            <span class="text-gray-800 font-medium">{{ $product->category->name }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Stock:</span>
                            <span class="text-gray-800 font-medium">{{ $product->stock }} units</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Images:</span>
                            <span class="text-gray-800 font-medium">{{ $imageCount }} photo{{ $imageCount != 1 ? 's' : '' }} available</span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h4 class="font-semibold text-gray-800 mb-3">Shipping Information</h4>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li><i class="fas fa-truck text-secondary mr-2"></i> Free shipping on orders over ₹500</li>
                        <li><i class="fas fa-undo text-secondary mr-2"></i> 30-day return policy</li>
                        <li><i class="fas fa-shield-alt text-secondary mr-2"></i> 100% authentic & warranty</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts && $relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow overflow-hidden">
                    <div class="relative h-56 bg-gray-100">
                        <a href="{{ route('product.show', $relatedProduct->id) }}" class="block h-full">
                            <img src="{{ asset('storage/' . ($relatedProduct->primary_image ?? $relatedProduct->image ?? 'images/products/default.png')) }}"
                                alt="{{ $relatedProduct->name }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                        </a>
                        @if($relatedProduct->stock > 0)
                        <span class="absolute top-4 left-4 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">In Stock</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $relatedProduct->name }}</h3>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-primary">₹{{ number_format($relatedProduct->price, 2) }}</span>
                            <a href="{{ route('product.show', $relatedProduct->id) }}" class="text-secondary hover:text-blue-700">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Image Lightbox Modal -->
<div id="image-lightbox" class="fixed inset-0 bg-black/95 z-[100] hidden flex items-center justify-center">
    <button onclick="closeLightbox()" class="absolute top-4 right-4 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition-colors z-10">
        <i class="fas fa-times text-white text-xl"></i>
    </button>

    <button onclick="lightboxPrev()" class="absolute left-4 top-1/2 -translate-y-1/2 w-14 h-14 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition-all hover:scale-110 z-10" id="lightbox-prev">
        <i class="fas fa-chevron-left text-white text-2xl"></i>
    </button>

    <button onclick="lightboxNext()" class="absolute right-4 top-1/2 -translate-y-1/2 w-14 h-14 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition-all hover:scale-110 z-10" id="lightbox-next">
        <i class="fas fa-chevron-right text-white text-2xl"></i>
    </button>

    <div class="max-w-5xl max-h-[90vh] px-4">
        <img id="lightbox-image" src="" alt="" class="max-w-full max-h-[80vh] object-contain rounded-lg">
        <div class="text-center mt-4">
            <span id="lightbox-counter" class="text-white/80 text-sm"></span>
        </div>
    </div>

    <!-- Lightbox Thumbnails -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 max-w-full px-4 overflow-x-auto" id="lightbox-thumbnails">
    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .thumbnail-btn {
        position: relative;
    }
</style>

<!-- Scripts -->
<script>
    // Image Gallery Data - Convert Blade data to JavaScript
    const imagesData = @json($allImages->values());
    const images = imagesData.map(img => '/storage/' + img.image_path);
    let currentIndex = 0;
    const totalImages = images.length;

    // Hide navigation buttons if only one image
    if (totalImages <= 1) {
        document.getElementById('prev-btn').style.display = 'none';
        document.getElementById('next-btn').style.display = 'none';
    }

    // Set main image from thumbnail
    function setMainImage(index) {
        currentIndex = index;
        document.getElementById('main-image').src = images[index];
        document.getElementById('main-image').dataset.currentIndex = index;
        document.getElementById('image-counter').textContent = `${index + 1} / ${totalImages}`;

        // Update thumbnail active state
        document.querySelectorAll('.thumbnail-btn').forEach((btn, i) => {
            if (i === index) {
                btn.classList.add('border-secondary');
                btn.classList.remove('border-transparent');
            } else {
                btn.classList.remove('border-secondary');
                btn.classList.add('border-transparent');
            }
        });

        // Scroll thumbnail into view
        const thumbBtn = document.querySelector(`.thumbnail-btn[data-index="${index}"]`);
        if (thumbBtn) {
            thumbBtn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }

    // Navigate to previous image
    function prevImage() {
        if (totalImages <= 1) return;
        currentIndex = (currentIndex - 1 + totalImages) % totalImages;
        setMainImage(currentIndex);
    }

    // Navigate to next image
    function nextImage() {
        if (totalImages <= 1) return;
        currentIndex = (currentIndex + 1) % totalImages;
        setMainImage(currentIndex);
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (document.getElementById('image-lightbox').classList.contains('hidden')) {
            return;
        }
        if (e.key === 'ArrowLeft') lightboxPrev();
        if (e.key === 'ArrowRight') lightboxNext();
        if (e.key === 'Escape') closeLightbox();
    });

    // Lightbox functions
    function openLightbox(index) {
        currentIndex = index || 0;
        populateLightboxThumbnails();
        setLightboxImage(currentIndex);
        document.getElementById('image-lightbox').classList.remove('hidden');
        document.getElementById('image-lightbox').classList.add('flex');
        document.body.style.overflow = 'hidden';
        
        // Hide prev/next if only one image
        document.getElementById('lightbox-prev').style.display = totalImages <= 1 ? 'none' : 'flex';
        document.getElementById('lightbox-next').style.display = totalImages <= 1 ? 'none' : 'flex';
    }

    function closeLightbox() {
        document.getElementById('image-lightbox').classList.add('hidden');
        document.getElementById('image-lightbox').classList.remove('flex');
        document.body.style.overflow = '';
    }

    function populateLightboxThumbnails() {
        const container = document.getElementById('lightbox-thumbnails');
        container.innerHTML = '';
        images.forEach((img, i) => {
            const btn = document.createElement('button');
            btn.className = `lightbox-thumb flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 transition-all duration-200 hover:border-white ${i === 0 ? 'border-white' : 'border-transparent opacity-60 hover:opacity-100'}`;
            btn.setAttribute('data-index', i);
            btn.innerHTML = `<img src="${img}" alt="" class="w-full h-full object-cover">`;
            btn.onclick = () => setLightboxImage(i);
            container.appendChild(btn);
        });
    }

    function setLightboxImage(index) {
        currentIndex = index;
        document.getElementById('lightbox-image').src = images[index];
        document.getElementById('lightbox-counter').textContent = `${index + 1} of ${totalImages}`;

        // Update lightbox thumbnail active state
        document.querySelectorAll('.lightbox-thumb').forEach((thumb, i) => {
            if (i === index) {
                thumb.classList.add('border-white');
                thumb.classList.remove('border-transparent', 'opacity-60');
            } else {
                thumb.classList.remove('border-white');
                thumb.classList.add('border-transparent', 'opacity-60');
            }
        });
    }

    function lightboxPrev() {
        if (totalImages <= 1) return;
        setLightboxImage((currentIndex - 1 + totalImages) % totalImages);
    }

    function lightboxNext() {
        if (totalImages <= 1) return;
        setLightboxImage((currentIndex + 1) % totalImages);
    }

    // Click main image to open lightbox
    document.getElementById('main-image').addEventListener('click', function() {
        openLightbox(parseInt(this.dataset.currentIndex) || 0);
    });

    // Close lightbox when clicking outside image
    document.getElementById('image-lightbox').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLightbox();
        }
    });

    function increaseQty() {
        const max = document.getElementById('quantity').max;
        const current = parseInt(document.getElementById('quantity').value);
        if (current < parseInt(max)) {
            document.getElementById('quantity').value = current + 1;
        }
    }

    function decreaseQty() {
        const current = parseInt(document.getElementById('quantity').value);
        if (current > 1) {
            document.getElementById('quantity').value = current - 1;
        }
    }

    function addToCart(productId) {
        const quantity = parseInt(document.getElementById('quantity').value);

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
                    showNotification('✓ ' + data.message, 'success');
                    updateCartCount(data.cartCount);
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    showNotification('Error: ' + data.message, 'error');
                }
            });
    }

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
                    updateWishlistUI(data.inWishlist);
                    showNotification('✓ ' + data.message, 'success');
                    updateWishlistCount(data.wishlistCount);
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                }
            });
    }

    function updateWishlistUI(inWishlist) {
        const btn = document.querySelector('.wishlist-btn');
        const text = document.querySelector('.wishlist-text');
        if (inWishlist) {
            btn.classList.add('bg-secondary', 'text-white');
            text.textContent = 'Remove from Wishlist';
        } else {
            btn.classList.remove('bg-secondary', 'text-white');
            text.textText = 'Add to Wishlist';
        }
    }

    function updateCartCount(count) {
        const count_badge = document.querySelector('[data-cart-count]');
        if (count_badge) count_badge.textContent = count;
    }

    function updateWishlistCount(count) {
        const count_badge = document.querySelector('[data-wishlist-count]');
        if (count_badge) count_badge.textContent = count;
    }

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
        notification.textContent = message;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }

    // Check if product is in wishlist on page load
    document.addEventListener('DOMContentLoaded', function() {
        const productId = {{ $product->id }};
        fetch(`/api/wishlist/check/${productId}`)
            .then(response => response.json())
            .then(data => {
                if (data.inWishlist) {
                    document.querySelector('.wishlist-btn').classList.add('bg-secondary', 'text-white');
                    document.querySelector('.wishlist-text').textContent = 'Remove from Wishlist';
                }
            });
    });
</script>
@endsection
