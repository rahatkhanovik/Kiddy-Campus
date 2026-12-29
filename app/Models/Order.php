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

    /*
    |--------------------------------------------------------------------------
    | Order Relationships
    |--------------------------------------------------------------------------
    */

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

    // Order Refunds Relationship
    public function orderRefunds(): HasMany
    {
        return $this->hasMany(OrderRefund::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Unified Refund Accounting System
    |--------------------------------------------------------------------------
    */

    // Convert Taka to Integer Paisa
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

    // Convert Integer Paisa to Taka
    private function paisaToAmount(int $paisa): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($paisa, 100),
            $paisa % 100
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Get Unified Refund Balance Summary
    |--------------------------------------------------------------------------
    |
    | Includes:
    | 1. Completed refunds from order_refunds.
    | 2. Completed legacy refunds from order_returns.
    |
    | Avoids counting a linked completed legacy refund twice.
    |
    | When $lockForUpdate is true, accounting records are
    | read using locking reads.
    |
    | The caller must use a database transaction and lock
    | the parent order before requesting locking reads.
    |
    */

    public function getRefundBalanceSummary(
        bool $lockForUpdate = false
    ): array {
        $totalRefundedPaisa = 0;

        /*
        |--------------------------------------------------------------------------
        | 1. Calculate Original Paid Amount
        |--------------------------------------------------------------------------
        |
        | In the current payment system, order total is used
        | as the paid amount for refund accounting.
        |
        */

        $paidAmountPaisa = $this->amountToPaisa(
            $this->total
        );

        /*
        |--------------------------------------------------------------------------
        | 2. New Refund Management System
        |--------------------------------------------------------------------------
        |
        | Count all completed refunds from order_refunds.
        |
        | Includes standalone and linked refund requests.
        |
        */

        $newRefundQuery = $this->orderRefunds()
            ->where('status', 'refunded')
            ->whereNotNull('approved_amount');

        if ($lockForUpdate) {
            $newRefundQuery->lockForUpdate();
        }

        $completedRefunds = $newRefundQuery->get([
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
        | 3. Legacy Return Refund System
        |--------------------------------------------------------------------------
        |
        | Find completed legacy return refunds.
        |
        | Only positive completed refund amounts are included.
        |
        */

        $legacyRefundQuery = OrderReturn::query()
            ->where('order_id', $this->getKey())
            ->where('refund_status', 'refunded')
            ->whereNotNull('refund_amount')
            ->where('refund_amount', '>', 0);

        if ($lockForUpdate) {
            $legacyRefundQuery->lockForUpdate();
        }

        $completedReturns = $legacyRefundQuery->get([
            'id',
            'refund_amount',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4. Prevent Duplicate Linked Refund Calculation
        |--------------------------------------------------------------------------
        |
        | Find completed new refund records linked to the
        | completed legacy return records.
        |
        | If a completed new refund exists for the same return,
        | the legacy amount is skipped.
        |
        | This preserves the existing duplicate protection rule.
        |
        */

        $linkedReturnLookup = [];

        if ($completedReturns->isNotEmpty()) {

            $linkedRefundQuery = OrderRefund::query()
                ->whereIn(
                    'order_return_id',
                    $completedReturns->pluck('id')
                )
                ->where('status', 'refunded')
                ->whereNotNull('approved_amount');

            if ($lockForUpdate) {
                $linkedRefundQuery->lockForUpdate();
            }

            $linkedReturnIds = $linkedRefundQuery
                ->pluck('order_return_id')
                ->map(function ($returnId) {
                    return (string) $returnId;
                })
                ->all();

            $linkedReturnLookup = array_fill_keys(
                $linkedReturnIds,
                true
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Calculate Eligible Legacy Refund Amount
        |--------------------------------------------------------------------------
        */

        foreach ($completedReturns as $return) {

            // Skip legacy amount if a completed linked refund exists.
            if (isset(
                $linkedReturnLookup[(string) $return->id]
            )) {
                continue;
            }

            $totalRefundedPaisa += $this->amountToPaisa(
                $return->refund_amount
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Calculate Remaining Refundable Balance
        |--------------------------------------------------------------------------
        |
        | Remaining balance cannot be negative.
        |
        */

        $remainingPaisa = max(
            0,
            $paidAmountPaisa - $totalRefundedPaisa
        );

        /*
        |--------------------------------------------------------------------------
        | 7. Determine Full Refund Status
        |--------------------------------------------------------------------------
        |
        | A positive paid amount is required.
        |
        | Full refund is reached when completed refunds
        | are equal to or greater than the paid amount.
        |
        */

        $isFullyRefunded = $paidAmountPaisa > 0
            && $totalRefundedPaisa >= $paidAmountPaisa;

        /*
        |--------------------------------------------------------------------------
        | 8. Return Unified Accounting Summary
        |--------------------------------------------------------------------------
        */

        return [
            'paid_amount' => $this->paisaToAmount(
                $paidAmountPaisa
            ),

            'total_refunded' => $this->paisaToAmount(
                $totalRefundedPaisa
            ),

            'remaining_refundable' => $this->paisaToAmount(
                $remainingPaisa
            ),

            'fully_refunded' => $isFullyRefunded,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Existing Refund Helper Methods
    |--------------------------------------------------------------------------
    |
    | These methods are preserved for compatibility with
    | existing controllers and Blade files.
    |
    */

    // Get Total Completed Refund Amount
    public function getTotalRefundedAmount(): string
    {
        return $this->getRefundBalanceSummary()[
        'total_refunded'
        ];
    }

    // Get Remaining Refundable Amount
    public function getRemainingRefundableAmount(): string
    {
        return $this->getRefundBalanceSummary()[
        'remaining_refundable'
        ];
    }

    // Check Whether the Order is Fully Refunded
    public function isFullyRefunded(): bool
    {
        return $this->getRefundBalanceSummary()[
        'fully_refunded'
        ];
    }
}
