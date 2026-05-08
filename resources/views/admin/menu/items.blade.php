@forelse($items as $item)
<div class="menu-card">
    <div class="menu-image">
        @if($item->image)
        <img src="{{ $item->image }}" alt="{{ $item->name }}">
        @else
        <i class="fas fa-utensils"></i>
        @endif
    </div>
    <div class="menu-details">
        <div class="menu-name">{{ $item->name }}</div>
        <div class="menu-desc">{{ $item->description ?? 'Delicious item' }}</div>
        <div class="menu-price">
            £{{ number_format($item->price, 2) }}
            @if($item->compare_price)
            <span class="original">£{{ number_format($item->compare_price, 2) }}</span>
            @endif
        </div>
        <div class="menu-meta">
            <span class="menu-badge {{ $item->is_available ? 'available' : 'unavailable' }}">
                {{ $item->is_available ? 'Available' : 'Out of Stock' }}
            </span>
            @if($item->is_featured)
            <span class="menu-badge featured">Featured</span>
            @endif
            <span style="font-size: 11px; color: rgba(255,255,255,0.5);">
                <i class="fas fa-clock"></i> {{ $item->preparation_time ?? 15 }}min
            </span>
        </div>
        <div class="menu-actions">
            <button onclick="editItem('{{ $item->id }}')">
                <i class="fas fa-edit"></i> Edit
            </button>
            <button onclick="toggleAvailability('{{ $item->id }}')">
                <i class="fas fa-toggle-on"></i> {{ $item->is_available ? 'Unavailable' : 'Available' }}
            </button>
            <button onclick="duplicateItem('{{ $item->id }}')">
                <i class="fas fa-copy"></i> Copy
            </button>
            <button onclick="deleteItem('{{ $item->id }}')" style="color: var(--danger);">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>
@empty
<div class="empty-state" style="grid-column: span 2;">
    <i class="fas fa-utensils"></i>
    <p>No items in this category. Add your first item!</p>
</div>
@endforelse