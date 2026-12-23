<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'email',
        'address',
        'order_notes',
        'order_number',
        'subtotal',
        'delivery_charge',
        'total',
        'payment_method',
        'payment_status',
        'status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    // Order Items Relationship
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Customer Relationship
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
