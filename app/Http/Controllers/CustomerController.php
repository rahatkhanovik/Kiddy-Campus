<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    // Show All Customers
    public function index(Request $request)
    {
        $search = $request->search;

        $customers = Order::select(
            'phone',
            DB::raw('MAX(customer_name) as customer_name'),
            DB::raw('MAX(email) as email'),
            DB::raw('MAX(address) as address'),
            DB::raw('COUNT(*) as total_orders'),
            DB::raw('MAX(created_at) as last_order_date')
        )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->groupBy('phone')
            ->latest('last_order_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    // Show Customer Details and Order History
    public function show($phone)
    {
        $orders = Order::with('items')
            ->where('phone', $phone)
            ->latest()
            ->get();

        if ($orders->isEmpty()) {
            abort(404);
        }

        $customer = $orders->first();

        return view('admin.customers.show', compact('customer', 'orders'));
    }
}
