@extends('admin.layout')

@section('title', 'Categories')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Categories</h1>
            <!-- <p class="page-subtitle">Organize catalog structure with the same premium table, toolbar, and action system used throughout the admin.</p> -->
            <p class="page-subtitle">Manage names, slugs, product counts, and structure from one consistent surface.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary btn-soft px-6 py-3 text-white">
            <i class="fas fa-plus text-sm"></i>
            <span>Add Category</span>
        </a>
    </div>

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Category Library</h2>
                <!-- <p class="panel-subtitle">Manage names, slugs, product counts, and structure from one consistent surface.</p> -->
            </div>
            <div class="total-count-badge">
                <span class="badge badge-info bg-slate-200 text-slate-800">{{ $categories->total() }} Total Categories</span>
            </div>
        </div>

        <div class="panel-body space-y-6">
            <div class="table-shell" data-table-container>
                <div class="table-toolbar">
                    <div class="table-search">
                        <i class="fas fa-search table-search-icon"></i>
                        <input type="text" class="table-search-input" placeholder="Search categories..." data-table-search>
                    </div>
                    <div class="table-meta" data-table-meta></div>
                </div>
                <div class="table-loading" data-table-loading>
                    <div class="skeleton-row"><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div></div>
                    <div class="skeleton-row"><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div></div>
                </div>
                <div class="table-scroll">
                <table class="admin-table">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="text-center"><button class="sort-button" data-sort-index="0"># <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="1">Name <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="2">Slug <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="3">Products <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="4">Created <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="text-center">{{ $category->id }}</td>
                                <td class="text-center font-semibold text-slate-900">{{ $category->name }}</td>
                                <td class="text-center"><span class="font-mono text-sm text-slate-500 truncate-cell" title="{{ $category->slug }}">{{ $category->slug }}</span></td>
                                <td class="text-center"><span class="badge badge-primary">{{ $category->products_count }} products</span></td>
                                <td class="text-center text-sm text-slate-500">{{ $category->created_at->format('Y-m-d') }}</td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.categories.show', $category->id) }}" class="action-pill" title="View category">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="action-pill" title="Edit category">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @if($category->products_count == 0)
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-pill danger" title="Delete category">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr data-static-row style="display: none;">
                                <td colspan="6"></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                <div class="table-empty" data-table-empty>
                    <i class="fas fa-tags"></i>
                    <p class="mt-4 text-lg font-bold text-slate-900">No data found</p>
                    <p class="mt-1 text-sm text-slate-500">Try a different search or create a new category.</p>
                </div>
            </div>

            @if($categories->hasPages())
                <div class="pagination-shell">{{ $categories->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
