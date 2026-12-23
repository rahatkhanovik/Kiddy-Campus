<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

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
}
