@extends('admin.layouts.main')

@section('title', 'Customers - JenQ Restro')
@section('page_title', 'Customer Management')
@section('page_subtitle', 'CRM & Loyalty Program')

@section('styles')
<style>
    :root { --bg-card: var(--bg-card); --border-color: var(--border-color); }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; }
    .loyalty-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
    .loyalty-badge.bronze { background: rgba(205,127,50,0.2); color: #CD7F32; }
    .loyalty-badge.silver { background: rgba(192,192,192,0.2); color: #C0C0C0; }
    .loyalty-badge.gold { background: rgba(255,215,0,0.2); color: #FFD700; }
    .loyalty-badge.platinum { background: rgba(0,206,201,0.2); color: #00CEC9; }
    @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
</style>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="width:48px;height:48px;border-radius:12px;background:rgba(0,206,201,0.2);color:#00CEC9;display:flex;align-items:center;justify-content:center;font-size:20px;"><i class="fas fa-users"></i></div>
        <div class="stat-info"><h3>{{ $stats['total'] }}</h3><p>Total Customers</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="width:48px;height:48px;border-radius:12px;background:rgba(0,184,148,0.2);color:#00B894;display:flex;align-items:center;justify-content:center;font-size:20px;"><i class="fas fa-user-plus"></i></div>
        <div class="stat-info"><h3>{{ $stats['new_today'] }}</h3><p>New Today</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="width:48px;height:48px;border-radius:12px;background:rgba(253,203,110,0.2);color:#FDCB6E;display:flex;align-items:center;justify-content:center;font-size:20px;"><i class="fas fa-star"></i></div>
        <div class="stat-info"><h3>{{ number_format($stats['total_loyalty_points'] ?? 0) }}</h3><p>Total Points</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="width:48px;height:48px;border-radius:12px;background:rgba(255,107,53,0.2);color:#FF6B35;display:flex;align-items:center;justify-content:center;font-size:20px;"><i class="fas fa-wallet"></i></div>
        <div class="stat-info"><h3>£{{ number_format($stats['total_wallet_balance'] ?? 0, 0) }}</h3><p>Total Wallet</p></div>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h3 style="font-weight: 600; font-size: 18px;">All Customers</h3>
        <button class="btn btn-primary"><i class="fas fa-plus" style="margin-right:8px;"></i>Add Customer</button>
    </div>
    <table>
        <thead><tr><th>Customer</th><th>Phone</th><th>Loyalty Points</th><th>Level</th><th>Wallet</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td><strong>{{ $customer->name }}</strong></td>
                <td>{{ $customer->phone }}</td>
                <td style="font-family:monospace;color:#FDCB6E;">{{ $customer->loyalty_points }}</td>
                <td><span class="loyalty-badge {{ strtolower($customer->loyalty_level ?? 'bronze') }}">{{ $customer->loyalty_level ?? 'Bronze' }}</span></td>
                <td>£{{ number_format($customer->wallet_balance ?? 0, 0) }}</td>
                <td>
                    <button style="padding:6px 10px;background:rgba(255,255,255,0.1);border:none;border-radius:6px;color:white;cursor:pointer;"><i class="fas fa-eye"></i></button>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:rgba(255,255,255,0.5);">No customers found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection