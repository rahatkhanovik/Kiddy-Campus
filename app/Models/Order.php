<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

        // Payment Information
        'payment_method',
        'payment_status',
        'payment_transaction_id',
        'payment_sender_number',
        'payment_verified_at',
        'payment_admin_note',

        'status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'total' => 'decimal:2',
        'payment_verified_at' => 'datetime',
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

    // Order Return Relationship
    public function orderReturn(): HasOne
    {
        return $this->hasOne(OrderReturn::class);
    }

    // Relationship with Refund Requests
    public function orderRefunds()
    {
        return $this->hasMany(OrderRefund::class);
    }

}
