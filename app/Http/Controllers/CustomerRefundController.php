<?php

namespace App\Http\Controllers;

use App\Models\OrderRefund;
use App\Models\OrderReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerRefundController extends Controller
{
    // Submit Refund Request
    public function store(Request $request, $order_number)
    {
        // Validate Customer Input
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
                |--------------------------------------------------------------------------
                | 1. Find and Lock Customer Order
                |--------------------------------------------------------------------------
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

                // Prevent Refund Request After Full Refund
                if ($order->payment_status === 'refunded') {
                    return [
                        'success' => false,
                        'message' => 'This order has already been fully refunded.',
                    ];
                }

                // Only Paid Orders Can Request Refund
                if ($order->payment_status !== 'paid') {
                    return [
                        'success' => false,
                        'message' => 'Only paid orders can request a refund.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | 2. Prevent Duplicate Active New Refund Requests
                |--------------------------------------------------------------------------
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
                |--------------------------------------------------------------------------
                | 3. Prevent Overlapping Legacy Return Refund
                |--------------------------------------------------------------------------
                |
                | A pending or processing refund in the legacy
                | Return Management system must be resolved before
                | creating a new standalone refund request.
                |
                | Check after locking the Order.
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
                        'message' => 'A return refund is currently pending or processing for this order. Please wait until it is resolved before requesting another refund.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | 4. Calculate Unified Remaining Refundable Balance
                |--------------------------------------------------------------------------
                */

                $remainingRefundableAmount = $order
                    ->getRemainingRefundableAmount();

                // Convert Amounts to Integer Paisa
                $requestedPaisa = $this->amountToPaisa(
                    $validated['requested_amount']
                );

                $remainingPaisa = $this->amountToPaisa(
                    $remainingRefundableAmount
                );

                // Prevent Refund Request After Full Refund
                if ($remainingPaisa <= 0) {
                    return [
                        'success' => false,
                        'message' => 'This order has already been fully refunded.',
                    ];
                }

                // Prevent Refund Amount Exceeding Remaining Balance
                if ($requestedPaisa > $remainingPaisa) {
                    return [
                        'success' => false,
                        'message' => 'Requested refund amount cannot exceed the remaining refundable balance of ৳'
                            . number_format(
                                (float) $remainingRefundableAmount,
                                2
                            )
                            . '.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | 5. Create New Standalone Refund Request
                |--------------------------------------------------------------------------
                */

                OrderRefund::create([

                    'order_id' => $order->id,

                    'user_id' => auth()->id(),

                    // Standalone Refund
                    'order_return_id' => null,

                    'reason' => $validated['reason'],

                    'requested_amount' => $validated['requested_amount'],

                    'approved_amount' => null,

                    'refund_method' => $validated['refund_method'],

                    'refund_account' => $validated['refund_account'],

                    'customer_note' => $validated['customer_note'] ?? null,

                    // Default Refund Request Status
                    'status' => 'pending',

                    'admin_note' => null,

                    'refunded_at' => null,
                ]);

                return [
                    'success' => true,
                    'message' => 'Your refund request has been submitted successfully.',
                ];
            },

            // Retry Transaction Up to 3 Times If Deadlock Occurs
            3
        );

        // Handle Business Logic Errors
        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }

        // Redirect After Successful Submission
        return redirect()
            ->route('customer.orders')
            ->with('success', $result['message']);
    }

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
}
