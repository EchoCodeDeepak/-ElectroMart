{{--
    Hero Example 3: Dark Luxury + Neon Accent (Premium Apple-Style Look)
    Features:
    - Deep black background
    - Big centered product image
    - Minimal text
    - Neon glowing CTA button
    - Spotlight shadow effect
    - Perfect for Apple / Nothing / Sony style premium brands
--}}

<section class="relative bg-black text-white overflow-hidden min-h-screen flex items-center">

    <!-- Ambient Light Effects -->
    <div class="absolute inset-0">
        <!-- Main spotlight from above -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] bg-gradient-to-b from-white/10 to-transparent"></div>

        <!-- Neon glow accents -->
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-cyan-500/20 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-purple-500/20 rounded-full blur-[100px] animate-pulse" style="animation-delay: 1.5s;"></div>

        <!-- Subtle grid pattern -->
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-20 relative z-10">
        <div class="text-center max-w-4xl mx-auto">

            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-5 py-2 rounded-full mb-8">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-gray-300">New Release 2024</span>
            </div>

            <!-- Headline -->
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-bold mb-6 tracking-tight">
                <span class="bg-gradient-to-r from-white via-gray-200 to-gray-400 bg-clip-text text-transparent">
                    Beyond
                </span>
                <span class="bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-500 bg-clip-text text-transparent">
                    Imagination
                </span>
            </h1>

            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-gray-400 mb-4 font-light">
                Experience the future of technology
            </p>
            <p class="text-gray-500 mb-12 max-w-xl mx-auto">
                Premium craftsmanship meets cutting-edge innovation. Designed for those who demand excellence.
            </p>

            <!-- Product Showcase with Spotlight -->
            <div class="relative mb-12">
                <!-- Spotlight effect -->
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent z-10"></div>

                <!-- Main product image -->
                <div class="relative inline-block">
                    <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=600"
                        alt="Premium Smart Watch"
                        class="w-64 md:w-80 lg:w-96 mx-auto drop-shadow-[0_0_50px_rgba(6,182,212,0.3)] hover:drop-shadow-[0_0_80px_rgba(6,182,212,0.5)] transition-all duration-700 transform hover:scale-105">

                    <!-- Floating info card -->
                    <div class="absolute -right-4 md:-right-8 top-1/2 -translate-y-1/2 bg-white/10 backdrop-blur-xl border border-white/20 p-4 rounded-2xl text-left hidden md:block">
                        <div class="text-cyan-400 text-sm mb-1">Starting at</div>
                        <div class="text-2xl font-bold">$799</div>
                        <div class="text-gray-400 text-xs">Free delivery</div>
                    </div>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <!-- Primary Neon CTA -->
                <a href="#" class="group relative px-10 py-4 bg-transparent overflow-hidden rounded-full">
                    <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-cyan-500 via-blue-500 to-purple-600 opacity-80 group-hover:opacity-100 transition-opacity"></div>
                    <div class="absolute inset-0 w-full h-full blur-md bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-500 opacity-50 group-hover:opacity-80 transition-opacity"></div>
                    <span class="relative text-white font-semibold text-lg flex items-center gap-2">
                        Pre-Order Now
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </span>
                </a>

                <!-- Secondary Button -->
                <a href="#" class="px-10 py-4 border border-white/30 rounded-full hover:bg-white/10 transition-all duration-300">
                    <span class="text-white font-medium text-lg">Learn More</span>
                </a>
            </div>

            <!-- Trust Indicators -->
            <div class="flex flex-wrap items-center justify-center gap-8 mt-12 text-gray-500 text-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>2-Year Warranty</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>30-Day Returns</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Free Shipping</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Floating particles animation -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute w-1 h-1 bg-cyan-400/50 rounded-full animate-ping" style="top: 20%; left: 20%;"></div>
        <div class="absolute w-2 h-2 bg-purple-400/30 rounded-full animate-ping" style="top: 60%; left: 80%; animation-delay: 0.5s;"></div>
        <div class="absolute w-1 h-1 bg-blue-400/50 rounded-full animate-ping" style="top: 80%; left: 30%; animation-delay: 1s;"></div>
        <div class="absolute w-1 h-1 bg-cyan-400/30 rounded-full animate-ping" style="top: 40%; left: 70%; animation-delay: 1.5s;"></div>
    </div>

    <!-- Bottom gradient fade -->
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-black to-transparent"></div>
</section>