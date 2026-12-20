<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kiddy Campus - Sales Performance Report</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 30px;
        }

        .report-container {
            max-width: 1200px;
            margin: auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #2874a6;
            padding-bottom: 25px;
            margin-bottom: 30px;
        }

        .brand-name {
            font-size: 30px;
            font-weight: bold;
            color: #2874a6;
            margin-bottom: 8px;
        }

        .report-subtitle {
            color: #777;
            font-size: 13px;
        }

        .report-title {
            text-align: right;
        }

        .report-title h1 {
            font-size: 23px;
            margin: 0 0 10px;
            color: #222;
        }

        .report-title p {
            font-size: 12px;
            color: #777;
            margin: 5px 0;
        }

        .section-title {
            font-size: 17px;
            font-weight: bold;
            margin: 30px 0 15px;
            color: #263746;
            border-left: 4px solid #2874a6;
            padding-left: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .summary-card {
            border: 1px solid #e5e7eb;
            padding: 20px;
            border-radius: 6px;
            background: #fafafa;
        }

        .summary-card .label {
            font-size: 12px;
            color: #777;
            margin-bottom: 10px;
        }

        .summary-card .value {
            font-size: 24px;
            font-weight: bold;
            color: #2874a6;
        }

        .summary-card.revenue .value {
            color: #159957;
        }

        .summary-card.pending .value {
            color: #d69e00;
        }

        .summary-card.processing .value {
            color: #2585c5;
        }

        .summary-card.cancelled .value {
            color: #d9534f;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .status-card {
            padding: 15px;
            border-radius: 5px;
            background: #f4f6f9;
            text-align: center;
        }

        .status-card strong {
            display: block;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .status-card span {
            font-size: 12px;
            color: #777;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        thead {
            background: #2874a6;
            color: #fff;
        }

        th, td {
            padding: 11px 10px;
            border: 1px solid #e5e7eb;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            border-top: 1px solid #ddd;
            margin-top: 35px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 11px;
        }

        .print-button {
            background: #2874a6;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-bottom: 20px;
        }

        @media print {

            body {
                background: white;
                padding: 0;
            }

            .report-container {
                max-width: 100%;
                padding: 10px;
            }

            .print-button {
                display: none;
            }

            .summary-card,
            .status-card,
            table {
                break-inside: avoid;
            }

            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }

    </style>

</head>

<body>

<div class="report-container">

    <button class="print-button" onclick="window.print()">
        Print / Save as PDF
    </button>

    {{-- Report Header --}}
    <div class="report-header">

        <div>
            <div class="brand-name">KIDDY CAMPUS</div>
            <div class="report-subtitle">
                Children's Products & E-commerce Store
            </div>
        </div>

        <div class="report-title">

            <h1>SALES PERFORMANCE REPORT</h1>

            <p>
                Report Period:
                {{ $fromDate ? \Carbon\Carbon::parse($fromDate)->format('d M Y') : 'Beginning' }}
                -
                {{ $toDate ? \Carbon\Carbon::parse($toDate)->format('d M Y') : 'Present' }}
            </p>

            <p>
                Generated: {{ now()->format('d M Y, h:i A') }}
            </p>

        </div>

    </div>

    {{-- Sales Summary --}}
    <div class="section-title">
        Sales Overview
    </div>

    <div class="summary-grid">

        <div class="summary-card">
            <div class="label">TOTAL ORDERS</div>
            <div class="value">{{ $totalOrders }}</div>
        </div>

        <div class="summary-card revenue">
            <div class="label">TOTAL REVENUE</div>
            <div class="value">
                ৳{{ number_format($totalRevenue, 2) }}
            </div>
        </div>

        <div class="summary-card">
            <div class="label">DELIVERED ORDERS</div>
            <div class="value">{{ $deliveredOrders }}</div>
        </div>

        <div class="summary-card pending">
            <div class="label">PENDING ORDERS</div>
            <div class="value">{{ $pendingOrders }}</div>
        </div>

        <div class="summary-card processing">
            <div class="label">PROCESSING ORDERS</div>
            <div class="value">{{ $processingOrders }}</div>
        </div>

        <div class="summary-card cancelled">
            <div class="label">CANCELLED ORDERS</div>
            <div class="value">{{ $cancelledOrders }}</div>
        </div>

    </div>

    {{-- Order Status --}}
    <div class="section-title">
        Order Status Summary
    </div>

    <div class="status-grid">

        <div class="status-card">
            <strong>{{ $totalOrders }}</strong>
            <span>Total Orders</span>
        </div>

        <div class="status-card">
            <strong>{{ $deliveredOrders }}</strong>
            <span>Delivered</span>
        </div>

        <div class="status-card">
            <strong>{{ $processingOrders }}</strong>
            <span>Processing</span>
        </div>

        <div class="status-card">
            <strong>{{ $pendingOrders }}</strong>
            <span>Pending</span>
        </div>

    </div>

    {{-- Best Selling Products --}}
    <div class="section-title">
        Top Selling Products
    </div>

    <table>

        <thead>
        <tr>
            <th width="5%">#</th>
            <th>Product Name</th>
            <th>SKU</th>
            <th class="text-center">Quantity Sold</th>
            <th class="text-right">Total Revenue</th>
        </tr>
        </thead>

        <tbody>

        @forelse($bestSellingProducts as $product)

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $product->product_name }}</td>

                <td>{{ $product->sku ?? '-' }}</td>

                <td class="text-center">
                    {{ $product->total_quantity }}
                </td>

                <td class="text-right">
                    ৳{{ number_format($product->total_revenue, 2) }}
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="5" class="text-center">
                    No sales data available.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

    {{-- Top 10 Customers --}}
    <div class="section-title">Top 10 Customers</div>

    <table>
        <thead>
        <tr>
            <th width="5%">#</th>
            <th>Customer Name</th>
            <th>Phone</th>
            <th class="text-center">Total Orders</th>
            <th class="text-right">Total Spent</th>
        </tr>
        </thead>

        <tbody>
        @forelse($topCustomers as $customer)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $customer->customer_name }}</td>

                <td>{{ $customer->phone }}</td>

                <td class="text-center">
                    {{ $customer->total_orders }}
                </td>

                <td class="text-right">
                    ৳{{ number_format($customer->total_spent, 2) }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    No customer sales data available.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{-- Recent Orders --}}
    <div class="section-title">
        Recent Orders
    </div>

    <table>

        <thead>
        <tr>
            <th>#</th>
            <th>Order Number</th>
            <th>Customer Name</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-right">Amount</th>
        </tr>
        </thead>

        <tbody>

        @forelse($recentOrders as $order)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $order->order_number }}</td>

                <td>{{ $order->customer_name }}</td>

                <td>{{ strtoupper($order->payment_method) }}</td>

                <td>{{ strtoupper($order->status) }}</td>

                <td>{{ $order->created_at->format('d M Y') }}</td>

                <td class="text-right">
                    ৳{{ number_format($order->total, 2) }}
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

    {{-- Footer --}}
    <div class="footer">

        <div>
            Kiddy Campus | Sales Performance Report
        </div>

        <div>
            Confidential Business Document
        </div>

    </div>

</div>

</body>
</html>
