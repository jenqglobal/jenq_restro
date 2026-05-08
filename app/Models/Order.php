<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    
    protected $table = 'orders';

    protected $fillable = [
        'outlet_id', 'table_id', 'customer_id', 'user_id', 'order_number', 'order_type',
        'status', 'subtotal', 'tax_amount', 'discount_amount', 'total', 'paid_amount',
        'change_amount', 'coupon_id', 'notes', 'special_instructions',
        'delivery_address', 'delivery_phone', 'delivery_name', 'order_date', 'completed_at'
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    const TYPE_DINE_IN = 'dine_in';
    const TYPE_TAKEAWAY = 'takeaway';
    const TYPE_DELIVERY = 'delivery';

    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_PREPARING = 'preparing';
    const STATUS_READY = 'ready';
    const STATUS_SERVED = 'served';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'order_id');
    }

    public function kdsOrder(): HasMany
    {
        return $this->hasMany(KdsOrder::class, 'order_id');
    }

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 6, '0', STR_PAD_LEFT);
    }
}

class OrderItem extends Model
{
    protected $table = 'order_items';
    
    protected $fillable = [
        'order_id', 'menu_item_id', 'menu_variant_id', 'item_name', 'quantity',
        'unit_price', 'total_price', 'notes', 'add_ons', 'status'
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_PREPARING = 'preparing';
    const STATUS_READY = 'ready';
    const STATUS_SERVED = 'served';

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
}

class Payment extends Model
{
    protected $table = 'payments';
    
    protected $fillable = [
        'order_id', 'user_id', 'payment_method', 'amount', 'status',
        'transaction_id', 'reference_number', 'notes'
    ];

    const METHOD_CASH = 'cash';
    const METHOD_CARD = 'card';
    const METHOD_UPI = 'upi';
    const METHOD_WALLET = 'wallet';
    const METHOD_ONLINE = 'online';

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

class Coupon extends Model
{
    protected $table = 'coupons';
    
    protected $fillable = [
        'tenant_id', 'code', 'name', 'type', 'value', 'min_order_amount',
        'max_discount_amount', 'usage_limit', 'used_count', 'valid_from', 'valid_until',
        'is_active', 'applicable_for'
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}