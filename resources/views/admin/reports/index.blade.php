@extends('admin.layouts.main')

@section('title', 'Reports - JenQ Restro')
@section('page_title', 'Reports & Analytics')
@section('page_subtitle', 'Insights and performance metrics')

@section('styles')
<style>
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
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .stat-card.sales { border-left: 4px solid var(--success); }
    .stat-card.orders { border-left: 4px solid var(--accent); }
    .stat-card.avg { border-left: 4px solid var(--warning); }
    .stat-card.items { border-left: 4px solid var(--primary); }

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        font-family: var(--font-mono);
        margin-bottom: var(--space-1);
    }

    .stat-card.sales .stat-value { color: var(--success); }
    .stat-card.orders .stat-value { color: var(--accent); }
    .stat-card.avg .stat-value { color: var(--warning); }
    .stat-card.items .stat-value { color: var(--primary); }

    .stat-label {
        font-size: 13px;
        color: var(--text-tertiary);
    }

    .report-section {
        margin-bottom: var(--space-6);
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: var(--space-4);
    }

    .reports-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-4);
    }

    .report-card {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: var(--space-5);
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .report-card:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .report-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: var(--space-4);
    }

    .report-icon.sales { background: var(--success-light); color: var(--success); }
    .report-icon.items { background: var(--accent-light); color: var(--accent); }
    .report-icon.category { background: var(--primary-light); color: var(--primary); }
    .report-icon.revenue { background: var(--warning-light); color: var(--warning); }
    .report-icon.staff { background: var(--danger-light); color: var(--danger); }
    .report-icon.customer { background: rgba(155, 89, 182, 0.15); color: #9B59B6; }

    .report-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: var(--space-1);
    }

    .report-desc {
        font-size: 13px;
        color: var(--text-tertiary);
    }

    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .reports-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
        .reports-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card sales">
        <div class="stat-value">£{{ number_format($stats['today_sales'] ?? 0, 2) }}</div>
        <div class="stat-label">Today's Sales</div>
    </div>
    <div class="stat-card orders">
        <div class="stat-value">{{ $stats['today_orders'] ?? 0 }}</div>
        <div class="stat-label">Orders Today</div>
    </div>
    <div class="stat-card avg">
        <div class="stat-value">£{{ number_format($stats['avg_order_value'] ?? 0, 2) }}</div>
        <div class="stat-label">Avg Order Value</div>
    </div>
    <div class="stat-card items">
        <div class="stat-value">{{ $stats['items_sold'] ?? 0 }}</div>
        <div class="stat-label">Items Sold</div>
    </div>
</div>

<div class="report-section">
    <h3 class="section-title">Available Reports</h3>
    <div class="reports-grid">
        <div class="report-card" onclick="location.href='/admin/reports/sales'">
            <div class="report-icon sales"><i class="fas fa-chart-line"></i></div>
            <div class="report-title">Sales Report</div>
            <div class="report-desc">Daily, weekly and monthly sales analytics</div>
        </div>
        <div class="report-card" onclick="location.href='/admin/reports/item-performance'">
            <div class="report-icon items"><i class="fas fa-utensils"></i></div>
            <div class="report-title">Item Performance</div>
            <div class="report-desc">Top selling items and categories</div>
        </div>
        <div class="report-card">
            <div class="report-icon category"><i class="fas fa-tags"></i></div>
            <div class="report-title">Category Analysis</div>
            <div class="report-desc">Performance by menu category</div>
        </div>
        <div class="report-card">
            <div class="report-icon revenue"><i class="fas fa-wallet"></i></div>
            <div class="report-title">Revenue Breakdown</div>
            <div class="report-desc">Revenue by outlet and payment mode</div>
        </div>
        <div class="report-card">
            <div class="report-icon staff"><i class="fas fa-user-tie"></i></div>
            <div class="report-title">Staff Performance</div>
            <div class="report-desc">Staff wise sales and ratings</div>
        </div>
        <div class="report-card">
            <div class="report-icon customer"><i class="fas fa-users"></i></div>
            <div class="report-title">Customer Insights</div>
            <div class="report-desc">Customer behavior and loyalty</div>
        </div>
    </div>
</div>
@endsection