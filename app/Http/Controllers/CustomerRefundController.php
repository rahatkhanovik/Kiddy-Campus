<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\OrderRefund;

class CustomerRefundController extends Controller
{
    // Submit Refund Request
    public function store(Request $request, $order_number)
    {
        // Validate Customer Input
        $request->validate([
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

        $result = DB::transaction(function () use ($request, $order_number) {

            // Find and Lock Order Belonging to Logged-in Customer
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

            // Only Paid Orders Can Request Refund
            if ($order->payment_status !== 'paid') {
                return [
                    'success' => false,
                    'message' => 'Only paid orders can request a refund.',
                ];
            }

            // Refund Amount Cannot Exceed Order Total
            if (
                round((float) $request->requested_amount, 2) >
                round((float) $order->total, 2)
            ) {
                return [
                    'success' => false,
                    'message' => 'Requested refund amount cannot exceed the order total.',
                ];
            }

            // Prevent Duplicate or Already Refunded Requests
            $existingRefund = $order->orderRefunds()
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'processing',
                    'refunded',
                ])
                ->exists();

            if ($existingRefund) {
                return [
                    'success' => false,
                    'message' => 'A refund request already exists or has been completed for this order.',
                ];
            }

            // Create Refund Request
            OrderRefund::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),

                // Standalone Refund: No Related Return Request
                'order_return_id' => null,

                'reason' => $request->reason,
                'requested_amount' => $request->requested_amount,

                'approved_amount' => null,

                'refund_method' => $request->refund_method,
                'refund_account' => $request->refund_account,

                'customer_note' => $request->customer_note,

                // Default Refund Request Status
                'status' => 'pending',

                'admin_note' => null,
                'refunded_at' => null,
            ]);

            return [
                'success' => true,
                'message' => 'Your refund request has been submitted successfully.',
            ];
        });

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
}
