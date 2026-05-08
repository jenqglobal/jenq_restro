@extends('admin.layouts.main')

@section('title', 'Settings - JenQ Restro')
@section('page_title', 'Settings')
@section('page_subtitle', 'Configure system preferences')

@section('styles')
<style>
    :root { --bg-card: var(--bg-card); --border-color: var(--border-color); }
    .settings-container { max-width: 900px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 6px; font-size: 13px; color: var(--text-secondary); }
    .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-primary); }
    .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #FF6B35; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .toggle-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .toggle-switch { width: 48px; height: 26px; background: rgba(255,255,255,0.2); border-radius: 13px; position: relative; cursor: pointer; }
    .toggle-switch.active { background: #00B894; }
    .toggle-switch::after { content: ''; position: absolute; width: 20px; height: 20px; background: white; border-radius: 50%; top: 3px; left: 3px; transition: 0.2s; }
    .toggle-switch.active::after { left: 25px; }
    .btn-save { background: #FF6B35; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; }
</style>
@endsection

@section('content')
<div class="settings-container">
    <div class="card">
        <h3 style="font-weight:600;font-size:18px;margin-bottom:20px;">Restaurant Details</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Restaurant Name</label>
                <input type="text" value="JenQ Restro">
            </div>
            <div class="form-group">
                <label>Tagline</label>
                <input type="text" value="Premium Dining Experience">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Contact Phone</label>
                <input type="text" value="+91 98765 43210">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" value="contact@jenq.com">
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <textarea rows="2">123 Food Street, Culinary Lane, Mumbai 400001</textarea>
        </div>
    </div>

    <div class="card">
        <h3 style="font-weight:600;font-size:18px;margin-bottom:20px;">Billing & Receipt</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Invoice Prefix</label>
                <input type="text" value="JQ">
            </div>
            <div class="form-group">
                <label>GST Number</label>
                <input type="text" value="27AABCU9603R1ZM">
            </div>
        </div>
        <div class="form-group">
            <label>Footer Message</label>
            <input type="text" value="Thank you for dining with us!">
        </div>
    </div>

    <div class="card">
        <h3 style="font-weight:600;font-size:18px;margin-bottom:20px;">System Preferences</h3>
        <div class="toggle-row">
            <div><strong>Auto-refresh POS</strong><br><small style="color:rgba(255,255,255,0.5)">Automatically refresh the billing screen</small></div>
            <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
        </div>
        <div class="toggle-row">
            <div><strong>Sound Effects</strong><br><small style="color:rgba(255,255,255,0.5)">Play sounds on new orders</small></div>
            <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
        </div>
        <div class="toggle-row">
            <div><strong>Auto-print Receipt</strong><br><small style="color:rgba(255,255,255,0.5)">Auto-print on bill generation</small></div>
            <div class="toggle-switch" onclick="this.classList.toggle('active')"></div>
        </div>
    </div>

    <button class="btn-save"><i class="fas fa-save" style="margin-right:8px;"></i>Save Settings</button>
</div>
@endsection