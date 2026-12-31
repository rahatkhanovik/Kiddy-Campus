<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderRefund;
use App\Models\OrderReturn;

class AdminRefundController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show All Refund Requests
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:pending,approved,rejected,processing,refunded',
            'refund_method' => 'nullable|in:bkash,nagad,bank_transfer',
            'search' => 'nullable|string|max:100',
        ]);

        $query = OrderRefund::with(['order', 'user'])
            ->latest('id');

        // Filter by Refund Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Refund Method
        if ($request->filled('refund_method')) {
            $query->where(
                'refund_method',
                $request->refund_method
            );
        }

        // Search by Order Number, Customer Name or Refund ID
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($query) use ($search) {

                $query->whereHas('order', function ($orderQuery) use ($search) {

                    $orderQuery->where(
                        'order_number',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'customer_name',
                        'like',
                        '%' . $search . '%'
                    );
                });

                if (ctype_digit($search)) {
                    $query->orWhere('id', (int) $search);
                }
            });
        }

        $refunds = $query->paginate(15)
            ->withQueryString();

        return view(
            'admin.refunds.index',
            compact('refunds')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Show Refund Request Details
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $refund = OrderRefund::with([
            'order.items',
            'user',
            'orderReturn',
        ])->findOrFail($id);

        return view(
            'admin.refunds.show',
            compact('refund')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Refund Request Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        // Validate Admin Input
        $validated = $request->validate([

            'status' => [
                'required',
                'in:approved,rejected,processing,refunded',
            ],

            'approved_amount' => [
                'nullable',
                'numeric',
                'min:0.01',
                'decimal:0,2',
                'max:9999999999.99',
            ],

            'admin_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | 1. Find Parent Order ID
        |--------------------------------------------------------------------------
        */

        $refundOrderId = OrderRefund::whereKey($id)
            ->value('order_id');

        if (!$refundOrderId) {

            return back()->with(
                'error',
                'Refund request not found.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Start Database Transaction
        |--------------------------------------------------------------------------
        |
        | Consistent Locking Order:
        |
        | - Parent Order
        | - Refund Request
        | - Related Return Request
        | - Other Active Refunds
        | - Legacy Return Refunds
        | - Completed Refund Accounting
        |
        | Refund Update and Audit Log Creation
        | will be performed in the same transaction.
        |
        */

        $result = DB::transaction(

            function () use (
                $validated,
                $id,
                $refundOrderId
            ) {

                /*
                |--------------------------------------------------------------------------
                | 3. Lock Parent Order First
                |--------------------------------------------------------------------------
                */

                $order = Order::whereKey($refundOrderId)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {

                    return [
                        'success' => false,
                        'message' => 'Order not found.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | 4. Lock and Recheck Refund Request
                |--------------------------------------------------------------------------
                */

                $refund = OrderRefund::whereKey($id)
                    ->where('order_id', $order->id)
                    ->lockForUpdate()
                    ->first();

                if (!$refund) {

                    return [
                        'success' => false,
                        'message' => 'Refund request not found.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | Validate Refund Type and Order Eligibility
                |--------------------------------------------------------------------------
                |
                | Standalone Refund:
                | - Cancelled Order
                |
                | Return-Based Refund:
                | - Delivered Order
                | - Valid Return Request
                | - Completed Return
                |
                */

                if ($refund->order_return_id === null) {

                    // Standalone Refund Request
                    if ($order->status !== 'cancelled') {

                        return [
                            'success' => false,
                            'message' => 'Only cancelled orders are eligible for standalone refunds.',
                        ];
                    }

                } else {

                    // Return-Based Refund Request
                    if ($order->status !== 'delivered') {

                        return [
                            'success' => false,
                            'message' => 'Only delivered orders are eligible for return-based refunds.',
                        ];
                    }

                    // Lock and Verify Related Return Request
                    $returnRequest = OrderReturn::query()
                        ->where(
                            'id',
                            $refund->order_return_id
                        )
                        ->where(
                            'order_id',
                            $order->id
                        )
                        ->where(
                            'user_id',
                            $refund->user_id
                        )
                        ->lockForUpdate()
                        ->first();

                    if (!$returnRequest) {

                        return [
                            'success' => false,
                            'message' => 'The related return request is invalid or does not match this refund.',
                        ];
                    }

                    // Only Completed Returns Are Eligible
                    if (
                        $returnRequest->status
                        !== 'completed'
                    ) {

                        return [
                            'success' => false,
                            'message' => 'Only completed return requests are eligible for refunds.',
                        ];
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 5. Capture Previous Refund State
                |--------------------------------------------------------------------------
                |
                | AUDIT LOG - IMPORTANT
                |
                | Capture the original status and approved
                | amount before modifying the Refund Request.
                |
                | These values will be used to create the
                | Old Status and Old Amount audit records.
                |
                */

                $oldStatus = $refund->status;

                $oldAmount = $refund->approved_amount;

                $newStatus = $validated['status'];

                /*
                |--------------------------------------------------------------------------
                | Validate Refund Status Transition
                |--------------------------------------------------------------------------
                */

                $allowedTransitions = [

                    'pending' => [
                        'approved',
                        'rejected',
                    ],

                    'approved' => [
                        'processing',
                    ],

                    'processing' => [
                        'refunded',
                    ],

                    'rejected' => [],

                    'refunded' => [],
                ];

                // Prevent Duplicate and Invalid Transitions
                if (!in_array(
                    $newStatus,
                    $allowedTransitions[$oldStatus] ?? [],
                    true
                )) {

                    return [
                        'success' => false,
                        'message' => 'This refund request cannot be updated to the selected status.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | Prevent Second Successful Refund for Same Return
                |--------------------------------------------------------------------------
                |
                | Rejection remains available to resolve
                | historical duplicate requests.
                |
                */

                if (
                    $refund->order_return_id !== null
                    && $newStatus !== 'rejected'
                ) {

                    // Check Completed Linked Refunds
                    $completedLinkedRefund = $order->orderRefunds()
                        ->where(
                            'order_return_id',
                            $refund->order_return_id
                        )
                        ->where(
                            'id',
                            '!=',
                            $refund->id
                        )
                        ->where(
                            'status',
                            'refunded'
                        )
                        ->lockForUpdate()
                        ->first(['id']);

                    if ($completedLinkedRefund) {

                        return [
                            'success' => false,
                            'message' => 'This return already has a completed refund. Another refund cannot be approved, processed or completed for the same return.',
                        ];
                    }

                    // Check Completed Legacy Refund
                    if (
                        $returnRequest->refund_status
                        === 'refunded'
                    ) {

                        return [
                            'success' => false,
                            'message' => 'This return already has a completed legacy refund. Another refund cannot be approved, processed or completed for the same return.',
                        ];
                    }
                }

                // Payment Must Be Paid Except for Rejection
                if (
                    $newStatus !== 'rejected'
                    && $order->payment_status !== 'paid'
                ) {

                    return [
                        'success' => false,
                        'message' => 'Only paid orders can be processed for a refund.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | 6. Prevent Conflicting Active Refund Requests
                |--------------------------------------------------------------------------
                */

                if ($newStatus !== 'rejected') {

                    // Other Active Refund Management Requests
                    $otherActiveRefund = $order->orderRefunds()
                        ->where(
                            'id',
                            '!=',
                            $refund->id
                        )
                        ->whereIn('status', [
                            'pending',
                            'approved',
                            'processing',
                        ])
                        ->lockForUpdate()
                        ->first();

                    if ($otherActiveRefund) {

                        return [
                            'success' => false,
                            'message' => 'Another active refund request exists for this order. Please review it before proceeding.',
                        ];
                    }

                    // Active Legacy Return Refund
                    $activeLegacyRefund = OrderReturn::query()
                        ->where(
                            'order_id',
                            $order->id
                        )
                        ->whereIn('refund_status', [
                            'pending',
                            'processing',
                        ])
                        ->lockForUpdate()
                        ->first();

                    if ($activeLegacyRefund) {

                        return [
                            'success' => false,
                            'message' => 'A return refund is currently pending or processing for this order. Please resolve it before proceeding with this refund request.',
                        ];
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 7. Get Locked Unified Refund Balance
                |--------------------------------------------------------------------------
                |
                | Parent Order is already locked.
                |
                | Includes:
                | - Completed Order Refunds
                | - Eligible Legacy Return Refunds
                |
                */

                $refundBalance = $order
                    ->getRefundBalanceSummary(true);

                // Original Paid Amount
                $orderTotalPaisa = $this->amountInPaisa(
                    $refundBalance['paid_amount']
                );

                // Total Completed Refunds
                $totalRefundedPaisa = $this->amountInPaisa(
                    $refundBalance['total_refunded']
                );

                // Remaining Refundable Balance
                $remainingPaisa = $this->amountInPaisa(
                    $refundBalance['remaining_refundable']
                );

                // Customer Requested Amount
                $requestedPaisa = $this->amountInPaisa(
                    $refund->requested_amount
                );

                /*
                |--------------------------------------------------------------------------
                | 8. Approve Refund
                |--------------------------------------------------------------------------
                */

                if ($newStatus === 'approved') {

                    if (
                        !isset(
                            $validated['approved_amount']
                        )
                    ) {

                        return [
                            'success' => false,
                            'message' => 'Please enter an approved refund amount.',
                        ];
                    }

                    $approvedPaisa = $this->amountInPaisa(
                        $validated['approved_amount']
                    );

                    // Approved Amount Must Be Positive
                    if ($approvedPaisa <= 0) {

                        return [
                            'success' => false,
                            'message' => 'Approved refund amount must be greater than zero.',
                        ];
                    }

                    // Prevent Approval Above Requested Amount
                    if (
                        $approvedPaisa > $requestedPaisa
                    ) {

                        return [
                            'success' => false,
                            'message' => 'Approved amount cannot exceed the requested refund amount.',
                        ];
                    }

                    // Prevent Approval Above Remaining Balance
                    if (
                        $approvedPaisa > $remainingPaisa
                    ) {

                        return [
                            'success' => false,
                            'message' => 'Approved amount cannot exceed the remaining refundable balance of ৳'
                                . $this->paisaToAmount(
                                    $remainingPaisa
                                )
                                . '.',
                        ];
                    }

                    // Save Normalized Approved Amount
                    $refund->approved_amount =
                        $this->paisaToAmount(
                            $approvedPaisa
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | 9. Reject Refund
                |--------------------------------------------------------------------------
                */

                if ($newStatus === 'rejected') {

                    // Admin Note Required for Rejection
                    if (
                        trim(
                            $validated['admin_note'] ?? ''
                        ) === ''
                    ) {

                        return [
                            'success' => false,
                            'message' => 'Please provide an admin note explaining why the refund was rejected.',
                        ];
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 10. Start Processing or Complete Refund
                |--------------------------------------------------------------------------
                |
                | Recheck Approved Amount Against Latest
                | Locked Refundable Balance.
                |
                */

                if (in_array(
                    $newStatus,
                    ['processing', 'refunded'],
                    true
                )) {

                    if (
                        $refund->approved_amount === null
                    ) {

                        return [
                            'success' => false,
                            'message' => 'No approved refund amount was found.',
                        ];
                    }

                    $approvedPaisa = $this->amountInPaisa(
                        $refund->approved_amount
                    );

                    // Recheck Requested Amount and Balance
                    if (
                        $approvedPaisa <= 0
                        || $approvedPaisa > $requestedPaisa
                        || $approvedPaisa > $remainingPaisa
                    ) {

                        return [
                            'success' => false,
                            'message' => 'The approved refund amount is invalid or exceeds the remaining refundable balance.',
                        ];
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 11. Complete Refund
                |--------------------------------------------------------------------------
                */

                if ($newStatus === 'refunded') {

                    // New Total Completed Refund
                    $newTotalRefundedPaisa =
                        $totalRefundedPaisa
                        + $approvedPaisa;

                    // New Remaining Balance
                    $newRemainingPaisa =
                        $orderTotalPaisa
                        - $newTotalRefundedPaisa;

                    // Save Completion Date
                    $refund->refunded_at = now();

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

                        $order->payment_status =
                            'refunded';

                        $order->save();
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 12. Save Refund Status and Admin Note
                |--------------------------------------------------------------------------
                */

                $refund->status = $newStatus;

                // Preserve Existing Note If New Note Is Empty
                if (!empty(
                $validated['admin_note']
                )) {

                    $refund->admin_note =
                        $validated['admin_note'];
                }

                $refund->save();

                /*
                |--------------------------------------------------------------------------
                | 13. Create Admin Refund Audit Log
                |--------------------------------------------------------------------------
                |
                | NEW - PHASE 5.19.6
                |
                | Create an audit record only after all
                | validations and refund updates succeed.
                |
                | This operation is inside the same
                | database transaction.
                |
                | If log creation throws an exception,
                | the entire transaction will rollback.
                |
                */

                $refund->logs()->create([

                    // Parent Order ID
                    'order_id' => $order->id,

                    // Authenticated Admin User ID
                    'changed_by' => auth()->id(),

                    // Action: approved / rejected /
                    // processing / refunded
                    'action' => $newStatus,

                    // Previous Refund Status
                    'old_status' => $oldStatus,

                    // Updated Refund Status
                    'new_status' => $refund->status,

                    // Previous Approved Amount
                    'old_amount' => $oldAmount,

                    // Updated Approved Amount
                    'new_amount' =>
                        $refund->approved_amount,

                    // Note Submitted for This Action
                    'note' =>
                        $validated['admin_note'] ?? null,
                ]);

                /*
                |--------------------------------------------------------------------------
                | 14. Return Success Response
                |--------------------------------------------------------------------------
                */

                return [

                    'success' => true,

                    'message' =>
                        'Refund request status updated to '
                        . ucfirst($newStatus)
                        . ' successfully.',
                ];
            },

            // Retry Transaction Up to 3 Times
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

        // Redirect After Successful Update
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

    private function amountInPaisa($amount): int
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
