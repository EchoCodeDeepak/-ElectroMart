@extends('seller.layout')

@section('title', 'Seller Profile - Seller Dashboard')
@section('page-title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            @if($seller->logo_path)
                <img src="{{ asset('storage/' . $seller->logo_path) }}" alt="{{ $seller->shop_name }}" 
                     style="width: 100%; height: 200px; object-fit: cover;">
            @else
                <div style="width: 100%; height: 200px; background-color: #e0e0e0; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-store" style="font-size: 48px; color: #999;"></i>
                </div>
            @endif
            <div class="card-body">
                <h5>{{ $seller->shop_name }}</h5>
                <p class="text-muted">Seller ID: {{ $seller->id }}</p>
                
                @if($seller->is_verified)
                    <span class="badge bg-success mb-2"><i class="fas fa-verified"></i> Verified</span>
                @else
                    <span class="badge bg-warning mb-2"><i class="fas fa-hourglass"></i> Pending</span>
                @endif
                
                @if($seller->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
                
                <div class="mt-3">
                    <a href="{{ route('seller.profile.edit') }}" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                </div>
                
                <div class="mt-2">
                    <a href="{{ route('seller.profile.bank-details') }}" class="btn btn-outline-primary btn-sm w-100">
                        <i class="fas fa-university"></i> Bank Details
                    </a>
                </div>
                
                <div class="mt-2">
                    <a href="{{ route('seller.profile.documents') }}" class="btn btn-outline-primary btn-sm w-100">
                        <i class="fas fa-file"></i> Documents
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Store Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted"><small>SHOP NAME</small></label>
                        <p class="mb-0"><strong>{{ $seller->shop_name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted"><small>MEMBER SINCE</small></label>
                        <p class="mb-0"><strong>{{ $seller->created_at->format('d M Y') }}</strong></p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted"><small>CATEGORY</small></label>
                        <p class="mb-0"><strong>{{ $seller->category->name ?? 'Not set' }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted"><small>PHONE</small></label>
                        <p class="mb-0"><strong>{{ $seller->phone ?? 'Not provided' }}</strong></p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <label class="text-muted"><small>LOCATION</small></label>
                        <p class="mb-0">
                            <strong>
                                {{ $seller->city }}, {{ $seller->state }}, {{ $seller->country }}
                            </strong>
                        </p>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <label class="text-muted"><small>ABOUT</small></label>
                        <p class="mb-0">{{ $seller->description ?? 'No description' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Performance Metrics</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-warning">{{ $seller->rating }}⭐</h3>
                            <p class="text-muted">Rating</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-primary">{{ $seller->total_reviews }}</h3>
                            <p class="text-muted">Reviews</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-success">{{ $seller->products()->count() }}</h3>
                            <p class="text-muted">Products</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
