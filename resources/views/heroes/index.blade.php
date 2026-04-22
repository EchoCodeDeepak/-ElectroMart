<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Section Examples - ElectroMart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-section {
            margin-bottom: 4rem;
        }

        .hero-label {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            z-index: 50;
        }
    </style>
</head>

<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800">
                    <span class="text-blue-600">Electro</span>Mart
                </h1>
                <nav class="hidden md:flex items-center gap-6">
                    <a href="#hero1" class="text-gray-600 hover:text-blue-600 transition">Glassmorphism</a>
                    <a href="#hero2" class="text-gray-600 hover:text-blue-600 transition">Product Slider</a>
                    <a href="#hero3" class="text-gray-600 hover:text-blue-600 transition">Dark Luxury</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Examples -->
    <main class="container mx-auto px-6 py-12">

        <!-- Introduction -->
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Hero Section Examples</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Choose from these 3 unique hero section designs for your e-commerce website.
                Each design is fully responsive, modern, and conversion-focused.
            </p>
        </div>

        <!-- Hero Example 1: Glassmorphism -->
        <section id="hero1" class="hero-section relative">
            <div class="hero-label">Example 1: Modern Premium (Glassmorphism)</div>
            @include('heroes.hero-1-glassmorphism')
        </section>

        <!-- Divider -->
        <div class="flex items-center justify-center gap-4 my-16">
            <div class="w-20 h-px bg-gray-300"></div>
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
            <div class="w-20 h-px bg-gray-300"></div>
        </div>

        <!-- Hero Example 2: Slider -->
        <section id="hero2" class="hero-section relative">
            <div class="hero-label">Example 2: Animated Product Slider</div>
            @include('heroes.hero-2-slider')
        </section>

        <!-- Divider -->
        <div class="flex items-center justify-center gap-4 my-16">
            <div class="w-20 h-px bg-gray-300"></div>
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
            <div class="w-20 h-px bg-gray-300"></div>
        </div>

        <!-- Hero Example 3: Dark Luxury -->
        <section id="hero3" class="hero-section relative">
            <div class="hero-label">Example 3: Dark Luxury (Apple-Style)</div>
            @include('heroes.hero-3-luxury-neon')
        </section>

        <!-- Summary Section -->
        <div class="bg-white rounded-3xl p-8 md:p-12 mt-16 shadow-lg">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Which Hero Should You Choose?</h3>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Option 1 -->
                <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl">
                    <div class="w-12 h-12 bg-blue-500 text-white rounded-xl flex items-center justify-center mx-auto mb-4 text-xl font-bold">1</div>
                    <h4 class="font-semibold text-gray-800 mb-2">Glassmorphism</h4>
                    <p class="text-gray-600 text-sm">Best for: Tech stores, electronics, modern brands that want a premium yet approachable look.</p>
                    <div class="mt-4 text-xs text-blue-600 font-medium">✓ Trustworthy & Premium</div>
                </div>

                <!-- Option 2 -->
                <div class="text-center p-6 bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl">
                    <div class="w-12 h-12 bg-orange-500 text-white rounded-xl flex items-center justify-center mx-auto mb-4 text-xl font-bold">2</div>
                    <h4 class="font-semibold text-gray-800 mb-2">Product Slider</h4>
                    <p class="text-gray-600 text-sm">Best for: Fashion, multi-product stores, flash sales, and promotional campaigns.</p>
                    <div class="mt-4 text-xs text-orange-600 font-medium">✓ Conversion-Focused</div>
                </div>

                <!-- Option 3 -->
                <div class="text-center p-6 bg-gradient-to-br from-gray-50 to-black/10 rounded-2xl">
                    <div class="w-12 h-12 bg-purple-500 text-white rounded-xl flex items-center justify-center mx-auto mb-4 text-xl font-bold">3</div>
                    <h4 class="font-semibold text-gray-800 mb-2">Dark Luxury</h4>
                    <p class="text-gray-600 text-sm">Best for: High-end brands, luxury products, Apple-style minimal aesthetics.</p>
                    <div class="mt-4 text-xs text-purple-600 font-medium">✓ Unique & Modern</div>
                </div>
            </div>
        </div>

        <!-- AI Prompt Section -->
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-3xl p-8 md:p-12 mt-12 text-white">
            <h3 class="text-2xl font-bold mb-4">🎨 AI Prompt for Custom Hero Generation</h3>
            <p class="text-gray-300 mb-6">Use this prompt with AI tools like Midjourney, DALL-E, or Bolt.new to generate even more unique hero designs:</p>

            <div class="bg-black/30 rounded-xl p-6 border border-white/10">
                <code class="text-green-400 text-sm font-mono block whitespace-pre-wrap">
                    "Create a modern e-commerce hero section design for an electronics store. Style: premium tech brand aesthetic with glassmorphism effects. Color palette: deep navy blue with cyan and purple accent gradients. Layout: split screen with bold headline text on left, 3D product showcase with floating elements on right. Include: glowing CTA button, trust badges, animated background with subtle particle effects. Mood: trustworthy, innovative, cutting-edge. Resolution: 1920x1080, clean vector style, UI/UX design mockup, Figma ready."</code>
            </div>

            <p class="text-gray-400 mt-6 text-sm">
                💡 <strong>Tip:</strong> You can customize this prompt based on your brand colors, products, and specific requirements to generate unique hero designs that match your brand identity.
            </p>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="container mx-auto px-6 text-center">
            <p class="text-gray-400">© 2024 ElectroMart. All hero examples are ready to use.</p>
        </div>
    </footer>

</body>

</html>