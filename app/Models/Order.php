<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
     protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_address',
        'customer_email',
        'customer_phone',
        'billing_address_id',
        'shipping_address_id',
        'subtotal',
        'discount_amount',
        'shipping_amount',
        'tax_amount',
        'grand_total',
        'payment_method',
        'payment_status',
        'order_status',
        'customer_notes'
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
        ];
    }

    // Customer account
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Purchased products
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Billing and shipping addresses
    public function addresses(): HasMany
    {
        return $this->hasMany(OrderAddress::class);
    }

    public function shippingAddress(): HasMany
    {
        return $this->hasMany(OrderAddress::class)
            ->where('address_type', 'shipping');
    }

    public function billingAddress(): HasMany
    {
        return $this->hasMany(OrderAddress::class)
            ->where('address_type', 'billing');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
