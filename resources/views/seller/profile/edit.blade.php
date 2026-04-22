@extends('seller.layout')

@section('title', 'Edit Profile - Seller Dashboard')
@section('page-title', 'Edit Profile')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="shop_name" class="form-label">Shop Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('shop_name') is-invalid @enderror" 
                               id="shop_name" name="shop_name" value="{{ old('shop_name', $seller->shop_name) }}">
                        @error('shop_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Store Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $seller->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Primary Category</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                            <option value="">Select Category</option>
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}" @if(old('category_id', $seller->category_id) == $category->id) selected @endif>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" value="{{ old('city', $seller->city) }}">
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                   id="state" name="state" value="{{ old('state', $seller->state) }}">
                            @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" class="form-control @error('country') is-invalid @enderror" 
                                   id="country" name="country" value="{{ old('country', $seller->country) }}">
                            @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $seller->phone) }}">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <h6 class="mt-4 mb-3"><strong>Media</strong></h6>
                    
                    <div class="mb-3">
                        <label for="logo" class="form-label">Shop Logo</label>
                        @if($seller->logo_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $seller->logo_path) }}" alt="Logo" style="max-width: 150px; border-radius: 5px;">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                               id="logo" name="logo" accept="image/*">
                        <small class="form-text text-muted">Max 2MB. Formats: JPEG, PNG, WebP</small>
                        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="banner" class="form-label">Shop Banner</label>
                        @if($seller->banner_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $seller->banner_path) }}" alt="Banner" style="max-width: 100%; border-radius: 5px; max-height: 200px;">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('banner') is-invalid @enderror" 
                               id="banner" name="banner" accept="image/*">
                        <small class="form-text text-muted">Max 5MB. Formats: JPEG, PNG, WebP</small>
                        @error('banner') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <a href="{{ route('seller.profile.show') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Account Links</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('seller.profile.bank-details') }}" class="d-block mb-2">
                    <i class="fas fa-university"></i> Bank Details
                </a>
                <a href="{{ route('seller.profile.documents') }}" class="d-block">
                    <i class="fas fa-file"></i> Upload Documents
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
