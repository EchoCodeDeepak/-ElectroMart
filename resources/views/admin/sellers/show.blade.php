@extends('admin.layout')

@section('title', 'Seller Details - Admin')
@section('page-title', 'Seller: ' . $seller->shop_name)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Store Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Shop Name</h6>
                        <p><strong>{{ $seller->shop_name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Owner</h6>
                        <p><strong>{{ $seller->user->name }}</strong></p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>Email</h6>
                        <p>{{ $seller->user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Phone</h6>
                        <p>{{ $seller->phone }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>Location</h6>
                        <p>{{ $seller->city }}, {{ $seller->state }}, {{ $seller->country }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Member Since</h6>
                        <p>{{ $seller->created_at->format('d M Y') }}</p>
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
                        <h6>Products</h6>
                        <h3>{{ $seller->products()->count() }}</h3>
                    </div>
                    <div class="col-md-4">
                        <h6>Rating</h6>
                        <h3>{{ number_format($seller->rating, 1) }} ⭐</h3>
                    </div>
                    <div class="col-md-4">
                        <h6>Total Revenue</h6>
                        <h3>₹{{ number_format($seller->earnings()->sum('gross_amount'), 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Status Management</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Active Status</label>
                    <p>
                        <span class="badge bg-{{ $seller->is_active ? 'success' : 'danger' }} text-white" style="padding: 10px; font-size: 14px;">
                            {{ $seller->is_active ? 'ACTIVE' : 'INACTIVE' }}
                        </span>
                    </p>
                    <form action="{{ route('admin.sellers.toggle-status', $seller) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-{{ $seller->is_active ? 'danger' : 'success' }} w-100">
                            {{ $seller->is_active ? 'Deactivate' : 'Activate' }} Seller
                        </button>
                    </form>
                </div>
                
                <div class="mb-3 border-top pt-3">
                    <label class="form-label">Verification Status</label>
                    <p>
                        <span class="badge bg-{{ $seller->is_verified ? 'success' : 'warning' }}" style="padding: 10px; font-size: 14px;">
                            {{ $seller->is_verified ? 'VERIFIED' : 'PENDING' }}
                        </span>
                    </p>
                    
                    @if(!$seller->is_verified)
                        <form action="{{ route('admin.sellers.verify', $seller) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                Verify Seller
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('admin.sellers.review', $seller) }}" class="btn btn-outline-primary w-100">
                        Review Documents
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Activity</h5>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Total Products:</strong> {{ $seller->products()->count() }}<br>
                    <strong>Total Orders:</strong> 0<br>
                    <strong>Total Sales:</strong> ₹{{ number_format($seller->earnings()->sum('gross_amount'), 2) }}
                </small>
            </div>
        </div>
    </div>
</div>

@endsection
