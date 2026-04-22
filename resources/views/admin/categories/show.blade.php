@extends('admin.layout')

@section('title', 'Category Details')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $category->name }}</h1>
            <p class="page-subtitle">{{ $category->description }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn-primary btn-soft px-6 py-3 text-white">
                <i class="fas fa-pen text-sm"></i>
                <span>Edit Category</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary btn-soft px-6 py-3">
                <i class="fas fa-arrow-left text-sm"></i>
                <span>Back to Categories</span>
            </a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr,1.2fr]">
        <div class="admin-panel">
            <div class="panel-body space-y-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Name</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $category->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Slug</p>
                    <p class="mt-2 rounded-2xl bg-slate-50 px-4 py-3 font-mono text-sm text-slate-700">{{ $category->slug }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Products Count</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ $category->products_count }}</p>
                </div>
                @if($category->image)
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Image</p>
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="mt-3 h-56 w-full rounded-[1.5rem] object-cover border border-slate-200">
                    </div>
                @endif
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Created</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">{{ $category->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Updated</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">{{ $category->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Products</h2>
                    <p class="panel-subtitle">Recent products connected to this category.</p>
                </div>
            </div>
            <div class="panel-body pt-4">
                @if($category->products->count() > 0)
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach($category->products->take(6) as $product)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex gap-4">
                                    <img src="{{ asset('storage/' . ($product->primary_image ?? $product->image ?? 'images/products/default.png')) }}" alt="{{ $product->name }}" class="h-20 w-20 rounded-2xl object-cover border border-slate-200">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-semibold text-slate-900">{{ $product->name }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($product->description, 70) }}</p>
                                        <div class="mt-3 flex items-center justify-between">
                                            <span class="font-bold text-slate-900">Rs {{ number_format($product->price, 2) }}</span>
                                            <span class="badge badge-success">{{ $product->stock }} in stock</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 text-center">
                        <i class="fas fa-box-open text-5xl text-slate-300"></i>
                        <p class="mt-5 text-xl font-bold text-slate-900">No Products Yet</p>
                        <p class="mt-2 text-sm text-slate-500">This category does not have products assigned yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
