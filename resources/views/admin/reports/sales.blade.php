@extends('layouts.app')

@section('title', 'Sales Report')

@section('body')

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">Sales Report</h4>
                </div>
            </div>
        </div>

        {{-- Sales Report Date Filter --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Filter Sales Report
                        </h4>

                        <form action="{{ route('admin.reports.sales') }}" method="GET">

                            <div class="row">

                                {{-- From Date --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>From Date</label>

                                        <input
                                            type="date"
                                            name="from_date"
                                            class="form-control"
                                            value="{{ $fromDate }}"
                                        >
                                    </div>
                                </div>

                                {{-- To Date --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>To Date</label>

                                        <input
                                            type="date"
                                            name="to_date"
                                            class="form-control"
                                            value="{{ $toDate }}"
                                        >
                                    </div>
                                </div>

                                {{-- Buttons --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="d-block">&nbsp;</label>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-filter-alt"></i>
                                            Apply Filter
                                        </button>

                                        <a href="{{ route('admin.reports.sales') }}"
                                           class="btn btn-secondary">
                                            Reset
                                        </a>

                                        <a href="{{ route('admin.reports.sales.print', request()->query()) }}"
                                           target="_blank"
                                           class="btn btn-danger">
                                            <i class="bx bx-printer"></i>
                                            Generate PDF Report
                                        </a>

                                        {{-- Export CSV Button --}}
                                        <a href="{{ route('admin.reports.sales.export', request()->query()) }}"
                                           class="btn btn-success">
                                            <i class="bx bx-download"></i>
                                            Export CSV
                                        </a>

                                    </div>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="row">

            {{-- Total Orders --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Total Orders</h5>
                        <h2 class="text-primary">{{ $totalOrders }}</h2>
                    </div>
                </div>
            </div>

            {{-- Total Revenue --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Total Revenue</h5>
                        <h2 class="text-success">
                            ৳{{ number_format($totalRevenue, 2) }}
                        </h2>
                        <small class="text-muted">Delivered orders only</small>
                    </div>
                </div>
            </div>

            {{-- Pending Orders --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Pending Orders</h5>
                        <h2 class="text-warning">{{ $pendingOrders }}</h2>
                    </div>
                </div>
            </div>

        </div>

        {{-- Order Status Summary --}}
        <div class="row">

            {{-- Processing Orders --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Processing Orders</h5>
                        <h2 class="text-info">{{ $processingOrders }}</h2>
                    </div>
                </div>
            </div>

            {{-- Delivered Orders --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Delivered Orders</h5>
                        <h2 class="text-success">{{ $deliveredOrders }}</h2>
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
                            Monthly Sales Revenue ({{ now()->year }})
                        </h4>

                        <div id="monthly-sales-chart" style="height: 350px;"></div>

                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                var options = {
                    chart: {
                        type: 'bar',
                        height: 350,
                        toolbar: {
                            show: true
                        }
                    },

                    series: [{
                        name: 'Sales Revenue',
                        data: @json($monthlySalesRevenue)
                    }],

                    xaxis: {
                        categories: @json($monthlySalesLabels)
                    },

                    yaxis: {
                        labels: {
                            formatter: function (value) {
                                return '৳' + value.toLocaleString();
                            }
                        }
                    },

                    dataLabels: {
                        enabled: false
                    },

                    tooltip: {
                        y: {
                            formatter: function (value) {
                                return '৳' + value.toLocaleString();
                            }
                        }
                    },

                    colors: ['#556ee6']
                };

                var chart = new ApexCharts(
                    document.querySelector('#monthly-sales-chart'),
                    options
                );

                chart.render();
            });
        </script>

        {{-- Best Selling Products --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Best Selling Products (Top 10)
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Quantity Sold</th>
                                    <th>Total Revenue</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($bestSellingProducts as $product)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $product->product_name }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $product->total_quantity }}
                                            </strong>
                                            pcs
                                        </td>

                                        <td>
                                            <strong>
                                                ৳{{ number_format($product->total_revenue, 2) }}
                                            </strong>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center">
                                            No sales data available yet.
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

        {{-- Top 10 Customers --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-2">
                            <i class="bx bx-trophy text-warning"></i>
                            Top 10 Customers
                        </h4>

                        <p class="text-muted mb-4">
                            Customers ranked by total delivered purchase amount.
                        </p>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer Name</th>
                                    <th>Phone Number</th>
                                    <th>Total Orders</th>
                                    <th>Total Purchase</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($topCustomers as $customer)

                                    <tr>

                                        <td>
                                            <strong>{{ $loop->iteration }}</strong>
                                        </td>

                                        <td>
                                            {{ $customer->customer_name }}
                                        </td>

                                        <td>
                                            {{ $customer->phone }}
                                        </td>

                                        <td>
                                            {{ $customer->total_orders }}
                                        </td>

                                        <td>
                                            <strong class="text-success">
                                                ৳{{ number_format($customer->total_spent, 2) }}
                                            </strong>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No customer purchase data available yet.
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

        {{-- Recent Orders Table --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Recent Orders</h4>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Order Number</th>
                                    <th>Customer Name</th>
                                    <th>Total Amount</th>
                                    <th>Payment Method</th>
                                    <th>Order Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($recentOrders as $order)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $order->order_number }}</td>

                                        <td>{{ $order->customer_name }}</td>

                                        <td>
                                            ৳{{ number_format($order->total, 2) }}
                                        </td>

                                        <td>
                                            {{ strtoupper($order->payment_method) }}
                                        </td>

                                        <td>
                                            @if($order->status == 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @elseif($order->status == 'processing')
                                                <span class="badge badge-info">Processing</span>
                                            @elseif($order->status == 'shipped')
                                                <span class="badge badge-primary">Shipped</span>
                                            @elseif($order->status == 'delivered')
                                                <span class="badge badge-success">Delivered</span>
                                            @elseif($order->status == 'cancelled')
                                                <span class="badge badge-danger">Cancelled</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $order->created_at->format('d M Y') }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                               class="btn btn-sm btn-primary">
                                                View
                                            </a>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center">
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

    </div>

    <style>
        @media print {

            /* Hide unnecessary elements */
            .navbar-header,
            .vertical-menu,
            .sidebar,
            .page-topbar,
            .footer,
            .btn,
            button,
            form,
            .page-title-box .breadcrumb {
                display: none !important;
            }

            /* Remove page background */
            body {
                background: #ffffff !important;
            }

            /* Full width report */
            .main-content,
            .page-content,
            .container-fluid {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Card styling */
            .card {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                break-inside: avoid;
            }

            /* Table styling */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            th, td {
                border: 1px solid #ddd !important;
                padding: 6px !important;
                color: #000 !important;
            }

            /* Chart */
            #monthly-sales-chart {
                break-inside: avoid;
            }

            /* Page settings */
            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }
    </style>

@endsection
