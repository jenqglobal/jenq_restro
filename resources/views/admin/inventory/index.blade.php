@extends('admin.layouts.main')

@section('title', 'Inventory - JenQ Restro')
@section('page_title', 'Inventory Management')
@section('page_subtitle', 'Track raw materials and stock')

@section('styles')
<style>
    :root { --bg-card: var(--bg-card); --border-color: var(--border-color); }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; }
    .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .stock-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
    .stock-badge.in-stock { background: rgba(0,184,148,0.2); color: #00B894; }
    .stock-badge.low-stock { background: rgba(253,203,110,0.2); color: #FDCB6E; }
    .stock-badge.out-of-stock { background: rgba(231,76,60,0.2); color: #E74C3C; }
    @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
</style>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,206,201,0.2);color:#00CEC9"><i class="fas fa-boxes"></i></div>
        <div class="stat-info"><h3>{{ $items->total() ?? 0 }}</h3><p>Total Items</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(253,203,110,0.2);color:#FDCB6E"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-info"><h3>0</h3><p>Low Stock</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(231,76,60,0.2);color:#E74C3C"><i class="fas fa-times-circle"></i></div>
        <div class="stat-info"><h3>0</h3><p>Out of Stock</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,184,148,0.2);color:#00B894"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info"><h3>£0</h3><p>Total Value</p></div>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h3 style="font-weight: 600; font-size: 18px;">Inventory Items</h3>
        <button class="btn btn-primary"><i class="fas fa-plus" style="margin-right:8px;"></i>Add Item</button>
    </div>
    <table>
        <thead>
            <tr><th>Item</th><th>SKU</th><th>Current Stock</th><th>Min Level</th><th>Cost</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td><strong>{{ $item->name }}</strong><br><small style="color:rgba(255,255,255,0.5)">{{ $item->unit }}</small></td>
                <td>{{ $item->sku ?? '-' }}</td>
                <td style="font-family:monospace;font-weight:600;">{{ $item->current_stock }}</td>
                <td>{{ $item->min_stock_level }}</td>
                <td>£{{ number_format($item->cost_price, 2) }}</td>
                <td>
                    @if($item->current_stock <= 0)
                    <span class="stock-badge out-of-stock">Out</span>
                    @elseif($item->current_stock <= $item->min_stock_level)
                    <span class="stock-badge low-stock">Low</span>
                    @else
                    <span class="stock-badge in-stock">In Stock</span>
                    @endif
                </td>
                <td>
                    <button style="padding:6px 10px;background:rgba(255,255,255,0.1);border:none;border-radius:6px;color:white;cursor:pointer;margin-right:4px;"><i class="fas fa-plus"></i></button>
                    <button style="padding:6px 10px;background:rgba(255,255,255,0.1);border:none;border-radius:6px;color:white;cursor:pointer;"><i class="fas fa-minus"></i></button>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:40px;color:rgba(255,255,255,0.5);">No inventory items</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection