<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ElectroMart - Premium Electronics Store')</title>
    <meta name="description" content="@yield('description', 'Shop the latest electronics - mobiles, laptops, headphones, smartwatches and accessories at ElectroMart')">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>

<body data-auth="{{ Auth::check() ? 'true' : 'false' }}">
    <!-- Top Bar -->
    <div class="bg-slate-900 py-2.5 text-sm text-slate-100">
        <div class="site-container flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-2">
                    <i class="fas fa-phone-alt mr-2 text-secondary"></i>
                    <span class="hidden sm:inline">+1 (555) 123-4567</span>
                </span>
                <span class="flex items-center gap-2">
                    <i class="fas fa-envelope mr-2 text-secondary"></i>
                    <span class="hidden sm:inline">support@electromart.com</span>
                </span>
            </div>
            <div class="flex items-center gap-4">
                <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-medium text-emerald-300">
                    <i class="fas fa-fire mr-1"></i> Free shipping on orders above Rs. 2500
                </span>
                <div class="hidden items-center gap-3 md:flex">
                    <a href="#" class="hover:text-secondary transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-secondary transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-secondary transition"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-secondary transition"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Navbar -->
    <nav id="main-navbar" class="navbar-glass navbar-classic navbar-scroll-transition sticky top-0 z-50">
        <div class="site-container">
            <div class="flex h-14 lg:h-[70px] items-center justify-between gap-4 xl:gap-6 pb-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="group flex items-center flex-shrink-0 mr-2">
                    <div class="leading-none">
                        <span class="text-xl lg:text-2xl font-extrabold tracking-tight text-slate-900">
                            Electro
                        </span>
                        <span class="text-xl lg:text-2xl font-extrabold text-secondary">Mart</span>
                    </div>
                </a>

                <!-- Desktop Search -->
                <div class="hidden lg:flex flex-1 max-w-xl xl:max-w-2xl mx-4 xl:mx-8 relative min-w-0">
                    <form action="{{ route('search') }}" method="GET" class="relative w-full group">
                        <input
                            id="search-input"
                            name="q"
                            type="text"
                            placeholder="Search products, brands, categories..."
                            class="search-input pl-12 xl:pl-14 pr-12 xl:pr-14 h-11">
                        <div class="absolute left-4 xl:left-5 top-1/2 -translate-y-1/2 group-focus-within:text-secondary transition-colors">
                            <i class="fas fa-search text-lg xl:text-xl text-gray-400"></i>
                        </div>
                        <!-- <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-secondary hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition">
                            Search
                        </button> -->
                        <div id="search-dropdown" class="absolute top-full left-0 right-0 mt-2 hidden animate-in"></div>
                    </form>
                </div>

                <!-- Right Icons -->
                <div class="flex items-center gap-1 sm:gap-2 lg:gap-3 xl:gap-4 flex-shrink-0 ml-2">
                    <!-- Mobile Search -->
                    <button id="mobile-search-btn" class="icon-hover p-2 text-gray-700 hover:text-secondary lg:hidden">
                        <i class="fas fa-search text-lg"></i>
                    </button>

                    <!-- Desktop Icons (Hidden on Mobile) -->
                    <div class="hidden lg:flex items-center gap-2 xl:gap-3">
                        <!-- Notifications -->
                        <div class="relative" id="notification-dropdown-container">
                            <button onclick="toggleNotificationDropdown()" class="icon-hover relative p-2 xl:p-2.5 text-gray-700 hover:text-secondary rounded-full hover:bg-gray-100 transition" id="notification-btn">
                                <i class="fas fa-bell text-lg xl:text-xl"></i>
                                <span id="notification-badge" class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-medium hidden">0</span>
                            </button>
                            <!-- Notification Dropdown -->
                            <div id="notification-dropdown" class="absolute top-full right-0 mt-2 w-80 xl:w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden opacity-0 invisible transition-all duration-300 transform translate-y-2 z-50">
                                <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-white">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-bold text-gray-900">Notifications</h3>
                                        <button onclick="markAllNotificationsRead()" class="text-xs text-secondary hover:text-blue-700 font-medium">Mark all read</button>
                                    </div>
                                </div>
                                <div id="notification-list" class="max-h-80 overflow-y-auto">
                                    <!-- Notifications will be loaded here -->
                                </div>
                                <div class="p-3 border-t border-gray-100 bg-gray-50">
                                    <a href="/notifications/all" class="block text-center text-sm font-medium text-secondary hover:text-blue-700 transition">
                                        View All Notifications
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Wishlist -->
                        <button id="wishlist-btn" class="icon-hover relative p-2 xl:p-2.5 text-gray-700 hover:text-secondary rounded-full hover:bg-gray-100 transition">
                            <i class="fas fa-heart text-lg xl:text-xl"></i>
                            <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center" data-wishlist-count>
                                {{ $navbar_wishlist_count ?? 0 }}
                            </span>
                        </button>

                        <!-- Cart -->
                        <div class="relative">
                            <button id="cart-btn" class="icon-hover relative p-2 xl:p-2.5 text-gray-700 hover:text-secondary rounded-full hover:bg-gray-100 transition">
                                <i class="fas fa-shopping-bag text-lg xl:text-xl"></i>
                                <span class="absolute -top-0.5 -right-0.5 bg-gradient-to-r from-secondary to-indigo-600 text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center font-medium shadow-lg" data-cart-count>
                                    {{ $navbar_cart_count ?? 0 }}
                                </span>
                            </button>
                            <div id="cart-dropdown" class="absolute top-full right-0 mt-2 hidden w-96 z-50"></div>
                        </div>

                        <!-- Become a Seller (for non-sellers) -->
                        @auth
                            @unless(auth()->user()->hasRole('Seller'))
                                <a href="{{ route('vendor.create') }}" class="hidden lg:flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white text-sm font-semibold rounded-full transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl">
                                    <i class="fas fa-store mr-2"></i>Become a Seller
                                </a>
                            @endunless
                        @else
                            <a href="{{ route('vendor.create') }}" class="hidden lg:flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white text-sm font-semibold rounded-full transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl">
                                <i class="fas fa-store mr-2"></i>Become a Seller
                            </a>
                        @endauth
                    </div>

                    <!-- Divider -->
                    <div class="hidden lg:block w-px h-8 bg-gray-200 mx-1"></div>

                    <!-- User Profile -->
                    <div class="relative group flex-shrink-0">
                        <button class="flex h-9 w-9 xl:h-10 xl:w-10 items-center justify-center rounded-full bg-gradient-to-br from-secondary to-blue-600 text-white shadow-lg transition-all duration-200 hover:scale-105 hover:shadow-xl">
                            {{ Str::length(Auth::user()->name ?? '') > 1 ? Str::upper(Str::substr(Auth::user()->name ?? 'U', 0, 2)) : 'U' }}
                        </button>
                        <div class="dropdown-glass absolute right-0 mt-2 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 origin-top-right p-2">
                            @auth
                            <div class="px-4 py-3 border-b">
                                <div class="font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                                <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                            </div>
                            <a href="{{ route('orders.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-box mr-3 text-purple-500"></i>My Orders
                            </a>
                            @can('access_admin_dashboard')
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-tachometer-alt mr-3 text-secondary"></i>Admin Dashboard
                            </a>
                            @endcan
                            @can('access seller dashboard')
                            <a href="{{ route('seller.dashboard') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-store mr-3 text-green-600"></i>Seller Dashboard
                            </a>
                            @else
                            <a href="{{ route('vendor.create') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-store mr-3 text-orange-500"></i>Become a Seller
                            </a>
                            @endcan
                            <a href="/profile" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-user mr-3"></i>My Profile
                            </a>
                            <a href="{{ route('wishlist') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-heart mr-3 text-red-500"></i>Wishlist
                            </a>
                            <a href="{{ route('cart') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-shopping-bag mr-3 text-secondary"></i>My Cart
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="mt-2 border-t">
                                @csrf
                                <button type="submit" class="block w-full rounded-xl px-4 py-3 text-left text-sm font-medium text-red-600 transition hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-sign-in-alt mr-3 text-blue-500"></i>Sign In
                            </a>
                            <a href="{{ route('register') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                                <i class="fas fa-user-plus mr-3 text-green-500"></i>Register
                            </a>
                            @endauth
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="icon-hover p-2 text-gray-700 hover:text-secondary lg:hidden">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Search Modal -->
    <div id="mobile-search-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden lg:hidden">
        <div class="absolute inset-0 flex items-center justify-center p-6">
            <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Search Products</h3>
                    <button id="close-mobile-search" class="p-2 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form action="{{ route('search') }}" method="GET">
                    <div class="relative mb-4">
                        <input id="mobile-search-input" name="q" type="text" placeholder="Search anything..." class="search-input pl-14 w-full">
                        <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>
                </form>
                <div id="mobile-search-results" class="max-h-64 overflow-y-auto"></div>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div id="mobile-drawer" class="fixed top-0 left-0 z-50 h-full w-80 -translate-x-full transform bg-white shadow-2xl transition-transform duration-300 lg:hidden">
        <div class="border-b border-gray-200 p-6">
            @auth
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-secondary to-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                    {{ Str::upper(Str::substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div>
                    <div class="font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>
            @else
            <div class="text-center py-6">
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-gray-200">
                    <i class="fas fa-user text-2xl text-gray-500"></i>
                </div>
                <a href="{{ route('login') }}" class="block w-full bg-secondary text-white py-3 px-6 rounded-xl text-center font-semibold mb-2 hover:bg-blue-700 transition">Sign In</a>
                <a href="{{ route('register') }}" class="block w-full rounded-xl border border-gray-300 px-6 py-3 text-center font-semibold text-gray-700 transition hover:bg-gray-50">Register</a>
            </div>
            @endauth
        </div>

        <!-- Menu Items -->
        <div class="p-4 space-y-1">
            <a href="{{ route('home') }}" class="flex items-center rounded-xl p-4 font-medium transition hover:bg-gray-100">
                <i class="fas fa-home w-6 text-secondary mr-3"></i>Home
            </a>
            <a href="{{ route('shop') }}" class="flex items-center rounded-xl p-4 font-medium transition hover:bg-gray-100">
                <i class="fas fa-store w-6 mr-3"></i>Shop
            </a>
            <a href="{{ route('cart') }}" class="flex items-center rounded-xl p-4 font-medium transition hover:bg-gray-100">
                <i class="fas fa-shopping-bag w-6 text-secondary mr-3"></i>Cart (<span data-cart-count">{{ $navbar_cart_count ?? 0 }}</span>)
            </a>
            <a href="{{ route('wishlist') }}" class="flex items-center rounded-xl p-4 font-medium transition hover:bg-gray-100">
                <i class="fas fa-heart w-6 text-red-500 mr-3"></i>Wishlist (<span data-wishlist-count">{{ $navbar_wishlist_count ?? 0 }}</span>)
            </a>            @auth
            @unless(auth()->user()->hasRole('Seller'))
            <a href="{{ route('vendor.create') }}" class="flex items-center rounded-xl p-4 font-medium transition hover:bg-gray-100">
                <i class="fas fa-store w-6 text-orange-500 mr-3"></i>Become a Seller
            </a>
            @endunless
            @endauth
            @guest
            <a href="{{ route('vendor.create') }}" class="flex items-center rounded-xl p-4 font-medium transition hover:bg-gray-100">
                <i class="fas fa-store w-6 text-orange-500 mr-3"></i>Become a Seller
            </a>
            @endguest            <a href="{{ route('orders.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-gray-100">
                <i class="fas fa-box mr-3 text-purple-500"></i>My Orders
            </a>
            @auth
            @can('access_admin_dashboard')
            <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-xl bg-secondary/10 p-4 font-medium transition hover:bg-gray-100">
                <i class="fas fa-tachometer-alt w-6 text-secondary mr-3"></i>Admin Dashboard
            </a>
            @endcan
            @endauth
            <a href="{{ route('about') }}" class="flex items-center rounded-xl p-4 transition hover:bg-gray-100">
                <i class="fas fa-info-circle w-6 mr-3"></i>About
            </a>
            <a href="{{ route('contact') }}" class="flex items-center rounded-xl p-4 transition hover:bg-gray-100">
                <i class="fas fa-envelope w-6 mr-3"></i>Contact
            </a>
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <!-- Main Content -->
    @yield('content')

    <!-- Newsletter Section -->
    <section class="section-block bg-slate-900">
        <div class="site-container">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Subscribe to Our Newsletter</h2>
                <p class="text-gray-300 mb-8">Get the latest updates on new products and upcoming sales</p>
                <form class="flex flex-col sm:flex-row gap-4">
                    <input type="email" placeholder="Enter your email address"
                        class="flex-1 px-6 py-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary">
                    <button type="submit" class="bg-secondary hover:bg-blue-700 text-white font-semibold px-8 py-4 rounded-xl transition-all duration-300">
                        Subscribe
                    </button>
                </form>
                <p class="text-gray-400 text-sm mt-4">By subscribing, you agree to our Privacy Policy</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 pt-16 text-white">
        <div class="site-container">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <!-- Company Info -->
                <div>
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-secondary to-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-bolt text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold">Electro<span class="text-secondary">Mart</span></span>
                    </a>
                    <p class="text-gray-400 mb-6">Your trusted destination for premium electronics. Quality products, unbeatable prices, exceptional service.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-secondary transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-secondary transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-secondary transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-secondary transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-secondary transition">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="text-gray-400 hover:text-secondary transition">Shop</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-secondary transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-secondary transition">Contact</a></li>
                        <li><a href="{{ route('faq') }}" class="text-gray-400 hover:text-secondary transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Customer Service</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-secondary transition">Shipping Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-secondary transition">Returns & Refunds</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-gray-400 hover:text-secondary transition">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-secondary transition">Terms & Conditions</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-secondary transition">Track Order</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Contact Us</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-secondary mt-1 mr-3"></i>
                            <span class="text-gray-400">123 Tech Street, Silicon Valley, CA 94025</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt text-secondary mr-3"></i>
                            <span class="text-gray-400">+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-secondary mr-3"></i>
                            <span class="text-gray-400">support@electromart.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock text-secondary mr-3"></i>
                            <span class="text-gray-400">Mon - Fri: 9AM - 9PM</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-gray-700 py-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm mb-4 md:mb-0">
                        &copy; 2024 ElectroMart. All rights reserved. Designed with <i class="fas fa-heart text-red-500"></i> by ElectroMart
                    </p>
                    <div class="flex space-x-6">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/64px-Visa_Inc._logo.svg.png" alt="Visa" class="h-8">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/64px-Mastercard-logo.svg.png" alt="Mastercard" class="h-8">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/Apple_Pay_logo.svg/64px-Apple_Pay_logo.svg.png" alt="Apple Pay" class="h-8">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/ba/Stripe_Logo%2C_revised_2016.svg/64px-Stripe_Logo%2C_revised_2016.svg.png" alt="Stripe" class="h-8">
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    @yield('scripts')

    <!-- Notification System Scripts -->
    <script>
        // Notification state
        let notificationDropdownOpen = false;
        let lastNotificationCount = 0;

        // Toggle notification dropdown
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notification-dropdown');
            notificationDropdownOpen = !notificationDropdownOpen;

            if (notificationDropdownOpen) {
                dropdown.classList.remove('opacity-0', 'invisible', 'translate-y-2');
                dropdown.classList.add('opacity-100', 'visible', 'translate-y-0');
                loadNotifications();
            } else {
                dropdown.classList.add('opacity-0', 'invisible', 'translate-y-2');
                dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
            }
        }

        // Close notification dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const container = document.getElementById('notification-dropdown-container');
            const dropdown = document.getElementById('notification-dropdown');

            if (container && !container.contains(e.target) && notificationDropdownOpen) {
                notificationDropdownOpen = false;
                dropdown.classList.add('opacity-0', 'invisible', 'translate-y-2');
                dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
            }
        });

        // Load notifications from API
        function loadNotifications() {
            fetch('/api/notifications/unread', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderNotifications(data.notifications, data.count);
                    }
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                });
        }

        // Render notifications in dropdown
        function renderNotifications(notifications, count) {
            const list = document.getElementById('notification-list');

            if (notifications.length === 0) {
                list.innerHTML = `
                    <div class="p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-bell-slash text-gray-400 text-2xl"></i>
                        </div>
                        <p class="text-gray-500 font-medium">No notifications</p>
                        <p class="text-gray-400 text-sm mt-1">You're all caught up!</p>
                    </div>
                `;
                return;
            }

            list.innerHTML = notifications.map(notification => `
                <a href="${notification.link}" 
                   class="flex items-start gap-3 p-4 hover:bg-gray-50 transition border-b border-gray-50 last:border-0 ${notification.read_at ? 'opacity-60' : ''}"
                   onclick="markNotificationRead(${notification.id}, '${notification.link}')">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full ${notification.color} flex items-center justify-center">
                        <i class="fas ${notification.icon}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">${notification.title}</p>
                        <p class="text-sm text-gray-600 mt-0.5 line-clamp-2">${notification.message}</p>
                        <p class="text-xs text-gray-400 mt-1">${notification.created_at}</p>
                    </div>
                    ${!notification.read_at ? '<div class="flex-shrink-0 w-2 h-2 bg-secondary rounded-full mt-2"></div>' : ''}
                </a>
            `).join('');
        }

        // Mark single notification as read
        function markNotificationRead(id, link) {
            fetch(`/api/notifications/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateNotificationBadge(data.unread_count);
                        // Navigate to link if provided
                        if (link && link !== '#') {
                            window.location.href = link;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                });
        }

        // Mark all notifications as read
        function markAllNotificationsRead() {
            fetch('/api/notifications/read-all', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateNotificationBadge(0);
                        loadNotifications();
                        showNotification('All notifications marked as read', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error marking all notifications as read:', error);
                });
        }

        // Update notification badge count
        function updateNotificationBadge(count) {
            const badge = document.getElementById('notification-badge');
            lastNotificationCount = count;

            if (count > 0) {
                badge.textContent = count > 9 ? '9+' : count;
                badge.classList.remove('hidden');
                badge.classList.add('flex');
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('flex');
            }
        }

        // Fetch notification count periodically
        function fetchNotificationCount() {
            fetch('/api/notifications/count', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.count !== lastNotificationCount) {
                        updateNotificationBadge(data.count);
                        // Show notification toast if there's a new notification
                        if (data.count > lastNotificationCount && lastNotificationCount > 0) {
                            showNotification('You have new notifications!', 'info');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching notification count:', error);
                });
        }

        // Show notification toast
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-[200] ${type === 'success' ? 'bg-green-500' : type === 'info' ? 'bg-blue-500' : 'bg-red-500'} text-white px-6 py-3 rounded-lg shadow-lg animate-slide-in`;
            notification.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'info' ? 'fa-info-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('animate-slide-out');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Initialize notification system
        document.addEventListener('DOMContentLoaded', function() {
            // Check authentication status (set by server)
            const isAuthenticated = document.body.getAttribute('data-auth') === 'true';

            if (isAuthenticated) {
                // Fetch initial notification count
                fetchNotificationCount();

                // Poll for new notifications every 30 seconds
                setInterval(fetchNotificationCount, 30000);

                // Add CSS animations
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes slideIn {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                    @keyframes slideOut {
                        from { transform: translateX(0); opacity: 1; }
                        to { transform: translateX(100%); opacity: 0; }
                    }
                    .animate-slide-in { animation: slideIn 0.3s ease-out; }
                    .animate-slide-out { animation: slideOut 0.3s ease-in forwards; }
                    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
                `;
                document.head.appendChild(style);
            }
        });
    </script>
    
    <!-- Password toggle -->
    <script>
        document.querySelectorAll('.password-toggle').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (input) {
                    if (input.type === 'password') {
                        input.type = 'text';
                        this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                    } else {
                        input.type = 'password';
                        this.innerHTML = '<i class="fas fa-eye"></i>';
                    }
                }
            });
        });
    </script>
    
    <script src="{{ asset('js/form-validation.js') }}"></script>
    @yield('scripts')
</body>

</html>