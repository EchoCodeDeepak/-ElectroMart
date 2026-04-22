@extends('admin.layout')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-4xl font-bold gradient-text mb-2">Create New User</h1>
    <p class="text-gray-600 dark:text-gray-400">Add a new user to the system and assign their role</p>
</div>

<!-- Form Container -->
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-dark rounded-2xl p-8 shadow-sm border border-gray-200 dark:border-gray-700">
        <form action="{{ route('admin.store-user') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Full Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">
                    <i class="fas fa-user text-secondary mr-2"></i>Full Name
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    placeholder="John Doe"
                    value="{{ old('name') }}"
                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-light dark:bg-gray-800 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 transition @error('name') border-red-500 @enderror"
                    required
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">
                    <i class="fas fa-envelope text-secondary mr-2"></i>Email Address
                </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    placeholder="john@example.com"
                    value="{{ old('email') }}"
                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-light dark:bg-gray-800 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 transition @error('email') border-red-500 @enderror"
                    required
                >
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">
                    <i class="fas fa-lock text-secondary mr-2"></i>Password
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="••••••••"
                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-light dark:bg-gray-800 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 transition @error('password') border-red-500 @enderror"
                    required
                >
                @error('password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Role Selection -->
            <div>
                <label for="role" class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">
                    <i class="fas fa-shield-alt text-secondary mr-2"></i>Assign Role
                </label>
                <select 
                    name="role" 
                    id="role" 
                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-light dark:bg-gray-800 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 transition @error('role') border-red-500 @enderror"
                    required
                >
                    <option value="">Select a role</option>
                    @forelse($roles as $role)
                        <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @empty
                        <option disabled>No roles available</option>
                    @endforelse
                </select>
                @error('role')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Form Actions -->
            <div class="flex items-center space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button 
                    type="submit" 
                    class="btn-primary text-white font-semibold py-3 px-8 rounded-lg flex items-center space-x-2"
                >
                    <i class="fas fa-user-plus"></i>
                    <span>Create User</span>
                </button>
                <a 
                    href="{{ route('admin.dashboard') }}" 
                    class="px-8 py-3 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition font-semibold"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection