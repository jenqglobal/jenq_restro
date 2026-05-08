<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuCategory extends Model
{
    protected $table = 'menu_categories';
    
    protected $fillable = [
        'outlet_id', 'name', 'slug', 'description', 'image', 'sort_order', 'is_active'
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'category_id');
    }
}

class MenuItem extends Model
{
    protected $table = 'menu_items';
    
    protected $fillable = [
        'outlet_id', 'category_id', 'name', 'slug', 'description', 'price',
        'image', 'is_available', 'is_featured', 'preparation_time', 'sku', 'cost_price'
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(MenuVariant::class, 'menu_item_id');
    }

    public function addOns(): HasMany
    {
        return $this->hasMany(AddOn::class, 'menu_item_id');
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class, 'menu_item_id');
    }
}

class MenuVariant extends Model
{
    protected $table = 'menu_variants';
    
    protected $fillable = ['menu_item_id', 'name', 'price', 'is_default'];

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
}

class AddOn extends Model
{
    protected $table = 'add_ons';
    
    protected $fillable = ['menu_item_id', 'name', 'price', 'is_available'];

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
}

class ComboMeal extends Model
{
    protected $table = 'combo_meals';
    
    protected $fillable = [
        'outlet_id', 'name', 'slug', 'description', 'price', 'image', 'is_available', 'items'
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }
}