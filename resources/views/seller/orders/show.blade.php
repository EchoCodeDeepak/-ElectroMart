@extends('seller.layout')

@section('title', 'Order Details - Seller Dashboard')
@section('page-title', 'Order #' . $order->id)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Customer Details</h6>
                        <p>
                            <strong>{{ $order->user->name }}</strong><br>
                            <small class="text-muted">{{ $order->user->email }}</small><br>
                            <small class="text-muted">{{ $order->user->phone ?? 'N/A' }}</small>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Shipping Address</h6>
                        <p>
                            <small>{{ $order->shipping_address }}<br>
                            City: {{ $order->shipping_city }}<br>
                            State: {{ $order->shipping_state }} - {{ $order->shipping_zip }}<br>
                            Country: {{ $order->shipping_country }}</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Items (Your Products)</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sellerItems as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product->name }}</strong><br>
                                    <small class="text-muted">SKU: {{ $item->product->id }}</small>
                                </td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td><strong>₹{{ number_format($item->price * $item->quantity, 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Earnings</h5>
            </div>
            <div class="card-body">
                @foreach($earnings as $earning)
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <p class="mb-0"><strong>Gross Amount (Item Total)</strong></p>
                        </div>
                        <div class="col-md-4 text-end">
                            <p class="mb-0">₹{{ number_format($earning->gross_amount, 2) }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <p class="mb-0"><strong>Commission Deducted</strong></p>
                        </div>
                        <div class="col-md-4 text-end">
                            <p class="mb-0 text-danger">-₹{{ number_format($earning->commission_amount, 2) }}</p>
                        </div>
                    </div>
                    <div class="row pt-3 border-top">
                        <div class="col-md-8">
                            <h6 class="mb-0"><strong>Net Earning</strong></h6>
                        </div>
                        <div class="col-md-4 text-end">
                            <h6 class="mb-0 text-success"><strong>₹{{ number_format($earning->net_amount, 2) }}</strong></h6>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-8">
                            <small class="text-muted">Status</small>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-{{ $earning->status === 'completed' ? 'success' : 'warning' }}">
                                {{ ucfirst($earning->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('seller.orders.update-status', $order) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="status" class="form-label">Update Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="processing" @if($order->status === 'processing') selected @endif>Processing</option>
                            <option value="packed" @if($order->status === 'packed') selected @endif>Packed</option>
                            <option value="shipped" @if($order->status === 'shipped') selected @endif>Shipped</option>
                            <option value="out_for_delivery" @if($order->status === 'out_for_delivery') selected @endif>Out for Delivery</option>
                            <option value="delivered" @if($order->status === 'delivered') selected @endif>Delivered</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Order Timeline</h5>
            </div>
            <div class="card-body">
                @php
                    $timeline = $order->statusHistory()->orderBy('created_at', 'desc')->get();
                @endphp
                <div class="timeline">
                    @foreach($timeline as $history)
                        <div class="timeline-item pb-3">
                            <div class="timeline-badge">
                                <i class="fas fa-check text-success"></i>
                            </div>
                            <div class="timeline-content">
                                <strong>{{ ucfirst($history->status) }}</strong><br>
                                <small class="text-muted">{{ $history->created_at->format('d M Y, H:i') }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-item {
    position: relative;
    padding-left: 30px;
}

.timeline-badge {
    position: absolute;
    left: 0;
    top: 0;
    width: 20px;
    height: 20px;
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}
</style>

@endsection
