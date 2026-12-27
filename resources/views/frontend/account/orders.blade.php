@extends('layouts.frontend')

@section('title', 'My Orders - Kiddy Campus')

@push('styles')
    <style>
        .kc-orders-section {
            padding: 55px 0 75px;
            background: #f8f9fa;
            min-height: 650px;
        }

        .kc-orders-heading {
            margin-bottom: 30px;
        }

        .kc-orders-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }

        .kc-orders-heading p {
            color: #777;
            margin: 0;
        }

        .kc-orders-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 25px;
        }

        .kc-orders-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .kc-orders-card-heading h4 {
            font-size: 19px;
            font-weight: 700;
            margin: 0;
            color: #222;
        }

        .kc-orders-count {
            color: #888;
            font-size: 13px;
        }

        .kc-orders-table-wrapper {
            overflow-x: auto;
        }

        .kc-orders-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .kc-orders-table th {
            background: #f8f9fa;
            color: #777;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 15px 12px;
            white-space: nowrap;
        }

        .kc-orders-table td {
            padding: 17px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            color: #555;
            vertical-align: middle;
        }

        .kc-orders-table tr:last-child td {
            border-bottom: none;
        }

        .kc-order-number {
            color: #7fad39;
            font-weight: 700;
            text-decoration: none;
        }

        .kc-order-number:hover {
            color: #222;
        }

        /* Order Status */
        .kc-order-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            background: #f0f5e9;
            color: #7fad39;
            white-space: nowrap;
        }

        .kc-status-cancelled {
            background: #fdecec;
            color: #dc3545;
        }

        .kc-status-shipped {
            background: #eaf2ff;
            color: #2875d0;
        }

        .kc-status-delivered {
            background: #e7f7ed;
            color: #218838;
        }

        .kc-status-processing {
            background: #fff4df;
            color: #b7791f;
        }

        /* Payment Method */
        .kc-payment-method {
            font-weight: 600;
            color: #333;
            white-space: nowrap;
        }

        /* Payment Status */
        .kc-payment-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .kc-payment-pending {
            background: #fff4df;
            color: #b7791f;
        }

        .kc-payment-paid {
            background: #e7f7ed;
            color: #218838;
        }

        .kc-payment-failed {
            background: #fdecec;
            color: #dc3545;
        }

        .kc-payment-refunded {
            background: #eaf2ff;
            color: #2875d0;
        }

        .kc-payment-unknown {
            background: #f0f0f0;
            color: #666;
        }

        /* View Details Button */
        .kc-view-order {
            display: inline-block;
            padding: 8px 13px;
            background: #7fad39;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .kc-view-order:hover {
            background: #222;
            color: #fff;
        }

        /* Cancel Order Button */
        .kc-cancel-order {
            display: inline-block;
            padding: 8px 13px;
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
            margin-top: 7px;
        }

        .kc-cancel-order:hover {
            background: #b02a37;
            color: #fff;
        }

        .kc-action-buttons {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        /* Alert */
        .kc-alert {
            padding: 13px 17px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .kc-alert-success {
            background: #e7f7ed;
            color: #218838;
            border: 1px solid #c3e6cb;
        }

        .kc-alert-error {
            background: #fdecec;
            color: #dc3545;
            border: 1px solid #f5c6cb;
        }

        /* Empty Orders */
        .kc-orders-empty {
            text-align: center;
            padding: 55px 15px;
        }

        .kc-orders-empty i {
            font-size: 48px;
            color: #ccc;
            margin-bottom: 18px;
        }

        .kc-orders-empty h4 {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .kc-orders-empty p {
            color: #888;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .kc-shop-button {
            display: inline-block;
            background: #7fad39;
            color: #fff;
            padding: 11px 23px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .kc-shop-button:hover {
            background: #222;
            color: #fff;
        }

        /* Pagination */
        .kc-orders-pagination {
            margin-top: 25px;
        }

        .kc-orders-pagination nav p {
            color: #777;
            font-size: 13px;
        }

        /* Responsive */
        @media(max-width: 767px) {
            .kc-orders-section {
                padding: 35px 0 50px;
            }

            .kc-orders-heading h2 {
                font-size: 25px;
            }

            .kc-orders-card {
                padding: 18px 13px;
            }
        }
    </style>
@endpush

@section('body')

    @php
        // Payment Method Names
        $paymentMethods = [
            'cod' => 'Cash on Delivery',
            'bkash' => 'bKash',
            'nagad' => 'Nagad',
            'bank_transfer' => 'Bank Transfer',
        ];

        // Allowed Payment Status Classes
        $paymentStatusClasses = [
            'pending' => 'kc-payment-pending',
            'paid' => 'kc-payment-paid',
            'failed' => 'kc-payment-failed',
            'refunded' => 'kc-payment-refunded',
        ];
    @endphp

    <section class="kc-orders-section">
        <div class="container">

            <div class="kc-orders-heading">
                <h2>My Orders</h2>
                <p>View and track all your Kiddy Campus orders.</p>
            </div>

            <div class="kc-orders-card">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="kc-alert kc-alert-success">
                        <i class="fa fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error Message --}}
                @if(session('error'))
                    <div class="kc-alert kc-alert-error">
                        <i class="fa fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                <div class="kc-orders-card-heading">

                    <h4>All Orders</h4>

                    <span class="kc-orders-count">
                        {{ $orders->total() }} Orders
                    </span>

                </div>

                @if($orders->count() > 0)

                    <div class="kc-orders-table-wrapper">

                        <table class="kc-orders-table">

                            <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Order Date</th>
                                <th>Payment Method</th>
                                <th>Total Amount</th>
                                <th>Payment Status</th>
                                <th>Order Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>

                            @foreach($orders as $order)

                                @php
                                    $paymentMethod = strtolower(
                                        $order->payment_method ?? ''
                                    );

                                    $paymentStatus = strtolower(
                                        $order->payment_status ?? 'pending'
                                    );

                                    $paymentStatusClass = $paymentStatusClasses[$paymentStatus]
                                        ?? 'kc-payment-unknown';
                                @endphp

                                <tr>

                                    {{-- Order Number --}}
                                    <td>
                                        <a href="{{ route('customer.order.details', $order->order_number) }}"
                                           class="kc-order-number">

                                            #{{ $order->order_number }}

                                        </a>
                                    </td>

                                    {{-- Order Date --}}
                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>

                                    {{-- Payment Method --}}
                                    <td>
                                            <span class="kc-payment-method">

                                                {{ $paymentMethods[$paymentMethod]
                                                    ?? ($order->payment_method ?: 'N/A') }}

                                            </span>
                                    </td>

                                    {{-- Payment Amount --}}
                                    <td>
                                        <strong>
                                            ৳{{ number_format($order->total, 2) }}
                                        </strong>
                                    </td>

                                    {{-- Payment Status --}}
                                    <td>

                                            <span class="kc-payment-status {{ $paymentStatusClass }}">

                                                @if($paymentStatus === 'pending')

                                                    <i class="fa fa-clock-o"></i>

                                                @elseif($paymentStatus === 'paid')

                                                    <i class="fa fa-check-circle"></i>

                                                @elseif($paymentStatus === 'failed')

                                                    <i class="fa fa-times-circle"></i>

                                                @elseif($paymentStatus === 'refunded')

                                                    <i class="fa fa-refresh"></i>

                                                @endif

                                                {{ ucfirst($paymentStatus) }}

                                            </span>

                                    </td>

                                    {{-- Order Status --}}
                                    <td>

                                            <span class="kc-order-status kc-status-{{ strtolower($order->status) }}">

                                                {{ ucfirst($order->status) }}

                                            </span>

                                    </td>

                                    {{-- Action --}}
                                    <td>

                                        <div class="kc-action-buttons">

                                            {{-- View Order Details --}}
                                            <a href="{{ route('customer.order.details', $order->order_number) }}"
                                               class="kc-view-order">

                                                View Details

                                            </a>

                                            {{-- Cancel Pending Order --}}
                                            @if($order->status === 'pending')

                                                <form action="{{ route('customer.orders.cancel', $order->order_number) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to cancel this order?');">

                                                    @csrf
                                                    @method('PUT')

                                                    <button type="submit"
                                                            class="kc-cancel-order">

                                                        <i class="fa fa-times"></i>

                                                        Cancel Order

                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                    {{-- Pagination --}}
                    <div class="kc-orders-pagination">

                        {{ $orders->links() }}

                    </div>

                @else

                    {{-- No Orders --}}
                    <div class="kc-orders-empty">

                        <i class="fa fa-shopping-bag"></i>

                        <h4>No Orders Found</h4>

                        <p>
                            You haven't placed any orders yet.
                            Start shopping today!
                        </p>

                        <a href="{{ route('shop') }}"
                           class="kc-shop-button">

                            Explore Products

                        </a>

                    </div>

                @endif

            </div>

        </div>
    </section>

@endsection
