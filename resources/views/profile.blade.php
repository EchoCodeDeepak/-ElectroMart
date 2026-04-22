@extends('admin.layout')

@section('title', 'Profile')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Account Settings</h1>
            <p class="page-subtitle">Update your profile with the same reusable form components used across every admin page.</p>
        </div>
        <a href="{{ route('profile.change-password') }}" class="btn-primary btn-soft px-6 py-3 text-white">
            <i class="fas fa-lock text-sm"></i>
            <span>Change Password</span>
        </a>
    </div>

    @if (session('success'))
        <div class="admin-alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 xl:grid-cols-[320px,1fr]">
        <div class="admin-panel">
            <div class="panel-body text-center">
                <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-[2rem] bg-gradient-to-br from-blue-500 to-slate-800 text-3xl font-extrabold text-white shadow-xl">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <h2 class="mt-5 text-xl font-bold text-slate-900">{{ auth()->user()->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ auth()->user()->email }}</p>
                <div class="mt-5 flex flex-wrap justify-center gap-2">
                    @forelse(auth()->user()->roles as $role)
                        <span class="badge badge-primary">{{ ucfirst($role->name) }}</span>
                    @empty
                        <span class="badge badge-neutral">User</span>
                    @endforelse
                </div>
                <div class="mt-6 rounded-2xl bg-slate-50 p-4 text-left">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Member Since</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <div class="admin-panel">
            <div class="panel-body">
                <form method="POST" action="{{ route('profile.update') }}" class="form-grid">
                    @csrf
                    @method('PUT')

                    <div class="form-grid two-col">
                        <div class="field-group">
                            <label class="field-label">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="field-input @error('name') field-error @enderror" placeholder="Enter your full name">
                            @error('name')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label class="field-label">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="field-input @error('email') field-error @enderror" placeholder="your.email@example.com">
                            @error('email')<p class="field-message">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                        <a href="{{ route('home') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                        <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                            <i class="fas fa-save text-sm"></i>
                            <span>Update Profile</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
