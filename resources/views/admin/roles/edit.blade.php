@extends('admin.layout')

@section('title', 'Edit Role')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Role</h1>
            <p class="page-subtitle">Update role settings and permissions while keeping the same premium form experience.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.roles.index') }}" class="btn-secondary btn-soft px-6 py-3">
                <i class="fas fa-arrow-left text-sm"></i>
                <span>Back to Roles</span>
            </a>
            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this role? Users with this role will lose it.')" class="btn-danger btn-soft px-6 py-3">
                    <i class="fas fa-trash text-sm"></i>
                    <span>Delete Role</span>
                </button>
            </form>
        </div>
    </div>

    <div class="admin-panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="form-grid">
                @csrf
                @method('PUT')

                <div class="field-group">
                    <label class="field-label">Role Name</label>
                    <input type="text" name="name" value="{{ old('name', $role->name) }}" required class="field-input @error('name') field-error @enderror" placeholder="Enter role name">
                    @error('name')<p class="field-message">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Permissions</label>

                    @foreach($groups as $groupTitle => $groupPermissions)
                    <div class="permission-group">
                        <div class="mb-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">{{ $groupTitle }}</h3>
                            <p class="text-sm text-slate-500">Select the permissions that should be granted under this module.</p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 mb-6">
                            @foreach($groupPermissions as $permissionData)
                            @php($permission = $permissions[$permissionData['name']] ?? null)
                            @if($permission)
                            <label class="checkbox-card">
                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    class="mt-1 h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    {{ in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $permissionData['label'] }}</p>
                                    <p class="text-xs text-slate-500">Permission ID: {{ $permission->id }}</p>
                                </div>
                            </label>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.roles.index') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-save text-sm"></i>
                        <span>Update Role</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection