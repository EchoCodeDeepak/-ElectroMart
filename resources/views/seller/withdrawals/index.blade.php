@extends('seller.layout')

@section('title', 'Withdrawals - Seller Dashboard')
@section('page-title', 'Withdrawal Requests')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Account Balance</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-muted">Available Balance</p>
                        <h2 class="text-success">₹{{ number_format($availableBalance, 2) }}</h2>
                    </div>
                    <div class="col-md-6 text-end">
                        @if($availableBalance >= 100)
                            <a href="{{ route('seller.withdrawals.request-form') }}" class="btn btn-success btn-lg">
                                <i class="fas fa-arrow-down"></i> Request Withdrawal
                            </a>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>
                                Minimum ₹100 required
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Summary</h5>
            </div>
            <div class="card-body">
                @php
                    $stats = [
                        'total_requested' => $seller->withdrawals()->sum('amount'),
                        'total_approved' => $seller->withdrawals()->where('status', 'approved')->sum('amount'),
                        'total_pending' => $seller->withdrawals()->where('status', 'requested')->sum('amount'),
                    ];
                @endphp
                
                <div class="mb-3">
                    <small class="text-muted d-block">Total Requested</small>
                    <h5>₹{{ number_format($stats['total_requested'], 2) }}</h5>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Pending</small>
                    <h5 class="text-warning">₹{{ number_format($stats['total_pending'], 2) }}</h5>
                </div>
                <div>
                    <small class="text-muted d-block">Approved</small>
                    <h5 class="text-success">₹{{ number_format($stats['total_approved'], 2) }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Withdrawal History</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Request ID</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Bank</th>
                    <th>Requested Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals as $withdrawal)
                    <tr>
                        <td><strong>#{{ $withdrawal->id }}</strong></td>
                        <td><strong>₹{{ number_format($withdrawal->amount, 2) }}</strong></td>
                        <td>
                            @php
                                $statusColors = [
                                    'requested' => 'warning',
                                    'approved' => 'info',
                                    'processing' => 'primary',
                                    'completed' => 'success',
                                    'rejected' => 'danger'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$withdrawal->status] ?? 'secondary' }}">
                                {{ ucfirst($withdrawal->status) }}
                            </span>
                        </td>
                        <td>
                            <small>{{ $withdrawal->bank_name }}<br>
                            {{ substr($withdrawal->bank_account_number, -4) }}</small>
                        </td>
                        <td>{{ $withdrawal->requested_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('seller.withdrawals.show', $withdrawal) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No withdrawal requests yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $withdrawals->links() }}
    </div>
</div>

@endsection
