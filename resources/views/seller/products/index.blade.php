@extends('seller.layout')

@section('title', 'Products - Seller Dashboard')
@section('page-title', 'My Products')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
            <select name="status" class="form-select" style="max-width: 150px;">
                <option value="">All Status</option>
                <option value="pending" @if(request('status') === 'pending') selected @endif>Pending</option>
                <option value="approved" @if(request('status') === 'approved') selected @endif>Approved</option>
                <option value="rejected" @if(request('status') === 'rejected') selected @endif>Rejected</option>
            </select>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('seller.products.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Approval</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            @else
                                <div style="width: 50px; height: 50px; background-color: #e0e0e0; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <br>
                            <small class="text-muted">SKU: {{ $product->id }}</small>
                        </td>
                        <td><strong>₹{{ number_format($product->price, 2) }}</strong></td>
                        <td>
                            @if($product->stock > 10)
                                <span class="badge bg-success">{{ $product->stock }}</span>
                            @elseif($product->stock > 0)
                                <span class="badge bg-warning">{{ $product->stock }}</span>
                            @else
                                <span class="badge bg-danger">Out of Stock</span>
                            @endif
                        </td>
                        <td>
                            @if($product->status === 'active')
                                <span class="badge bg-success"><i class="fas fa-check"></i> Active</span>
                            @else
                                <span class="badge bg-secondary"><i class="fas fa-ban"></i> Inactive</span>
                            @endif
                        </td>
                        <td>
                            @if($product->approval_status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($product->approval_status === 'pending')
                                <span class="badge bg-info">Pending</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox" style="font-size: 32px;"></i>
                            <p>No products found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $products->links() }}
    </div>
</div>

@endsection
