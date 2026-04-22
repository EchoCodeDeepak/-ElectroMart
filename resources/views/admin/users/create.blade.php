@extends('admin.layout')

@section('title', 'Create User')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Create User</h1>
            <p class="page-subtitle">Use the same form rhythm, input styling, and actions found across all admin create and edit screens.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Users</span>
        </a>
    </div>

    <div class="admin-panel max-w-4xl">
        <div class="panel-body">
            <form action="{{ route('admin.users.store') }}" method="POST" class="form-grid" data-validate="form">
                @csrf
                <div class="form-grid two-col">
                    <div class="field-group">
                        <label for="name" class="field-label">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="John Doe" data-validation="name" class="field-input @error('name') field-error @enderror" required>
                        @error('name')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="email" class="field-label">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="john@example.com" data-validation="email" class="field-input @error('email') field-error @enderror" required>
                        @error('email')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="phone" class="field-label">Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="9876543210" data-validation="phone" class="field-input @error('phone') field-error @enderror" maxlength="10" required>
                        @error('phone')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="password" class="field-label">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" id="password" placeholder="Min 8 characters" class="field-input @error('password') field-error @enderror" minlength="8" required>
                        @error('password')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="password_confirmation" class="field-label">Confirm Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repeat the password" class="field-input @error('password_confirmation') field-error @enderror" minlength="8" required>
                        @error('password_confirmation')<p class="field-message">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="field-group">
                    <label for="role_id" class="field-label">Assign Role <span class="text-red-500">*</span></label>
                    <select name="role_id" id="role_id" class="field-select @error('role_id') field-error @enderror" required>
                        <option value="">Select a role</option>
                        @forelse($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                        @empty
                            <option disabled>No roles available</option>
                        @endforelse
                    </select>
                    @error('role_id')<p class="field-message">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-user-plus text-sm"></i>
                        <span>Create User</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
