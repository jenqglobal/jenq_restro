@extends('admin.layouts.main')

@section('title', 'Kitchen Display - JenQ Restro')
@section('page_title', 'Kitchen Display')
@section('page_subtitle', 'Real-time order tracking')

@section('styles')
<style>
    .kds-wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        background: var(--bg-body);
        transition: background 0.3s;
    }

    .kds-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 24px;
        background: var(--bg-surface);
        border-bottom: 1px solid var(--border);
        transition: all 0.3s;
    }

    .kds-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kds-title-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
    }

    .kds-title h1 {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .kds-title span {
        font-size: 11px;
        color: var(--text-tertiary);
    }

    .kds-stats {
        display: flex;
        gap: 12px;
    }

    .kds-stat {
        padding: 12px 24px;
        border-radius: 12px;
        text-align: center;
        min-width: 90px;
    }

    .kds-stat.pending { background: var(--warning-light); border: 2px solid var(--warning); }
    .kds-stat.preparing { background: var(--info-light); border: 2px solid var(--info); }
    .kds-stat.ready { background: var(--success-light); border: 2px solid var(--success); }

    [data-theme="dark"] .kds-stat.pending { background: rgba(245, 158, 11, 0.15); }
    [data-theme="dark"] .kds-stat.preparing { background: rgba(59, 130, 246, 0.15); }
    [data-theme="dark"] .kds-stat.ready { background: rgba(16, 185, 129, 0.15); }

    .kds-stat .count {
        font-size: 28px;
        font-weight: 900;
        font-family: var(--font-mono);
    }

    .kds-stat.pending .count { color: var(--warning); }
    .kds-stat.preparing .count { color: var(--info); }
    .kds-stat.ready .count { color: var(--success); }

    .kds-stat .label {
        font-size: 10px;
        color: var(--text-tertiary);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .kds-controls {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kds-time {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-primary);
        font-family: var(--font-mono);
    }

    .kds-refresh-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--bg-surface);
        color: var(--text-secondary);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .kds-refresh-btn:hover {
        background: var(--primary-light);
        color: var(--primary);
        border-color: var(--primary);
    }

    .kds-board {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        padding: 16px;
        flex: 1;
    }

    .kds-column {
        background: var(--bg-surface);
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .kds-col-header {
        padding: 16px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .kds-col-header.pending { background: var(--warning); color: #000; }
    .kds-col-header.preparing { background: var(--info); color: #fff; }
    .kds-col-header.ready { background: var(--success); color: #fff; }

    .kds-col-header .num {
        display: block;
        font-size: 32px;
        font-weight: 900;
        margin-top: 2px;
    }

    .kds-orders {
        flex: 1;
        padding: 12px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .kds-order {
        background: var(--bg-body);
        border-radius: 12px;
        overflow: hidden;
        border-left: 4px solid var(--warning);
        transition: all 0.3s;
    }

    .kds-order.preparing { border-left-color: var(--info); }
    .kds-order.ready { border-left-color: var(--success); }

    @keyframes pulse-warning {
        0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        50% { box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
    }

    @keyframes pulse-danger {
        0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        50% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
    }

    .kds-order.warning { animation: pulse-warning 1s infinite; border-left-color: var(--danger); }
    .kds-order.danger { animation: pulse-danger 0.5s infinite; border-left-color: #ff0000; }

    .kds-order-header {
        padding: 12px;
        background: var(--bg-surface);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .kds-order-num {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .kds-timer {
        font-family: var(--font-mono);
        font-size: 16px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .kds-timer.normal { background: var(--bg-body); color: var(--text-tertiary); }
    .kds-timer.warning { background: var(--warning); color: #000; }
    .kds-timer.danger { background: var(--danger); color: #fff; }

    .kds-order-meta {
        padding: 8px 12px;
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--text-tertiary);
    }

    .kds-type-badge {
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .kds-type-badge.dine-in { background: var(--warning-light); color: var(--warning); }
    .kds-type-badge.takeaway { background: var(--info-light); color: var(--info); }
    .kds-type-badge.delivery { background: var(--primary-light); color: var(--primary); }

    .kds-order-items {
        padding: 10px 12px;
    }

    .kds-item {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
        font-size: 13px;
        color: var(--text-primary);
    }

    .kds-item-qty {
        font-weight: 700;
        color: var(--primary);
    }

    .kds-order-actions {
        padding: 12px;
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .kds-action-btn {
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        text-transform: uppercase;
    }

    .kds-action-btn.start { background: var(--info); color: white; }
    .kds-action-btn.start:hover { background: #2563eb; }
    .kds-action-btn.ready { background: var(--success); color: white; }
    .kds-action-btn.ready:hover { background: #059669; }
    .kds-action-btn.served { background: var(--warning); color: #000; }
    .kds-action-btn.dispatch { background: var(--primary); color: white; }

    .kds-empty {
        text-align: center;
        padding: 40px;
        color: var(--text-tertiary);
    }

    .kds-empty i {
        font-size: 40px;
        opacity: 0.2;
        margin-bottom: 8px;
    }

    @media (max-width: 1024px) {
        .kds-board { grid-template-columns: 1fr; }
        .kds-header { flex-wrap: wrap; gap: 12px; }
    }
</style>
@endsection

@section('content')
<div class="kds-wrapper">
    <div class="kds-header">
        <div class="kds-title">
            <div class="kds-title-icon"><i class="fas fa-fire-burner"></i></div>
            <div>
                <h1>Kitchen Display</h1>
                <span>Real-time orders</span>
            </div>
        </div>

        <div class="kds-stats">
            <div class="kds-stat pending">
                <div class="count" id="pendingCount">0</div>
                <div class="label">Pending</div>
            </div>
            <div class="kds-stat preparing">
                <div class="count" id="preparingCount">0</div>
                <div class="label">Preparing</div>
            </div>
            <div class="kds-stat ready">
                <div class="count" id="readyCount">0</div>
                <div class="label">Ready</div>
            </div>
        </div>

        <div class="kds-controls">
            <div class="kds-time" id="kdsTime">00:00:00</div>
            <button class="kds-refresh-btn" onclick="refreshOrders()" title="Refresh">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    <div class="kds-board">
        <div class="kds-column">
            <div class="kds-col-header pending">Pending <span class="num" id="pendingNum">0</span></div>
            <div class="kds-orders" id="pendingOrders"></div>
        </div>

        <div class="kds-column">
            <div class="kds-col-header preparing">Preparing <span class="num" id="preparingNum">0</span></div>
            <div class="kds-orders" id="preparingOrders"></div>
        </div>

        <div class="kds-column">
            <div class="kds-col-header ready">Ready <span class="num" id="readyNum">0</span></div>
            <div class="kds-orders" id="readyOrders"></div>
        </div>
    </div>
</div>

<script>
var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function formatTimer(seconds) {
    if (seconds < 0) seconds = 0;
    var mins = Math.floor(seconds / 60);
    var secs = seconds % 60;
    return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
}

function parseDateTime(dateStr) {
    if (!dateStr) return Date.now();
    var ts = parseInt(dateStr);
    if (!isNaN(ts) && ts > 1000000000) return ts * 1000;
    var date = new Date(dateStr);
    if (!isNaN(date.getTime())) return date.getTime();
    date = new Date(String(dateStr).replace(' ', 'T').replace('.000000', ''));
    if (!isNaN(date.getTime())) return date.getTime();
    return Date.now();
}

function updateClock() {
    document.getElementById('kdsTime').textContent = new Date().toLocaleTimeString('en-GB');
}

function updateTimers() {
    var now = Date.now();
    document.querySelectorAll('.kds-timer').forEach(function(timer) {
        var seconds = Math.floor((now - parseDateTime(timer.dataset.time)) / 1000);
        timer.textContent = formatTimer(seconds);
        var order = timer.closest('.kds-order');
        if (seconds > 30) {
            timer.className = 'kds-timer danger';
            order.classList.add('danger');
            order.classList.remove('warning');
        } else if (seconds > 15) {
            timer.className = 'kds-timer warning';
            order.classList.add('warning');
            order.classList.remove('danger');
        } else {
            timer.className = 'kds-timer normal';
            order.classList.remove('warning', 'danger');
        }
    });
}

function renderOrder(order, status) {
    var items = order.items || [];
    var itemsHtml = items.map(function(item) {
        return '<div class="kds-item"><span>' + item.item_name + '</span><span class="kds-item-qty">x' + item.quantity + '</span></div>';
    }).join('');

    var timeField = status === 'pending' ? (order.created_at_timestamp || order.created_at) : (order.updated_at_timestamp || order.updated_at);
    var type = order.order_type || 'dine-in';

    var btnClass = '';
    var btnText = '';
    if (status === 'pending') { btnClass = 'start'; btnText = 'Start'; }
    else if (status === 'preparing') { btnClass = 'ready'; btnText = 'Ready'; }
    else { btnClass = type === 'dine-in' ? 'served' : 'dispatch'; btnText = type === 'dine-in' ? 'Served' : 'Dispatch'; }

    return '<div class="kds-order ' + status + '">' +
        '<div class="kds-order-header">' +
            '<span class="kds-order-num">#' + order.order_number + '</span>' +
            '<span class="kds-timer normal" data-time="' + timeField + '">00:00</span>' +
        '</div>' +
        '<div class="kds-order-meta">' +
            '<span>' + (order.table_number || 'Counter') + '</span>' +
            '<span class="kds-type-badge ' + type + '">' + type + '</span>' +
        '</div>' +
        '<div class="kds-order-items">' + itemsHtml + '</div>' +
        '<div class="kds-order-actions">' +
            '<button class="kds-action-btn ' + btnClass + '" onclick="' + (status === 'pending' ? 'startOrder' : status === 'preparing' ? 'readyOrder' : (type === 'dine-in' ? 'servedOrder' : 'dispatchOrder')) + '(' + order.id + ')">' + btnText + '</button>' +
        '</div>' +
    '</div>';
}

function renderColumn(orders, status) {
    if (!orders || orders.length === 0) return '<div class="kds-empty"><i class="fas fa-clipboard-list"></i><div>No orders</div></div>';
    return orders.map(function(o) { return renderOrder(o, status); }).join('');
}

function refreshOrders() {
    fetch('/admin/kds/api/orders', { headers: { 'X-CSRF-TOKEN': csrfToken } })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        var pending = data.filter(function(o) { return o.status === 'pending'; });
        var preparing = data.filter(function(o) { return o.status === 'preparing'; });
        var ready = data.filter(function(o) { return o.status === 'ready'; });

        document.getElementById('pendingCount').textContent = pending.length;
        document.getElementById('preparingCount').textContent = preparing.length;
        document.getElementById('readyCount').textContent = ready.length;
        document.getElementById('pendingNum').textContent = pending.length;
        document.getElementById('preparingNum').textContent = preparing.length;
        document.getElementById('readyNum').textContent = ready.length;

        document.getElementById('pendingOrders').innerHTML = renderColumn(pending, 'pending');
        document.getElementById('preparingOrders').innerHTML = renderColumn(preparing, 'preparing');
        document.getElementById('readyOrders').innerHTML = renderColumn(ready, 'ready');
        updateTimers();
    });
}

function startOrder(id) { fetch('/admin/kds/start/' + id, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } }).then(function() { refreshOrders(); }); }
function readyOrder(id) { fetch('/admin/kds/ready/' + id, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } }).then(function() { refreshOrders(); }); }
function servedOrder(id) { fetch('/admin/kds/served/' + id, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } }).then(function() { refreshOrders(); }); }
function dispatchOrder(id) { fetch('/admin/kds/dispatch/' + id, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } }).then(function() { refreshOrders(); }); }

updateClock();
setInterval(updateClock, 1000);
setInterval(updateTimers, 1000);
setInterval(refreshOrders, 10000);
refreshOrders();
</script>
@endsection