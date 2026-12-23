<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;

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

        // Total Sales (Delivered Orders Only)
        $totalSales = Order::where('status', 'delivered')
            ->sum('total');

        // Pending Orders
        $pendingOrders = Order::where('status', 'pending')
            ->count();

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

        // Recent Orders
        $recentOrders = Order::latest()
            ->take(10)
            ->get();

        // Monthly Sales Overview (Current Year)
        $monthlySales = Order::where('status', 'delivered')
            ->whereYear('created_at', now()->year)
            ->get(['total', 'created_at']);

        $monthlySalesRevenue = array_fill(0, 12, 0);

        foreach ($monthlySales as $order) {
            $month = (int) $order->created_at->format('n');

            $monthlySalesRevenue[$month - 1] += (float) $order->total;
        }

        $monthlySalesLabels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'May', 'Jun', 'Jul', 'Aug',
            'Sep', 'Oct', 'Nov', 'Dec'
        ];

        return view('dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'totalSales',
            'pendingOrders',
            'lowStockVariants',
            'outOfStockCount',
            'recentOrders',
            'monthlySalesRevenue',
            'monthlySalesLabels'
        ));
    }
}
