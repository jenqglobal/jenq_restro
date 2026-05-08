<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    protected $table = 'inventory_items';
    
    protected $fillable = [
        'outlet_id', 'name', 'slug', 'sku', 'unit', 'current_stock',
        'min_stock_level', 'max_stock_level', 'cost_price', 'sale_price',
        'low_stock_alert', 'is_active', 'vendor_id'
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class, 'inventory_item_id');
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class, 'inventory_item_id');
    }

    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->min_stock_level;
    }
}

class StockTransaction extends Model
{
    protected $table = 'stock_transactions';
    
    protected $fillable = [
        'inventory_item_id', 'outlet_id', 'user_id', 'type', 'quantity',
        'previous_stock', 'new_stock', 'unit_cost', 'notes'
    ];

    const TYPE_STOCK_IN = 'stock_in';
    const TYPE_STOCK_OUT = 'stock_out';
    const TYPE_ADJUSTMENT = 'adjustment';
    const TYPE_WASTAGE = 'wastage';

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

class Recipe extends Model
{
    protected $table = 'recipes';
    
    protected $fillable = ['menu_item_id', 'inventory_item_id', 'quantity', 'unit'];

    protected $casts = ['quantity' => 'decimal:2'];

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }
}

class Vendor extends Model
{
    protected $table = 'vendors';
    
    protected $fillable = [
        'tenant_id', 'name', 'contact_person', 'phone', 'email', 'address', 'city', 'gst_number', 'is_active'
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class, 'vendor_id');
    }
}

class Tax extends Model
{
    protected $table = 'taxes';
    
    protected $fillable = ['tenant_id', 'name', 'slug', 'type', 'rate', 'is_active', 'is_inclusive'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}

class Customer extends Model
{
    protected $table = 'customers';
    
    protected $fillable = [
        'tenant_id', 'name', 'email', 'phone', 'address', 'city', 'pincode',
        'loyalty_points', 'gender', 'dob', 'anniversary', 'notes', 'is_active'
    ];

    protected $casts = [
        'dob' => 'date',
        'anniversary' => 'date',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}