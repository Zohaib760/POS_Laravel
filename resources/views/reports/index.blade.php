@extends('layouts.app')
@section('page-title', 'Sales Reports')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h5 class="fw-semibold mb-1">Daily Sales Report</h5>
        <p class="text-muted mb-0" style="font-size:.83rem;">View and analyze sales data by date.</p>
    </div>
    <a href="{{ route('reports.export', ['date' => $date]) }}" class="btn btn-outline-primary">
        <i class="bi bi-download me-1"></i> Export CSV
    </a>
</div>

{{-- Date Filter --}}
<div class="table-card mb-3">
    <div class="p-3">
        <form action="{{ route('reports.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <label class="form-label mb-0 fw-medium" style="white-space:nowrap;">Select Date:</label>
            <input type="date" class="form-control" name="date" value="{{ $date }}" style="max-width:200px;">
            <button class="btn btn-primary">Filter</button>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-4 stagger-1">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
            <p class="stat-value">${{ number_format($totalRevenue, 2) }}</p>
            <p class="stat-label">Revenue for {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4 stagger-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <p class="stat-value">{{ $totalTransactions }}</p>
            <p class="stat-label">Transactions</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4 stagger-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#e0e7ff; color:#6366f1;">
                    <i class="bi bi-calculator"></i>
                </div>
            </div>
            <p class="stat-value">${{ $totalTransactions > 0 ? number_format($totalRevenue / $totalTransactions, 2) : '0.00' }}</p>
            <p class="stat-label">Average per Transaction</p>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    {{-- Chart --}}
    <div class="col-lg-12 stagger-4">
        <div class="chart-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-semibold">Revenue — Last 7 Days</h6>
            </div>
            <canvas id="reportChart" height="80"></canvas>
        </div>
    </div>
</div>

{{-- Sales Table --}}
<div class="table-card stagger-5">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sale #</th>
                    <th>Time</th>
                    <th>Cashier</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td class="fw-medium">#{{ $sale->id }}</td>
                    <td>{{ $sale->created_at->format('h:i A') }}</td>
                    <td>{{ $sale->user->name }}</td>
                    <td>{{ $sale->items->count() }} item(s)</td>
                    <td class="fw-bold" style="color:var(--primary);">${{ number_format($sale->total_amount, 2) }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse"
                                data-bs-target="#sale{{ $sale->id }}" style="font-size:.75rem;">
                            <i class="bi bi-eye"></i> View
                        </button>
                    </td>
                </tr>
                <tr class="collapse" id="sale{{ $sale->id }}">
                    <td colspan="6" style="background:var(--surface-2); padding:0;">
                        <table class="table table-sm mb-0" style="font-size:.82rem;">
                            <thead>
                                <tr>
                                    <th style="padding-left:2rem;">Product</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->items as $item)
                                <tr>
                                    <td style="padding-left:2rem;">{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                    <td>${{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="bi bi-calendar-x text-muted" style="font-size:2rem;"></i>
                        <p class="text-muted mt-2 mb-0">No sales recorded for {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('reportChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Revenue ($)',
                data: {!! json_encode($chartData) !!},
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderColor: '#6366f1',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 1500,
                easing: 'easeOutQuart',
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => '$ ' + ctx.parsed.y.toFixed(2)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { font: { size: 11 }, callback: (v) => '$' + v }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 } }
                }
            }
        }
    });
</script>
@endpush
