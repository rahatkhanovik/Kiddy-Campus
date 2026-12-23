<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        // Validate Date Filter
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Apply Date Filter to Orders
        $orderQuery = Order::query();

        if ($fromDate) {
            $orderQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $orderQuery->whereDate('created_at', '<=', $toDate);
        }

        // Total Orders
        $totalOrders = (clone $orderQuery)->count();

        // Total Revenue (Delivered Orders)
        $totalRevenue = (clone $orderQuery)
            ->where('status', 'delivered')
            ->sum('total');

        // Pending Orders
        $pendingOrders = (clone $orderQuery)
            ->where('status', 'pending')
            ->count();

        // Delivered Orders
        $deliveredOrders = (clone $orderQuery)
            ->where('status', 'delivered')
            ->count();

        // Processing Orders
        $processingOrders = (clone $orderQuery)
            ->where('status', 'processing')
            ->count();

        // Recent Orders
        $recentOrders = (clone $orderQuery)
            ->latest()
            ->take(10)
            ->get();

        // Monthly Sales Report (Current Year)
        $monthlyQuery = Order::where('status', 'delivered')
            ->whereYear('created_at', now()->year);

        if ($fromDate) {
            $monthlyQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $monthlyQuery->whereDate('created_at', '<=', $toDate);
        }

        $monthlyOrders = $monthlyQuery->get(['total', 'created_at']);

        $monthlySalesRevenue = array_fill(0, 12, 0);

        foreach ($monthlyOrders as $order) {
            $month = (int) $order->created_at->format('n');

            $monthlySalesRevenue[$month - 1] += (float) $order->total;
        }

        $monthlySalesLabels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'May', 'Jun', 'Jul', 'Aug',
            'Sep', 'Oct', 'Nov', 'Dec'
        ];

        // Best Selling Products (Delivered Orders Only)
        $bestSellingQuery = OrderItem::select(
            'order_items.product_id',
            'order_items.product_name',
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.total) as total_revenue')
        )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'delivered');

        if ($fromDate) {
            $bestSellingQuery->whereDate('orders.created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $bestSellingQuery->whereDate('orders.created_at', '<=', $toDate);
        }

        $bestSellingProducts = $bestSellingQuery
            ->groupBy(
                'order_items.product_id',
                'order_items.product_name'
            )
            ->orderByDesc('total_quantity')
            ->take(10)
            ->get();

        // Top 10 Customers (Delivered Orders Only)
        $topCustomersQuery = Order::select(
            'customer_name',
            'phone',
            DB::raw('COUNT(id) as total_orders'),
            DB::raw('SUM(total) as total_spent')
        )
            ->where('status', 'delivered');

        if ($fromDate) {
            $topCustomersQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $topCustomersQuery->whereDate('created_at', '<=', $toDate);
        }

        $topCustomers = $topCustomersQuery
            ->groupBy('customer_name', 'phone')
            ->orderByDesc('total_spent')
            ->take(10)
            ->get();

        return view('admin.reports.sales', compact(
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'deliveredOrders',
            'processingOrders',
            'recentOrders',
            'monthlySalesRevenue',
            'monthlySalesLabels',
            'bestSellingProducts',
            'topCustomers',
            'fromDate',
            'toDate'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $query = OrderItem::select(
            'order_items.product_name',
            'order_items.sku',
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.total) as total_revenue')
        )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'delivered');

        if (!empty($validated['from_date'])) {
            $query->whereDate('orders.created_at', '>=', $validated['from_date']);
        }

        if (!empty($validated['to_date'])) {
            $query->whereDate('orders.created_at', '<=', $validated['to_date']);
        }

        $products = $query
            ->groupBy('order_items.product_name', 'order_items.sku')
            ->orderByDesc('total_quantity')
            ->get();

        return response()->streamDownload(function () use ($products) {

            $file = fopen('php://output', 'w');

            // Excel-compatible UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'Product Name',
                'SKU',
                'Total Quantity Sold',
                'Total Revenue (BDT)'
            ]);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->product_name,
                    $product->sku,
                    $product->total_quantity,
                    $product->total_revenue
                ]);
            }

            fclose($file);

        }, 'kiddy-campus-sales-report.csv');
    }

    public function printReport(Request $request)
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Orders Query
        $orderQuery = Order::query();

        if ($fromDate) {
            $orderQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $orderQuery->whereDate('created_at', '<=', $toDate);
        }

        // Sales Summary
        $totalOrders = (clone $orderQuery)->count();

        $totalRevenue = (clone $orderQuery)
            ->where('status', 'delivered')
            ->sum('total');

        $pendingOrders = (clone $orderQuery)
            ->where('status', 'pending')
            ->count();

        $processingOrders = (clone $orderQuery)
            ->where('status', 'processing')
            ->count();

        $deliveredOrders = (clone $orderQuery)
            ->where('status', 'delivered')
            ->count();

        $cancelledOrders = (clone $orderQuery)
            ->where('status', 'cancelled')
            ->count();

        // Best Selling Products
        $bestSellingProducts = OrderItem::select(
            'order_items.product_name',
            'order_items.sku',
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.total) as total_revenue')
        )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'delivered')
            ->when($fromDate, function ($query) use ($fromDate) {
                $query->whereDate('orders.created_at', '>=', $fromDate);
            })
            ->when($toDate, function ($query) use ($toDate) {
                $query->whereDate('orders.created_at', '<=', $toDate);
            })
            ->groupBy('order_items.product_name', 'order_items.sku')
            ->orderByDesc('total_quantity')
            ->take(10)
            ->get();

        // Top 10 Customers
        $topCustomersQuery = Order::select(
            'customer_name',
            'phone',
            DB::raw('COUNT(id) as total_orders'),
            DB::raw('SUM(total) as total_spent')
        )
            ->where('status', 'delivered');

        if ($fromDate) {
            $topCustomersQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $topCustomersQuery->whereDate('created_at', '<=', $toDate);
        }

        $topCustomers = $topCustomersQuery
            ->groupBy('customer_name', 'phone')
            ->orderByDesc('total_spent')
            ->take(10)
            ->get();

        // Recent Orders
        $recentOrders = (clone $orderQuery)
            ->latest()
            ->take(20)
            ->get();

        return view('admin.reports.print', compact(
            'fromDate',
            'toDate',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'processingOrders',
            'deliveredOrders',
            'cancelledOrders',
            'bestSellingProducts',
            'topCustomers',
            'recentOrders'
        ));
    }

    public function printProfitLoss(Request $request)
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Revenue
        $revenueQuery = Order::query()
            ->where('status', 'delivered');

        if ($fromDate) {
            $revenueQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $revenueQuery->whereDate('created_at', '<=', $toDate);
        }

        $totalRevenue = (clone $revenueQuery)->sum('total');

        // Expenses
        $expenseQuery = Expense::query();

        if ($fromDate) {
            $expenseQuery->whereDate('expense_date', '>=', $fromDate);
        }

        if ($toDate) {
            $expenseQuery->whereDate('expense_date', '<=', $toDate);
        }

        $totalExpenses = (clone $expenseQuery)->sum('amount');

        // Profit / Loss
        $netProfit = $totalRevenue - $totalExpenses;

        $profitStatus = $netProfit >= 0 ? 'Profit' : 'Loss';

        // Category-wise Expenses
        $categoryExpenses = (clone $expenseQuery)
            ->select('category', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        return view('admin.reports.profit-loss-print', compact(
            'fromDate',
            'toDate',
            'totalRevenue',
            'totalExpenses',
            'netProfit',
            'profitStatus',
            'categoryExpenses'
        ));
    }

    // Profit & Loss CSV Export
    public function exportProfitLoss(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Revenue Query
        $revenueQuery = Order::query()
            ->where('status', 'delivered');

        if ($fromDate) {
            $revenueQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $revenueQuery->whereDate('created_at', '<=', $toDate);
        }

        $totalRevenue = (clone $revenueQuery)->sum('total');

        // Expense Query
        $expenseQuery = Expense::query();

        if ($fromDate) {
            $expenseQuery->whereDate('expense_date', '>=', $fromDate);
        }

        if ($toDate) {
            $expenseQuery->whereDate('expense_date', '<=', $toDate);
        }

        $totalExpenses = (clone $expenseQuery)->sum('amount');

        // Net Profit / Loss
        $netProfit = $totalRevenue - $totalExpenses;

        $profitStatus = $netProfit >= 0 ? 'Profit' : 'Loss';

        // Category-wise Expenses
        $categoryExpenses = (clone $expenseQuery)
            ->select('category', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        return response()->streamDownload(function () use (
            $fromDate,
            $toDate,
            $totalRevenue,
            $totalExpenses,
            $netProfit,
            $profitStatus,
            $categoryExpenses
        ) {

            $file = fopen('php://output', 'w');

            // Excel-compatible UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Report Header
            fputcsv($file, ['KIDDY CAMPUS']);
            fputcsv($file, ['Profit & Loss Report']);

            fputcsv($file, [
                'From Date',
                $fromDate ?? 'All Dates'
            ]);

            fputcsv($file, [
                'To Date',
                $toDate ?? 'All Dates'
            ]);

            fputcsv($file, []);

            // Financial Summary
            fputcsv($file, ['Financial Summary']);
            fputcsv($file, ['Description', 'Amount (BDT)']);

            fputcsv($file, [
                'Total Revenue',
                $totalRevenue
            ]);

            fputcsv($file, [
                'Total Expenses',
                $totalExpenses
            ]);

            fputcsv($file, [
                'Net ' . $profitStatus,
                abs($netProfit)
            ]);

            fputcsv($file, []);

            // Category-wise Expense Summary
            fputcsv($file, ['Category-wise Expense Summary']);

            fputcsv($file, [
                'SL',
                'Expense Category',
                'Total Amount (BDT)'
            ]);

            foreach ($categoryExpenses as $index => $expense) {
                fputcsv($file, [
                    $index + 1,
                    $expense->category,
                    $expense->total_amount
                ]);
            }

            fputcsv($file, []);

            fputcsv($file, [
                'Total Expenses',
                '',
                $totalExpenses
            ]);

            fclose($file);

        }, 'kiddy-campus-profit-loss-report.csv');
    }

    public function profitLoss(Request $request)
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Delivered Orders Revenue
        $revenueQuery = Order::query()
            ->where('status', 'delivered');

        if ($fromDate) {
            $revenueQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $revenueQuery->whereDate('created_at', '<=', $toDate);
        }

        $totalRevenue = (clone $revenueQuery)->sum('total');

        // Expense Calculation
        $expenseQuery = Expense::query();

        if ($fromDate) {
            $expenseQuery->whereDate('expense_date', '>=', $fromDate);
        }

        if ($toDate) {
            $expenseQuery->whereDate('expense_date', '<=', $toDate);
        }

        $totalExpenses = (clone $expenseQuery)->sum('amount');

        // Net Profit / Loss
        $netProfit = $totalRevenue - $totalExpenses;

        $profitStatus = $netProfit >= 0 ? 'Profit' : 'Loss';

        // Monthly Profit & Loss Chart
        $monthlyRevenue = [];
        $monthlyExpenses = [];
        $monthlyProfit = [];
        $monthlyLabels = [];

        for ($month = 1; $month <= 12; $month++) {

            // Monthly Revenue
            $revenue = Order::query()
                ->where('status', 'delivered')
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', $month)
                ->when($fromDate, function ($query) use ($fromDate) {
                    $query->whereDate('created_at', '>=', $fromDate);
                })
                ->when($toDate, function ($query) use ($toDate) {
                    $query->whereDate('created_at', '<=', $toDate);
                })
                ->sum('total');

            // Monthly Expenses
            $expenses = Expense::query()
                ->whereYear('expense_date', now()->year)
                ->whereMonth('expense_date', $month)
                ->when($fromDate, function ($query) use ($fromDate) {
                    $query->whereDate('expense_date', '>=', $fromDate);
                })
                ->when($toDate, function ($query) use ($toDate) {
                    $query->whereDate('expense_date', '<=', $toDate);
                })
                ->sum('amount');

            $monthlyLabels[] = date('M', mktime(0, 0, 0, $month, 1));

            $monthlyRevenue[] = (float) $revenue;
            $monthlyExpenses[] = (float) $expenses;
            $monthlyProfit[] = (float) ($revenue - $expenses);
        }

        // Category-wise Expenses
        $categoryExpenses = (clone $expenseQuery)
            ->select('category', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        return view('admin.reports.profit-loss', compact(
            'fromDate',
            'toDate',
            'totalRevenue',
            'totalExpenses',
            'netProfit',
            'profitStatus',
            'categoryExpenses',
            'monthlyLabels',
            'monthlyRevenue',
            'monthlyExpenses',
            'monthlyProfit'
        ));
    }
}
