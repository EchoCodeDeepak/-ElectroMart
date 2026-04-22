@extends('layouts.app')

@section('title', 'Become a Seller - ElectroMart')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-4xl font-bold gradient-text mb-2">Become a Seller</h1>
    <p class="text-gray-600 dark:text-gray-400">Join our marketplace and start selling your products to thousands of customers</p>
</div>

<!-- Form Container -->
<div class="max-w-3xl mx-auto">

    <div class="bg-white dark:bg-dark rounded-2xl p-8 shadow-sm border border-gray-200 dark:border-gray-700">
        <form action="{{ route('vendor.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                <!-- Personal Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 gap-6">
                         <div>
                             <label for="name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                             <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                             @error('name')
                                 <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label for="email" class="block text-sm font-medium text-gray-700">Email Address *</label>
                             <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                             @error('email')
                                 <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                             <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('phone') border-red-500 @enderror">
                             @error('phone')
                                 <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                             @enderror
                         </div>
                    </div>
                </div>

                <!-- Business Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Business Information</h3>
                    <div class="grid grid-cols-1 gap-6">
                         <div>
                             <label for="shop_name" class="block text-sm font-medium text-gray-700">Shop/Brand Name *</label>
                             <input type="text" name="shop_name" id="shop_name" value="{{ old('shop_name') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('shop_name') border-red-500 @enderror"
                                    placeholder="e.g., TechHub Electronics">
                             @error('shop_name')
                                 <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                             @enderror
                         </div>

                         <div>
                             <label for="product_category" class="block text-sm font-medium text-gray-700">Primary Product Category *</label>
                             <select name="product_category" id="product_category" required
                                     class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('product_category') border-red-500 @enderror">
                                 <option value="">Select a category</optio
                                 n>
                                 @foreach($categories as $category)
                                     <option value="{{ $category->name }}" {{ old('product_category') == $category->name ? 'selected' : '' }}>
                                         {{ $category->name }}
                                     </option>
                                 @endforeach
                                 <option value="Other" {{ old('product_category') == 'Other' ? 'selected' : '' }}>Other</option>
                             </select>
                             @error('product_category')
                                 <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                             @enderror
                         </div>
                    </div>
                </div>

                <!-- Additional Information -->
                 <div>
                     <label for="message" class="block text-sm font-medium text-gray-700">Tell us about your products and business</label>
                     <textarea name="message" id="message" rows="4"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('message') border-red-500 @enderror"
                               placeholder="Describe the products you want to sell, your experience, and any other relevant information...">{{ old('message') }}</textarea>
                     @error('message')
                         <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                     @enderror
                     <p class="mt-1 text-sm text-gray-500">This helps us understand your business better and approve your application faster.</p>
                 </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Application
                    </button>
                </div>
            </form>
        </div>

        <!-- Benefits Section -->
        <div class="mt-12 bg-white rounded-lg shadow-md p-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-6 text-center">Why Sell With Us?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-2xl text-blue-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Large Customer Base</h4>
                    <p class="text-gray-600 text-sm">Reach thousands of potential customers actively shopping on our platform</p>
                </div>

                <div class="text-center">
                    <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-2xl text-green-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Secure Platform</h4>
                    <p class="text-gray-600 text-sm">Safe and secure payment processing with buyer protection</p>
                </div>

                <div class="text-center">
                    <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-2xl text-purple-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Analytics & Insights</h4>
                    <p class="text-gray-600 text-sm">Detailed sales analytics and customer insights to grow your business</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection