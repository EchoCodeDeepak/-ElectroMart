@extends('layouts.app')

@section('title', 'Privacy Policy & Terms - ElectroMart')

@section('content')
<!-- Content -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Privacy Policy & Terms</h1>

            <!-- Privacy Policy -->
            <div class="bg-white rounded-2xl shadow-md p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Privacy Policy</h2>

                <div class="space-y-6 text-gray-600">
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">1. Information We Collect</h3>
                        <p>We collect personal information that you provide directly to us, including name, email address, phone number, shipping address, and payment information.</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">2. How We Use Your Information</h3>
                        <p>We use your information to process orders, provide customer service, send promotional emails, improve our services, and comply with legal obligations.</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">3. Information Sharing</h3>
                        <p>We do not sell or rent your personal information to third parties. We may share information with service providers who assist us in operating our website.</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">4. Data Security</h3>
                        <p>We implement appropriate security measures to protect your personal information. All payment transactions are encrypted using SSL technology.</p>
                    </div>
                </div>
            </div>

            <!-- Terms of Service -->
            <div class="bg-white rounded-2xl shadow-md p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Terms of Service</h2>

                <div class="space-y-6 text-gray-600">
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">1. Acceptance of Terms</h3>
                        <p>By accessing and using this website, you accept and agree to be bound by the terms and provision of this agreement.</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">2. Use License</h3>
                        <p>Permission is granted to temporarily use one copy of the materials on ElectroMart's website for personal, non-commercial transitory viewing only.</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">3. Product Information</h3>
                        <p>We strive to provide accurate product descriptions and pricing. However, we do not warrant that product descriptions are accurate, complete, or current.</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">4. Ordering & Payment</h3>
                        <p>By placing an order, you agree to provide accurate payment information and authorize us to charge the specified amount.</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">5. Returns & Refunds</h3>
                        <p>Our return policy allows for returns within 30 days of purchase for most items. Products must be unused and in original packaging.</p>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="bg-gray-100 rounded-2xl p-8 text-center">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Questions?</h3>
                <p class="text-gray-600 mb-4">If you have any questions about our Privacy Policy or Terms of Service, please contact us.</p>
                <a href="{{ route('contact') }}" class="inline-block bg-secondary hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                    Contact Us
                </a>
            </div>

            <p class="text-center text-gray-500 text-sm mt-8">
                Last updated: January 2024
            </p>
        </div>
    </div>
</section>
@endsection