<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Products
        $totalProducts = Product::count();

        // Total Orders
        $totalOrders = Order::count();

        // Total Unique Customers (Based on Phone Number)
        $totalCustomers = Order::whereNotNull('phone')
            ->where('phone', '!=', '')
            ->distinct('phone')
            ->count('phone');

        // Low Stock Variants (Stock 1 to 5)
        $lowStockVariants = ProductVariant::with('product')
            ->where('status', 1)
            ->whereBetween('stock_quantity', [1, 5])
            ->orderBy('stock_quantity', 'asc')
            ->get();

        // Out of Stock Variants
        $outOfStockCount = ProductVariant::where('status', 1)
            ->where('stock_quantity', '<=', 0)
            ->count();

        return view('dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'lowStockVariants',
            'outOfStockCount'
        ));
    }
}
