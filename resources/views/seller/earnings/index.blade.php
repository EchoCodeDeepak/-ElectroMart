@extends('seller.layout')

@section('title', 'Earnings - Seller Dashboard')
@section('page-title', 'My Earnings')

@section('content')
<!-- Summary Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success">₹{{ number_format($summary['total_earnings'], 2) }}</h3>
                <p class="text-muted mb-0">Total Earnings</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary">₹{{ number_format($summary['pending_earnings'], 2) }}</h3>
                <p class="text-muted mb-0">Pending</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning">₹{{ number_format($summary['total_commission'], 2) }}</h3>
                <p class="text-muted mb-0">Total Commission</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info">{{ $summary['total_orders'] }}</h3>
                <p class="text-muted mb-0">Total Orders</p>
            </div>
        </div>
    </div>
</div>

<!-- Earnings Chart -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Earnings Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="earningsChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Earnings History -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Earnings History</h5>
                <a href="{{ route('seller.earnings.reports') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-file-pdf"></i> View Reports
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Gross Amount</th>
                            <th>Commission</th>
                            <th>Net Earning</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($earnings as $earning)
                            <tr>
                                <td><strong>#{{ $earning->order_id }}</strong></td>
                                <td>₹{{ number_format($earning->gross_amount, 2) }}</td>
                                <td class="text-danger">-₹{{ number_format($earning->commission_amount, 2) }}</td>
                                <td><strong>₹{{ number_format($earning->net_amount, 2) }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $earning->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($earning->status) }}
                                    </span>
                                </td>
                                <td>{{ $earning->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No earnings yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $earnings->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Fetch earnings data
    fetch('{{ route("seller.earnings.data") }}?days=30')
        .then(response => response.json())
        .then(data => {
            const labels = data.map(item => item.date);
            const earnings = data.map(item => item.earnings);
            
            new Chart(document.getElementById('earningsChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Daily Earnings',
                        data: earnings,
                        backgroundColor: 'rgba(102, 126, 234, 0.7)',
                        borderColor: '#667eea',
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: value => '₹' + value }
                        }
                    }
                }
            });
        });
</script>
@endsection
