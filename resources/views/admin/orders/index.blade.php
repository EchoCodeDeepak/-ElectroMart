@extends('admin.layout')

@section('title', 'Orders')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Orders</h1>
            <p class="page-subtitle">Track fulfillment, update statuses, and review transactions with a consistent, readable workflow.</p>
        </div>
    </div>

    <div class="admin-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Order Queue</h2>
                <!-- <p class="panel-subtitle">Clear customer details, consistent status controls, and identical action behavior across all admin tables.</p> -->
            </div>
            <div class="total-count-badge">
                <span class="badge badge-info bg-slate-200 text-slate-800">{{ $orders->total() }} Total Orders</span>
            </div>
        </div>
        <div class="panel-body pt-4">
            <div class="table-shell" data-table-container>
                <div class="table-toolbar">
                    <div class="table-search">
                        <i class="fas fa-search table-search-icon"></i>
                        <input type="text" class="table-search-input" placeholder="Search orders..." data-table-search>
                    </div>
                    <div class="table-meta" data-table-meta></div>
                </div>
                <div class="table-loading" data-table-loading>
                    <div class="skeleton-row"><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div></div>
                    <div class="skeleton-row"><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div></div>
                </div>
                <div class="table-scroll">
                <table class="admin-table">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="text-center"><button class="sort-button" data-sort-index="0">Order ID <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="1">Customer <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="2">Total <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="3">Status <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center"><button class="sort-button" data-sort-index="4">Date <span class="sort-icons"><span class="asc">&#9650;</span><span class="desc">&#9660;</span></span></button></th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="text-center"><span class="font-semibold text-slate-900">#{{ $order->id }}</span></td>
                                <td class="text-center">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $order->user->name ?? 'Unknown User' }}</p>
                                        <p class="text-sm text-slate-500">{{ $order->user->email ?? '' }}</p>
                                    </div>
                                </td>
                                <td class="text-center font-semibold text-slate-900">Rs {{ number_format($order->total_amount, 2) }}</td>
                                <td class="text-center">
                                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" onchange="this.form.submit()" class=" mx-5 px-5 pl-5 field-select !rounded-full !py-2 !text-xs !font-bold
                                            @if($order->status == 'pending') !bg-amber-50 !text-amber-700
                                            @elseif($order->status == 'processing') !bg-blue-50 !text-blue-700
                                            @elseif($order->status == 'shipped') !bg-violet-50 !text-violet-700
                                            @elseif($order->status == 'delivered') !bg-emerald-50 !text-emerald-700
                                            @else !bg-rose-50 !text-rose-700 @endif">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-center text-sm text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="action-pill" title="View order">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($order->status == 'cancelled')
                                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this order?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-pill danger" title="Delete order">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr data-static-row style="display: none;">
                                <td colspan="6"></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                <div class="table-empty" data-table-empty>
                    <i class="fas fa-shopping-cart"></i>
                    <p class="mt-4 text-lg font-bold text-slate-900">No data found</p>
                    <p class="mt-1 text-sm text-slate-500">Orders will appear here as customers place them.</p>
                </div>
            </div>

            @if($orders->hasPages())
                <div class="pagination-shell mt-6">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
