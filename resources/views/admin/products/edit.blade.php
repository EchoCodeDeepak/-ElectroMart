@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Product</h1>
            <p class="page-subtitle">Maintain the same polished edit flow while updating details and managing gallery images.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Products</span>
        </a>
    </div>

    <div class="admin-panel">
        <div class="panel-body">
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">There were some errors with your submission:</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="form-grid">
                @csrf
                @method('PUT')

                <div class="form-grid two-col">
                    <div class="form-section">
                        <div class="field-group">
                            <label class="field-label">Product Name</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="field-input" required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label class="field-label">Description</label>
                            <textarea name="description" rows="6" class="field-textarea" required>{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label class="field-label">Category</label>
                            <select name="category_id" class="field-select" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="field-group">
                            <label class="field-label">Price</label>
                            <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" class="field-input" required>
                            @error('price')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label class="field-label">Stock Quantity</label>
                            <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" class="field-input" required>
                            @error('stock')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label class="field-label">Upload Additional Images</label>
                            <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="field-input" onchange="previewImages(event)">
                            <div id="imagesPreview" class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3"></div>
                            @error('images.*')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                @if($product->images->count())
                    <div class="field-group">
                        <label class="field-label">Current Images</label>
                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            @foreach($product->images as $image)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" class="h-40 w-full rounded-2xl object-cover" alt="product image">
                                    <div class="mt-3 flex items-center justify-between gap-2">
                                        <form action="{{ route('admin.products.images.primary', ['product' => $product->id, 'image' => $image->id]) }}" method="POST">
                                            @csrf
                                            <button class="badge {{ $image->is_primary ? 'badge-success' : 'badge-neutral' }}">
                                                {{ $image->is_primary ? 'Primary' : 'Set Primary' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.products.images.destroy', ['product' => $product->id, 'image' => $image->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="badge badge-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.products.index') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-save text-sm"></i>
                        <span>Update Product</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImages(event) {
    const files = Array.from(event.target.files);
    const container = document.getElementById('imagesPreview');
    container.innerHTML = '';
    files.forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'h-24 w-full rounded-2xl object-cover border border-slate-200';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection
