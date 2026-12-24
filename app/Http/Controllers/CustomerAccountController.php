<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\ProductVariant;

class CustomerAccountController extends Controller
{
    // Customer Account Dashboard
    public function index()
    {
        $user = auth()->user();

        $totalOrders = $user->orders()->count();

        $recentOrders = $user->orders()
            ->with('items')
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.account.dashboard', compact(
            'user',
            'totalOrders',
            'recentOrders'
        ));
    }

    // Customer Order List
    public function orders()
    {
        $orders = auth()->user()
            ->orders()
            ->latest()
            ->paginate(10);

        return view('frontend.account.orders', compact('orders'));
    }

    // Customer Order Details
    public function orderDetails($order_number)
    {
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->where('order_number', $order_number)
            ->firstOrFail();

        return view('frontend.account.order-details', compact('order'));
    }

    // Customer Cancel Order and Restore Stock
    public function cancelOrder($order_number)
    {
        $cancelled = DB::transaction(function () use ($order_number) {

            $order = auth()->user()
                ->orders()
                ->with('items')
                ->where('order_number', $order_number)
                ->lockForUpdate()
                ->firstOrFail();

            // Only Pending Orders Can Be Cancelled
            if ($order->status !== 'pending') {
                return false;
            }

            // Restore Product Variant Stock
            foreach ($order->items as $item) {

                if ($item->variant_id) {

                    $variant = ProductVariant::where('id', $item->variant_id)
                        ->lockForUpdate()
                        ->first();

                    if ($variant) {
                        $variant->increment('stock_quantity', $item->quantity);
                    }
                }
            }

            // Update Order Status
            $order->update([
                'status' => 'cancelled'
            ]);

            return true;
        });

        if (!$cancelled) {
            return back()->with(
                'error',
                'Sorry! This order cannot be cancelled.'
            );
        }

        return redirect()
            ->route('customer.orders')
            ->with('success', 'Your order has been cancelled successfully. Product stock has been restored.');
    }
}
