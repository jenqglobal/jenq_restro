@extends('admin.layouts.main')

@section('title', 'Tables - JenQ Restro')
@section('page_title', 'Table Management')
@section('page_subtitle', 'Select table to place order or make reservation')

@section('styles')
<style>
    .tables-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-4);
        margin-bottom: var(--space-5);
    }

    .stat-box {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: var(--space-4);
        text-align: center;
    }

    .stat-box.available { border-left: 4px solid var(--success); }
    .stat-box.occupied { border-left: 4px solid var(--danger); }
    .stat-box.reserved { border-left: 4px solid var(--warning); }
    .stat-box.total { border-left: 4px solid var(--primary); }

    .stat-box .num {
        font-size: 28px;
        font-weight: 800;
    }

    .stat-box .label {
        font-size: 12px;
        color: var(--text-tertiary);
    }

    .layout-row {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: var(--space-4);
    }

    .tables-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: var(--space-3);
    }

    .table-card {
        aspect-ratio: 1;
        border-radius: var(--radius-xl);
        border: 2px solid var(--border);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--bg-surface);
        position: relative;
    }

    .table-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .table-card.selected {
        border-color: var(--primary);
        background: var(--primary-light);
    }

    .table-card.available { border-color: var(--success); }
    .table-card.occupied { border-color: var(--danger); background: var(--danger-light); }
    .table-card.reserved { border-color: var(--warning); background: var(--warning-light); }

    .table-card .num {
        font-size: 24px;
        font-weight: 800;
    }

    .table-card .cap {
        font-size: 10px;
        color: var(--text-tertiary);
    }

    .table-card .status-badge {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .table-card.available .status-badge { background: var(--success); }
    .table-card.occupied .status-badge { background: var(--danger); }
    .table-card.reserved .status-badge { background: var(--warning); }

    .table-card .guest-info {
        font-size: 10px;
        color: var(--text-tertiary);
    }

    /* Order Modal */
    .order-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 200;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,0.5);
    }

    .order-modal.active { display: flex; }

    .modal-content {
        background: var(--bg-surface);
        border-radius: var(--radius-2xl);
        width: 95%;
        max-width: 1000px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-xl);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--space-4) var(--space-5);
        border-bottom: 1px solid var(--border);
    }

    .modal-header h3 {
        font-size: 16px;
        font-weight: 700;
    }

    .modal-close {
        width: 32px;
        height: 32px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border);
        background: var(--bg-surface);
        cursor: pointer;
    }

    .order-type-bar {
        display: flex;
        gap: var(--space-2);
        padding: var(--space-3) var(--space-5);
        border-bottom: 1px solid var(--border);
    }

    .type-btn {
        padding: 8px 16px;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        background: var(--bg-surface);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .type-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .modal-body {
        display: grid;
        grid-template-columns: 1fr 300px;
        flex: 1;
        overflow: hidden;
    }

    .menu-section {
        display: flex;
        flex-direction: column;
        border-right: 1px solid var(--border);
    }

    .menu-search {
        padding: var(--space-3);
        border-bottom: 1px solid var(--border);
    }

    .menu-search input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        font-size: 13px;
    }

    .menu-cats {
        display: flex;
        gap: var(--space-1);
        padding: var(--space-2) var(--space-3);
        overflow-x: auto;
        border-bottom: 1px solid var(--border);
    }

    .cat-btn {
        padding: 6px 14px;
        border-radius: var(--radius-full);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        background: var(--bg-surface);
        border: 1px solid var(--border);
        cursor: pointer;
    }

    .cat-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .menu-grid {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-2);
        padding: var(--space-3);
        overflow-y: auto;
        align-content: start;
    }

    .menu-item {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: var(--space-2);
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .menu-item:hover {
        border-color: var(--primary);
    }

    .menu-item .icon {
        width: 32px;
        height: 32px;
        background: var(--primary-light);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto var(--space-1);
    }

    .menu-item .icon i { font-size: 14px; color: var(--primary); }
    .menu-item .name { font-size: 11px; font-weight: 600; }
    .menu-item .price { font-size: 12px; font-weight: 700; color: var(--primary); }

    /* Cart */
    .cart-section {
        display: flex;
        flex-direction: column;
    }

    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: var(--space-3);
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: var(--space-2);
        padding: var(--space-2);
        background: var(--bg-body);
        border-radius: var(--radius-md);
        margin-bottom: var(--space-2);
    }

    .cart-item-info { flex: 1; }
    .cart-item-name { font-size: 13px; font-weight: 600; }
    .cart-item-price { font-size: 11px; color: var(--text-tertiary); }

    .cart-qty {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .qty-btn {
        width: 22px;
        height: 22px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--bg-surface);
        cursor: pointer;
    }

    .cart-total {
        font-size: 12px;
        font-weight: 700;
    }

    .cart-remove {
        width: 20px;
        height: 20px;
        border: none;
        background: transparent;
        color: var(--text-tertiary);
        cursor: pointer;
    }

    .cart-empty {
        text-align: center;
        padding: var(--space-8);
        color: var(--text-tertiary);
    }

    .cart-footer {
        padding: var(--space-3);
        border-top: 1px solid var(--border);
    }

    .totals-row {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
        font-size: 13px;
    }

    .totals-row.grand {
        font-size: 16px;
        font-weight: 700;
        border-top: 1px solid var(--border);
        padding-top: var(--space-2);
    }

    .cart-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--space-2);
        margin-top: var(--space-3);
    }

    /* Reservations Panel */
    .reservations-panel {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: var(--space-4);
    }

    .panel-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: var(--space-3);
    }

    .reservation-list {
        max-height: 300px;
        overflow-y: auto;
    }

    .reservation-item {
        padding: var(--space-3);
        background: var(--bg-body);
        border-radius: var(--radius-lg);
        margin-bottom: var(--space-2);
    }

    .reservation-item .name {
        font-size: 13px;
        font-weight: 600;
    }

    .reservation-item .details {
        font-size: 11px;
        color: var(--text-tertiary);
    }

    @media (max-width: 1024px) {
        .tables-stats { grid-template-columns: repeat(2, 1fr); }
        .layout-row { grid-template-columns: 1fr; }
        .reservations-panel { display: none; }
    }
</style>
@endsection

@section('content')
<div class="tables-stats">
    <div class="stat-box available">
        <div class="num">{{ $tables->where('status', 'available')->count() }}</div>
        <div class="label">Available</div>
    </div>
    <div class="stat-box occupied">
        <div class="num">{{ $tables->where('status', 'occupied')->count() }}</div>
        <div class="label">Occupied</div>
    </div>
    <div class="stat-box reserved">
        <div class="num">{{ $tables->where('status', 'reserved')->count() }}</div>
        <div class="label">Reserved</div>
    </div>
    <div class="stat-box total">
        <div class="num">{{ $tables->count() }}</div>
        <div class="label">Total</div>
    </div>
</div>

<div class="layout-row">
    <div class="tables-grid">
        @foreach($tables as $table)
        <div class="table-card {{ $table->status }}" onclick="openTable({{ $table->id }}, '{{ $table->table_number }}', '{{ $table->status }}', {{ $table->capacity }})">
            <span class="status-badge"></span>
            <span class="num">{{ $table->table_number }}</span>
            <span class="cap">{{ $table->capacity ?? 4 }} seats</span>
        </div>
        @endforeach
    </div>

    <div class="reservations-panel">
        <div class="panel-title">Today's Reservations</div>
        <div class="reservation-list">
            @forelse($tables->where('status', 'reserved') as $res)
            <div class="reservation-item">
                <div class="name">{{ $res->reserved_by ?? 'Guest' }}</div>
                <div class="details">Table {{ $res->table_number }} - {{ $res->capacity ?? 4 }} guests</div>
            </div>
            @empty
            <div style="text-align: center; padding: 20px; color: var(--text-tertiary); font-size: 13px;">
                No reservations
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Order Modal -->
<div class="order-modal" id="orderModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Order for Table <span id="modalTableNum"></span></h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        
        <div class="order-type-bar">
            <button class="type-btn active" onclick="setType('dine-in')" id="typeDineIn">Dine-in</button>
            <button class="type-btn" onclick="setType('takeaway')" id="typeTakeaway">Takeaway</button>
            <button class="type-btn" onclick="setType('delivery')" id="typeDelivery">Delivery</button>
            <button class="type-btn" onclick="reserveTable()" style="margin-left: auto;">Reserve Table</button>
            <button class="type-btn" onclick="releaseTable()" style="margin-left: 8px;">Release</button>
        </div>

        <div class="modal-body">
            <div class="menu-section">
                <div class="menu-search">
                    <input type="text" placeholder="Search menu..." onkeyup="searchMenu(this.value)">
                </div>
                <div class="menu-cats">
                    <button class="cat-btn active" onclick="filterCat('all')">All</button>
                    @foreach($categories as $cat)
                    <button class="cat-btn" onclick="filterCat('{{ $cat->id }}')">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <div class="menu-grid" id="menuGrid">
                    @foreach($menuItems as $item)
                    <div class="menu-item" onclick="addItem({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }})">
                        <div class="icon"><i class="fas fa-utensils"></i></div>
                        <div class="name">{{ $item->name }}</div>
                        <div class="price">£{{ number_format($item->price, 2) }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="cart-section">
                <div class="cart-items" id="cartItems">
                    <div class="cart-empty">Add items to start order</div>
                </div>
                <div class="cart-footer">
                    <div class="totals-row"><span>Subtotal</span><span id="subtotal">£0.00</span></div>
                    <div class="totals-row"><span>Tax (20%)</span><span id="tax">£0.00</span></div>
                    <div class="totals-row grand"><span>Total</span><span id="total">£0.00</span></div>
                    <div class="cart-actions">
                        <button class="btn btn-secondary" onclick="holdOrder()">Hold</button>
                        <button class="btn btn-primary" onclick="processOrder()">Pay</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var currentTable = null;
var currentTableName = '';
var currentStatus = '';
var orderType = 'dine-in';
var cart = [];

function openTable(id, name, status, capacity) {
    currentTable = id;
    currentTableName = name;
    currentStatus = status;
    
    document.getElementById('modalTableNum').textContent = name;
    document.getElementById('orderModal').classList.add('active');
}

function closeModal() {
    document.getElementById('orderModal').classList.remove('active');
    cart = [];
    renderCart();
}

function setType(type) {
    orderType = type;
    document.querySelectorAll('.type-btn').forEach(function(b) {
        if (b.id.startsWith('type')) b.classList.remove('active');
    });
    document.getElementById('type' + type.charAt(0).toUpperCase() + type.slice(1)).classList.add('active');
}

function addItem(id, name, price) {
    var existing = cart.find(function(i) { return i.id === id; });
    if (existing) existing.quantity++;
    else cart.push({ id: id, name: name, price: price, quantity: 1 });
    renderCart();
}

function updateQty(id, delta) {
    var item = cart.find(function(i) { return i.id === id; });
    if (!item) return;
    item.quantity += delta;
    if (item.quantity <= 0) cart = cart.filter(function(i) { return i.id !== id; });
    renderCart();
}

function removeItem(id) {
    cart = cart.filter(function(i) { return i.id !== id; });
    renderCart();
}

function renderCart() {
    var container = document.getElementById('cartItems');
    if (cart.length === 0) {
        container.innerHTML = '<div class="cart-empty">Add items to start order</div>';
        document.getElementById('subtotal').textContent = '£0.00';
        document.getElementById('tax').textContent = '£0.00';
        document.getElementById('total').textContent = '£0.00';
        return;
    }
    
    container.innerHTML = cart.map(function(item) {
        return '<div class="cart-item">' +
            '<div class="cart-item-info"><div class="cart-item-name">' + item.name + '</div><div class="cart-item-price">£' + item.price.toFixed(2) + '</div></div>' +
            '<div class="cart-qty"><button class="qty-btn" onclick="updateQty(' + item.id + ', -1)">-</button>' + item.quantity + '<button class="qty-btn" onclick="updateQty(' + item.id + ', 1)">+</button></div>' +
            '<div class="cart-total">£' + (item.price * item.quantity).toFixed(2) + '</div>' +
            '<button class="cart-remove" onclick="removeItem(' + item.id + ')">&times;</button>' +
        '</div>';
    }).join('');
    
    var subtotal = cart.reduce(function(s, i) { return s + (i.price * i.quantity); }, 0);
    var tax = subtotal * 0.2;
    var total = subtotal + tax;
    document.getElementById('subtotal').textContent = '£' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = '£' + tax.toFixed(2);
    document.getElementById('total').textContent = '£' + total.toFixed(2);
}

function searchMenu(q) {
    q = q.toLowerCase();
    document.querySelectorAll('.menu-item').forEach(function(el) {
        el.style.display = el.querySelector('.name').textContent.toLowerCase().includes(q) ? 'block' : 'none';
    });
}

function filterCat(catId) {
    document.querySelectorAll('.cat-btn').forEach(function(b) { b.classList.remove('active'); });
    event.target.classList.add('active');
}

function reserveTable() {
    var name = prompt('Customer name:');
    if (!name) return;
    var phone = prompt('Phone:') || '';
    var time = prompt('Reservation time (e.g. 19:00):') || '';
    
    fetch('/admin/tables/reserve/' + currentTable, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ customer_name: name, phone: phone, reservation_time: time })
    })
    .then(function() { alert('Table reserved!'); location.reload(); });
}

function releaseTable() {
    if (!confirm('Release table?')) return;
    fetch('/admin/tables/release/' + currentTable, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken }
    })
    .then(function() { closeModal(); location.reload(); });
}

function holdOrder() {
    if (cart.length === 0) return alert('Cart empty');
    alert('Order held');
}

function processOrder() {
    if (cart.length === 0) return alert('Cart empty');
    
    var subtotal = cart.reduce(function(s, i) { return s + (i.price * i.quantity); }, 0);
    var tax = subtotal * 0.2;
    var total = subtotal + tax;
    
    fetch('/admin/pos/create-order', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ table_id: currentTable, order_type: orderType, items: cart, subtotal: subtotal, tax: tax, total: total })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) window.location.href = '/admin/kds';
        else alert(data.message || 'Error');
    });
}
</script>
@endsection