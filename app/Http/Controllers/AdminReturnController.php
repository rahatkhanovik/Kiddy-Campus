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
    |
    | This method manages the physical return workflow.
    | It does not update refund accounting.
    |
    */

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,completed',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $result = DB::transaction(
            function () use ($validated, $id) {

                $return = OrderReturn::lockForUpdate()
                    ->findOrFail($id);

                $allowedTransitions = [
                    'pending' => [
                        'approved',
                        'rejected',
                    ],

                    'approved' => [
                        'completed',
                    ],

                    'rejected' => [],

                    'completed' => [],
                ];

                if (!in_array(
                    $validated['status'],
                    $allowedTransitions[$return->status] ?? [],
                    true
                )) {
                    return false;
                }

                $return->status = $validated['status'];

                $return->admin_note =
                    $validated['admin_note'] ?? null;

                $return->save();

                return true;
            },
            3
        );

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
        // Validate Admin Input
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

        /*
        |--------------------------------------------------------------------------
        | 1. Find Parent Order ID Before Transaction
        |--------------------------------------------------------------------------
        |
        | The Return and Order relationship will be checked again
        | inside the transaction after locking the Order.
        |
        */

        $orderId = OrderReturn::whereKey($id)
            ->value('order_id');

        abort_if(!$orderId, 404);

        /*
        |--------------------------------------------------------------------------
        | 2. Start Database Transaction
        |--------------------------------------------------------------------------
        |
        | Consistent Refund Locking Order:
        |
        | Parent Order
        | Current Return
        | Active Refund Requests
        | Other Legacy Returns
        | Completed Refund Accounting
        |
        */

        $result = DB::transaction(
            function () use ($validated, $id, $orderId) {

                /*
                |--------------------------------------------------------------------------
                | 3. Lock Parent Order First
                |--------------------------------------------------------------------------
                */

                $order = Order::whereKey($orderId)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | 4. Lock and Recheck Current Return
                |--------------------------------------------------------------------------
                */

                $return = OrderReturn::whereKey($id)
                    ->where('order_id', $order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | 5. Check Return Eligibility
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
                | 6. Prevent Duplicate Completed Legacy Refund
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
                | 7. Prevent Duplicate Linked Refund
                |--------------------------------------------------------------------------
                |
                | If a new refund request is already directly linked
                | to this Return, manage it from Refund Management.
                |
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
                | 8. Validate Legacy Refund Status Transition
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

                    'refunded' => [],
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
                | 9. Cross-Workflow Conflict Protection
                |--------------------------------------------------------------------------
                |
                | Cancellation remains available to resolve
                | existing conflicts.
                |
                */

                if ($newStatus !== 'not_required') {

                    // Check Active Refund Management Requests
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
                | 10. Get Locked Unified Refund Balance
                |--------------------------------------------------------------------------
                |
                | The parent Order is already locked.
                |
                | This method includes completed refunds from
                | both Refund Management and Legacy Return Management,
                | according to the centralized accounting rules.
                |
                */

                $refundBalance = $order
                    ->getRefundBalanceSummary(true);

                // Original Paid Amount (Order Total)
                $orderTotalPaisa = $this->amountToPaisa(
                    $refundBalance['paid_amount']
                );

                // All Completed Refunds
                $totalRefundedPaisa = $this->amountToPaisa(
                    $refundBalance['total_refunded']
                );

                // Latest Remaining Refundable Balance
                $remainingPaisa = $this->amountToPaisa(
                    $refundBalance['remaining_refundable']
                );

                // Admin Entered Refund Amount
                $refundAmount = $validated['refund_amount']
                    ?? null;

                $refundPaisa = $refundAmount === null
                    ? null
                    : $this->amountToPaisa($refundAmount);

                /*
                |--------------------------------------------------------------------------
                | 11. Prevent Excess Refund
                |--------------------------------------------------------------------------
                |
                | Cancellation should remain possible even
                | when the remaining balance is zero.
                |
                */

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
                | 12. Complete Refund
                |--------------------------------------------------------------------------
                */

                if ($newStatus === 'refunded') {

                    // Only Paid Orders Can Be Refunded
                    if ($order->payment_status !== 'paid') {
                        return [
                            'success' => false,
                            'message' => 'Only paid orders can be refunded.',
                        ];
                    }

                    // Completed Refund Amount Must Be Positive
                    if (
                        $refundPaisa === null
                        || $refundPaisa <= 0
                    ) {
                        return [
                            'success' => false,
                            'message' => 'Please enter a valid refund amount greater than zero.',
                        ];
                    }

                    // Prevent Refund After Full Refund
                    if ($remainingPaisa <= 0) {
                        return [
                            'success' => false,
                            'message' => 'This order has no remaining refundable balance.',
                        ];
                    }

                    // Calculate New Total Completed Refund
                    $newTotalRefundedPaisa =
                        $totalRefundedPaisa + $refundPaisa;

                    // Calculate New Remaining Balance
                    $newRemainingPaisa =
                        $orderTotalPaisa - $newTotalRefundedPaisa;

                    /*
                    |--------------------------------------------------------------------------
                    | Synchronize Order Payment Status
                    |--------------------------------------------------------------------------
                    |
                    | Full Refund:
                    | payment_status = refunded
                    |
                    | Partial Refund:
                    | payment_status remains paid
                    |
                    */

                    if ($newRemainingPaisa === 0) {

                        $order->payment_status = 'refunded';

                        $order->save();
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 13. Save Legacy Return Refund Information
                |--------------------------------------------------------------------------
                */

                $return->refund_status = $newStatus;

                $return->refund_amount =
                    $newStatus === 'not_required'
                        ? null
                        : (
                    $refundPaisa === null
                        ? null
                        : $this->paisaToAmount(
                        $refundPaisa
                    )
                    );

                $return->save();

                /*
                |--------------------------------------------------------------------------
                | 14. Return Success Response
                |--------------------------------------------------------------------------
                */

                return [
                    'success' => true,
                    'message' => 'Return refund information updated successfully.',
                ];
            },

            // Retry Transaction Up to 3 Times If Deadlock Occurs
            3
        );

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
