@extends('admin.layout')

@section('title', 'Order Details')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Order #{{ $order->id }}</h1>
            <p class="page-subtitle">Detailed view of customer information, payment data, and purchased items.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn-secondary btn-soft px-6 py-3">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Back to Orders</span>
        </a>
    </div>

    <div class="grid gap-6 xl:grid-cols-4">
        <div class="stat-card rounded-[24px] p-6">
            <p class="text-sm font-medium text-slate-500">Order ID</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">#{{ $order->id }}</p>
        </div>
        <div class="stat-card rounded-[24px] p-6">
            <p class="text-sm font-medium text-slate-500">Status</p>
            <p class="mt-3"><span class="badge {{ $order->status === 'delivered' ? 'badge-success' : ($order->status === 'cancelled' ? 'badge-danger' : ($order->status === 'pending' ? 'badge-warning' : 'badge-primary')) }}">{{ ucfirst($order->status) }}</span></p>
        </div>
        <div class="stat-card rounded-[24px] p-6">
            <p class="text-sm font-medium text-slate-500">Total Amount</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">Rs {{ number_format($order->total_amount, 2) }}</p>
        </div>
        <div class="stat-card rounded-[24px] p-6">
            <p class="text-sm font-medium text-slate-500">Order Date</p>
            <p class="mt-3 text-lg font-bold text-slate-900">{{ $order->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <div class="admin-panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Customer Information</h2>
                    <p class="panel-subtitle">Clear account details linked to this order.</p>
                </div>
            </div>
            <div class="panel-body space-y-4 pt-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Name</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Email</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $order->user->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Customer Since</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $order->user->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        @if($order->payment)
            <div class="admin-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Payment Information</h2>
                        <p class="panel-subtitle">Transaction details and payment status.</p>
                    </div>
                </div>
                <div class="panel-body space-y-4 pt-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Payment Method</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">{{ ucfirst($order->payment->payment_method ?? 'N/A') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Payment Status</p>
                        <p class="mt-2">
                            <span class="badge {{ ($order->payment->status ?? '') === 'completed' ? 'badge-success' : (($order->payment->status ?? '') === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                                {{ ucfirst($order->payment->status ?? 'N/A') }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Transaction ID</p>
                        <p class="mt-2 rounded-2xl bg-slate-50 px-4 py-3 font-mono text-sm text-slate-700">{{ $order->payment->transaction_id ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Order Items</h2>
                <p class="panel-subtitle">A consistent table surface for all transactional line items.</p>
            </div>
        </div>

        <div class="panel-body pt-4">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->orderItems as $item)
                            <tr>
                                <td>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $item->product->name }}</p>
                                        <p class="text-sm text-slate-500">SKU: {{ $item->product->sku ?? 'N/A' }}</p>
                                    </div>
                                </td>
                                <td class="font-semibold text-slate-900">Rs {{ number_format($item->price, 2) }}</td>
                                <td class="font-semibold text-slate-900">{{ $item->quantity }}</td>
                                <td class="text-right font-semibold text-slate-900">Rs {{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-16 text-center text-slate-500">No items in this order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end">
                <div class="w-full max-w-sm rounded-2xl bg-slate-50 p-5">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-semibold text-slate-900">Rs {{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-lg font-bold">
                        <span class="text-slate-900">Total</span>
                        <span class="text-blue-700">Rs {{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
