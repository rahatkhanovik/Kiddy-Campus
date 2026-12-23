@extends('layouts.app')

@section('title', 'Dashboard')

@section('body')

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">Dashboard</h4>
                </div>
            </div>
        </div>

        {{-- Dashboard Summary Cards --}}
        <div class="row">

            {{-- Total Products --}}
            <div class="col-xl-4 col-md-6">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="text-muted mb-2">Total Products</h5>
                            <h2 class="text-primary mb-0">{{ $totalProducts }}</h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light"
                             style="width: 60px; height: 60px;">
                            <i class="bx bx-package font-size-24 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Orders --}}
            <div class="col-xl-4 col-md-6">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="text-muted mb-2">Total Orders</h5>
                            <h2 class="text-success mb-0">{{ $totalOrders }}</h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light"
                             style="width: 60px; height: 60px;">
                            <i class="bx bx-cart font-size-24 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Customers --}}
            <div class="col-xl-4 col-md-6">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="text-muted mb-2">Total Customers</h5>
                            <h2 class="text-info mb-0">{{ $totalCustomers }}</h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light"
                             style="width: 60px; height: 60px;">
                            <i class="bx bx-user font-size-24 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Sales --}}
            <div class="col-xl-4 col-md-6">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="text-muted mb-2">Total Sales</h5>
                            <h2 class="text-success mb-1">
                                ৳{{ number_format($totalSales, 2) }}
                            </h2>
                            <small class="text-muted">Delivered Orders Only</small>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light"
                             style="width: 60px; height: 60px;">
                            <i class="bx bx-trending-up font-size-24 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pending Orders --}}
            <div class="col-xl-4 col-md-6">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="text-muted mb-2">Pending Orders</h5>
                            <h2 class="text-warning mb-0">{{ $pendingOrders }}</h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light"
                             style="width: 60px; height: 60px;">
                            <i class="bx bx-time-five font-size-24 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Out of Stock --}}
            <div class="col-xl-4 col-md-6">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="text-muted mb-2">Out of Stock Variants</h5>
                            <h2 class="text-danger mb-0">{{ $outOfStockCount }}</h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light"
                             style="width: 60px; height: 60px;">
                            <i class="bx bx-error-circle font-size-24 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Stock Summary --}}
        <div class="row">

            {{-- Low Stock --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-warning">Low Stock Variants</h5>

                        <h2>{{ $lowStockVariants->count() }}</h2>

                        <p class="text-muted mb-0">
                            Active variants with stock between 1 and 5.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Out of Stock --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-danger">Out of Stock Variants</h5>

                        <h2>{{ $outOfStockCount }}</h2>

                        <p class="text-muted mb-0">
                            Active variants with zero stock.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Monthly Sales Chart --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Monthly Sales Overview
                        </h4>

                        <canvas id="dashboardSalesChart" height="100"></canvas>

                    </div>
                </div>

            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Recent Orders
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Order Number</th>
                                    <th>Customer Name</th>
                                    <th>Phone</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($recentOrders as $order)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $order->order_number }}
                                        </td>

                                        <td>
                                            {{ $order->customer_name }}
                                        </td>

                                        <td>
                                            {{ $order->phone }}
                                        </td>

                                        <td>
                                            ৳{{ number_format($order->total, 2) }}
                                        </td>

                                        <td>
                                            @if($order->status == 'pending')
                                                <span class="badge badge-warning">
                                                    Pending
                                                </span>
                                            @elseif($order->status == 'processing')
                                                <span class="badge badge-info">
                                                    Processing
                                                </span>
                                            @elseif($order->status == 'shipped')
                                                <span class="badge badge-primary">
                                                    Shipped
                                                </span>
                                            @elseif($order->status == 'delivered')
                                                <span class="badge badge-success">
                                                    Delivered
                                                </span>
                                            @elseif($order->status == 'cancelled')
                                                <span class="badge badge-danger">
                                                    Cancelled
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $order->created_at->format('d M Y') }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            No orders found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- Low Stock Alert Table --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Low Stock Alert
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>SKU</th>
                                    <th>Stock Quantity</th>
                                    <th>Status</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($lowStockVariants as $variant)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $variant->product->name ?? 'Product unavailable' }}
                                        </td>

                                        <td>{{ $variant->sku }}</td>

                                        <td>
                                            <strong>
                                                {{ $variant->stock_quantity }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="badge badge-warning">
                                                Low Stock
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No low stock products found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const ctx = document.getElementById('dashboardSalesChart');

            if (ctx) {

                new Chart(ctx, {
                    type: 'line',

                    data: {
                        labels: @json($monthlySalesLabels),

                        datasets: [{
                            label: 'Monthly Sales (BDT)',

                            data: @json($monthlySalesRevenue),

                            borderColor: '#28a745',

                            backgroundColor: 'rgba(40, 167, 69, 0.10)',

                            borderWidth: 3,

                            tension: 0.3,

                            fill: true
                        }]
                    },

                    options: {
                        responsive: true,

                        maintainAspectRatio: true,

                        plugins: {
                            legend: {
                                display: true
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true,

                                ticks: {
                                    callback: function (value) {
                                        return '৳' + value.toLocaleString();
                                    }
                                }
                            }
                        }
                    }
                });

            }

        });
    </script>

@endsection
