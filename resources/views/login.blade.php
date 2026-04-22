@extends('layouts.app')

@section('title', 'Login - ElectroMart')

@section('content')
<!-- Login Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto">
            <div class="bg-white rounded-2xl shadow-md p-8">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Welcome Back</h1>
                    <p class="text-gray-500">Sign in to your account</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-700 text-sm font-semibold mb-2">Login failed:</p>
                        @foreach ($errors->all() as $error)
                            <p class="text-red-700 text-sm">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-4 validated-form">
                    @csrf

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            placeholder="your@email.com" 
                            value="{{ old('email') }}" 
                            data-validation="email"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('email') is-invalid border-red-500 @enderror" 
                            required
                        >
                        @error('email')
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
                            placeholder="Enter your password" 
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary @error('password') is-invalid border-red-500 @enderror" 
                            required
                        >
                        @error('password')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-secondary rounded mr-2">
                            <label for="remember" class="text-sm text-gray-600">Remember me</label>
                        </div>
                        <a href="{{ route('register') }}" class="text-sm text-secondary hover:text-blue-700">Need an account?</a>
                    </div>

                    <!-- Sign In Button -->
                    <button type="submit" class="w-full bg-secondary hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                        Sign In
                    </button>
                </form>

                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm"><span class="px-4 bg-white text-gray-500">Or continue with</span></div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <button class="flex items-center justify-center py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            <i class="fab fa-google text-red-500 mr-2"></i> Google
                        </button>
                        <button class="flex items-center justify-center py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            <i class="fab fa-apple text-gray-800 mr-2"></i> Apple
                        </button>
                    </div>
                </div>

                <p class="text-center text-gray-600 mt-6">
                    Don't have an account? <a href="{{ route('register') }}" class="text-secondary font-semibold hover:text-blue-700">Register now</a>
                </p>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script src="{{ asset('js/form-validation.js') }}"></script>
@endsection
@endsection