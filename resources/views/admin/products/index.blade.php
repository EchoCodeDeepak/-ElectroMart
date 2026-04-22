@extends('admin.layout')

@section('title', 'Products')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Products</h1>
            <p class="page-subtitle">Manage products, pricing, stock, and status in a streamlined catalog system.</p>
        </div>
        @can('create product')
        <a href="{{ route('admin.products.create') }}" class="btn-primary btn-soft px-6 py-3 text-white">
            <i class="fas fa-plus text-sm"></i>
            <span>Add Product</span>
        </a>
        @endcan
    </div>

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Catalog</h2>
                <!-- <p class="panel-subtitle">Products, pricing, stock, and status with the same structure used across all admin modules.</p> -->
            </div>
            <div class="total-count-badge">
                <span class="badge badge-info bg-slate-200 text-slate-800">{{ $products->total() }} Total Products</span>
            </div>
        </div>
        <div class="panel-body pt-4">
            <div class="table-shell" data-table-container>
                <div class="table-toolbar">
                    <div class="table-search">
                        <i class="fas fa-search table-search-icon"></i>
                        <input type="text" class="table-search-input" placeholder="Search products..." data-table-search>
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
                                <th class="text-center"><button class="sort-button" data-sort-index="0">Product <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="1">Category <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="2">Price <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="3">Stock <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center"><button class="sort-button" data-sort-index="4">Status <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-4">
                                        @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-14 w-14 rounded-2xl object-cover border border-slate-200">
                                        @else
                                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-200 bg-slate-100 text-slate-400">
                                            <i class="fas fa-image"></i>
                                        </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                            <p class="truncate text-sm text-slate-500 truncate-cell" title="{{ $product->description }}">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary">{{ $product->category->name ?? 'No Category' }}</span>
                                </td>
                                <td class="text-center font-semibold text-slate-900">
                                    Rs {{ number_format($product->price, 2) }}
                                </td>
                                <td class="text-center">
                                    <span class="font-semibold {{ $product->stock > 10 ? 'text-emerald-700' : ($product->stock > 0 ? 'text-amber-700' : 'text-rose-700') }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $product->stock > 10 ? 'badge-success' : ($product->stock > 0 ? 'badge-warning' : 'badge-danger') }}">
                                        {{ $product->stock > 0 ? ($product->stock > 10 ? 'Healthy Stock' : 'Low Stock') : 'Out of Stock' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        @can('view products')
                                        <a href="{{ route('admin.products.show', $product) }}" class="action-pill" title="View product">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @endcan

                                        @can('edit product')
                                        <a href="{{ route('admin.products.edit', $product) }}" class="action-pill" title="Edit product">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @endcan

                                        @can('delete product')
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-pill danger" title="Delete product">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @endcan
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
                    <i class="fas fa-box"></i>
                    <p class="mt-4 text-lg font-bold text-slate-900">No data found</p>
                    <p class="mt-1 text-sm text-slate-500">Try a different search or add a new product.</p>
                </div>
            </div>

            @if($products->hasPages())
            <div class="pagination-shell mt-6">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection