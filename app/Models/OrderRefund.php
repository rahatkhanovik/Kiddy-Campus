<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderRefund extends Model
{
    // Mass Assignable Fields
    protected $fillable = [
        'order_id',
        'user_id',
        'order_return_id',
        'reason',
        'customer_note',
        'requested_amount',
        'approved_amount',
        'refund_method',
        'refund_account',
        'status',
        'admin_note',
        'refunded_at',
    ];

    // Attribute Casting
    protected $casts = [
        'requested_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'refunded_at' => 'datetime',
    ];

    // Relationship with Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relationship with Customer
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Return Request
    public function orderReturn()
    {
        return $this->belongsTo(OrderReturn::class);
    }

    // Relationship with Refund Audit Logs
    public function logs(): HasMany
    {
        return $this->hasMany(
            OrderRefundLog::class,
            'order_refund_id'
        )->orderBy('id');
    }
}
