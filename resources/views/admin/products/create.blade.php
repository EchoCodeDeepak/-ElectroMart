@extends('admin.layout')

@section('title', 'Create Product')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Create Product</h1>
            <p class="page-subtitle">Use the shared product form pattern for pricing, stock, media, and categorization.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Products</span>
        </a>
    </div>

    <div class="admin-panel">
        <div class="panel-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
                @csrf

                <div class="form-grid two-col">
                    <div class="form-section">
                        <div class="field-group">
                            <label for="name" class="field-label">Product Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="field-input @error('name') field-error @enderror" required>
                            @error('name')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="description" class="field-label">Description</label>
                            <textarea id="description" name="description" rows="6" class="field-textarea @error('description') field-error @enderror" required>{{ old('description') }}</textarea>
                            @error('description')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="category_id" class="field-label">Category</label>
                            <select id="category_id" name="category_id" class="field-select @error('category_id') field-error @enderror" required>
                                <option value="">Select a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="field-message">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="field-group">
                            <label for="price" class="field-label">Price</label>
                            <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" class="field-input @error('price') field-error @enderror" required>
                            @error('price')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="stock" class="field-label">Stock Quantity</label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0" class="field-input @error('stock') field-error @enderror" required>
                            @error('stock')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="images" class="field-label">Product Images</label>
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                                <input type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="hidden" onchange="previewImages(event)">
                                <label for="images" class="cursor-pointer">
                                    <i class="fas fa-cloud-arrow-up text-3xl text-slate-400"></i>
                                    <p class="mt-3 font-semibold text-slate-700">Choose product images</p>
                                    <p class="mt-1 text-sm text-slate-500">PNG, JPG, WEBP up to 2MB each</p>
                                </label>
                                <div id="imagesPreview" class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3"></div>
                            </div>
                            @error('images.*')<p class="field-message">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.products.index') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-save text-sm"></i>
                        <span>Create Product</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImages(event) {
    const files = Array.from(event.target.files);
    const previewContainer = document.getElementById('imagesPreview');
    previewContainer.innerHTML = '';

    files.forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'h-24 w-full rounded-2xl object-cover border border-slate-200';
            previewContainer.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection
