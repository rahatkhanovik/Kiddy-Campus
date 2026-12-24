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

    // Update Refund Status
    public function updateRefund(Request $request, $id)
    {
        $request->validate([
            'refund_status' => 'required|in:not_required,pending,processing,refunded',
            'refund_amount' => 'nullable|numeric|min:0',
        ]);

        $return = OrderReturn::findOrFail($id);

        // Refund Can Only Be Updated for Approved or Completed Returns
        if (!in_array($return->status, ['approved', 'completed'])) {
            return back()->with(
                'error',
                'Refund can only be updated for approved or completed return requests.'
            );
        }

        $return->refund_status = $request->refund_status;
        $return->refund_amount = $request->refund_amount;
        $return->save();

        return back()->with(
            'success',
            'Refund information updated successfully.'
        );
    }
}
