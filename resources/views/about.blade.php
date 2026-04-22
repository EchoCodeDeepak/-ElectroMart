@extends('layouts.app')

@section('title', 'About Us - ElectroMart')

@section('content')
<!-- About Hero -->
<section class="section-block border-b border-slate-200 bg-white">
    <div class="site-container text-center">
        <h1 class="mb-4 text-4xl font-bold text-slate-900 md:text-5xl">About ElectroMart</h1>
        <p class="text-lg text-slate-600">Your trusted destination for premium electronics since 2020</p>
    </div>
</section>

<!-- Our Story -->
<section class="section-block">
    <div class="site-container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="mb-6 text-3xl font-bold text-slate-900">Our Story</h2>
                <p class="mb-4 text-slate-600">ElectroMart was founded with a simple mission: to make premium electronics accessible to everyone. What started as a small online store has grown into one of the most trusted electronics retailers.</p>
                <p class="mb-4 text-slate-600">We believe that technology should enhance lives, not complicate them. That's why we carefully curate our product selection to include only the best electronics from leading brands.</p>
                <p class="text-slate-600">Today, we serve over 50,000 satisfied customers across the country.</p>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&h=400&fit=crop" alt="Our Team" class="rounded-2xl shadow-2xl">
                <div class="absolute -bottom-6 -right-6 bg-secondary text-white p-6 rounded-xl shadow-lg">
                    <div class="text-3xl font-bold">50K+</div>
                    <div class="text-sm">Happy Customers</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="section-block bg-white">
    <div class="site-container">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-bold text-secondary mb-2">50K+</div>
                <div class="text-slate-600">Happy Customers</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-secondary mb-2">1000+</div>
                <div class="text-slate-600">Products</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-secondary mb-2">5+</div>
                <div class="text-slate-600">Years Experience</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-secondary mb-2">4.9</div>
                <div class="text-slate-600">Average Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-block">
    <div class="site-container">
        <div class="text-center mb-12">
            <h2 class="mb-4 text-3xl font-bold text-slate-900">Why Choose ElectroMart</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 bg-secondary/10 rounded-full flex items-center justify-center">
                    <i class="fas fa-shipping-fast text-secondary text-2xl"></i>
                </div>
                <h3 class="font-bold text-xl mb-3">Fast Shipping</h3>
                <p class="text-slate-600">Free shipping on orders over $50</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 bg-accent/10 rounded-full flex items-center justify-center">
                    <i class="fas fa-shield-alt text-accent text-2xl"></i>
                </div>
                <h3 class="font-bold text-xl mb-3">Secure Shopping</h3>
                <p class="text-slate-600">100% secure payment processing</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 bg-purple-500/10 rounded-full flex items-center justify-center">
                    <i class="fas fa-headset text-purple-500 text-2xl"></i>
                </div>
                <h3 class="font-bold text-xl mb-3">24/7 Support</h3>
                <p class="text-slate-600">Round-the-clock support</p>
            </div>
        </div>
    </div>
</section>
@endsection
