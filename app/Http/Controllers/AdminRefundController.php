<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderRefund;

class AdminRefundController extends Controller
{
    // ==========================================
    // Show All Refund Requests
    // ==========================================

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


    // ==========================================
    // Show Refund Request Details
    // ==========================================

    public function show($id)
    {
        $refund = OrderRefund::with([
            'order.items',
            'user',
            'orderReturn',
        ])->findOrFail($id);

        return view('admin.refunds.show', compact('refund'));
    }


    // ==========================================
    // Update Refund Request Status
    // ==========================================

    public function updateStatus(Request $request, $id)
    {
        $request->validate([

            'status' => [
                'required',
                'in:approved,rejected,processing,refunded',
            ],

            'approved_amount' => [
                'nullable',
                'numeric',
                'min:0.01',
                'decimal:0,2',
            ],

            'admin_note' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ]);


        $result = DB::transaction(function () use ($request, $id) {

            // Find Refund Request
            $refundOrderId = OrderRefund::whereKey($id)
                ->value('order_id');

            if (!$refundOrderId) {

                return [
                    'success' => false,
                    'message' => 'Refund request not found.',
                ];

            }


            // Lock Order
            $order = Order::whereKey($refundOrderId)
                ->lockForUpdate()
                ->firstOrFail();


            // Lock Refund Request
            $refund = OrderRefund::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();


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


            // Check Valid Status Transition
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


            $currentStatus = $refund->status;
            $newStatus = $request->status;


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


            // Payment Must Be Paid
            if (
                $newStatus !== 'rejected'
                && $order->payment_status !== 'paid'
            ) {

                return [
                    'success' => false,
                    'message' => 'Only paid orders can be processed for a refund.',
                ];

            }


            // ==================================
            // Approve Refund
            // ==================================

            if ($newStatus === 'approved') {

                if (!$request->filled('approved_amount')) {

                    return [
                        'success' => false,
                        'message' => 'Please enter an approved refund amount.',
                    ];

                }

                $approvedAmount = $this->amountInPaisa(
                    $request->approved_amount
                );

                $requestedAmount = $this->amountInPaisa(
                    $refund->requested_amount
                );

                $orderTotal = $this->amountInPaisa(
                    $order->total
                );


                if ($approvedAmount > $requestedAmount) {

                    return [
                        'success' => false,
                        'message' => 'Approved amount cannot exceed the requested refund amount.',
                    ];

                }


                if ($approvedAmount > $orderTotal) {

                    return [
                        'success' => false,
                        'message' => 'Approved amount cannot exceed the order total.',
                    ];

                }


                $refund->approved_amount = $request->approved_amount;

            }


            // ==================================
            // Reject Refund
            // ==================================

            if ($newStatus === 'rejected') {

                if (trim($request->admin_note ?? '') === '') {

                    return [
                        'success' => false,
                        'message' => 'Please provide an admin note explaining why the refund was rejected.',
                    ];

                }

            }


            // ==================================
            // Complete Refund
            // ==================================

            if ($newStatus === 'refunded') {

                if ($refund->approved_amount === null) {

                    return [
                        'success' => false,
                        'message' => 'No approved refund amount was found.',
                    ];

                }


                $approvedAmount = $this->amountInPaisa(
                    $refund->approved_amount
                );

                $orderTotal = $this->amountInPaisa(
                    $order->total
                );


                if (
                    $approvedAmount <= 0
                    || $approvedAmount > $orderTotal
                ) {

                    return [
                        'success' => false,
                        'message' => 'The approved refund amount is invalid.',
                    ];

                }


                // Save Refund Completion Date
                $refund->refunded_at = now();


                // Full Refund
                if ($approvedAmount === $orderTotal) {

                    $order->payment_status = 'refunded';

                    $order->save();

                }


                // Partial Refund
                // Payment Status remains paid.
            }


            // Update Refund Status
            $refund->status = $newStatus;


            // Update Admin Note If Provided
            if ($request->filled('admin_note')) {

                $refund->admin_note = $request->admin_note;

            }


            $refund->save();


            return [
                'success' => true,
                'message' => 'Refund request status updated to '
                    . ucfirst($newStatus)
                    . ' successfully.',
            ];

        });


        // Error Response
        if (!$result['success']) {

            return back()->with('error', $result['message']);

        }


        // Success Response
        return back()->with('success', $result['message']);
    }


    // ==========================================
    // Convert Taka to Paisa
    // ==========================================

    private function amountInPaisa($amount)
    {
        $parts = explode('.', (string) $amount);

        $taka = (int) $parts[0];

        $paisa = (int) str_pad(
            $parts[1] ?? '',
            2,
            '0'
        );

        return ($taka * 100) + $paisa;
    }
}
