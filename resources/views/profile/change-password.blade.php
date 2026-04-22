@extends('admin.layout')

@section('title', 'Change Password')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Change Password</h1>
            <p class="page-subtitle">Keep your account secure with the same premium form, alert, and spacing system used throughout the dashboard.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Profile</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="admin-alert alert-danger">Please fix the highlighted fields and try again.</div>
    @endif

    @if (session('success'))
        <div class="admin-alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel max-w-3xl">
        <div class="panel-body">
            <form action="{{ route('profile.change-password.update') }}" method="POST" class="form-grid">
                @csrf

                <div class="field-group">
                    <label for="current_password" class="field-label">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="field-input @error('current_password') field-error @enderror" placeholder="Enter your current password" required>
                    @error('current_password')<p class="field-message">{{ $message }}</p>@enderror
                </div>

                <div class="form-grid two-col">
                    <div class="field-group">
                        <label for="password" class="field-label">New Password</label>
                        <input type="password" id="password" name="password" class="field-input @error('password') field-error @enderror" placeholder="Enter a new password" required>
                        <p class="field-help">Use at least 8 characters with a mix of upper, lower, number, and symbol.</p>
                        @error('password')<p class="field-message">{{ $message }}</p>@enderror
                    </div>

                    <div class="field-group">
                        <label for="password_confirmation" class="field-label">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="field-input @error('password_confirmation') field-error @enderror" placeholder="Repeat the new password" required>
                        @error('password_confirmation')<p class="field-message">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                    <p class="text-sm font-bold text-blue-900">Password Security Tips</p>
                    <ul class="mt-3 space-y-2 text-sm text-blue-800">
                        <li>Use a password different from your previous ones.</li>
                        <li>Avoid personal details or easy-to-guess words.</li>
                        <li>Do not reuse passwords across important accounts.</li>
                    </ul>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('profile.edit') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-check-circle text-sm"></i>
                        <span>Update Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
