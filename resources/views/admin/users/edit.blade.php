@extends('admin.layout')

@section('title', 'Edit User')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit User</h1>
            <p class="page-subtitle">Update identity, credentials, and role assignments with the same consistent form language used everywhere else.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Users</span>
        </a>
    </div>

    <div class="admin-panel max-w-4xl">
        <div class="panel-body">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="form-grid">
                @csrf
                @method('PUT')

                <div class="form-grid two-col">
                    <div class="field-group">
                        <label for="name" class="field-label">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="field-input @error('name') field-error @enderror" required>
                        @error('name')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="email" class="field-label">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="field-input @error('email') field-error @enderror" required>
                        @error('email')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="password" class="field-label">Password</label>
                        <input type="password" name="password" id="password" placeholder="Leave blank to keep current password" class="field-input @error('password') field-error @enderror">
                        @error('password')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="password_confirmation" class="field-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repeat the new password" class="field-input @error('password_confirmation') field-error @enderror">
                        @error('password_confirmation')<p class="field-message">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="field-group">
                    <label for="role_id" class="field-label">Assign Role</label>
                    <select name="role_id" id="role_id" class="field-select @error('role_id') field-error @enderror" required>
                        <option value="">Select a role</option>
                        @forelse($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $user->roles()->first()?->id) == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                        @empty
                            <option disabled>No roles available</option>
                        @endforelse
                    </select>
                    @error('role_id')<p class="field-message">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-save text-sm"></i>
                        <span>Update User</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
