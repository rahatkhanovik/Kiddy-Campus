<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderRefunds(): HasMany
    {
        return $this->hasMany(OrderRefund::class);
    }

    public function latestRefund(): HasOne
    {
        return $this->hasOne(OrderRefund::class)
            ->latestOfMany();
    }

    /*
    |--------------------------------------------------------------------------
    | Return-Specific Refund Accessors
    |--------------------------------------------------------------------------
    */

    public function getReturnRefundAttribute()
    {
        return $this->latestRefund;
    }

    public function getReturnRefundStatusAttribute()
    {
        if ($this->returnRefund) {
            return $this->returnRefund->status;
        }

        return $this->refund_status;
    }

    public function getReturnRefundAmountAttribute()
    {
        if ($this->returnRefund) {
            return $this->returnRefund->approved_amount;
        }

        return $this->refund_amount;
    }

    public function hasActiveReturnRefund(): bool
    {
        return $this->orderRefunds()
            ->whereIn('status', [
                'pending',
                'approved',
                'processing',
            ])
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Existing Effective Refund Accessors
    |--------------------------------------------------------------------------
    |
    | Preserved for backward compatibility with existing pages.
    |
    */

    public function getEffectiveRefundAttribute()
    {
        if ($this->latestRefund) {
            return $this->latestRefund;
        }

        if ($this->order) {
            return $this->order->orderRefunds()
                ->whereNull('order_return_id')
                ->latest('id')
                ->first();
        }

        return null;
    }

    public function getEffectiveRefundStatusAttribute()
    {
        return $this->effectiveRefund
            ? $this->effectiveRefund->status
            : $this->refund_status;
    }

    public function getEffectiveRefundAmountAttribute()
    {
        return $this->effectiveRefund
            ? $this->effectiveRefund->approved_amount
            : $this->refund_amount;
    }
}
