@extends('layouts.app')
@section('page-title', 'Dashboard')

@section('content')
{{-- ── Stats Cards with staggered animations ──── --}}
<div class="row g-3 mb-4">
    @if(auth()->user()->isAdmin())
    <div class="col-sm-6 col-lg-3 stagger-1">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#e0e7ff; color:#6366f1;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
            <p class="stat-value">{{ $totalProducts }}</p>
            <p class="stat-label">Total Products</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 stagger-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
            <p class="stat-value">${{ number_format($todayRevenue, 2) }}</p>
            <p class="stat-label">Today's Revenue</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 stagger-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <p class="stat-value">{{ $todaySalesCount }}</p>
            <p class="stat-label">Today's Sales</p>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 stagger-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#fef3c7; color:#d97706;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
            <p class="stat-value">{{ $totalSales }}</p>
            <p class="stat-label">All-Time Sales</p>
        </div>
    </div>
    @else
    {{-- Cashier simplified stats --}}
    <div class="col-sm-6 stagger-1">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
            <p class="stat-value">${{ number_format($todayRevenue, 2) }}</p>
            <p class="stat-label">Today's Revenue</p>
        </div>
    </div>
    <div class="col-sm-6 stagger-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <p class="stat-value">{{ $todaySalesCount }}</p>
            <p class="stat-label">Today's Transactions</p>
        </div>
    </div>
    @endif
</div>

@if(auth()->user()->isAdmin())
<div class="row g-3">
    {{-- ── Sales Chart ────────────────────────── --}}
    <div class="col-lg-8 stagger-5">
        <div class="chart-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-semibold">Revenue — Last 7 Days</h6>
                <span class="badge" style="background:#e0e7ff; color:#6366f1; font-size:.72rem;">
                    <i class="bi bi-bar-chart me-1"></i> Weekly
                </span>
            </div>
            <canvas id="salesChart" height="110"></canvas>
        </div>
    </div>

    {{-- ── Low Stock Alerts ───────────────────── --}}
    <div class="col-lg-4 stagger-6">
        <div class="alert-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Low Stock
                </h6>
                <span class="badge bg-warning text-dark" style="font-size:.72rem;">
                    {{ $lowStockProducts->count() }} items
                </span>
            </div>
            @forelse($lowStockProducts as $product)
                <div class="alert-item">
                    <div>
                        @if($product->quantity == 0)
                            <span class="badge-stock-out">OUT</span>
                        @else
                            <span class="badge-stock-low">LOW</span>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem; font-weight:500;">{{ $product->name }}</div>
                        <div style="font-size:.72rem; color:var(--text-muted);">
                            {{ $product->quantity }} left · Threshold: {{ $product->low_stock_threshold }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size:2rem;"></i>
                    <p class="text-muted mt-2 mb-0" style="font-size:.85rem;">All products are well stocked!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@else
    {{-- Cashier Quick Action --}}
    <div class="text-center py-5 stagger-3">
        <div style="font-size:3rem; margin-bottom:1rem; animation: float 3s ease-in-out infinite;">
            <i class="bi bi-cart3" style="color:var(--primary);"></i>
        </div>
        <h5 class="fw-semibold mb-2">Ready to make a sale?</h5>
        <p class="text-muted mb-3" style="font-size:.9rem;">Head to the Point of Sale to start processing transactions.</p>
        <a href="{{ route('pos.index') }}" class="btn btn-primary px-4 py-2">
            <i class="bi bi-cart-plus me-1"></i> Open POS
        </a>
    </div>
@endif

@push('styles')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
</style>
@endpush
@endsection

@if(auth()->user()->isAdmin())
@push('scripts')
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Revenue ($)',
                data: {!! json_encode($chartData) !!},
                backgroundColor: 'rgba(99, 102, 241, 0.15)',
                borderColor: '#6366f1',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 1200,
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
@endif
