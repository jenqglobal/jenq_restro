@extends('admin.layouts.main')

@section('title', 'Sales Report - JenQ Restro')
@section('page_title', 'Sales Report')
@section('page_subtitle', 'Revenue analytics and insights')

@section('styles')
<style>
    .filters-bar {
        display: flex;
        gap: var(--space-3);
        align-items: center;
        margin-bottom: var(--space-6);
        flex-wrap: wrap;
    }

    .date-input {
        padding: 10px 16px;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        background: var(--bg-surface);
        color: var(--text-primary);
        font-size: 14px;
    }

    .date-input:focus {
        outline: none;
        border-color: var(--primary);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-4);
        margin-bottom: var(--space-6);
    }

    .stat-card {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: var(--space-5);
        transition: all 0.3s;
    }

    .stat-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .stat-card.sales { border-left: 4px solid var(--success); }
    .stat-card.orders { border-left: 4px solid var(--accent); }
    .stat-card.avg { border-left: 4px solid var(--warning); }
    .stat-card.refund { border-left: 4px solid var(--danger); }

    .stat-card h3 {
        font-size: 26px;
        font-weight: 800;
        font-family: var(--font-mono);
        margin-bottom: var(--space-1);
    }

    .stat-card.sales h3 { color: var(--success); }
    .stat-card.orders h3 { color: var(--accent); }
    .stat-card.avg h3 { color: var(--warning); }
    .stat-card.refund h3 { color: var(--danger); }

    .stat-card p {
        font-size: 13px;
        color: var(--text-tertiary);
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: var(--space-5);
    }

    .card {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        overflow: hidden;
    }

    .card-header {
        padding: var(--space-4) var(--space-5);
        border-bottom: 1px solid var(--border);
    }

    .card-header h3 {
        font-size: 16px;
        font-weight: 700;
    }

    .card-body {
        padding: var(--space-4);
    }

    .order-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--space-3) var(--space-4);
        background: var(--bg-body);
        border-radius: var(--radius-lg);
        margin-bottom: var(--space-2);
    }

    .order-info h4 {
        font-size: 14px;
        font-weight: 600;
    }

    .order-info p {
        font-size: 12px;
        color: var(--text-tertiary);
    }

    .order-amount {
        font-size: 16px;
        font-weight: 700;
        font-family: var(--font-mono);
        color: var(--success);
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: var(--radius-full);
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge.completed { background: var(--success-light); color: var(--success); }
    .status-badge.pending { background: var(--warning-light); color: var(--warning); }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: var(--space-3) var(--space-4);
        background: var(--bg-body);
        border-radius: var(--radius-lg);
        margin-bottom: var(--space-2);
    }

    .summary-label {
        font-size: 14px;
        color: var(--text-secondary);
    }

    .summary-value {
        font-family: var(--font-mono);
        font-weight: 600;
        color: var(--success);
    }

    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .content-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<form method="GET" action="/admin/reports/sales" class="filters-bar">
    <input type="date" name="start_date" class="date-input" value="{{ $startDate }}">
    <span style="color: var(--text-tertiary);">to</span>
    <input type="date" name="end_date" class="date-input" value="{{ $endDate }}">
    <button type="submit" class="btn btn-primary">Apply</button>
    <button type="button" class="btn btn-secondary" onclick="setToday()">Today</button>
    <button type="button" class="btn btn-secondary" onclick="setThisMonth()">This Month</button>
    <button type="button" class="btn btn-secondary" onclick="exportReport()">
        <i class="fas fa-download"></i> Export
    </button>
</form>

<div class="stats-grid">
    <div class="stat-card sales">
        <h3>£{{ number_format($totalSales, 2) }}</h3>
        <p>Total Sales</p>
    </div>
    <div class="stat-card orders">
        <h3>{{ $totalOrders }}</h3>
        <p>Total Orders</p>
    </div>
    <div class="stat-card avg">
        <h3>£{{ number_format($avgOrderValue, 2) }}</h3>
        <p>Avg Order Value</p>
    </div>
    <div class="stat-card refund">
        <h3>£{{ number_format($totalRefunds, 2) }}</h3>
        <p>Refunds</p>
    </div>
</div>

<div class="content-grid">
    <div class="card">
        <div class="card-header">
            <h3>Recent Orders</h3>
        </div>
        <div class="card-body">
            @forelse($orders as $order)
            <div class="order-row">
                <div class="order-info">
                    <h4>{{ $order->order_number }}</h4>
                    <p>{{ $order->table_number ?? 'Counter' }} - {{ \Carbon\Carbon::parse($order->created_at)->format('M d, H:i') }}</p>
                </div>
                <div style="text-align: right;">
                    <div class="order-amount">£{{ number_format($order->total, 2) }}</div>
                    <span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 40px; color: var(--text-tertiary);">
                No orders found
            </div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Summary</h3>
        </div>
        <div class="card-body">
            <div class="summary-item">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value">£{{ number_format($totalSales / 1.2, 2) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Tax (20%)</span>
                <span class="summary-value">£{{ number_format($totalSales - ($totalSales / 1.2), 2) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Total</span>
                <span class="summary-value">£{{ number_format($totalSales, 2) }}</span>
            </div>
        </div>
    </div>
</div>

<script>
function setToday() {
    var today = new Date().toISOString().split('T')[0];
    document.querySelector('input[name="start_date"]').value = today;
    document.querySelector('input[name="end_date"]').value = today;
    document.querySelector('form').submit();
}

function setThisMonth() {
    var date = new Date();
    var firstDay = new Date(date.getFullYear(), date.getMonth(), 1).toISOString().split('T')[0];
    var lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0).toISOString().split('T')[0];
    document.querySelector('input[name="start_date"]').value = firstDay;
    document.querySelector('input[name="end_date"]').value = lastDay;
    document.querySelector('form').submit();
}

function exportReport() {
    window.location.href = '/admin/reports/export?' + new URLSearchParams(new FormData(document.querySelector('form'))).toString();
}
</script>
@endsection