@extends('admin.layouts.main')

@section('title', 'POS - JenQ Restro')
@section('page_title', 'Point of Sale')
@section('page_subtitle', 'Quick billing')

@section('styles')
<style>
    .pos-layout { display: grid; grid-template-columns: 160px 1fr 320px; gap: var(--space-4); height: calc(100vh - 140px); }
    .tables-panel { display: flex; flex-direction: column; }
    .panel-title { font-size: 14px; font-weight: 700; margin-bottom: var(--space-3); }
    .tables-grid { flex: 1; display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--space-2); align-content: start; }
    .table-tile { aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: var(--radius-lg); border: 2px solid var(--border); cursor: pointer; transition: all 0.2s; background: var(--bg-surface); }
    .table-tile:hover { border-color: var(--primary); }
    .table-tile.selected { border-color: var(--primary); background: var(--primary-light); }
    .table-tile.occupied { border-color: var(--warning); background: var(--warning-light); }
    .table-tile .number { font-size: 18px; font-weight: 800; }
    .table-tile .capacity { font-size: 10px; color: var(--text-tertiary); }

    .menu-panel { display: flex; flex-direction: column; }
    .menu-header { display: flex; gap: var(--space-3); margin-bottom: var(--space-3); }
    .search-box { flex: 1; position: relative; }
    .search-box input { width: 100%; padding: 10px 12px 10px 36px; border: 1px solid var(--border); border-radius: var(--radius-lg); font-size: 13px; }
    .search-box i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-tertiary); }
    .menu-cats { display: flex; gap: var(--space-1); overflow-x: auto; padding-bottom: var(--space-2); margin-bottom: var(--space-2); }
    .cat-btn { padding: 6px 14px; border-radius: var(--radius-full); font-size: 12px; font-weight: 600; white-space: nowrap; background: var(--bg-surface); border: 1px solid var(--border); color: var(--text-secondary); cursor: pointer; }
    .cat-btn.active { background: var(--primary); border-color: var(--primary); color: white; }

    .menu-items { flex: 1; display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--space-2); overflow-y: auto; align-content: start; }
    .menu-item { background: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: var(--space-2); text-align: center; cursor: pointer; transition: all 0.2s; }
    .menu-item:hover { border-color: var(--primary); box-shadow: var(--shadow-md); }
    .menu-item .icon { width: 36px; height: 36px; background: var(--primary-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-1); }
    .menu-item .icon i { font-size: 16px; color: var(--primary); }
    .menu-item .name { font-size: 11px; font-weight: 600; }
    .menu-item .price { font-size: 13px; font-weight: 700; color: var(--primary); }

    .cart-panel { display: flex; flex-direction: column; }
    .cart-header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-3); }
    .cart-title { font-size: 14px; font-weight: 700; }
    .table-badge { font-size: 11px; font-weight: 600; padding: 4px 10px; background: var(--primary); color: white; border-radius: var(--radius-full); }

    .order-type-tabs { display: flex; gap: var(--space-1); margin-bottom: var(--space-3); padding: 4px; background: var(--bg-surface); border-radius: var(--radius-lg); border: 1px solid var(--border); }
    .type-tab { flex: 1; padding: 6px; border-radius: var(--radius-md); font-size: 11px; font-weight: 600; text-align: center; background: transparent; border: none; color: var(--text-secondary); cursor: pointer; }
    .type-tab.active { background: var(--primary); color: white; }

    .cart-items { flex: 1; overflow-y: auto; }
    .cart-item { display: flex; align-items: center; gap: var(--space-2); padding: var(--space-2); background: var(--bg-surface); border-radius: var(--radius-md); margin-bottom: var(--space-2); }
    .cart-item-info { flex: 1; }
    .cart-item-name { font-size: 13px; font-weight: 600; }
    .cart-item-price { font-size: 11px; color: var(--text-tertiary); }
    .cart-qty { display: flex; align-items: center; gap: var(--space-1); }
    .qty-btn { width: 22px; height: 22px; border-radius: var(--radius-sm); border: 1px solid var(--border); background: var(--bg-body); cursor: pointer; font-size: 12px; }
    .cart-item-total { font-size: 12px; font-weight: 700; min-width: 50px; text-align: right; }
    .cart-item-remove { width: 20px; height: 20px; border: none; background: transparent; color: var(--text-tertiary); cursor: pointer; }

    .cart-empty { text-align: center; padding: var(--space-8); color: var(--text-tertiary); }
    .cart-empty i { font-size: 36px; opacity: 0.2; margin-bottom: var(--space-2); }

    .cart-totals { padding: var(--space-3) 0; border-top: 1px solid var(--border); margin-top: var(--space-3); }
    .total-row { display: flex; justify-content: space-between; padding: 4px 0; font-size: 13px; }
    .total-row.grand { font-size: 16px; font-weight: 700; color: var(--primary); }
    .cart-actions { display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-2); }

    /* Payment Modal */
    .pay-modal { display: none; position: fixed; inset: 0; z-index: 300; align-items: center; justify-content: center; }
    .pay-modal.active { display: flex; }
    .pay-modal-backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.6); }
    .pay-modal-content { position: relative; background: var(--bg-surface); border-radius: var(--radius-2xl); width: 90%; max-width: 400px; box-shadow: var(--shadow-xl); animation: scaleIn 0.2s; }
    @keyframes scaleIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .pay-modal-header { display: flex; justify-content: space-between; align-items: center; padding: var(--space-4) var(--space-5); border-bottom: 1px solid var(--border); }
    .pay-modal-header h3 { font-size: 16px; font-weight: 700; }
    .pay-modal-close { width: 28px; height: 28px; border-radius: var(--radius-md); border: 1px solid var(--border); background: var(--bg-surface); cursor: pointer; font-size: 16px; color: var(--text-primary); }
    .pay-modal-body { padding: var(--space-6); text-align: center; }
    .pay-total-label { font-size: 13px; color: var(--text-tertiary); margin-bottom: var(--space-2); }
    .pay-total-amount { font-size: 36px; font-weight: 800; color: var(--primary); margin-bottom: var(--space-6); }
    .pay-methods { display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-3); margin-bottom: var(--space-4); }
    .pay-method-btn { display: flex; flex-direction: column; align-items: center; gap: var(--space-2); padding: var(--space-4); background: var(--bg-body); border: 2px solid var(--border); border-radius: var(--radius-xl); cursor: pointer; transition: all 0.2s; }
    .pay-method-btn:hover { border-color: var(--primary); background: var(--primary-light); }
    .pay-method-btn i { font-size: 24px; color: var(--primary); }
    .pay-method-btn span { font-size: 13px; font-weight: 600; color: var(--text-primary); }
    .pay-cancel { width: 100%; padding: 12px; border-radius: var(--radius-lg); border: 1px solid var(--border); background: var(--bg-surface); font-size: 14px; font-weight: 600; cursor: pointer; color: var(--text-primary); }
    
    /* Dark mode specific for payment modal */
    [data-theme="dark"] .pay-modal-content { background: #1E293B; }
    [data-theme="dark"] .pay-modal-header h3 { color: #F8FAFC; }
    [data-theme="dark"] .pay-total-label { color: #94A3B8; }
    [data-theme="dark"] .pay-total-amount { color: #FF6B35; }
    [data-theme="dark"] .pay-method-btn span { color: #F8FAFC; }
    [data-theme="dark"] .pay-cancel { color: #CBD5E1; }

    @media (max-width: 1024px) { .pos-layout { grid-template-columns: 120px 1fr 280px; } .menu-items { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { .pos-layout { grid-template-columns: 1fr; height: auto; } .tables-panel { display: none; } }
</style>
@endsection

@section('content')
<div class="pos-layout">
    <div class="tables-panel">
        <div class="panel-title">Tables</div>
        <div class="tables-grid">
            @foreach($tables as $table)
            <div class="table-tile {{ $table->status }}" onclick="selectTable({{ $table->id }}, '{{ $table->table_number }}', '{{ $table->status }}')">
                <span class="number">{{ $table->table_number }}</span>
                <span class="capacity">{{ $table->capacity ?? 4 }} seats</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="menu-panel">
        <div class="menu-header">
            <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search items..." onkeyup="searchMenu(this.value)"></div>
        </div>
        <div class="menu-cats">
            <button class="cat-btn active" onclick="filterCategory('all')">All</button>
            @foreach($categories as $cat)<button class="cat-btn" onclick="filterCategory('{{ $cat->id }}')">{{ $cat->name }}</button>@endforeach
        </div>
        <div class="menu-items">
            @foreach($menuItems as $item)
            <div class="menu-item" onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }})">
                <div class="icon"><i class="fas fa-utensils"></i></div>
                <div class="name">{{ $item->name }}</div>
                <div class="price">£{{ number_format($item->price, 2) }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="cart-panel">
        <div class="cart-header-top">
            <span class="cart-title">Current Order</span>
            <span class="table-badge" id="tableBadge">Select Table</span>
        </div>
        <div class="order-type-tabs">
            <button class="type-tab active" onclick="setOrderType('dine-in')" id="typeDineIn">Dine-in</button>
            <button class="type-tab" onclick="setOrderType('takeaway')" id="typeTakeaway">Takeaway</button>
            <button class="type-tab" onclick="setOrderType('delivery')" id="typeDelivery">Delivery</button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="cart-empty"><i class="fas fa-shopping-basket"></i><div>Select a table</div></div>
        </div>
        <div class="cart-totals" id="cartTotals" style="display:none;">
            <div class="total-row"><span>Subtotal</span><span id="subtotalDisplay">£0.00</span></div>
            <div class="total-row"><span>Tax (20%)</span><span id="taxDisplay">£0.00</span></div>
            <div class="total-row grand"><span>Total</span><span id="totalDisplay">£0.00</span></div>
        </div>
        <div class="cart-actions">
            <button class="btn btn-secondary" onclick="holdOrder()">Hold</button>
            <button class="btn btn-primary" onclick="checkout()">Pay</button>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="pay-modal" id="payModal">
    <div class="pay-modal-backdrop" onclick="closePayModal()"></div>
    <div class="pay-modal-content">
        <div class="pay-modal-header"><h3>Select Payment Method</h3><button class="pay-modal-close" onclick="closePayModal()">&times;</button></div>
        <div class="pay-modal-body">
            <div class="pay-total-label">Total Amount</div>
            <div class="pay-total-amount" id="payTotal">£0.00</div>
            <div class="pay-methods">
                <button class="pay-method-btn" onclick="processPayment('cash')"><i class="fas fa-money-bill-wave"></i><span>Cash</span></button>
                <button class="pay-method-btn" onclick="processPayment('card')"><i class="fas fa-credit-card"></i><span>Card</span></button>
                <button class="pay-method-btn" onclick="processPayment('wallet')"><i class="fas fa-wallet"></i><span>Wallet</span></button>
            </div>
            <button class="pay-cancel" onclick="closePayModal()">Cancel</button>
        </div>
    </div>
</div>

<script>
var cart = []; var selectedTable = null; var orderType = 'dine-in';

function selectTable(id, name, status) {
    if (status === 'occupied') { if (!confirm('Table occupied. Continue?')) return; }
    selectedTable = id; document.getElementById('tableBadge').textContent = 'Table ' + name;
    document.querySelectorAll('.table-tile').forEach(function(t) { t.classList.remove('selected'); });
    event.target.closest('.table-tile').classList.add('selected');
}

function setOrderType(type) {
    orderType = type;
    document.querySelectorAll('.type-tab').forEach(function(b) { b.classList.remove('active'); });
    document.getElementById('type' + type.charAt(0).toUpperCase() + type.slice(1)).classList.add('active');
    document.getElementById('tableBadge').textContent = type === 'dine-in' ? 'Select Table' : type.charAt(0).toUpperCase() + type.slice(1);
}

function addToCart(id, name, price) {
    if (orderType === 'dine-in' && !selectedTable) return alert('Select a table first');
    var existing = cart.find(function(i) { return i.id === id; });
    if (existing) existing.quantity++; else cart.push({ id: id, name: name, price: price, quantity: 1 });
    renderCart();
}

function updateQuantity(id, delta) {
    var item = cart.find(function(i) { return i.id === id; });
    if (!item) return;
    item.quantity += delta;
    if (item.quantity <= 0) cart = cart.filter(function(i) { return i.id !== id; });
    renderCart();
}

function removeItem(id) { cart = cart.filter(function(i) { return i.id !== id; }); renderCart(); }

function renderCart() {
    var container = document.getElementById('cartItems'); var totals = document.getElementById('cartTotals');
    if (cart.length === 0) {
        var msg = orderType === 'dine-in' ? 'Select a table' : 'Add items';
        container.innerHTML = '<div class="cart-empty"><i class="fas fa-shopping-basket"></i><div>' + msg + '</div></div>';
        totals.style.display = 'none'; return;
    }
    totals.style.display = 'block';
    container.innerHTML = cart.map(function(item) {
        return '<div class="cart-item"><div class="cart-item-info"><div class="cart-item-name">' + item.name + '</div><div class="cart-item-price">£' + item.price.toFixed(2) + '</div></div><div class="cart-qty"><button class="qty-btn" onclick="updateQuantity(' + item.id + ',-1)">-</button>' + item.quantity + '<button class="qty-btn" onclick="updateQuantity(' + item.id + ',1)">+</button></div><div class="cart-item-total">£' + (item.price * item.quantity).toFixed(2) + '</div><button class="cart-item-remove" onclick="removeItem(' + item.id + ')">&times;</button></div>';
    }).join('');
    var subtotal = cart.reduce(function(s, i) { return s + (i.price * i.quantity); }, 0);
    var tax = subtotal * 0.2; var total = subtotal + tax;
    document.getElementById('subtotalDisplay').textContent = '£' + subtotal.toFixed(2);
    document.getElementById('taxDisplay').textContent = '£' + tax.toFixed(2);
    document.getElementById('totalDisplay').textContent = '£' + total.toFixed(2);
}

function searchMenu(q) { q = q.toLowerCase(); document.querySelectorAll('.menu-item').forEach(function(el) { el.style.display = el.querySelector('.name').textContent.toLowerCase().includes(q) ? 'block' : 'none'; }); }
function filterCategory(catId) { document.querySelectorAll('.cat-btn').forEach(function(b) { b.classList.remove('active'); }); event.target.classList.add('active'); }

function holdOrder() { if (cart.length === 0) return alert('Cart empty'); alert('Order held'); }

function checkout() {
    if (cart.length === 0) return alert('Cart empty');
    if (orderType === 'dine-in' && !selectedTable) return alert('Select a table first');
    var subtotal = cart.reduce(function(s, i) { return s + (i.price * i.quantity); }, 0);
    var tax = subtotal * 0.2; var total = subtotal + tax;
    document.getElementById('payTotal').textContent = '£' + total.toFixed(2);
    document.getElementById('payModal').classList.add('active');
}

function closePayModal() { document.getElementById('payModal').classList.remove('active'); }

function processPayment(method) {
    var subtotal = cart.reduce(function(s, i) { return s + (i.price * i.quantity); }, 0);
    var tax = subtotal * 0.2; var total = subtotal + tax;
    fetch('/admin/pos/create-order', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ table_id: selectedTable, order_type: orderType, items: cart, subtotal: subtotal, tax: tax, total: total, payment_method: method }) })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        closePayModal();
        if (data.success) { alert('Payment successful! Order sent to kitchen.'); cart = []; selectedTable = null; document.getElementById('tableBadge').textContent = orderType === 'dine-in' ? 'Select Table' : orderType.charAt(0).toUpperCase() + orderType.slice(1); renderCart(); window.location.href = '/admin/kds'; }
        else { alert(data.message || 'Error'); }
    });
}
</script>
@endsection