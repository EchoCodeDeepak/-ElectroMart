@extends('layouts.app')

@section('title', 'Register - ElectroMart')

@section('content')
<!-- Register Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto">
            <div class="bg-white rounded-2xl shadow-md p-8">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Create Account</h1>
                    <p class="text-gray-500">Join ElectroMart today</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-700 text-sm font-semibold mb-2">Please fix the following errors:</p>
                        @foreach ($errors->all() as $error)
                            <p class="text-red-700 text-sm">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-4 validated-form">
                    @csrf

                    <!-- Full Name Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Full Name
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            value="{{ old('name') }}" 
                            data-validation="name"
                            placeholder="John Doe"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('name') is-invalid border-red-500 @enderror" 
                            required
                        >
                        @error('name')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <small class="text-gray-500 text-xs block mt-1">Letters and spaces only</small>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            data-validation="email"
                            placeholder="john@example.com"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('email') is-invalid border-red-500 @enderror" 
                            required
                        >
                        @error('email')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="tel" 
                            name="phone" 
                            value="{{ old('phone') }}" 
                            data-validation="phone"
                            placeholder="1234567890"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('phone') is-invalid border-red-500 @enderror" 
                            required
                        >
                        @error('phone')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <small class="text-gray-500 text-xs block mt-1">10 digit phone number</small>
                    </div>

                    <!-- Role Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Account Type
                            <span class="text-red-500">*</span>
                        </label>
                        <select 
                            name="role" 
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('role') is-invalid border-red-500 @enderror"
                            required
                        >
                            <option value="">Select account type</option>
                            <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                            <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Seller</option>
                        </select>
                        @error('role')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            name="password" 
                            data-validation="password"
                            placeholder="••••••••"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('password') is-invalid border-red-500 @enderror" 
                            required
                        >
                        @error('password')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <small class="text-gray-500 text-xs block mt-1">Min 8 chars: uppercase, lowercase, number, special character</small>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Confirm Password
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            placeholder="••••••••"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('password_confirmation') is-invalid border-red-500 @enderror" 
                            required
                        >
                        @error('password_confirmation')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Terms Checkbox -->
                    <div class="flex items-start mb-6">
                        <input 
                            type="checkbox" 
                            name="terms" 
                            id="terms" 
                            class="w-4 h-4 text-secondary rounded mt-1 mr-3 @error('terms') border-red-500 @enderror" 
                            required
                        >
                        <label for="terms" class="text-sm text-gray-600">
                            I agree to the <a href="{{ route('privacy') }}" class="text-secondary hover:underline font-medium">Terms of Service</a>
                            <span class="text-red-500">*</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full bg-secondary hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition"
                    >
                        Create Account
                    </button>
                </form>

                <p class="text-center text-gray-600 mt-6">
                    Already have an account? <a href="{{ route('login') }}" class="text-secondary font-semibold hover:text-blue-700">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script src="{{ asset('js/form-validation.js') }}"></script>
@endsection
@endsection