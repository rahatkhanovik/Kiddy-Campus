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
            $query->where('refund_method', $request->refund_method);
        }

        // Search by Order Number, Customer Name or Refund ID
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($query) use ($search) {

                $query->whereHas('order', function ($orderQuery) use ($search) {

                    $orderQuery->where('order_number', 'like', '%' . $search . '%')
                        ->orWhere('customer_name', 'like', '%' . $search . '%');
                });

                if (ctype_digit($search)) {
                    $query->orWhere('id', (int) $search);
                }
            });
        }

        $refunds = $query->paginate(15)->withQueryString();

        return view('admin.refunds.index', compact('refunds'));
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

        return view('admin.refunds.show', compact('refund'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Refund Request Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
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

        $result = DB::transaction(function () use ($validated, $id) {

            /*
            |--------------------------------------------------------------------------
            | 1. Find and Lock Order
            |--------------------------------------------------------------------------
            */

            $refundOrderId = OrderRefund::whereKey($id)
                ->value('order_id');

            if (!$refundOrderId) {
                return [
                    'success' => false,
                    'message' => 'Refund request not found.',
                ];
            }

            // Lock Order First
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
            | 2. Lock Refund Request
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

            // Only Standalone Refund Requests
            if ($refund->order_return_id !== null) {
                return [
                    'success' => false,
                    'message' => 'Return-related refunds must be managed separately.',
                ];
            }

            // Only Cancelled Orders
            if ($order->status !== 'cancelled') {
                return [
                    'success' => false,
                    'message' => 'Only cancelled orders can be processed for this refund.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Valid Refund Status Transitions
            |--------------------------------------------------------------------------
            */

            $allowedTransitions = [
                'pending' => ['approved', 'rejected'],
                'approved' => ['processing'],
                'processing' => ['refunded'],
                'rejected' => [],
                'refunded' => [],
            ];

            $currentStatus = $refund->status;
            $newStatus = $validated['status'];

            // Prevent Duplicate Completion and Invalid Transitions
            if (!in_array(
                $newStatus,
                $allowedTransitions[$currentStatus] ?? [],
                true
            )) {
                return [
                    'success' => false,
                    'message' => 'This refund request cannot be updated to the selected status.',
                ];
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
            | 4. Prevent Conflicting Active Refund Requests
            |--------------------------------------------------------------------------
            */

            // Rejection Is Allowed to Resolve Existing Conflicts
            if ($newStatus !== 'rejected') {

                // Check Other Active Refund Management Requests
                $otherActiveRefund = $order->orderRefunds()
                    ->where('id', '!=', $refund->id)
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

                /*
                |--------------------------------------------------------------------------
                | New Protection: Check Active Legacy Return Refund
                |--------------------------------------------------------------------------
                |
                | If another refund is pending or processing in the
                | legacy Return Management system, the standalone
                | refund cannot be approved, processed or completed.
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
                        'message' => 'A return refund is currently pending or processing for this order. Please resolve it before proceeding with this refund request.',
                    ];
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 5. Calculate Unified Refund Balance
            |--------------------------------------------------------------------------
            */

            $orderTotalPaisa = $this->amountInPaisa(
                $order->total
            );

            $totalRefundedPaisa = $this->amountInPaisa(
                $order->getTotalRefundedAmount()
            );

            $remainingPaisa = max(
                0,
                $orderTotalPaisa - $totalRefundedPaisa
            );

            $requestedPaisa = $this->amountInPaisa(
                $refund->requested_amount
            );

            /*
            |--------------------------------------------------------------------------
            | 6. Approve Refund
            |--------------------------------------------------------------------------
            */

            if ($newStatus === 'approved') {

                if (!isset($validated['approved_amount'])) {
                    return [
                        'success' => false,
                        'message' => 'Please enter an approved refund amount.',
                    ];
                }

                $approvedPaisa = $this->amountInPaisa(
                    $validated['approved_amount']
                );

                if ($approvedPaisa <= 0) {
                    return [
                        'success' => false,
                        'message' => 'Approved refund amount must be greater than zero.',
                    ];
                }

                if ($approvedPaisa > $requestedPaisa) {
                    return [
                        'success' => false,
                        'message' => 'Approved amount cannot exceed the requested refund amount.',
                    ];
                }

                if ($approvedPaisa > $remainingPaisa) {
                    return [
                        'success' => false,
                        'message' => 'Approved amount cannot exceed the remaining refundable balance of ৳'
                            . $this->paisaToAmount($remainingPaisa)
                            . '.',
                    ];
                }

                // Save Normalized Approved Amount
                $refund->approved_amount = $this->paisaToAmount(
                    $approvedPaisa
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 7. Reject Refund
            |--------------------------------------------------------------------------
            */

            if ($newStatus === 'rejected') {

                if (trim($validated['admin_note'] ?? '') === '') {
                    return [
                        'success' => false,
                        'message' => 'Please provide an admin note explaining why the refund was rejected.',
                    ];
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 8. Start Processing or Complete Refund
            |--------------------------------------------------------------------------
            */

            if (in_array(
                $newStatus,
                ['processing', 'refunded'],
                true
            )) {

                if ($refund->approved_amount === null) {
                    return [
                        'success' => false,
                        'message' => 'No approved refund amount was found.',
                    ];
                }

                $approvedPaisa = $this->amountInPaisa(
                    $refund->approved_amount
                );

                // Recheck Requested Amount and Remaining Balance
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
            | 9. Complete Refund
            |--------------------------------------------------------------------------
            */

            if ($newStatus === 'refunded') {

                $newTotalRefundedPaisa =
                    $totalRefundedPaisa + $approvedPaisa;

                $newRemainingPaisa =
                    $orderTotalPaisa - $newTotalRefundedPaisa;

                // Save Completion Date
                $refund->refunded_at = now();

                // Full Refund
                if ($newRemainingPaisa === 0) {
                    $order->payment_status = 'refunded';
                    $order->save();
                }

                // Partial Refund Keeps Payment Status Paid
            }

            /*
            |--------------------------------------------------------------------------
            | 10. Save Refund Status and Admin Note
            |--------------------------------------------------------------------------
            */

            $refund->status = $newStatus;

            if (!empty($validated['admin_note'])) {
                $refund->admin_note = $validated['admin_note'];
            }

            $refund->save();

            return [
                'success' => true,
                'message' => 'Refund request status updated to '
                    . ucfirst($newStatus)
                    . ' successfully.',
            ];

        }, 3);

        // Handle Business Logic Errors
        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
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
