@extends('admin.layout')

@section('title', 'Seller Management - Admin')
@section('page-title', 'Sellers')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control" placeholder="Search sellers..." 
                   value="{{ request('search') }}" style="max-width: 250px;">
            <select name="is_verified" class="form-select" style="max-width: 150px;">
                <option value="">All Status</option>
                <option value="1" @if(request('is_verified') === '1') selected @endif>Verified</option>
                <option value="0" @if(request('is_verified') === '0') selected @endif>Pending</option>
            </select>
            <select name="is_active" class="form-select" style="max-width: 150px;">
                <option value="">All Active</option>
                <option value="1" @if(request('is_active') === '1') selected @endif>Active</option>
                <option value="0" @if(request('is_active') === '0') selected @endif>Inactive</option>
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
                    <th>Shop Name</th>
                    <th>Owner Email</th>
                    <th>Status</th>
                    <th>Verified</th>
                    <th>Products</th>
                    <th>Rating</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sellers as $seller)
                    <tr>
                        <td>
                            <strong>{{ $seller->shop_name }}</strong><br>
                            <small class="text-muted">{{ $seller->city }}, {{ $seller->state }}</small>
                        </td>
                        <td>{{ $seller->user->email }}</td>
                        <td>
                            <span class="badge bg-{{ $seller->is_active ? 'success' : 'danger' }}">
                                {{ $seller->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $seller->is_verified ? 'success' : 'warning' }}">
                                {{ $seller->is_verified ? 'Verified' : 'Pending' }}
                            </span>
                        </td>
                        <td>{{ $seller->products()->count() }}</td>
                        <td>{{ number_format($seller->rating, 1) }} ⭐</td>
                        <td>{{ $seller->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.sellers.show', $seller) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No sellers found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $sellers->links() }}
    </div>
</div>

@endsection
