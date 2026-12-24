<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\ProductVariant;

class OrderController extends Controller
{
    // Show All Orders
    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $query = Order::latest();

        // Filter Orders by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    // Show Order Details
    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    // Update Order Status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        DB::transaction(function () use ($request, $id) {

            $order = Order::with('items')
                ->lockForUpdate()
                ->findOrFail($id);

            // Prevent Updating an Already Cancelled Order
            if ($order->status === 'cancelled') {
                return;
            }

            // Restore Product Stock When Admin Cancels Order
            if ($request->status === 'cancelled') {

                foreach ($order->items as $item) {

                    if ($item->variant_id) {

                        $variant = ProductVariant::lockForUpdate()
                            ->find($item->variant_id);

                        if ($variant) {
                            $variant->increment(
                                'stock_quantity',
                                $item->quantity
                            );
                        }
                    }
                }
            }

            // Update Order Status
            $order->status = $request->status;
            $order->save();
        });

        $order = Order::findOrFail($id);

        if ($order->status === 'cancelled') {
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('error', 'This order has already been cancelled. Its status cannot be changed.');
        }

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully. Stock has been restored if the order was cancelled.');
    }
}
