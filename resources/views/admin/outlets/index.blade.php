@extends('admin.layouts.main')

@section('title', 'Outlets - JenQ Restro')
@section('page_title', 'Multi-Outlet Management')
@section('page_subtitle', 'Manage all branches')

@section('styles')
<style>
    :root { --bg-card: var(--bg-card); --border-color: var(--border-color); }
    .outlets-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .outlet-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 24px; }
    .outlet-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
    .outlet-name { font-size: 20px; font-weight: 700; }
    .outlet-address { color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 16px; }
    .outlet-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .outlet-stat { background: rgba(255,255,255,0.05); border-radius: 10px; padding: 16px; text-align: center; }
    .outlet-stat h4 { font-size: 20px; font-weight: 700; font-family: monospace; }
    .outlet-stat.sales h4 { color: #00B894; }
    .outlet-stat p { font-size: 12px; color: rgba(255,255,255,0.6); }
    .outlet-badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; }
    .outlet-badge.active { background: rgba(0,184,148,0.2); color: #00B894; }
    .outlet-badge.inactive { background: rgba(231,76,60,0.2); color: #E74C3C; }
    @media (max-width: 1024px) { .outlets-grid { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')
<div class="outlets-grid">
    @forelse($outlets as $outlet)
    <div class="outlet-card">
        <div class="outlet-header">
            <div>
                <div class="outlet-name">{{ $outlet->name }}</div>
                <div class="outlet-address">{{ $outlet->address }}, {{ $outlet->city }}</div>
            </div>
            <span class="outlet-badge {{ $outlet->status == 'active' ? 'active' : 'inactive' }}">{{ $outlet->status }}</span>
        </div>
        <div class="outlet-stats">
            <div class="outlet-stat sales">
                <h4>£{{ number_format($outlet->today_sales ?? 0, 0) }}</h4>
                <p>Today's Sales</p>
            </div>
            <div class="outlet-stat">
                <h4>{{ $outlet->today_orders ?? 0 }}</h4>
                <p>Today's Orders</p>
            </div>
            <div class="outlet-stat">
                <h4>{{ $outlet->total_tables ?? 0 }}</h4>
                <p>Tables</p>
            </div>
            <div class="outlet-stat">
                <h4>{{ $outlet->total_staff ?? 0 }}</h4>
                <p>Staff</p>
            </div>
        </div>
        <div style="display:flex;gap:8px;margin-top:16px;">
            <button class="btn btn-secondary" style="flex:1;">Switch</button>
            <button class="btn btn-secondary" style="flex:1;">View</button>
        </div>
    </div>
    @empty
    <p style="grid-column:span 2;text-align:center;padding:60px;color:rgba(255,255,255,0.5);">No outlets found</p>
    @endforelse
</div>
@endsection