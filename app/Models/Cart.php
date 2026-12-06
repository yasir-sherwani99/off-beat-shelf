<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    // Cart belongs to a registered customer
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Cart contains multiple items
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Calculate cart subtotal
    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(
            fn ($item) => $item->quantity * $item->unit_price
        );
    }

    // Calculate total quantity
    public function getTotalQuantityAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }
}
