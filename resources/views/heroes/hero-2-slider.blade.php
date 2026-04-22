{{--
    Hero Example 2: Dynamic Banner Slider (Admin Managed)
    Features:
    - Auto-changing banners from database
    - Each slide shows banner content, price, and discount
    - Countdown urgency timer synced with banner end_time
    - Navigation dots
    - Perfect for electronics/gadgets stores
--}}

@php
$banners = \App\Models\HeroBanner::available()->ordered()->get();
$hasBanners = $banners->count() > 0;
@endphp

@if($hasBanners)
<section class="relative bg-gradient-to-r from-orange-50 via-white to-orange-50 overflow-hidden" id="hero-banners">

    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-orange-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-200/30 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 py-6">
        @php
        $firstBannerWithEndTime = $banners->firstWhere('end_time', '!=', null);
        @endphp

        @if($firstBannerWithEndTime)
        <!-- Countdown Timer Banner -->
        <div class="flex justify-center mb-5">
            <div class="bg-red-500 text-white px-6 py-1 rounded-full flex items-center gap-3 shadow-lg animate-pulse">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">Flash Sale Ends In:</span>
                <div class="flex gap-2" id="countdown" data-end-time="{{ $firstBannerWithEndTime->end_time->toISOString() }}">
                    <div class="bg-white/20 px-3 py-1 rounded-lg text-center min-w-[50px]">
                        <div class="text-xl font-bold" id="hours">00</div>
                        <div class="text-xs">HRS</div>
                    </div>
                    <div class="bg-white/20 px-3 py-1 rounded-lg text-center min-w-[50px]">
                        <div class="text-xl font-bold" id="minutes">00</div>
                        <div class="text-xs">MIN</div>
                    </div>
                    <div class="bg-white/20 px-3 py-1 rounded-lg text-center min-w-[50px]">
                        <div class="text-xl font-bold" id="seconds">00</div>
                        <div class="text-xs">SEC</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Product Slider -->
        <div class="relative max-w-6xl mx-auto">

            <!-- Slides Container -->
            <div class="overflow-hidden rounded-3xl" id="product-slider">
                <div class="flex transition-transform duration-700 ease-in-out" id="slider-track">
                    @foreach($banners as $index => $banner)
                    <!-- Slide {{ $index + 1 }} -->
                    <div class="w-full flex-shrink-0" data-banner-id="{{ $banner->id }}">
                        <div class="grid md:grid-cols-2 items-center gap-8 bg-white rounded-3xl p-8 md:p-12 shadow-xl">
                            <div class="order-2 md:order-1">
                                @if($banner->category)
                                <span class="bg-orange-100 text-orange-600 px-4 py-1 rounded-full text-sm font-medium inline-block mb-4">
                                    {{ $banner->category }}
                                </span>
                                @endif

                                <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">{{ $banner->title }}</h2>

                                @if($banner->description)
                                <p class="text-gray-600 mb-6 text-lg">{{ $banner->description }}</p>
                                @endif

                                <div class="flex items-center gap-4 mb-6">
                                    @if($banner->price)
                                    <span class="text-3xl font-bold text-orange-500">₹{{ number_format($banner->price, 2) }}</span>
                                    @endif

                                    @if($banner->old_price)
                                    <span class="text-xl text-gray-400 line-through">₹{{ number_format($banner->old_price, 2) }}</span>
                                    @endif

                                    @if($banner->getDiscountPercent())
                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">{{ $banner->getDiscountPercent() }}% OFF</span>
                                    @endif
                                </div>

                                @php
                                $buttonText = $banner->button_text ?? 'Shop Now';
                                $buttonLink = $banner->button_link ?? ($banner->product_id ? route('product.show', $banner->product_id) : route('shop'));
                                @endphp

                                <a href="{{ $buttonLink }}" class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-xl font-semibold shadow-lg hover:shadow-orange-500/50 transition-all duration-300">
                                    {{ $buttonText }}
                                </a>
                            </div>
                            <div class="order-1 md:order-2 flex justify-center">
                                <div class="relative">
                                    @if($banner->image && file_exists(public_path('storage/' . $banner->image)))
                                    <img src="{{ asset('storage/' . $banner->image) }}"
                                        alt="{{ $banner->title }}"
                                        class="w-64 md:w-80 transform -rotate-6 hover:rotate-0 transition duration-500 drop-shadow-2xl">
                                    @else
                                    <div class="w-64 md:w-80 h-64 md:h-80 bg-gray-200 rounded-3xl flex items-center justify-center">
                                        <i class="fas fa-image text-6xl text-gray-400"></i>
                                    </div>
                                    @endif

                                    @if($banner->badge_text)
                                    <div class="absolute -bottom-4 -right-4 bg-orange-500 text-white px-4 py-2 rounded-xl shadow-lg">
                                        <div class="text-sm font-medium">{{ $banner->badge_text }}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Navigation Dots -->
            <div class="flex justify-center gap-3 mt-8" id="slider-dots">
                @foreach($banners as $index => $banner)
                <button class="w-3 h-3 rounded-full transition-all {{ $index === 0 ? 'bg-orange-500' : 'bg-gray-300 hover:bg-gray-400' }}" data-slide="{{ $index }}"></button>
                @endforeach
            </div>

            <!-- Arrow Navigation -->
            <button class="absolute left-4 top-1/2 -translate-y-1/2 bg-white p-3 rounded-full shadow-lg hover:shadow-xl transition-all hover:scale-110" id="prev-btn">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button class="absolute right-4 top-1/2 -translate-y-1/2 bg-white p-3 rounded-full shadow-lg hover:shadow-xl transition-all hover:scale-110" id="next-btn">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

        </div>
    </div>

    <script>
        (function() {
            // Auto-slide functionality
            let currentSlide = 0;
            const totalSlides = {{ $banners->count() }};
            const track = document.getElementById('slider-track');
            const dots = document.querySelectorAll('#slider-dots button');

            function goToSlide(index) {
                currentSlide = index;
                track.style.transform = 'translateX(-' + (index * 100) + '%)';

                dots.forEach(function(dot, i) {
                    if (i === index) {
                        dot.classList.remove('bg-gray-300');
                        dot.classList.add('bg-orange-500');
                    } else {
                        dot.classList.remove('bg-orange-500');
                        dot.classList.add('bg-gray-300');
                    }
                });
            }

            // Auto-advance slides every 6 seconds
            setInterval(function() {
                currentSlide = (currentSlide + 1) % totalSlides;
                goToSlide(currentSlide);
            }, 6000);

            // Manual navigation
            document.getElementById('prev-btn').addEventListener('click', function() {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                goToSlide(currentSlide);
            });

            document.getElementById('next-btn').addEventListener('click', function() {
                currentSlide = (currentSlide + 1) % totalSlides;
                goToSlide(currentSlide);
            });

            // Dot navigation
            dots.forEach(function(dot, index) {
                dot.addEventListener('click', function() {
                    goToSlide(index);
                });
            });

            // Dynamic Countdown Timer
            var countdownElement = document.getElementById('countdown');
            if (countdownElement) {
                var endTime = new Date(countdownElement.dataset.endTime).getTime();

                function updateCountdown() {
                    var now = new Date().getTime();
                    var distance = endTime - now;

                    if (distance < 0) {
                        document.getElementById('hours').textContent = '00';
                        document.getElementById('minutes').textContent = '00';
                        document.getElementById('seconds').textContent = '00';
                        countdownElement.parentElement.classList.remove('animate-pulse');
                        return;
                    }

                    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById('hours').textContent = String(hours).padStart(2, '0');
                    document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
                    document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            }
        })();
    </script>
</section>
@endif
