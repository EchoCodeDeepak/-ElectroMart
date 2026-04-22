@extends('admin.layout')

@section('title', 'Roles & Permissions')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Roles & Permissions</h1>
            <p class="page-subtitle">Manage roles, assign permissions, and control user access across the system.</p>
        </div>
        @can('create role')
        <a href="{{ route('admin.roles.create') }}" class="btn-primary btn-soft px-6 py-3 text-white">
            <i class="fas fa-plus text-sm"></i>
            <span>New Role</span>
        </a>
        @endcan
    </div>

    @if (session('success'))
    <div class="admin-alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Role Directory</h2>
                <!-- <p class="panel-subtitle">Permissions, user counts, and role operations in a unified SaaS-style layout.</p> -->
            </div>
            <div class="total-count-badge">
                <span class="badge badge-info bg-slate-200 text-slate-800">{{ $roles->total() }} Total Roles</span>
            </div>
        </div>
        <div class="panel-body pt-4">
            <div class="table-shell" data-table-container>
                <div class="table-toolbar">
                    <div class="table-search">
                        <i class="fas fa-search table-search-icon"></i>
                        <input type="text" class="table-search-input" placeholder="Search roles..." data-table-search>
                    </div>
                    <div class="table-meta" data-table-meta></div>
                </div>
                <div class="table-loading" data-table-loading>
                    <div class="skeleton-row">
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                    </div>
                    <div class="skeleton-row">
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line"></div>
                    </div>
                </div>
                <div class="table-scroll">
                    <table class="admin-table">
                        <thead style="background-color: #f8fafc;">
                            <tr>
                                <th class="text-center"><button class="sort-button" data-sort-index="0">Role <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="1">Permissions <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="2">Users <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $role)
                            <tr>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-4">
                                        <div class="avatar-tile" style="background: linear-gradient(135deg, #8b5cf6 0%, #db2777 100%); box-shadow: 0 12px 24px rgba(168, 85, 247, 0.24);">
                                            {{ strtoupper(substr($role->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ ucfirst($role->name) }}</p>
                                            <p class="text-sm text-slate-500">{{ $role->users_count ?? $role->users->count() }} users assigned</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="flex flex-wrap justify-center gap-2">
                                        @forelse($role->permissions as $permission)
                                        <span class="badge badge-primary">{{ $permission->name }}</span>
                                        @empty
                                        <span class="badge badge-neutral">No permissions</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-success">{{ $role->users_count ?? 0 }} users</span>
                                </td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        @can('edit role')
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="action-pill" title="Edit role">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @endcan
                                        @can('delete role')
                                        <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this role? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-pill danger" title="Delete role">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr data-static-row style="display: none;">
                                <td colspan="4"></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="table-empty" data-table-empty>
                    <i class="fas fa-shield-alt"></i>
                    <p class="mt-4 text-lg font-bold text-slate-900">No data found</p>
                    <p class="mt-1 text-sm text-slate-500">Try a different search or create a new role.</p>
                </div>
            </div>

            <div class="pagination-shell mt-6">
                {{ $roles->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection