@extends('layouts.frontend')

@section('title', 'Order Details - Kiddy Campus')

@push('styles')
    <style>
        .kc-order-details-section {
            padding: 55px 0 75px;
            background: #f8f9fa;
            min-height: 650px;
        }

        .kc-details-heading {
            margin-bottom: 30px;
        }

        .kc-details-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }

        .kc-details-heading p {
            color: #777;
            margin: 0;
        }

        .kc-details-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .kc-details-card h4 {
            font-size: 18px;
            font-weight: 700;
            color: #222;
            margin-bottom: 20px;
        }

        .kc-order-overview {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .kc-order-overview h3 {
            font-size: 21px;
            font-weight: 700;
            color: #7fad39;
            margin-bottom: 7px;
        }

        .kc-order-overview p {
            color: #888;
            font-size: 13px;
            margin: 0;
        }

        .kc-order-status {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            background: #f0f5e9;
            color: #7fad39;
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

        .kc-cancel-order {
            display: inline-block;
            padding: 10px 16px;
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            margin-top: 12px;
        }

        .kc-cancel-order:hover {
            background: #b02a37;
            color: #fff;
        }

        .kc-return-button {
            display: inline-block;
            padding: 10px 16px;
            background: #7fad39;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            margin-top: 12px;
        }

        .kc-return-button:hover {
            background: #638d28;
            color: #fff;
        }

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

        .kc-info-item {
            margin-bottom: 17px;
        }

        .kc-info-item:last-child {
            margin-bottom: 0;
        }

        .kc-info-item label {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .kc-info-item p {
            color: #333;
            font-size: 14px;
            font-weight: 600;
            margin: 0;
            word-break: break-word;
        }

        .kc-products-table-wrapper {
            overflow-x: auto;
        }

        .kc-products-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        .kc-products-table th {
            background: #f8f9fa;
            color: #777;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 14px 12px;
            white-space: nowrap;
        }

        .kc-products-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #eee;
            color: #555;
            font-size: 13px;
            vertical-align: middle;
        }

        .kc-products-table tr:last-child td {
            border-bottom: none;
        }

        .kc-product-name {
            color: #222;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .kc-product-sku {
            color: #999;
            font-size: 11px;
        }

        .kc-total-box {
            max-width: 420px;
            margin-left: auto;
        }

        .kc-total-row {
            display: flex;
            justify-content: space-between;
            padding: 11px 0;
            border-bottom: 1px solid #eee;
            color: #777;
            font-size: 14px;
        }

        .kc-total-row:last-child {
            border-bottom: none;
        }

        .kc-total-row strong {
            color: #333;
        }

        .kc-grand-total {
            margin-top: 8px;
            padding-top: 17px;
            border-top: 2px solid #eee;
            color: #222;
            font-size: 17px;
            font-weight: 700;
        }

        .kc-grand-total strong {
            color: #7fad39;
            font-size: 20px;
        }

        .kc-payment-badge {
            display: inline-block;
            background: #f0f5e9;
            color: #7fad39;
            padding: 6px 11px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .kc-back-orders {
            display: inline-block;
            background: #7fad39;
            color: #fff;
            padding: 11px 22px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .kc-back-orders:hover {
            background: #222;
            color: #fff;
        }

        .kc-return-form label {
            display: block;
            color: #555;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .kc-return-form textarea {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 12px;
            font-size: 13px;
            margin-bottom: 18px;
            resize: vertical;
        }

        .kc-return-form textarea:focus {
            outline: none;
            border-color: #7fad39;
        }

        .kc-return-status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            background: #fff4df;
            color: #b7791f;
        }

        .kc-return-status.approved,
        .kc-return-status.completed,
        .kc-return-status.refunded {
            background: #e7f7ed;
            color: #218838;
        }

        .kc-return-status.rejected {
            background: #fdecec;
            color: #dc3545;
        }

        @media(max-width: 767px) {
            .kc-order-details-section {
                padding: 35px 0 50px;
            }

            .kc-details-heading h2 {
                font-size: 25px;
            }

            .kc-details-card {
                padding: 20px 15px;
            }

            .kc-order-overview h3 {
                font-size: 18px;
            }
        }
    </style>
@endpush

@section('body')

    <section class="kc-order-details-section">
        <div class="container">

            <div class="kc-details-heading">
                <h2>Order Details</h2>
                <p>Here you can view the complete information about your order.</p>
            </div>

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

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="kc-alert kc-alert-error">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Order Overview --}}
            <div class="kc-details-card">

                <div class="kc-order-overview">

                    <div>
                        <h3>Order #{{ $order->order_number }}</h3>

                        <p>
                            Placed on {{ $order->created_at->format('d F Y, h:i A') }}
                        </p>
                    </div>

                    <div>
                        <span class="kc-order-status kc-status-{{ strtolower($order->status) }}">
                            {{ ucfirst($order->status) }}
                        </span>

                        {{-- Cancel Order Button --}}
                        @if($order->status === 'pending')

                            <form action="{{ route('customer.orders.cancel', $order->order_number) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to cancel this order?');">

                                @csrf
                                @method('PUT')

                                <button type="submit" class="kc-cancel-order">
                                    <i class="fa fa-times"></i>
                                    Cancel Order
                                </button>

                            </form>

                        @endif
                    </div>

                </div>

            </div>

            {{-- Customer and Delivery Information --}}
            <div class="row">

                <div class="col-md-6 mb-3">

                    <div class="kc-details-card h-100">

                        <h4>Customer Information</h4>

                        <div class="kc-info-item">
                            <label>Full Name</label>
                            <p>{{ $order->customer_name }}</p>
                        </div>

                        <div class="kc-info-item">
                            <label>Phone Number</label>
                            <p>{{ $order->phone }}</p>
                        </div>

                        <div class="kc-info-item">
                            <label>Email Address</label>
                            <p>{{ $order->email ?: 'Not Provided' }}</p>
                        </div>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="kc-details-card h-100">

                        <h4>Delivery Information</h4>

                        <div class="kc-info-item">
                            <label>Delivery Address</label>
                            <p>{{ $order->address }}</p>
                        </div>

                        <div class="kc-info-item">
                            <label>Order Notes</label>
                            <p>{{ $order->order_notes ?: 'No Additional Notes' }}</p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Ordered Products --}}
            <div class="kc-details-card">

                <h4>Ordered Products</h4>

                <div class="kc-products-table-wrapper">

                    <table class="kc-products-table">

                        <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                        </thead>

                        <tbody>

                        @foreach($order->items as $item)

                            <tr>

                                <td>
                                    <div class="kc-product-name">
                                        {{ $item->product_name }}
                                    </div>

                                    <div class="kc-product-sku">
                                        SKU: {{ $item->sku ?: 'N/A' }}
                                    </div>
                                </td>

                                <td>
                                    ৳{{ number_format($item->price, 2) }}
                                </td>

                                <td>
                                    {{ $item->quantity }}
                                </td>

                                <td>
                                    <strong>
                                        ৳{{ number_format($item->total, 2) }}
                                    </strong>
                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Payment and Order Summary --}}
            <div class="row">

                <div class="col-md-6 mb-3">

                    <div class="kc-details-card h-100">

                        <h4>Payment Information</h4>

                        <div class="kc-info-item">
                            <label>Payment Method</label>
                            <p>{{ strtoupper($order->payment_method) }}</p>
                        </div>

                        <div class="kc-info-item">
                            <label>Payment Status</label>
                            <p>
                                <span class="kc-payment-badge">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                        </div>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="kc-details-card h-100">

                        <h4>Order Summary</h4>

                        <div class="kc-total-box">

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
                                <span>Grand Total</span>
                                <strong>
                                    ৳{{ number_format($order->total, 2) }}
                                </strong>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Return Request Section --}}
            @php
                $returnRequest = $order->orderReturn;
            @endphp

            @if($order->status === 'delivered' && !$returnRequest)

                <div class="kc-details-card">

                    <h4>Return This Order</h4>

                    <p style="color:#777; font-size:13px; margin-bottom:20px;">
                        If you are not satisfied with your order, you can submit a return request.
                        Please explain why you want to return this order.
                    </p>

                    <form action="{{ route('customer.orders.return', $order->order_number) }}"
                          method="POST"
                          class="kc-return-form">

                        @csrf

                        <label for="reason">Reason for Return *</label>

                        <textarea
                            name="reason"
                            id="reason"
                            rows="4"
                            minlength="10"
                            maxlength="2000"
                            required
                            placeholder="Please explain why you want to return this order..."
                        >{{ old('reason') }}</textarea>

                        <label for="customer_note">Additional Note (Optional)</label>

                        <textarea
                            name="customer_note"
                            id="customer_note"
                            rows="3"
                            maxlength="2000"
                            placeholder="Any additional information..."
                        >{{ old('customer_note') }}</textarea>

                        <button type="submit" class="kc-return-button">
                            <i class="fa fa-undo"></i>
                            Submit Return Request
                        </button>

                    </form>

                </div>

            @elseif($returnRequest)

                <div class="kc-details-card">

                    <h4>Return Request Information</h4>

                    <div class="kc-info-item">
                        <label>Return Status</label>
                        <p>
                            <span class="kc-return-status {{ $returnRequest->status }}">
                                {{ ucfirst($returnRequest->status) }}
                            </span>
                        </p>
                    </div>

                    <div class="kc-info-item">
                        <label>Reason for Return</label>
                        <p>{{ $returnRequest->reason }}</p>
                    </div>

                    <div class="kc-info-item">
                        <label>Customer Note</label>
                        <p>{{ $returnRequest->customer_note ?: 'No Additional Note' }}</p>
                    </div>

                    <div class="kc-info-item">
                        <label>Refund Status</label>
                        <p>
                            <span class="kc-return-status {{ $returnRequest->refund_status }}">
                                {{ ucfirst(str_replace('_', ' ', $returnRequest->refund_status)) }}
                            </span>
                        </p>
                    </div>

                    @if($returnRequest->admin_note)
                        <div class="kc-info-item">
                            <label>Admin Note</label>
                            <p>{{ $returnRequest->admin_note }}</p>
                        </div>
                    @endif

                </div>

            @endif

            {{-- Back Button --}}
            <div class="text-center mt-3">

                <a href="{{ route('customer.orders') }}" class="kc-back-orders">
                    <i class="fa fa-arrow-left"></i>
                    Back to My Orders
                </a>

            </div>

        </div>
    </section>

@endsection
