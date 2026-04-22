@extends('admin.layout')

@section('title', 'Users Management')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Users Management</h1>
            <p class="page-subtitle">View and manage users, assign roles, and monitor account status efficiently.</p>
        </div>
        @can('create user')
        <a href="{{ route('admin.users.create') }}" class="btn-primary btn-soft px-6 py-3 text-white">
            <i class="fas fa-plus text-sm"></i>
            <span>New User</span>
        </a>
        @endcan
    </div>

    @if (session('success'))
    <div class="admin-alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">All Users</h2>
                <!-- <p class="panel-subtitle">Consistent table styling, actions, and status indicators across the dashboard.</p> -->
            </div>
            <div class="total-count-badge">
                <span class="badge badge-info bg-slate-200 text-slate-800">{{ $users->total() }} Total Users</span>
            </div>
            <!-- <div class="flex justify-end mb-4">
                <span class="bg-slate-200 text-slate-800 px-4 py-1.5 rounded-full text-sm font-medium">
                    {{ $users->total() }} Total Users
                </span>
            </div> -->
        </div>

        <div class="panel-body pt-4">
            <div class="table-shell" data-table-container>
                <div class="table-toolbar">
                    <div class="table-search">
                        <i class="fas fa-search table-search-icon"></i>
                        <input type="text" class="table-search-input" placeholder="Search users..." data-table-search>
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
                                <th class="text-center"><button class="sort-button" data-sort-index="0">User <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="1">Email <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="2">Roles <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="3">Status <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-4">
                                        <div class="avatar-tile">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                            <p class="text-sm text-slate-500">Joined {{ $user->created_at->format('M Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="font-mono text-sm text-slate-700 truncate-cell" title="{{ $user->email }}">{{ $user->email }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="flex flex-wrap justify-center gap-2">
                                        @forelse($user->roles as $role)
                                        <span class="badge {{ $role->name === 'admin' ? 'badge-danger' : ($role->name === 'customer' ? 'badge-primary' : 'badge-neutral') }}">
                                            {{ ucfirst($role->name) }}
                                        </span>
                                        @empty
                                        <span class="badge badge-neutral">No Role</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $user->email_verified_at ? 'badge-success' : 'badge-warning' }}">
                                        {{ $user->email_verified_at ? 'Verified' : 'Pending Verification' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        @can('edit user')
                                        <a href="{{ route('admin.users.edit', $user) }}" class="action-pill" title="Edit user">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @endcan
                                        @can('delete user')
                                        <button onclick="confirmDelete('{{ route('admin.users.destroy', $user) }}')" class="action-pill danger" title="Delete user">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr data-static-row style="display: none;">
                                <td colspan="5"></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="table-empty" data-table-empty>
                    <i class="fas fa-users"></i>
                    <p class="mt-4 text-lg font-bold text-slate-900">No data found</p>
                    <p class="mt-1 text-sm text-slate-500">Try a different search or create a new user.</p>
                </div>
            </div>

            <div class="pagination-shell mt-6">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(url) {
        if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            }).then(response => {
                if (response.ok) {
                    location.reload();
                }
            });
        }
    }
</script>
@endsection