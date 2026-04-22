@extends('admin.layout')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-4xl font-bold gradient-text mb-2">Create New Role</h1>
    <p class="text-gray-600 dark:text-gray-400">Define a new role and assign permissions</p>
</div>

<!-- Form Container -->
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-dark rounded-2xl p-8 shadow-sm border border-gray-200 dark:border-gray-700">
        <form action="{{ route('admin.roles.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Role Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">
                    <i class="fas fa-tag text-secondary mr-2"></i>Role Name
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    placeholder="e.g., Editor, Moderator, Support"
                    value="{{ old('name') }}"
                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-light dark:bg-gray-800 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 transition @error('name') border-red-500 @enderror"
                    required
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Permissions -->
            <div>
                <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-shield-alt text-secondary mr-2"></i>Assign Permissions
                </label>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($permissions as $permission)
                        <label class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-light dark:hover:bg-gray-800 cursor-pointer transition group">
                            <input 
                                type="checkbox" 
                                name="permissions[]" 
                                value="{{ $permission->id }}"
                                class="w-5 h-5 text-secondary rounded focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 cursor-pointer"
                            >
                            <div class="ml-3 flex-1">
                                <p class="font-medium text-gray-900 dark:text-white group-hover:text-secondary transition">
                                    {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('admin.' . $permission->name) ?? 'Permission' }}</p>
                            </div>
                        </label>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400 col-span-2">No permissions available</p>
                    @endforelse
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex items-center space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button 
                    type="submit" 
                    class="btn-primary text-white font-semibold py-3 px-8 rounded-lg flex items-center space-x-2"
                >
                    <i class="fas fa-plus"></i>
                    <span>Create Role</span>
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