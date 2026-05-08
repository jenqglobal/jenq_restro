@extends('admin.layouts.main')

@section('title', 'Menu Management - JenQ Restro')
@section('page_title', 'Menu Management')
@section('page_subtitle', 'Manage categories & items')

@section('styles')
<style>
    .menu-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: var(--space-6);
        height: calc(100vh - 140px);
    }

    .category-sidebar {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .category-header {
        padding: var(--space-5);
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .category-header h3 {
        font-size: 16px;
        font-weight: 700;
    }

    .category-list {
        flex: 1;
        overflow-y: auto;
        padding: var(--space-3);
    }

    .cat-item {
        padding: var(--space-4);
        border-radius: var(--radius-lg);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: var(--space-3);
        transition: all 0.2s;
    }

    .cat-item:hover {
        background: var(--primary-light);
    }

    .cat-item.active {
        background: var(--primary-light);
        color: var(--primary);
    }

    .cat-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-lg);
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .cat-item.active .cat-icon {
        background: var(--primary);
        color: white;
    }

    .cat-info h4 {
        font-size: 14px;
        font-weight: 700;
    }

    .cat-info span {
        font-size: 12px;
        color: var(--text-tertiary);
    }

    .menu-main {
        display: flex;
        flex-direction: column;
        gap: var(--space-5);
    }

    .menu-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .search-input {
        width: 320px;
        padding: 12px 16px 12px 44px;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        font-size: 14px;
        background: var(--bg-surface);
    }

    .btn {
        padding: 12px 20px;
        border-radius: var(--radius-lg);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: var(--space-2);
        transition: all 0.2s;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
        box-shadow: 0 2px 8px rgba(255, 107, 53, 0.25);
    }

    .btn-primary:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 107, 53, 0.35);
    }

    .menu-grid {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-4);
        overflow-y: auto;
        padding-right: var(--space-2);
        align-content: start;
    }

    .menu-card {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: var(--space-4);
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        min-height: 240px;
    }

    .menu-card:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .menu-card img {
        width: 100%;
        height: 80px;
        object-fit: cover;
        border-radius: var(--radius-md);
        background: var(--gray-100);
        flex-shrink: 0;
    }

    .menu-card .img-placeholder {
        width: 100%;
        height: 80px;
        border-radius: var(--radius-md);
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: var(--text-tertiary);
        flex-shrink: 0;
    }

    .menu-card h4 {
        font-size: 14px;
        font-weight: 600;
    }

    .menu-card .desc {
        font-size: 12px;
        color: var(--text-tertiary);
        flex: 1;
    }

    .menu-card .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
    }

    .menu-card .price {
        font-size: 16px;
        font-weight: 700;
        color: var(--accent);
    }

    .toggle-badge {
        padding: 4px 8px;
        border-radius: var(--radius-sm);
        font-size: 11px;
        font-weight: 600;
    }

    .toggle-badge.available {
        background: var(--success-light);
        color: var(--success);
    }

    .toggle-badge.unavailable {
        background: var(--danger-light);
        color: var(--danger);
    }

    .menu-actions {
        display: flex;
        gap: var(--space-2);
        margin-top: var(--space-3);
        padding-top: var(--space-3);
        border-top: 1px solid var(--border);
    }

    .menu-actions button {
        flex: 1;
        padding: 8px;
        border: 1px solid var(--border);
        background: var(--bg-surface);
        border-radius: var(--radius-sm);
        font-size: 12px;
        cursor: pointer;
    }

    .menu-actions button:hover {
        background: var(--gray-100);
    }

    .modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 100;
    }

    .modal.active {
        display: flex;
    }

    .modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.5);
    }

    .modal-content {
        position: relative;
        background: var(--bg-surface);
        border-radius: var(--radius-lg);
        width: 100%;
        max-width: 450px;
        margin: auto;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--space-4);
        border-bottom: 1px solid var(--border);
    }

    .modal-header h3 {
        font-size: 16px;
        font-weight: 700;
    }

    .modal-header button {
        background: none;
        border: none;
        font-size: 18px;
        cursor: pointer;
        color: var(--text-tertiary);
    }

    .modal-content form {
        padding: var(--space-4);
    }

    .modal-content .form-group {
        margin-bottom: var(--space-4);
    }

    .modal-content .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: var(--space-2);
    }

    .modal-content .form-group input,
    .modal-content .form-group select,
    .modal-content .form-group textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        font-size: 14px;
    }

    .modal-footer {
        display: flex;
        gap: var(--space-3);
        margin-top: var(--space-5);
        padding-top: var(--space-4);
        border-top: 1px solid var(--border);
    }

    .empty-state {
        text-align: center;
        padding: 60px;
        color: var(--text-tertiary);
    }
</style>
@endsection

@section('content')
<div class="menu-layout">
    <div class="category-sidebar">
        <div class="category-header">
            <h3>Categories</h3>
        </div>
        <div class="category-list">
            @php
            $icons = ['starters' => 'leaf', 'main-course' => 'utensils', 'biryani' => 'bowl-food', 'fast-food' => 'burger', 'beverages' => 'cup-soda', 'desserts' => 'cake-slice'];
            @endphp
            @foreach($categories as $cat)
            <div class="cat-item" data-id="{{ $cat->id }}" onclick="selectCategory('{{ $cat->id }}', this)">
                <div class="cat-icon"><i class="fas fa-{{ $icons[$cat->slug] ?? 'utensils' }}"></i></div>
                <div class="cat-info">
                    <h4>{{ $cat->name }}</h4>
                    <span>{{ $cat->item_count ?? 0 }} items</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="menu-main">
        <div class="menu-toolbar">
            <input type="text" class="search-input" placeholder="Search menu items..." id="menu-search" onkeyup="filterItems()">
            <button class="btn btn-primary" onclick="openItemModal()">
                <i class="fas fa-plus"></i> Add Item
            </button>
        </div>
        <div class="menu-grid" id="menu-grid">
            <div class="empty-state">Select a category to view items</div>
        </div>
    </div>
</div>

<!-- Add Item Modal -->
<div class="modal" id="add-item-modal">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Menu Item</h3>
            <button onclick="closeModal()"><i class="fas fa-times"></i></button>
        </div>
        <form id="add-item-form">
            <div class="form-group">
                <label>Item Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" id="modal-category-select" required></select>
            </div>
            <div class="form-group">
                <label>Price (£)</label>
                <input type="number" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="2"></textarea>
            </div>
            <div class="form-group">
                <label>Preparation Time (min)</label>
                <input type="number" name="preparation_time" value="15">
            </div>
            <div class="form-group checkbox-group">
                <input type="checkbox" name="is_available" id="modal-available" checked>
                <label for="modal-available">Available</label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveItem()">Save Item</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
const allCategories = @json($categories);

function selectCategory(id, btn) {
    document.querySelectorAll('.cat-item').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    loadCategoryItems(id);
}

function loadCategoryItems(categoryId) {
    fetch('/admin/menu/categories/' + categoryId + '/items')
        .then(r => r.json())
        .then(items => {
            const grid = document.getElementById('menu-grid');
            if (items.length === 0) {
                grid.innerHTML = '<div class="empty-state">No items in this category</div>';
                return;
            }
            grid.innerHTML = items.map(item => `
                <div class="menu-card">
                    ${item.image ? `<img src="${item.image}" alt="${item.name}">` : '<div class="img-placeholder"><i class="fas fa-utensils"></i></div>'}
                    <h4>${item.name}</h4>
                    <p class="desc">${item.description || ''}</p>
                    <div class="price-row">
                        <span class="price">£${parseFloat(item.price).toFixed(2)}</span>
                        <span class="toggle-badge ${item.is_available ? 'available' : 'unavailable'}">${item.is_available ? 'Available' : 'Unavailable'}</span>
                    </div>
                    <div class="menu-actions">
                        <button onclick="editItem('${item.id}')"><i class="fas fa-edit"></i> Edit</button>
                        <button onclick="toggleItem('${item.id}')"><i class="fas fa-toggle-on"></i> ${item.is_available ? 'Disable' : 'Enable'}</button>
                    </div>
                </div>
            `).join('');
        });
}

function filterItems() {
    const query = document.getElementById('menu-search').value.toLowerCase();
    document.querySelectorAll('.menu-card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(query) ? '' : 'none';
    });
}

function openItemModal() {
    const select = document.getElementById('modal-category-select');
    select.innerHTML = allCategories.map(c => 
        `<option value="${c.id}">${c.name}</option>`
    ).join('');
    const activeCat = document.querySelector('.cat-item.active');
    if (activeCat) select.value = activeCat.dataset.id;
    document.getElementById('add-item-modal').classList.add('active');
}
function closeModal() {
    document.getElementById('add-item-modal').classList.remove('active');
}
function saveItem() {
    const form = document.getElementById('add-item-form');
    const formData = new FormData(form);
    fetch('/admin/menu/items', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(Object.fromEntries(formData))
    }).then(r => r.json()).then(res => {
        closeModal();
        const activeCat = document.querySelector('.cat-item.active');
        if (activeCat) loadCategoryItems(activeCat.dataset.id);
    }).catch(err => {
        alert('Error saving item');
    });
}

function editItem(id) {
    window.location.href = '/admin/menu/items/' + id + '/edit';
}

function toggleItem(id) {
    fetch('/admin/menu/item/toggle/' + id, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json'
        }
    }).then(r => {
        if (!r.ok) throw new Error('Network error');
        return r.json();
    }).then(res => {
        const activeCat = document.querySelector('.cat-item.active');
        if (activeCat) loadCategoryItems(activeCat.dataset.id);
    }).catch(err => {
        console.error(err);
        alert('Error toggling item');
    });
}

// Select first category on load
if (allCategories.length > 0) {
    setTimeout(() => selectCategory(allCategories[0].id, document.querySelector('.cat-item')), 100);
}
</script>
@endsection