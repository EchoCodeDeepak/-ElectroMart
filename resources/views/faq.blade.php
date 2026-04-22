@extends('layouts.app')

@section('title', 'FAQ - ElectroMart')

@section('content')
<!-- FAQ Hero -->
<section class="py-16 bg-gradient-to-r from-primary to-dark">
    <div class="container mx-auto px-4 text-center text-white">
        <h1 class="text-4xl font-bold mb-4">Frequently Asked Questions</h1>
        <p class="text-gray-300">Find answers to common questions</p>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <!-- FAQ Items -->
            <div class="space-y-4">
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="faq-btn w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800">What are your shipping options?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-600">We offer free standard shipping on orders over $50. Express shipping (2-3 business days) is available for $9.99.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="faq-btn w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800">What is your return policy?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-600">We offer a 30-day return policy for most products. Items must be unused, in original packaging.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="faq-btn w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800">How do I track my order?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-600">Once your order ships, you'll receive an email with a tracking number.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="faq-btn w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800">Are your products authentic?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-600">Yes! We are an authorized retailer for all major brands. All products come with a full manufacturer warranty.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <button class="faq-btn w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFaq(this)">
                        <span class="font-semibold text-gray-800">How can I contact customer support?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-600">You can reach our customer support team via email at support@electromart.com or by phone at +1 (555) 123-4567.</p>
                    </div>
                </div>
            </div>

            <!-- Still Have Questions -->
            <div class="mt-12 bg-secondary/10 rounded-2xl p-8 text-center">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Still have questions?</h3>
                <p class="text-gray-600 mb-4">Can't find the answer you're looking for?</p>
                <a href="{{ route('contact') }}" class="inline-block bg-secondary hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    function toggleFaq(btn) {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('.fa-chevron-down');
        content.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>
@endsection