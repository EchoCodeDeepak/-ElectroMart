@extends('admin.layout')

@section('title', 'Edit Hero Banner')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Hero Banner</h1>
            <p class="page-subtitle">Update banner content, images, and scheduling.</p>
        </div>
        <a href="{{ route('admin.hero-banners.index') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Banners</span>
        </a>
    </div>

    @if ($errors->any())
    <div class="admin-alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="admin-panel">
        <div class="panel-body">
            <form action="{{ route('admin.hero-banners.update', $heroBanner) }}" method="POST" enctype="multipart/form-data" class="form-grid">
                @csrf
                @method('PUT')

                <div class="form-grid two-col">
                    <!-- Left Column - Content -->
                    <div class="form-section">
                        <div class="field-group">
                            <label for="title" class="field-label required">Title</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $heroBanner->title) }}" class="field-input @error('title') field-error @enderror" placeholder="e.g., Pro Gaming Console" required>
                            @error('title')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="description" class="field-label">Description</label>
                            <textarea id="description" name="description" rows="5" class="field-textarea @error('description') field-error @enderror" placeholder="Brief description of the offer...">{{ old('description', $heroBanner->description) }}</textarea>
                            @error('description')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="category" class="field-label">Category Tag</label>
                            <input type="text" id="category" name="category" value="{{ old('category', $heroBanner->category) }}" class="field-input @error('category') field-error @enderror" placeholder="e.g., Gaming, Electronics">
                            @error('category')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="badge_text" class="field-label">Badge Text</label>
                            <input type="text" id="badge_text" name="badge_text" value="{{ old('badge_text', $heroBanner->badge_text) }}" class="field-input @error('badge_text') field-error @enderror" placeholder="e.g., Free Controller">
                            @error('badge_text')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="button_text" class="field-label">Button Text</label>
                            <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $heroBanner->button_text) }}" class="field-input @error('button_text') field-error @enderror" placeholder="Buy Now">
                            @error('button_text')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="button_link" class="field-label">Button Link</label>
                            <input type="text" id="button_link" name="button_link" value="{{ old('button_link', $heroBanner->button_link) }}" class="field-input @error('button_link') field-error @enderror" placeholder="/product/1 or https://...">
                            @error('button_link')<p class="field-message">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Right Column - Media & Settings -->
                    <div class="form-section">
                        <!-- Pricing -->
                        <div class="flex gap-4">
                            <div class="field-group flex-1">
                                <label for="price" class="field-label">Price (₹)</label>
                                <input type="number" id="price" name="price" value="{{ old('price', $heroBanner->price) }}" step="0.01" min="0" class="field-input @error('price') field-error @enderror" placeholder="9999">
                                @error('price')<p class="field-message">{{ $message }}</p>@enderror
                            </div>
                            <div class="field-group flex-1">
                                <label for="old_price" class="field-label">Old Price (₹)</label>
                                <input type="number" id="old_price" name="old_price" value="{{ old('old_price', $heroBanner->old_price) }}" step="0.01" min="0" class="field-input @error('old_price') field-error @enderror" placeholder="12999">
                                @error('old_price')<p class="field-message">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="discount" class="field-label">Discount %</label>
                            <input type="number" id="discount" name="discount" value="{{ old('discount', $heroBanner->discount) }}" min="0" max="100" class="field-input @error('discount') field-error @enderror" placeholder="Auto calculated">
                            @error('discount')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <!-- Image Upload -->
                        <div class="field-group">
                            <label for="image" class="field-label">Upload New Image</label>
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="hidden @error('image') field-error @enderror" onchange="previewImage(event)">
                                <label for="image" class="cursor-pointer" id="imageLabel">
                                    <i class="fas fa-cloud-arrow-up text-3xl text-slate-400"></i>
                                    <p class="mt-3 font-semibold text-slate-700">Choose new banner image</p>
                                    <p class="mt-1 text-sm text-slate-500">PNG, JPG, WEBP up to 2MB</p>
                                </label>
                                <div id="imagePreview" class="mt-4 hidden">
                                    <img src="" alt="Preview" class="h-32 w-full rounded-2xl object-cover border border-slate-200">
                                    <button type="button" onclick="removeImage()" class="mt-2 text-sm text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash mr-1"></i> Remove
                                    </button>
                                </div>
                            </div>
                            @error('image')<p class="field-message">{{ $message }}</p>@enderror

                            @if($heroBanner->image && file_exists(public_path('storage/' . $heroBanner->image)))
                            <div class="mt-4 p-4 bg-slate-50 rounded-2xl">
                                <p class="text-sm font-semibold text-slate-700 mb-2">Current Image:</p>
                                <img src="{{ asset('storage/' . $heroBanner->image) }}" alt="{{ $heroBanner->title }}" class="h-32 w-full rounded-2xl object-cover border border-slate-200">
                            </div>
                            @endif
                        </div>

                        <!-- Schedule -->
                        <div class="field-group">
                            <label for="start_time" class="field-label">Start Date & Time</label>
                            <input type="datetime-local" id="start_time" name="start_time" value="{{ old('start_time', $heroBanner->start_time ? $heroBanner->start_time->format('Y-m-d\TH:i') : '') }}" class="field-input @error('start_time') field-error @enderror">
                            @error('start_time')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="end_time" class="field-label">End Date & Time</label>
                            <input type="datetime-local" id="end_time" name="end_time" value="{{ old('end_time', $heroBanner->end_time ? $heroBanner->end_time->format('Y-m-d\TH:i') : '') }}" class="field-input @error('end_time') field-error @enderror">
                            @error('end_time')<p class="field-message">{{ $message }}</p>@enderror
                        </div>

                        <!-- Settings -->
                        <div class="flex gap-4">
                            <div class="field-group flex-1">
                                <label for="position" class="field-label">Position</label>
                                <input type="number" id="position" name="position" value="{{ old('position', $heroBanner->position) }}" min="0" class="field-input @error('position') field-error @enderror">
                                @error('position')<p class="field-message">{{ $message }}</p>@enderror
                            </div>
                            <div class="field-group flex-1">
                                <label for="status" class="field-label">Status</label>
                                <select id="status" name="status" class="field-select @error('status') field-error @enderror">
                                    <option value="active" {{ old('status', $heroBanner->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $heroBanner->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')<p class="field-message">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="product_id" class="field-label">Related Product</label>
                            <select id="product_id" name="product_id" class="field-select @error('product_id') field-error @enderror">
                                <option value="">Select a product...</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id', $heroBanner->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} - ₹{{ number_format($product->price, 2) }}
                                </option>
                                @endforeach
                            </select>
                            @error('product_id')<p class="field-message">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.hero-banners.index') }}" class="btn-secondary btn-soft px-6 py-3">Cancel</a>
                    <button type="submit" class="btn-primary btn-soft px-6 py-3 text-white">
                        <i class="fas fa-save text-sm"></i>
                        <span>Update Banner</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector('#imagePreview img').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('imageLabel').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        document.getElementById('image').value = '';
        document.getElementById('imagePreview').classList.add('hidden');
        document.getElementById('imageLabel').classList.remove('hidden');
    }
</script>
@endpush