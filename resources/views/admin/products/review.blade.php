@extends('admin.layout')

@section('title', 'Review Product - Admin')
@section('page-title', 'Product Review for Approval')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Product Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Product Name</h6>
                        <p><strong>{{ $product->name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Price</h6>
                        <p><strong>₹{{ number_format($product->price, 2) }}</strong></p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Category</h6>
                        <p><strong>{{ $product->category->name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Stock</h6>
                        <p><strong>{{ $product->stock }} units</strong></p>
                    </div>
                </div>
                
                <div class="mb-3">
                    <h6>Description</h6>
                    <p>{{ $product->description }}</p>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Product Images</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($product->images as $image)
                        <div class="col-md-4 mb-3">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product"
                                 style="width: 100%; border-radius: 5px; border: {{ $image->is_primary ? '3px solid #28a745' : '1px solid #ddd' }};">
                            @if($image->is_primary)
                                <small class="text-success"><strong>Primary Image</strong></small>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Seller Information</h5>
            </div>
            <div class="card-body">
                <h6>{{ $product->seller->shop_name }}</h6>
                <p class="text-muted">
                    Email: {{ $product->seller->user->email }}<br>
                    Phone: {{ $product->seller->phone }}<br>
                    Location: {{ $product->seller->city }}, {{ $product->seller->state }}
                </p>
                <p>
                    <small>
                        Seller Status: 
                        <span class="badge bg-{{ $product->seller->is_verified ? 'success' : 'warning' }}">
                            {{ $product->seller->is_verified ? 'Verified' : 'Pending' }}
                        </span>
                    </small>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Approve Product</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Approve this product to make it visible to customers</p>
                <form action="{{ route('admin.products.approve', $product) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check"></i> Approve Product
                    </button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Reject Product</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.products.reject', $product) }}" method="POST" id="rejectForm">
                    @csrf
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-times"></i> Reject Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
