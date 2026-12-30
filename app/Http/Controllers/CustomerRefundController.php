<?php

namespace App\Http\Controllers;

use App\Models\OrderRefund;
use App\Models\OrderReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerRefundController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. Submit Standalone Refund Request
    |--------------------------------------------------------------------------
    |
    | Existing Cancellation Refund System.
    |
    */

    public function store(Request $request, $order_number)
    {
        $validated = $request->validate([

            'reason' => [
                'required',
                'string',
                Rule::in([
                    'order_cancelled',
                    'duplicate_payment',
                    'incorrect_payment',
                    'other',
                ]),
            ],

            'requested_amount' => [
                'required',
                'numeric',
                'min:0.01',
                'decimal:0,2',
                'max:9999999999.99',
            ],

            'refund_method' => [
                'required',
                'string',
                Rule::in([
                    'bkash',
                    'nagad',
                    'bank_transfer',
                ]),
            ],

            'refund_account' => [
                'required',
                'string',
                'max:150',
            ],

            'customer_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $result = DB::transaction(
            function () use ($validated, $order_number) {

                /*
                |--------------------------------------------------------------
                | 1. Find and Lock Customer Order
                |--------------------------------------------------------------
                */

                $order = auth()->user()
                    ->orders()
                    ->where('order_number', $order_number)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Only Cancelled Orders Can Request Standalone Refund

                if ($order->status !== 'cancelled') {
                    return [
                        'success' => false,
                        'message' => 'Only cancelled orders can request a refund.',
                    ];
                }

                if ($order->payment_status === 'refunded') {
                    return [
                        'success' => false,
                        'message' => 'This order has already been fully refunded.',
                    ];
                }

                if ($order->payment_status !== 'paid') {
                    return [
                        'success' => false,
                        'message' => 'Only paid orders can request a refund.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 2. Prevent Duplicate Active Refund Requests
                |--------------------------------------------------------------
                */

                $existingRefund = $order->orderRefunds()
                    ->whereIn('status', [
                        'pending',
                        'approved',
                        'processing',
                    ])
                    ->lockForUpdate()
                    ->first();

                if ($existingRefund) {
                    return [
                        'success' => false,
                        'message' => 'An active refund request already exists for this order.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 3. Prevent Return and Refund Conflict
                |--------------------------------------------------------------
                */

                $activeLegacyRefund = OrderReturn::query()
                    ->where('order_id', $order->id)
                    ->whereIn('refund_status', [
                        'pending',
                        'processing',
                    ])
                    ->lockForUpdate()
                    ->first();

                if ($activeLegacyRefund) {
                    return [
                        'success' => false,
                        'message' => 'A return refund is currently pending or processing for this order. Please wait until it is resolved before requesting another refund.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 4. Get Locked Unified Refund Balance
                |--------------------------------------------------------------
                */

                $refundBalance = $order->getRefundBalanceSummary(true);

                $remainingRefundableAmount =
                    $refundBalance['remaining_refundable'];

                $requestedPaisa = $this->amountToPaisa(
                    $validated['requested_amount']
                );

                $remainingPaisa = $this->amountToPaisa(
                    $remainingRefundableAmount
                );

                if ($remainingPaisa <= 0) {
                    return [
                        'success' => false,
                        'message' => 'This order has already been fully refunded.',
                    ];
                }

                if ($requestedPaisa > $remainingPaisa) {
                    return [
                        'success' => false,
                        'message' =>
                            'Requested refund amount cannot exceed the remaining refundable balance of ৳'
                            . number_format(
                                (float) $remainingRefundableAmount,
                                2
                            )
                            . '.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 5. Create Standalone Refund Request
                |--------------------------------------------------------------
                */

                OrderRefund::create([

                    'order_id' => $order->id,

                    'user_id' => auth()->id(),

                    'order_return_id' => null,

                    'reason' => $validated['reason'],

                    'requested_amount' =>
                        $validated['requested_amount'],

                    'approved_amount' => null,

                    'refund_method' =>
                        $validated['refund_method'],

                    'refund_account' =>
                        $validated['refund_account'],

                    'customer_note' =>
                        $validated['customer_note'] ?? null,

                    'status' => 'pending',

                    'admin_note' => null,

                    'refunded_at' => null,
                ]);

                return [
                    'success' => true,
                    'message' =>
                        'Your refund request has been submitted successfully.',
                ];
            },

            3
        );

        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('customer.orders')
            ->with('success', $result['message']);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Submit Return-Based Refund Request
    |--------------------------------------------------------------------------
    |
    | New Phase 5.18 Feature.
    |
    | A customer can request a refund after the returned product
    | has been received and the Return has been marked completed.
    |
    */

    public function storeReturnRefund(
        Request $request,
                $order_number
    ) {
        /*
        |----------------------------------------------------------------------
        | Validate Customer Input
        |----------------------------------------------------------------------
        */

        $validated = $request->validate([

            'requested_amount' => [
                'required',
                'numeric',
                'min:0.01',
                'decimal:0,2',
                'max:9999999999.99',
            ],

            'refund_method' => [
                'required',
                'string',
                Rule::in([
                    'bkash',
                    'nagad',
                    'bank_transfer',
                ]),
            ],

            'refund_account' => [
                'required',
                'string',
                'max:150',
            ],

            'customer_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        /*
        |----------------------------------------------------------------------
        | Start Database Transaction
        |----------------------------------------------------------------------
        |
        | Lock order:
        |
        | 1. Order
        | 2. Order Return
        | 3. Active Refund Requests
        | 4. Unified Refund Accounting
        |
        */

        $result = DB::transaction(
            function () use ($validated, $order_number) {

                /*
                |--------------------------------------------------------------
                | 1. Find and Lock Customer Order
                |--------------------------------------------------------------
                |
                | Customers can only access their own Orders.
                |
                */

                $order = auth()->user()
                    ->orders()
                    ->where('order_number', $order_number)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------
                | 2. Check Payment Status
                |--------------------------------------------------------------
                */

                if ($order->payment_status === 'refunded') {
                    return [
                        'success' => false,
                        'message' =>
                            'This order has already been fully refunded.',
                    ];
                }

                if ($order->payment_status !== 'paid') {
                    return [
                        'success' => false,
                        'message' =>
                            'Only paid orders are eligible for a refund.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 3. Find and Lock Customer Return
                |--------------------------------------------------------------
                |
                | The Return must belong to the same Order
                | and the currently authenticated Customer.
                |
                */

                $orderReturn = OrderReturn::query()
                    ->where('order_id', $order->id)
                    ->where('user_id', auth()->id())
                    ->lockForUpdate()
                    ->first();

                if (!$orderReturn) {
                    return [
                        'success' => false,
                        'message' =>
                            'No return request was found for this order.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 4. Check Return Eligibility
                |--------------------------------------------------------------
                |
                | The product must be received and the Return
                | must be completed before requesting a refund.
                |
                */

                if ($orderReturn->status !== 'completed') {
                    return [
                        'success' => false,
                        'message' =>
                            'A refund can only be requested after the return is completed.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 5. Prevent Completed Legacy Refund Conflict
                |--------------------------------------------------------------
                |
                | Do not create a linked refund if this Return
                | already contains completed legacy refund history.
                |
                */

                if ($orderReturn->refund_status === 'refunded') {
                    return [
                        'success' => false,
                        'message' =>
                            'This return already has a completed legacy refund. Please contact support to review any remaining balance.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 6. Prevent Duplicate Active Refund Requests
                |--------------------------------------------------------------
                |
                | Block active refunds across the entire Order,
                | including standalone and linked refunds.
                |
                */

                $existingRefund = $order->orderRefunds()
                    ->whereIn('status', [
                        'pending',
                        'approved',
                        'processing',
                    ])
                    ->lockForUpdate()
                    ->first();

                if ($existingRefund) {
                    return [
                        'success' => false,
                        'message' =>
                            'An active refund request already exists for this order. Please wait until it is resolved.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 7. Prevent Active Legacy Refund Conflict
                |--------------------------------------------------------------
                |
                | Check raw legacy refund statuses,
                | not the display accessors.
                |
                */

                $activeLegacyRefund = OrderReturn::query()
                    ->where('order_id', $order->id)
                    ->whereIn('refund_status', [
                        'pending',
                        'processing',
                    ])
                    ->lockForUpdate()
                    ->first();

                if ($activeLegacyRefund) {
                    return [
                        'success' => false,
                        'message' =>
                            'A legacy return refund is currently pending or processing for this order. Please wait until it is resolved.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 8. Get Locked Unified Refund Balance
                |--------------------------------------------------------------
                |
                | Includes completed standalone refunds,
                | linked refunds and eligible legacy refunds.
                |
                */

                $refundBalance =
                    $order->getRefundBalanceSummary(true);

                $remainingRefundableAmount =
                    $refundBalance['remaining_refundable'];

                $requestedPaisa = $this->amountToPaisa(
                    $validated['requested_amount']
                );

                $remainingPaisa = $this->amountToPaisa(
                    $remainingRefundableAmount
                );

                /*
                |--------------------------------------------------------------
                | 9. Prevent Excess Refund Amount
                |--------------------------------------------------------------
                */

                if ($remainingPaisa <= 0) {
                    return [
                        'success' => false,
                        'message' =>
                            'This order has already been fully refunded.',
                    ];
                }

                if ($requestedPaisa > $remainingPaisa) {
                    return [
                        'success' => false,
                        'message' =>
                            'Requested refund amount cannot exceed the remaining refundable balance of ৳'
                            . number_format(
                                (float) $remainingRefundableAmount,
                                2
                            )
                            . '.',
                    ];
                }

                /*
                |--------------------------------------------------------------
                | 10. Create Return-Based Refund Request
                |--------------------------------------------------------------
                |
                | Connect this Refund directly to the
                | completed Order Return.
                |
                */

                OrderRefund::create([

                    'order_id' => $order->id,

                    'user_id' => auth()->id(),

                    // Link Refund to the Completed Return

                    'order_return_id' => $orderReturn->id,

                    // Return-Based Refund Reason

                    'reason' => 'product_return',

                    'requested_amount' =>
                        $validated['requested_amount'],

                    'approved_amount' => null,

                    'refund_method' =>
                        $validated['refund_method'],

                    'refund_account' =>
                        $validated['refund_account'],

                    'customer_note' =>
                        $validated['customer_note'] ?? null,

                    'status' => 'pending',

                    'admin_note' => null,

                    'refunded_at' => null,
                ]);

                /*
                |--------------------------------------------------------------
                | 11. Return Success Response
                |--------------------------------------------------------------
                */

                return [
                    'success' => true,
                    'message' =>
                        'Your return refund request has been submitted successfully.',
                ];
            },

            // Retry transaction up to 3 times if a deadlock occurs.

            3
        );

        /*
        |----------------------------------------------------------------------
        | Handle Business Logic Errors
        |----------------------------------------------------------------------
        */

        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }

        /*
        |----------------------------------------------------------------------
        | Redirect After Successful Submission
        |----------------------------------------------------------------------
        */

        return redirect()
            ->route('customer.orders')
            ->with('success', $result['message']);
    }

    /*
    |--------------------------------------------------------------------------
    | Convert Taka to Integer Paisa
    |--------------------------------------------------------------------------
    |
    | Avoid floating-point arithmetic for refund calculations.
    |
    */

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
}
