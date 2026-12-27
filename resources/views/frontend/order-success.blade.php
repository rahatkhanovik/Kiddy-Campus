@extends('layouts.frontend')

@section('title', 'Order Successful | Kiddy Campus')

@section('body')

    <style>
        .kc-success-section {
            padding: 65px 0;
            background: #fafafa;
        }

        .kc-success-container {
            max-width: 950px;
            margin: 0 auto;
        }

        /* Success Header */
        .kc-success-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .kc-success-icon {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #eaf5df;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .kc-checkmark {
            width: 24px;
            height: 13px;
            border-left: 4px solid #7fad39;
            border-bottom: 4px solid #7fad39;
            transform: rotate(-45deg);
            margin-top: -6px;
        }

        .kc-success-header h2 {
            font-size: 29px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 10px;
        }

        .kc-success-header p {
            color: #888;
            font-size: 14px;
            margin-bottom: 5px;
        }

        /* Main Card */
        .kc-success-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 22px;
        }

        .kc-success-card-title {
            font-size: 19px;
            font-weight: 700;
            color: #252525;
            padding-bottom: 17px;
            border-bottom: 1px solid #eee;
            margin-bottom: 22px;
        }

        /* Order Number */
        .kc-order-number-box {
            background: #f6f9f1;
            border: 1px dashed #b4ce91;
            border-radius: 8px;
            padding: 18px;
            text-align: center;
            margin-bottom: 25px;
        }

        .kc-order-number-box small {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .kc-order-number-box strong {
            color: #68952d;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 0.5px;
            overflow-wrap: anywhere;
        }

        /* Information */
        .kc-info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #f3f3f3;
            font-size: 13px;
        }

        .kc-info-row:last-child {
            border-bottom: none;
        }

        .kc-info-label {
            color: #888;
        }

        .kc-info-value {
            color: #333;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        /* Status */
        .kc-status-badge {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            background: #fff4df;
            color: #b7791f;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .kc-payment-badge {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            background: #eaf5df;
            color: #68952d;
            font-size: 11px;
            font-weight: 700;
        }

        /* Product List */
        .kc-success-product {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #f1f1f1;
        }

        .kc-success-product:last-child {
            border-bottom: none;
        }

        .kc-success-product-name {
            color: #333;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .kc-success-product-details {
            color: #999;
            font-size: 12px;
            line-height: 1.8;
        }

        .kc-success-product-total {
            color: #68952d;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Total */
        .kc-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            font-size: 14px;
            color: #666;
        }

        .kc-total-row strong {
            color: #333;
        }

        .kc-grand-total {
            border-top: 1px solid #eee;
            margin-top: 8px;
            padding-top: 20px;
            font-size: 17px;
            font-weight: 700;
        }

        .kc-grand-total strong {
            color: #7fad39;
            font-size: 22px;
        }

        /* Buttons */
        .kc-success-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .kc-success-btn {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
            transition: 0.3s;
            text-align: center;
        }

        .kc-success-btn-primary {
            background: #7fad39;
            color: #fff;
        }

        .kc-success-btn-primary:hover {
            background: #68952d;
            color: #fff;
        }

        .kc-success-btn-secondary {
            background: #f2f2f2;
            color: #555;
        }

        .kc-success-btn-secondary:hover {
            background: #e5e5e5;
            color: #252525;
        }

        @media (max-width: 767px) {
            .kc-success-section {
                padding: 40px 0;
            }

            .kc-success-header h2 {
                font-size: 24px;
            }

            .kc-success-card {
                padding: 22px 18px;
            }

            .kc-info-row {
                font-size: 12px;
            }

            .kc-success-actions {
                flex-direction: column;
            }

            .kc-success-btn {
                width: 100%;
            }
        }
    </style>

    <section class="kc-success-section">

        <div class="container">

            <div class="kc-success-container">

                <!-- Success Header -->
                <div class="kc-success-header">

                    <div class="kc-success-icon">
                        <span class="kc-checkmark"></span>
                    </div>

                    <h2>Thank You for Your Order!</h2>

                    <p>Your order has been placed successfully.</p>

                    <p>We will contact you soon to confirm your order.</p>

                </div>

                <!-- Order Information -->
                <div class="kc-success-card">

                    <h4 class="kc-success-card-title">
                        Order Information
                    </h4>

                    <div class="kc-order-number-box">

                        <small>YOUR ORDER NUMBER</small>

                        <strong>{{ $order->order_number }}</strong>

                    </div>

                    <div class="kc-info-row">

                        <span class="kc-info-label">Customer Name</span>

                        <span class="kc-info-value">
                        {{ $order->customer_name }}
                    </span>

                    </div>

                    <div class="kc-info-row">

                        <span class="kc-info-label">Phone Number</span>

                        <span class="kc-info-value">
                        {{ $order->phone }}
                    </span>

                    </div>

                    @if($order->email)

                        <div class="kc-info-row">

                            <span class="kc-info-label">Email Address</span>

                            <span class="kc-info-value">
                            {{ $order->email }}
                        </span>

                        </div>

                    @endif

                    <div class="kc-info-row">

                        <span class="kc-info-label">Delivery Address</span>

                        <span class="kc-info-value">
                        {{ $order->address }}
                    </span>

                    </div>

                    <div class="kc-info-row">

                        <span class="kc-info-label">Payment Method</span>

                        <span class="kc-info-value">
                        <span class="kc-payment-badge">
                            {{ ['cod' => 'Cash on Delivery', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'bank_transfer' => 'Bank Transfer'][$order->payment_method] ?? ucfirst($order->payment_method) }}
                        </span>
                    </span>

                    </div>

                    <div class="kc-info-row">
                        <span class="kc-info-label">Payment Status</span>
                        <span class="kc-info-value">
                            <span class="kc-status-badge">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </span>
                    </div>

                    @if($order->payment_method !== 'cod')
                        @if($order->payment_transaction_id)
                            <div class="kc-info-row">
                                <span class="kc-info-label">Transaction ID</span>
                                <span class="kc-info-value">{{ $order->payment_transaction_id }}</span>
                            </div>
                        @endif

                        @if($order->payment_sender_number)
                            <div class="kc-info-row">
                                <span class="kc-info-label">Sender Number / Account Number</span>
                                <span class="kc-info-value">{{ $order->payment_sender_number }}</span>
                            </div>
                        @endif
                    @endif

                    <div class="kc-info-row">

                        <span class="kc-info-label">Order Status</span>

                        <span class="kc-info-value">
                        <span class="kc-status-badge">
                            {{ ucfirst($order->status) }}
                        </span>
                    </span>

                    </div>

                </div>

                <!-- Ordered Products -->
                <div class="kc-success-card">

                    <h4 class="kc-success-card-title">
                        Ordered Products
                    </h4>

                    @foreach($order->items as $item)

                        <div class="kc-success-product">

                            <div>

                                <div class="kc-success-product-name">
                                    {{ $item->product_name }}
                                </div>

                                <div class="kc-success-product-details">

                                    SKU: {{ $item->sku }}

                                    <br>

                                    Quantity: {{ $item->quantity }}

                                </div>

                            </div>

                            <div class="kc-success-product-total">

                                ৳{{ number_format($item->total, 2) }}

                            </div>

                        </div>

                    @endforeach

                </div>

                <!-- Payment Summary -->
                <div class="kc-success-card">

                    <h4 class="kc-success-card-title">
                        Payment Summary
                    </h4>

                    <div class="kc-total-row">

                        <span>Subtotal</span>

                        <strong>
                            ৳{{ number_format($order->subtotal, 2) }}
                        </strong>

                    </div>

                    <div class="kc-total-row">

                        <span>Delivery Charge</span>

                        <strong>
                            ৳{{ number_format($order->delivery_charge, 2) }}
                        </strong>

                    </div>

                    <div class="kc-total-row kc-grand-total">

                        <span>Total Amount</span>

                        <strong>
                            ৳{{ number_format($order->total, 2) }}
                        </strong>

                    </div>

                    <div class="kc-success-actions">

                        <a href="{{ route('shop') }}"
                           class="kc-success-btn kc-success-btn-primary">
                            CONTINUE SHOPPING
                        </a>

                        <a href="{{ route('home') }}"
                           class="kc-success-btn kc-success-btn-secondary">
                            BACK TO HOME
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection

