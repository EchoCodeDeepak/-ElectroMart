@extends('admin.layout')

@section('title', $product->name . ' - Product Details')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $product->name }}</h1>
            <p class="page-subtitle">Product details and image gallery management.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn-secondary btn-soft px-6 py-3">
                <i class="fas fa-edit text-sm"></i>
                <span>Edit Product</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary btn-soft px-6 py-3">
                <i class="fas fa-arrow-left text-sm"></i>
                <span>Back to Products</span>
            </a>
        </div>
    </div>

    <div class="admin-panel">
        <div class="panel-body">
            <!-- Product Info Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <!-- Main Product Image -->
                <div class="lg:col-span-1">
                    <div class="rounded-2xl overflow-hidden bg-slate-100">
                        <img src="{{ asset('storage/' . ($product->image ?? 'images/products/default.png')) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-80 object-cover">
                    </div>

                    <!-- Product Images Gallery -->
                    @if($product->images && $product->images->count() > 0)
                    <div class="mt-4">
                        <h4 class="font-semibold text-slate-700 mb-3">All Images ({{ $product->images->count() }})</h4>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($product->images as $image)
                            <div class="relative group rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="Product image"
                                    class="w-full h-24 object-cover">
                                @if($image->is_primary)
                                <span class="absolute top-1 left-1 bg-secondary text-white text-xs px-2 py-0.5 rounded-full">Main</span>
                                @endif
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                    <form action="{{ route('admin.products.images.primary', ['product' => $product->id, 'image' => $image->id]) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="p-2 bg-white rounded-full text-slate-700 hover:text-secondary" title="Set as Primary">
                                            <i class="fas fa-star text-sm"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.products.images.destroy', ['product' => $product->id, 'image' => $image->id]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this image?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-white rounded-full text-slate-700 hover:text-red-500" title="Delete">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="lg:col-span-2">
                    <div class="bg-slate-50 rounded-2xl p-6">
                        <div class="flex items-start justify-between mb-6">
                            <div>
                                <span class="badge badge-primary">{{ $product->category->name ?? 'No Category' }}</span>
                                <h2 class="text-2xl font-bold text-slate-900 mt-3">{{ $product->name }}</h2>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl font-bold text-primary">₹{{ number_format($product->price, 2) }}</div>
                                @if($product->stock > 10)
                                <span class="badge badge-success mt-2">In Stock ({{ $product->stock }})</span>
                                @elseif($product->stock > 0)
                                <span class="badge badge-warning mt-2">Low Stock ({{ $product->stock }})</span>
                                @else
                                <span class="badge badge-danger mt-2">Out of Stock</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-6">
                            <h4 class="font-semibold text-slate-700 mb-2">Description</h4>
                            <p class="text-slate-600 leading-relaxed">{{ $product->description }}</p>
                        </div>

                        <div class="border-t border-slate-200 pt-6">
                            <h4 class="font-semibold text-slate-700 mb-4">Product Information</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white rounded-xl p-4">
                                    <span class="text-sm text-slate-500">Product ID</span>
                                    <p class="font-semibold text-slate-900">#{{ $product->id }}</p>
                                </div>
                                <div class="bg-white rounded-xl p-4">
                                    <span class="text-sm text-slate-500">Stock Quantity</span>
                                    <p class="font-semibold text-slate-900">{{ $product->stock }} units</p>
                                </div>
                                <div class="bg-white rounded-xl p-4">
                                    <span class="text-sm text-slate-500">Category</span>
                                    <p class="font-semibold text-slate-900">{{ $product->category->name ?? 'N/A' }}</p>
                                </div>
                                <div class="bg-white rounded-xl p-4">
                                    <span class="text-sm text-slate-500">Total Images</span>
                                    <p class="font-semibold text-slate-900">{{ $product->images->count() ?? 0 }} images</p>
                                </div>
                                <div class="bg-white rounded-xl p-4">
                                    <span class="text-sm text-slate-500">Created</span>
                                    <p class="font-semibold text-slate-900">{{ $product->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="bg-white rounded-xl p-4">
                                    <span class="text-sm text-slate-500">Last Updated</span>
                                    <p class="font-semibold text-slate-900">{{ $product->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews Section -->
                    @if($product->reviews && $product->reviews->count() > 0)
                    <div class="mt-8">
                        <h3 class="text-lg font-bold text-slate-900 mb-4">Customer Reviews ({{ $product->reviews->count() }})</h3>
                        <div class="space-y-4">
                            @foreach($product->reviews->take(5) as $review)
                            <div class="bg-slate-50 rounded-xl p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-secondary"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $review->user->name ?? 'Anonymous' }}</p>
                                            <p class="text-sm text-slate-500">{{ $review->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex text-yellow-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-slate-300' }}"></i>
                                            @endfor
                                    </div>
                                </div>
                                <p class="text-slate-600">{{ $review->comment ?? 'No comment provided.' }}</p>
                            </div>
                            @endforeach
                        </div>
                        @if($product->reviews->count() > 5)
                        <p class="text-center text-slate-500 mt-4">And {{ $product->reviews->count() - 5 }} more reviews...</p>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap justify-between items-center border-t border-slate-200 pt-6">
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger btn-soft px-6 py-3">
                        <i class="fas fa-trash text-sm"></i>
                        <span>Delete Product</span>
                    </button>
                </form>

                <div class="flex gap-3">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-edit text-sm"></i>
                        <span>Edit Product</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection