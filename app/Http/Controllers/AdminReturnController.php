<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\OrderReturn;

class AdminReturnController extends Controller
{
    // Show All Return Requests
    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:pending,approved,rejected,completed',
        ]);

        $query = OrderReturn::with(['order', 'user'])->latest();

        // Filter Return Requests by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(15)->withQueryString();

        return view('admin.returns.index', compact('returns'));
    }

    // Show Return Request Details
    public function show($id)
    {
        $return = OrderReturn::with([
            'order.items',
            'user'
        ])->findOrFail($id);

        return view('admin.returns.show', compact('return'));
    }

    // Update Return Request Status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,completed',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $result = DB::transaction(function () use ($request, $id) {

            $return = OrderReturn::lockForUpdate()->findOrFail($id);

            // Only Pending Requests Can Be Approved or Rejected
            if ($return->status === 'pending') {

                if (!in_array($request->status, ['approved', 'rejected'])) {
                    return false;
                }
            }

            // Only Approved Requests Can Be Completed
            elseif ($return->status === 'approved') {

                if ($request->status !== 'completed') {
                    return false;
                }
            }

            // Prevent Updating Rejected or Completed Requests
            else {
                return false;
            }

            $return->status = $request->status;
            $return->admin_note = $request->admin_note;
            $return->save();

            return true;
        });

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

    // Update Refund Status and Synchronize Payment Status
    public function updateRefund(Request $request, $id)
    {
        $request->validate([
            'refund_status' => 'required|in:not_required,pending,processing,refunded',
            'refund_amount' => 'nullable|numeric|min:0',
        ]);

        $result = DB::transaction(function () use ($request, $id) {

            // Lock Return Request
            $return = OrderReturn::lockForUpdate()->findOrFail($id);

            // Lock Related Order
            $order = $return->order()->lockForUpdate()->firstOrFail();

            // Refund Can Only Be Updated for Approved or Completed Returns
            if (!in_array($return->status, ['approved', 'completed'])) {
                return [
                    'success' => false,
                    'message' => 'Refund can only be updated for approved or completed return requests.',
                ];
            }

            // Prevent Updating an Already Completed Refund
            if ($return->refund_status === 'refunded') {
                return [
                    'success' => false,
                    'message' => 'This refund has already been completed and cannot be updated.',
                ];
            }

            // Refund Amount Cannot Exceed Order Total
            if (
                $request->refund_amount !== null &&
                round((float) $request->refund_amount, 2) >
                round((float) $order->total, 2)
            ) {
                return [
                    'success' => false,
                    'message' => 'Refund amount cannot exceed the order total.',
                ];
            }

            // Handle Completed Refund
            if ($request->refund_status === 'refunded') {

                // Only Paid Orders Can Be Refunded
                if ($order->payment_status !== 'paid') {
                    return [
                        'success' => false,
                        'message' => 'Only paid orders can be refunded.',
                    ];
                }

                // Refund Amount Must Be Greater Than Zero
                if (
                    $request->refund_amount === null ||
                    round((float) $request->refund_amount, 2) <= 0
                ) {
                    return [
                        'success' => false,
                        'message' => 'Please enter a valid refund amount greater than zero.',
                    ];
                }

                // Check Full or Partial Refund
                $refundAmount = round(
                    (float) $request->refund_amount,
                    2
                );

                $orderTotal = round(
                    (float) $order->total,
                    2
                );

                // Full Refund: Update Order Payment Status
                if ($refundAmount === $orderTotal) {

                    $order->payment_status = 'refunded';
                    $order->save();
                }

                // Partial Refund:
                // Keep Order Payment Status as Paid
            }

            // Update Return Refund Information
            $return->refund_status = $request->refund_status;
            $return->refund_amount = $request->refund_amount;
            $return->save();

            return [
                'success' => true,
                'message' => 'Refund information and payment status updated successfully.',
            ];
        });

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }
}
