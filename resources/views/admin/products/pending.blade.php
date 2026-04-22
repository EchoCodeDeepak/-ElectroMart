@extends('admin.layout') {{-- or adjust based on your admin layout --}}

@section('title', 'Pending Product Approvals')
@section('page-title', 'Product Approval Queue')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control" placeholder="Search products..." 
                   value="{{ request('search') }}" style="max-width: 250px;">
            <select name="category_id" class="form-select" style="max-width: 200px;">
                <option value="">All Categories</option>
                @foreach(\App\Models\Category::all() as $category)
                    <option value="{{ $category->id }}" @if(request('category_id') == $category->id) selected @endif>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Seller</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                @endif
                                <strong>{{ $product->name }}</strong>
                            </div>
                        </td>
                        <td>
                            <a href="#">{{ $product->seller->user->name }}</a>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>₹{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-primary">
                                Review
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No pending products</td>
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
