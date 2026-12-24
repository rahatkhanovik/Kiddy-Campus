<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderReturn;

class CustomerReturnController extends Controller
{
    // Submit Return Request
    public function store(Request $request, $order_number)
    {
        // Validate Customer Input
        $request->validate([
            'reason' => 'required|string|min:10|max:2000',
            'customer_note' => 'nullable|string|max:2000',
        ]);

        // Find Order Belonging to Logged-in Customer
        $order = auth()->user()
            ->orders()
            ->where('order_number', $order_number)
            ->firstOrFail();

        // Only Delivered Orders Can Be Returned
        if ($order->status !== 'delivered') {
            return back()->with('error', 'Only delivered orders can be returned.');
        }

        // Prevent Duplicate Return Requests
        if ($order->orderReturn()->exists()) {
            return back()->with('error', 'A return request already exists for this order.');
        }

        // Create Return Request
        OrderReturn::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'reason' => $request->reason,
            'customer_note' => $request->customer_note,
            'status' => 'pending',
            'refund_status' => 'not_required',
        ]);

        return redirect()
            ->route('customer.orders')
            ->with('success', 'Your return request has been submitted successfully.');
    }
}
