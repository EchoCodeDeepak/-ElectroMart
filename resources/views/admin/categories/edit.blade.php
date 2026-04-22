@extends('admin.layout')

@section('title', 'Edit Category')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Category</h1>
            <p class="page-subtitle">Update category details while keeping the same polished editing patterns used across the admin.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Categories</span>
        </a>
    </div>

    <div class="admin-panel max-w-4xl">
        <div class="panel-body">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="form-grid">
                @csrf
                @method('PUT')

                <div class="field-group">
                    <label for="name" class="field-label">Category Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="field-input @error('name') field-error @enderror" required>
                    @error('name')<p class="field-message">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label for="description" class="field-label">Description</label>
                    <textarea id="description" name="description" rows="5" class="field-textarea @error('description') field-error @enderror" required>{{ old('description', $category->description) }}</textarea>
                    @error('description')<p class="field-message">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label for="image" class="field-label">Category Image</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="field-input">
                    @if($category->image)
                        <div class="mt-3">
                            <img src="{{ asset('storage/'.$category->image) }}" alt="Category" class="h-28 rounded-2xl border border-slate-200">
                        </div>
                    @endif
                    @error('image')<p class="field-message">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-save text-sm"></i>
                        <span>Update Category</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
