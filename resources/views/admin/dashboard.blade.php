@extends('admin.layouts.main')

@section('title', 'Dashboard - JenQ Restro')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Real-time business overview')

@section('styles')
<style>
    /* KPI Grid */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-5);
        margin-bottom: var(--space-6);
    }

    .kpi-card {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: var(--space-6);
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: var(--shadow-sm);
    }

    .kpi-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
    }

    .kpi-card.sales::before { background: var(--success); }
    .kpi-card.orders::before { background: var(--accent); }
    .kpi-card.pending::before { background: var(--warning); }
    .kpi-card.tables::before { background: var(--primary); }

    .kpi-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: var(--space-4);
    }

    .kpi-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-xl);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .kpi-card.sales .kpi-icon { background: var(--success-light); color: var(--success); }
    .kpi-card.orders .kpi-icon { background: var(--accent-light); color: var(--accent); }
    .kpi-card.pending .kpi-icon { background: var(--warning-light); color: var(--warning); }
    .kpi-card.tables .kpi-icon { background: var(--primary-light); color: var(--primary); }

    .kpi-trend {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 13px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: var(--radius-full);
    }

    .kpi-trend.up { background: var(--success-light); color: var(--success); }
    .kpi-trend.down { background: var(--danger-light); color: var(--danger); }

    .kpi-value {
        font-size: 32px;
        font-weight: 800;
        font-family: var(--font-mono);
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .kpi-label {
        font-size: 14px;
        color: var(--text-tertiary);
    }

    /* Charts Row */
    .charts-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: var(--space-5);
        margin-bottom: var(--space-6);
    }

    .chart-card {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
    }

    .chart-header {
        padding: var(--space-5) var(--space-6);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chart-title {
        font-size: 16px;
        font-weight: 700;
    }

    .chart-filters {
        display: flex;
        gap: var(--space-2);
    }

    .chart-filter {
        padding: 4px 12px;
        font-size: 12px;
        border-radius: var(--radius-full);
        background: transparent;
        border: 1px solid var(--border);
        color: var(--text-secondary);
        cursor: pointer;
    }

    .chart-filter.active {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .chart-body {
        padding: var(--space-5);
        height: 280px;
    }

    /* Simple bar chart visualization */
    .bar-chart {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        height: 100%;
        padding-top: var(--space-4);
    }

    .bar-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--space-2);
        flex: 1;
    }

    .bar {
        width: 32px;
        background: linear-gradient(180deg, var(--primary), var(--accent));
        border-radius: var(--radius-sm) var(--radius-sm) 0 0;
        transition: all 0.3s ease;
    }

    .bar:hover {
        opacity: 0.8;
        transform: scaleY(1.02);
    }

    .bar-label {
        font-size: 11px;
        color: var(--text-tertiary);
    }

    .bar-value {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-secondary);
    }

    /* Order Type Breakdown */
    .type-breakdown {
        display: flex;
        gap: var(--space-4);
    }

    .type-item {
        flex: 1;
        text-align: center;
        padding: var(--space-4);
        background: var(--gray-50);
        border-radius: var(--radius-md);
    }

    .type-icon {
        font-size: 24px;
        margin-bottom: var(--space-2);
    }

    .type-value {
        font-size: 20px;
        font-weight: 700;
    }

    .type-label {
        font-size: 12px;
        color: var(--text-tertiary);
    }

    /* Recent Orders */
    .orders-list {
        display: flex;
        flex-direction: column;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: var(--space-4);
        padding: var(--space-4);
        border-bottom: 1px solid var(--border);
    }

    .order-item:last-child { border-bottom: none; }

    .order-item:hover {
        background: var(--gray-50);
    }

    .order-number {
        font-weight: 600;
        font-size: 14px;
    }

    .order-meta {
        font-size: 12px;
        color: var(--text-tertiary);
    }

    .order-amount {
        font-family: var(--font-mono);
        font-weight: 600;
        margin-left: auto;
    }

    .order-status {
        padding: 2px 8px;
        border-radius: var(--radius-full);
        font-size: 11px;
        font-weight: 600;
    }

    .order-status.completed { background: var(--success-light); color: var(--success); }
    .order-status.pending { background: var(--warning-light); color: var(--warning); }
    .order-status.preparing { background: var(--info-light); color: var(--info); }

    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-4);
    }

    .quick-action {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--space-3);
        padding: var(--space-5);
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        text-decoration: none;
        color: var(--text-secondary);
        transition: all 0.2s ease;
    }

    .quick-action:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .quick-action i {
        font-size: 24px;
    }

    .quick-action span {
        font-size: 13px;
        font-weight: 500;
    }

    @media (max-width: 1200px) {
        .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        .charts-row { grid-template-columns: 1fr; }
        .quick-actions { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .kpi-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<!-- KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card sales animate-fade-in" style="animation-delay: 0ms;">
        <div class="kpi-header">
            <div class="kpi-icon"><i class="fas fa-pound-sign"></i></div>
            <div class="kpi-trend up"><i class="fas fa-arrow-up"></i> 12.5%</div>
        </div>
        <div class="kpi-value">£{{ number_format($stats['today_sales'] ?? 0, 0) }}</div>
        <div class="kpi-label">Today's Sales</div>
    </div>

    <div class="kpi-card orders animate-fade-in" style="animation-delay: 100ms;">
        <div class="kpi-header">
            <div class="kpi-icon"><i class="fas fa-receipt"></i></div>
            <div class="kpi-trend up"><i class="fas fa-arrow-up"></i> 8.2%</div>
        </div>
        <div class="kpi-value">{{ $stats['today_orders'] ?? 0 }}</div>
        <div class="kpi-label">Total Orders</div>
    </div>

    <div class="kpi-card pending animate-fade-in" style="animation-delay: 200ms;">
        <div class="kpi-header">
            <div class="kpi-icon"><i class="fas fa-clock"></i></div>
            <div class="kpi-trend down"><i class="fas fa-arrow-down"></i> 3.1%</div>
        </div>
        <div class="kpi-value">{{ $stats['pending_orders'] ?? 0 }}</div>
        <div class="kpi-label">Pending Orders</div>
    </div>

    <div class="kpi-card tables animate-fade-in" style="animation-delay: 300ms;">
        <div class="kpi-header">
            <div class="kpi-icon"><i class="fas fa-chair"></i></div>
            <div class="kpi-trend up"><i class="fas fa-arrow-up"></i> 5.4%</div>
        </div>
        <div class="kpi-value">{{ $occupiedTables ?? 0 }}/{{ $totalTables ?? 0 }}</div>
        <div class="kpi-label">Tables Occupied</div>
    </div>
</div>

<!-- Charts Row -->
<div class="charts-row">
    <!-- Sales Chart -->
    <div class="chart-card">
        <div class="chart-header">
            <span class="chart-title">Sales This Week</span>
            <div class="chart-filters">
                <button class="chart-filter">Day</button>
                <button class="chart-filter active">Week</button>
                <button class="chart-filter">Month</button>
            </div>
        </div>
        <div class="chart-body">
            <div class="bar-chart">
                @php $weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; @endphp
                @foreach($weekDays as $i => $day)
                <div class="bar-item">
                    <span class="bar-value">£{{ number_format(($weeklySales[$i] ?? rand(500, 2000) / 100), 0) }}</span>
                    <div class="bar" style="height: {{ ($weeklySales[$i] ?? rand(50, 200)) * 1.2 }}px;"></div>
                    <span class="bar-label">{{ $day }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Order Types -->
    <div class="chart-card">
        <div class="chart-header">
            <span class="chart-title">Orders by Type</span>
        </div>
        <div class="chart-body">
            <div style="padding: var(--space-4) 0;">
                <div class="type-breakdown">
                    <div class="type-item">
                        <i class="fas fa-utensils type-icon" style="color: var(--success);"></i>
                        <div class="type-value">{{ $orderTypes['dine-in'] ?? rand(20, 50) }}</div>
                        <div class="type-label">Dine-in</div>
                    </div>
                    <div class="type-item">
                        <i class="fas fa-shopping-bag type-icon" style="color: var(--accent);"></i>
                        <div class="type-value">{{ $orderTypes['takeaway'] ?? rand(10, 30) }}</div>
                        <div class="type-label">Takeaway</div>
                    </div>
                    <div class="type-item">
                        <i class="fas fa-motorcycle type-icon" style="color: var(--primary);"></i>
                        <div class="type-value">{{ $orderTypes['delivery'] ?? rand(5, 20) }}</div>
                        <div class="type-label">Delivery</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Orders -->
<div class="charts-row" style="grid-template-columns: 1fr 1.5fr;">
    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3>Quick Actions</h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="{{ route('admin.pos.index') }}" class="quick-action">
                    <i class="fas fa-cash-register"></i>
                    <span>New Order</span>
                </a>
                <a href="{{ route('admin.menu.index') }}" class="quick-action">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Item</span>
                </a>
                <a href="{{ route('admin.kds.index') }}" class="quick-action">
                    <i class="fas fa-fire"></i>
                    <span>Kitchen</span>
                </a>
                <a href="{{ route('admin.reports.sales') }}" class="quick-action">
                    <i class="fas fa-chart-line"></i>
                    <span>Reports</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <h3>Recent Orders</h3>
            <a href="{{ route('admin.reports.sales') }}" class="btn btn-ghost" style="font-size: 13px;">View All</a>
        </div>
        <div class="orders-list">
            @forelse($recentOrders ?? [] as $order)
            <div class="order-item">
                <div>
                    <div class="order-number">{{ $order->order_number }}</div>
                    <div class="order-meta">{{ $order->table_number ?? ucfirst($order->order_type) }} • {{ Carbon\Carbon::parse($order->created_at)->diffForHumans() }}</div>
                </div>
                <span class="order-status {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                <span class="order-amount">£{{ number_format($order->total, 2) }}</span>
            </div>
            @empty
            <div style="padding: var(--space-8); text-align: center; color: var(--text-tertiary);">
                <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: var(--space-3); opacity: 0.5;"></i>
                <p>No orders yet today</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection