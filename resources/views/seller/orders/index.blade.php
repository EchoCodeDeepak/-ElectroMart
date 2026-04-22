@extends('seller.layout')

@section('title', 'Orders - Seller Dashboard')
@section('page-title', 'My Orders')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <select name="status" class="form-select" style="max-width: 150px;">
                <option value="">All Status</option>
                <option value="placed" @if(request('status') === 'placed') selected @endif>Placed</option>
                <option value="confirmed" @if(request('status') === 'confirmed') selected @endif>Confirmed</option>
                <option value="processing" @if(request('status') === 'processing') selected @endif>Processing</option>
                <option value="packed" @if(request('status') === 'packed') selected @endif>Packed</option>
                <option value="shipped" @if(request('status') === 'shipped') selected @endif>Shipped</option>
                <option value="delivered" @if(request('status') === 'delivered') selected @endif>Delivered</option>
            </select>
            <input type="date" name="from" class="form-control" style="max-width: 150px;" value="{{ request('from') }}">
            <input type="date" name="to" class="form-control" style="max-width: 150px;" value="{{ request('to') }}">
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $sellerItems = $order->orderItems()->whereHas('product', function($q) {
                            $q->where('seller_id', auth()->id());
                        })->count();
                        
                        $sellerTotal = $order->orderItems()->whereHas('product', function($q) {
                            $q->where('seller_id', auth()->id());
                        })->get()->sum(function($item) {
                            return $item->price * $item->quantity;
                        });
                    @endphp
                    <tr>
                        <td>
                            <strong>#{{ $order->id }}</strong>
                        </td>
                        <td>
                            {{ $order->user->name }}
                            <br>
                            <small class="text-muted">{{ $order->user->email }}</small>
                        </td>
                        <td>{{ $sellerItems }} item(s)</td>
                        <td><strong>₹{{ number_format($sellerTotal, 2) }}</strong></td>
                        <td>
                            @php
                                $statusColors = [
                                    'placed' => 'primary',
                                    'confirmed' => 'info',
                                    'processing' => 'warning',
                                    'packed' => 'warning',
                                    'shipped' => 'info',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox" style="font-size: 32px;"></i>
                            <p>No orders found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $orders->links() }}
    </div>
</div>

@endsection
