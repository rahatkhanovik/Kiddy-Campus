<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class OrderRefundLog extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Fields
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'order_refund_id',
        'order_id',
        'changed_by',
        'action',
        'old_status',
        'new_status',
        'old_amount',
        'new_amount',
        'note',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'old_amount' => 'decimal:2',
        'new_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Audit Log Protection
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        // Existing audit records cannot be updated through Eloquent.
        static::updating(function (OrderRefundLog $log) {
            throw new LogicException(
                'Refund audit logs cannot be modified.'
            );
        });

        // Existing audit records cannot be deleted through Eloquent.
        static::deleting(function (OrderRefundLog $log) {
            throw new LogicException(
                'Refund audit logs cannot be deleted.'
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function orderRefund(): BelongsTo
    {
        return $this->belongsTo(OrderRefund::class, 'order_refund_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
