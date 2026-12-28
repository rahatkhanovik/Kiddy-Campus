<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderReturn;

class AdminReturnController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | All Return Requests
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:pending,approved,rejected,completed',
        ]);

        $query = OrderReturn::with([
            'order',
            'user',
            'orderRefunds',
            'order.orderRefunds',
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(15)->withQueryString();

        return view('admin.returns.index', compact('returns'));
    }

    /*
    |--------------------------------------------------------------------------
    | Return Request Details
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $return = OrderReturn::with([
            'order.items',
            'user',
            'orderRefunds',
            'order.orderRefunds',
        ])->findOrFail($id);

        return view('admin.returns.show', compact('return'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Return Request Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,completed',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $result = DB::transaction(function () use ($validated, $id) {

            $return = OrderReturn::lockForUpdate()->findOrFail($id);

            if ($return->status === 'pending') {

                if (!in_array(
                    $validated['status'],
                    ['approved', 'rejected'],
                    true
                )) {
                    return false;
                }

            } elseif ($return->status === 'approved') {

                if ($validated['status'] !== 'completed') {
                    return false;
                }

            } else {
                return false;
            }

            $return->status = $validated['status'];
            $return->admin_note = $validated['admin_note'] ?? null;
            $return->save();

            return true;

        }, 3);

        if (!$result) {
            return back()->with(
                'error',
                'This return request cannot be updated with the selected status.'
            );
        }

        return back()->with(
            'success',
            'Return request status updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Legacy Return Refund
    |--------------------------------------------------------------------------
    */

    public function updateRefund(Request $request, $id)
    {
        $validated = $request->validate([
            'refund_status' => [
                'required',
                'in:not_required,pending,processing,refunded',
            ],

            'refund_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2',
                'max:9999999999.99',
            ],
        ]);

        $result = DB::transaction(function () use ($validated, $id) {

            /*
            |--------------------------------------------------------------------------
            | 1. Find and Lock Order First
            |--------------------------------------------------------------------------
            */

            $orderId = OrderReturn::whereKey($id)
                ->value('order_id');

            abort_if(!$orderId, 404);

            $order = Order::whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | 2. Lock Current Return Request
            |--------------------------------------------------------------------------
            */

            $return = OrderReturn::whereKey($id)
                ->where('order_id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | 3. Check Return Eligibility
            |--------------------------------------------------------------------------
            */

            if (!in_array(
                $return->status,
                ['approved', 'completed'],
                true
            )) {
                return [
                    'success' => false,
                    'message' => 'Refund can only be updated for approved or completed return requests.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | 4. Prevent Duplicate Completed Refund
            |--------------------------------------------------------------------------
            */

            if ($return->refund_status === 'refunded') {
                return [
                    'success' => false,
                    'message' => 'This return refund has already been completed and cannot be updated.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | 5. Prevent Duplicate Linked Refund
            |--------------------------------------------------------------------------
            */

            $linkedRefundExists = $order->orderRefunds()
                ->where('order_return_id', $return->id)
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'processing',
                    'refunded',
                ])
                ->lockForUpdate()
                ->first();

            if ($linkedRefundExists) {
                return [
                    'success' => false,
                    'message' => 'A linked refund request already exists for this return. Manage that refund from Refund Management.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | 6. Validate Legacy Refund Status Transition
            |--------------------------------------------------------------------------
            */

            $currentStatus = $return->refund_status
                ?? 'not_required';

            $newStatus = $validated['refund_status'];

            $allowedTransitions = [
                'not_required' => [
                    'pending',
                    'processing',
                    'refunded',
                ],

                'pending' => [
                    'not_required',
                    'processing',
                    'refunded',
                ],

                'processing' => [
                    'not_required',
                    'refunded',
                ],
            ];

            if (
                $currentStatus !== $newStatus
                && !in_array(
                    $newStatus,
                    $allowedTransitions[$currentStatus] ?? [],
                    true
                )
            ) {
                return [
                    'success' => false,
                    'message' => 'This refund status transition is not allowed.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | 7. Cross-Workflow Conflict Protection
            |--------------------------------------------------------------------------
            */

            // Allow Cancellation of Legacy Refund to Resolve Conflicts
            if ($newStatus !== 'not_required') {

                // Check Active Standalone or Linked Refund Requests
                $activeRefund = $order->orderRefunds()
                    ->whereIn('status', [
                        'pending',
                        'approved',
                        'processing',
                    ])
                    ->lockForUpdate()
                    ->first();

                if ($activeRefund) {
                    return [
                        'success' => false,
                        'message' => 'Another active refund request exists for this order in Refund Management. Please resolve it before proceeding.',
                    ];
                }

                // Check Other Active Legacy Return Refunds
                $otherActiveLegacyRefund = OrderReturn::query()
                    ->where('order_id', $order->id)
                    ->where('id', '!=', $return->id)
                    ->whereIn('refund_status', [
                        'pending',
                        'processing',
                    ])
                    ->lockForUpdate()
                    ->first();

                if ($otherActiveLegacyRefund) {
                    return [
                        'success' => false,
                        'message' => 'Another return refund is currently pending or processing for this order. Please resolve it before proceeding.',
                    ];
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 8. Calculate Unified Remaining Refundable Balance
            |--------------------------------------------------------------------------
            */

            $orderTotalPaisa = $this->amountToPaisa(
                $order->total
            );

            $totalRefundedPaisa = $this->amountToPaisa(
                $order->getTotalRefundedAmount()
            );

            $remainingPaisa = max(
                0,
                $orderTotalPaisa - $totalRefundedPaisa
            );

            $refundAmount = $validated['refund_amount'] ?? null;

            $refundPaisa = $refundAmount === null
                ? null
                : $this->amountToPaisa($refundAmount);

            /*
            |--------------------------------------------------------------------------
            | 9. Prevent Excess Refund
            |--------------------------------------------------------------------------
            */

            // Cancellation Should Remain Possible Even If Balance Is Zero
            if ($newStatus !== 'not_required') {

                if (
                    $refundPaisa !== null
                    && $refundPaisa > $remainingPaisa
                ) {
                    return [
                        'success' => false,
                        'message' => 'Refund amount cannot exceed the remaining refundable balance of ৳'
                            . $this->paisaToAmount($remainingPaisa)
                            . '.',
                    ];
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 10. Complete Refund
            |--------------------------------------------------------------------------
            */

            if ($newStatus === 'refunded') {

                if ($order->payment_status !== 'paid') {
                    return [
                        'success' => false,
                        'message' => 'Only paid orders can be refunded.',
                    ];
                }

                if ($refundPaisa === null || $refundPaisa <= 0) {
                    return [
                        'success' => false,
                        'message' => 'Please enter a valid refund amount greater than zero.',
                    ];
                }

                if ($remainingPaisa <= 0) {
                    return [
                        'success' => false,
                        'message' => 'This order has no remaining refundable balance.',
                    ];
                }

                $newTotalRefundedPaisa =
                    $totalRefundedPaisa + $refundPaisa;

                $newRemainingPaisa =
                    $orderTotalPaisa - $newTotalRefundedPaisa;

                // Update Payment Status Only After Full Refund
                if ($newRemainingPaisa === 0) {
                    $order->payment_status = 'refunded';
                    $order->save();
                }

                // Partial Refund Keeps Payment Status Paid
            }

            /*
            |--------------------------------------------------------------------------
            | 11. Save Return Refund Information
            |--------------------------------------------------------------------------
            */

            $return->refund_status = $newStatus;

            $return->refund_amount = $newStatus === 'not_required'
                ? null
                : (
                $refundPaisa === null
                    ? null
                    : $this->paisaToAmount($refundPaisa)
                );

            $return->save();

            return [
                'success' => true,
                'message' => 'Return refund information updated successfully.',
            ];

        }, 3);

        /*
        |--------------------------------------------------------------------------
        | Handle Business Logic Errors
        |--------------------------------------------------------------------------
        */

        if (!$result['success']) {
            return back()->with(
                'error',
                $result['message']
            );
        }

        return back()->with(
            'success',
            $result['message']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Convert Taka to Integer Paisa
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | Convert Integer Paisa to Taka
    |--------------------------------------------------------------------------
    */

    private function paisaToAmount(int $paisa): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($paisa, 100),
            $paisa % 100
        );
    }
}
