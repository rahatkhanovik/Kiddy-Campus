<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReturn extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'reason',
        'customer_note',
        'status',
        'admin_note',
        'refund_status',
        'refund_amount',
    ];

    // Order Relationship
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Customer Relationship
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Related Refund Requests
    public function orderRefunds()
    {
        return $this->hasMany(OrderRefund::class);
    }

}
