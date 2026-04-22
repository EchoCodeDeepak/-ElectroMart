@extends('admin.layout')

@section('title', 'Hero Banners Management')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Hero Banners Management</h1>
            <p class="page-subtitle">Manage homepage hero banners, sliders, and promotional banners with scheduling.</p>
        </div>
        @can('create banner')
        <a href="{{ route('admin.hero-banners.create') }}" class="btn-primary btn-soft px-6 py-3 text-white">
            <i class="fas fa-plus text-sm"></i>
            <span>New Banner</span>
        </a>
        @endcan
    </div>

    @if (session('success'))
    <div class="admin-alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">All Banners</h2>
                <!-- <p class="panel-subtitle">Drag to reorder. Only active banners appear on frontend.</p> -->
            </div>
            <div class="flex items-center gap-4">
                <!-- Status Filter -->
                <select id="statusFilter" class="table-filter-select" onchange="filterByStatus(this.value)">
                    <option value="">All Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="panel-body pt-4">
            <div class="table-shell">
                <div class="table-toolbar">
                    <div class="table-search">
                        <i class="fas fa-search table-search-icon"></i>
                        <input type="text"
                            class="table-search-input"
                            placeholder="Search banners..."
                            value="{{ $search }}"
                            oninput="searchBanners(this.value)">
                    </div>
                    <div class="table-meta">
                        <span class="text-sm text-slate-500">{{ $banners->total() }} banners</span>
                    </div>
                </div>

                <div class="table-scroll">
                    <table class="admin-table" id="bannersTable">
                        <thead>
                            <tr>
                                <th class="w-20">Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Schedule</th>
                                <th class="w-20">Position</th>
                                <th class="text-center w-32">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="bannersTableBody">
                            @forelse($banners as $banner)
                            <tr data-banner-id="{{ $banner->id }}" class="{{ $banner->status === 'inactive' ? 'opacity-60' : '' }}">
                                <td>
                                    <div class="flex justify-center">
                                        @if($banner->image && file_exists(public_path('storage/' . $banner->image)))
                                        <img src="{{ asset('storage/' . $banner->image) }}"
                                            alt="{{ $banner->title }}"
                                            class="w-16 h-12 object-cover rounded-lg">
                                        @else
                                        <div class="w-16 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400"></i>
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $banner->title }}</p>
                                        <p class="text-sm text-slate-500 truncate max-w-xs">{{ Str::limit($banner->description, 40) }}</p>
                                    </div>
                                </td>
                                <td>
                                    @if($banner->category)
                                    <span class="badge badge-primary">{{ $banner->category }}</span>
                                    @else
                                    <span class="text-slate-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td>
                                    <label class="toggle-switch">
                                        <input type="checkbox"
                                            {{ $banner->status === 'active' ? 'checked' : '' }}
                                            onchange="toggleStatus({{ $banner->id }})">
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span class="ml-2 text-sm {{ $banner->status === 'active' ? 'text-green-600' : 'text-slate-400' }}">
                                        {{ ucfirst($banner->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-sm">
                                        @if($banner->start_time || $banner->end_time)
                                        <div class="flex items-center gap-1 text-slate-600">
                                            <i class="fas fa-clock text-xs"></i>
                                            @if($banner->end_time)
                                            <span class="countdown-timer" data-end-time="{{ $banner->end_time->toISOString() }}">
                                                {{ $banner->end_time->diffForHumans() }}
                                            </span>
                                            @else
                                            <span>Ongoing</span>
                                            @endif
                                        </div>
                                        @else
                                        <span class="text-slate-400">Always</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-semibold text-sm">
                                        {{ $banner->position }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex justify-center gap-2">
                                        @can('edit banner')
                                        <a href="{{ route('admin.hero-banners.edit', $banner) }}"
                                            class="action-pill"
                                            title="Edit banner">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @endcan
                                        <button onclick="duplicateBanner({{ $banner->id }})"
                                            class="action-pill"
                                            title="Duplicate banner">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                        @can('delete banner')
                                        <button onclick="confirmDelete('{{ route('admin.hero-banners.destroy', $banner) }}')"
                                            class="action-pill danger"
                                            title="Delete banner">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-12">
                                    <div class="table-empty" data-table-empty>
                                        <i class="fas fa-images"></i>
                                        <p class="mt-4 text-lg font-bold text-slate-900">No banners found</p>
                                        <p class="text-sm text-slate-500">Create your first hero banner to get started.</p>
                                        <a href="{{ route('admin.hero-banners.create') }}" class="btn-primary btn-soft mt-4 px-6 py-2 text-white inline-block">
                                            <i class="fas fa-plus mr-2"></i>Create Banner
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($banners->hasPages())
                <div class="table-pagination">
                    <div class="pagination-info">
                        Showing {{ $banners->firstItem() ?? 0 }} to {{ $banners->lastItem() ?? 0 }} of {{ $banners->total() }} results
                    </div>
                    <div class="pagination">
                        @if($banners->onFirstPage())
                        <span class="page-item disabled">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                        @else
                        <a href="{{ $banners->previousPageUrl() }}" class="page-item">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        @endif

                        @foreach($banners->getUrlRange(1, $banners->lastPage()) as $page => $url)
                        @if($page == $banners->currentPage())
                        <span class="page-item active">{{ $page }}</span>
                        @else
                        <a href="{{ $url }}" class="page-item">{{ $page }}</a>
                        @endif
                        @endforeach

                        @if($banners->hasMorePages())
                        <a href="{{ $banners->nextPageUrl() }}" class="page-item">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        @else
                        <span class="page-item disabled">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal-backdrop hidden">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Delete Banner</h3>
            <button onclick="closeDeleteModal()" class="modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <p class="text-slate-600">Are you sure you want to delete this banner? This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button onclick="closeDeleteModal()" class="btn-secondary px-4 py-2">Cancel</button>
            <a href="#" id="deleteUrl" class="btn-danger px-4 py-2 text-white">Delete</a>
        </div>
    </div>
</div>

<!-- Duplicate Form (Hidden) -->
<form id="duplicateForm" method="POST" style="display: none;">
    @csrf
</form>
@endsection

@push('scripts')
<script>
    // Search functionality
    let searchTimeout;

    function searchBanners(value) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const url = new URL(window.location.href);
            if (value) {
                url.searchParams.set('search', value);
            } else {
                url.searchParams.delete('search');
            }
            window.location.href = url.toString();
        }, 300);
    }

    // Filter by status
    function filterByStatus(value) {
        const url = new URL(window.location.href);
        if (value) {
            url.searchParams.set('status', value);
        } else {
            url.searchParams.delete('status');
        }
        window.location.href = url.toString();
    }

    // Toggle status
    function toggleStatus(bannerId) {
        fetch(`/admin/hero-banners/${bannerId}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const row = document.querySelector(`tr[data-banner-id="${bannerId}"]`);
                    if (data.status === 'active') {
                        row.classList.remove('opacity-60');
                    } else {
                        row.classList.add('opacity-60');
                    }
                }
            });
    }

    // Duplicate banner
    function duplicateBanner(bannerId) {
        if (confirm('Duplicate this banner?')) {
            fetch(`/admin/hero-banners/${bannerId}/duplicate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    }
                });
        }
    }

    // Delete confirmation
    function confirmDelete(url) {
        document.getElementById('deleteUrl').href = url;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Close modal on backdrop click
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
@endpush