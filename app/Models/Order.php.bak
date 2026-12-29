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
    public function orderRefunds(): HasMany
    {
        return $this->hasMany(OrderRefund::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Unified Refund Calculation System
    |--------------------------------------------------------------------------
    */

    // Convert Taka to Paisa
    private function amountToPaisa($amount): int
    {
        $amount = (string) ($amount ?? '0');

        $parts = explode('.', $amount);

        $taka = (int) $parts[0];

        $paisa = str_pad(
            substr($parts[1] ?? '', 0, 2),
            2,
            '0'
        );

        return ($taka * 100) + (int) $paisa;
    }

    // Convert Paisa to Taka
    private function paisaToAmount(int $paisa): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($paisa, 100),
            $paisa % 100
        );
    }

    // Get Total Completed Refund Amount
    public function getTotalRefundedAmount(): string
    {
        $totalRefundedPaisa = 0;

        /*
        |--------------------------------------------------------------------------
        | 1. New Refund Management System
        |--------------------------------------------------------------------------
        |
        | Count all completed refunds from order_refunds table.
        | Includes standalone and linked refund requests.
        |
        */

        $completedRefunds = $this->orderRefunds()
            ->where('status', 'refunded')
            ->whereNotNull('approved_amount')
            ->get([
                'id',
                'order_return_id',
                'approved_amount',
            ]);

        foreach ($completedRefunds as $refund) {
            $totalRefundedPaisa += $this->amountToPaisa(
                $refund->approved_amount
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Legacy Return Refund System
        |--------------------------------------------------------------------------
        |
        | Count completed refunds from order_returns table.
        |
        | If a completed refund already exists in order_refunds
        | for the same order_return_id, skip the legacy amount
        | to avoid counting the same refund twice.
        |
        */

        $completedReturns = OrderReturn::query()
            ->where('order_id', $this->id)
            ->where('refund_status', 'refunded')
            ->whereNotNull('refund_amount')
            ->where('refund_amount', '>', 0)
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('order_refunds')
                    ->whereColumn(
                        'order_refunds.order_return_id',
                        'order_returns.id'
                    )
                    ->where(
                        'order_refunds.status',
                        'refunded'
                    )
                    ->whereNotNull(
                        'order_refunds.approved_amount'
                    );
            })
            ->get([
                'id',
                'refund_amount',
            ]);

        foreach ($completedReturns as $return) {
            $totalRefundedPaisa += $this->amountToPaisa(
                $return->refund_amount
            );
        }

        return $this->paisaToAmount($totalRefundedPaisa);
    }

    // Get Remaining Refundable Amount
    public function getRemainingRefundableAmount(): string
    {
        $paidAmountPaisa = $this->amountToPaisa(
            $this->total
        );

        $totalRefundedPaisa = $this->amountToPaisa(
            $this->getTotalRefundedAmount()
        );

        $remainingPaisa = max(
            0,
            $paidAmountPaisa - $totalRefundedPaisa
        );

        return $this->paisaToAmount($remainingPaisa);
    }

    // Check Whether the Order is Fully Refunded
    public function isFullyRefunded(): bool
    {
        $paidAmountPaisa = $this->amountToPaisa(
            $this->total
        );

        $totalRefundedPaisa = $this->amountToPaisa(
            $this->getTotalRefundedAmount()
        );

        return $paidAmountPaisa > 0
            && $totalRefundedPaisa >= $paidAmountPaisa;
    }
}
