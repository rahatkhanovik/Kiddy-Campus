<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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


    // ==========================================
    // Order Relationship
    // ==========================================

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }


    // ==========================================
    // Customer Relationship
    // ==========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    // ==========================================
    // Related Refund Requests
    // ==========================================

    public function orderRefunds(): HasMany
    {
        return $this->hasMany(OrderRefund::class);
    }


    // ==========================================
    // Latest Related Refund Request
    // ==========================================

    public function latestRefund()
    {
        return $this->hasOne(OrderRefund::class)->latestOfMany();
    }


    // ==========================================
    // Get Effective Refund Request
    // ==========================================

    public function getEffectiveRefundAttribute()
    {
        // First Priority:
        // Directly linked return refund request.

        if ($this->latestRefund) {

            return $this->latestRefund;

        }


        // Second Priority:
        // Standalone refund request of the same order.

        if ($this->order) {

            return $this->order->orderRefunds()
                ->whereNull('order_return_id')
                ->latest('id')
                ->first();

        }


        return null;
    }


    // ==========================================
    // Get Effective Refund Status
    // ==========================================

    public function getEffectiveRefundStatusAttribute()
    {
        return $this->effectiveRefund
            ? $this->effectiveRefund->status
            : $this->refund_status;
    }


    // ==========================================
    // Get Effective Refund Amount
    // ==========================================

    public function getEffectiveRefundAmountAttribute()
    {
        return $this->effectiveRefund
            ? $this->effectiveRefund->approved_amount
            : $this->refund_amount;
    }
}
