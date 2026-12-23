@extends('layouts.frontend')

@section('title', 'Checkout | Kiddy Campus')

@section('body')

    <style>
        /* Checkout Section */
        .kc-checkout-section {
            padding: 60px 0;
            background: #fafafa;
        }

        .kc-checkout-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .kc-checkout-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 10px;
        }

        .kc-checkout-heading p {
            color: #888;
            font-size: 14px;
        }

        /* Common Cards */
        .kc-checkout-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 30px;
            height: 100%;
        }

        .kc-checkout-card-title {
            font-size: 21px;
            font-weight: 700;
            color: #252525;
            padding-bottom: 18px;
            border-bottom: 1px solid #eee;
            margin-bottom: 25px;
        }

        /* Billing Form */
        .kc-form-group {
            margin-bottom: 21px;
        }

        .kc-form-group label {
            display: block;
            color: #333;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .kc-form-group label span {
            color: #e74c3c;
        }

        .kc-form-control {
            width: 100%;
            height: 46px;
            padding: 10px 14px;
            border: 1px solid #e5e5e5;
            border-radius: 5px;
            background: #fff;
            color: #333;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .kc-form-control:focus {
            border-color: #7fad39;
            box-shadow: 0 0 0 2px rgba(127, 173, 57, 0.08);
        }

        textarea.kc-form-control {
            height: auto;
            resize: vertical;
        }

        .kc-form-control::placeholder {
            color: #aaa;
        }

        .kc-field-error {
            display: block;
            color: #e74c3c;
            font-size: 12px;
            margin-top: 6px;
        }

        /* Order Summary */
        .kc-order-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .kc-order-list li {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #f1f1f1;
            color: #666;
            font-size: 13px;
        }

        .kc-order-list li:first-child {
            padding-top: 0;
        }

        .kc-order-product-name {
            color: #333;
            font-weight: 600;
            flex: 1;
        }

        .kc-order-product-name small {
            display: block;
            color: #999;
            font-size: 12px;
            font-weight: 400;
            margin-top: 5px;
        }

        .kc-order-product-price {
            color: #333;
            font-weight: 600;
            white-space: nowrap;
        }

        .kc-order-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            color: #666;
            font-size: 14px;
            border-bottom: 1px solid #f1f1f1;
        }

        .kc-order-summary-row strong {
            color: #333;
            font-weight: 700;
        }

        .kc-order-grand-total {
            border-bottom: none;
            padding-top: 20px;
        }

        .kc-order-grand-total span:last-child {
            color: #7fad39;
            font-size: 21px;
            font-weight: 700;
        }

        /* Payment Method */
        .kc-payment-box {
            background: #f8faf5;
            border: 1px solid #e4ecd9;
            border-radius: 7px;
            padding: 17px;
            margin-top: 20px;
        }

        .kc-payment-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .kc-payment-title i {
            color: #7fad39;
            font-size: 18px;
        }

        .kc-payment-box p {
            color: #888;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .kc-cod-badge {
            display: inline-block;
            background: #eaf3df;
            color: #68952d;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            margin-left: 5px;
        }

        /* Place Order Button */
        .kc-place-order-btn {
            display: block;
            width: 100%;
            border: none;
            background: #7fad39;
            color: #fff;
            padding: 15px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 25px;
        }

        .kc-place-order-btn:hover {
            background: #68952d;
        }

        .kc-checkout-note {
            color: #999;
            font-size: 11px;
            text-align: center;
            margin-top: 12px;
            margin-bottom: 0;
        }

        @media (max-width: 991px) {
            .kc-checkout-card {
                margin-bottom: 25px;
                height: auto;
            }
        }

        @media (max-width: 767px) {
            .kc-checkout-section {
                padding: 40px 0;
            }

            .kc-checkout-heading h2 {
                font-size: 25px;
            }

            .kc-checkout-card {
                padding: 22px 18px;
            }

            .kc-checkout-card-title {
                font-size: 19px;
            }
        }
    </style>

    <!-- Breadcrumb -->
    <section class="breadcrumb-section set-bg"
             data-setbg="{{ asset('ogani/img/breadcrumb.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Checkout</h2>
                        <div class="breadcrumb__option">
                            <a href="{{ route('home') }}">Home</a>
                            <a href="{{ route('cart') }}">Shopping Cart</a>
                            <span>Checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Checkout Section -->
    <section class="kc-checkout-section">

        <div class="container">

            <div class="kc-checkout-heading">
                <h2>Complete Your Order</h2>
                <p>Please provide your delivery information to place your order.</p>
            </div>

            <div class="row">

                <!-- Customer Information -->
                <div class="col-lg-7">

                    <div class="kc-checkout-card">

                        <h4 class="kc-checkout-card-title">
                            Billing Details
                        </h4>

                        <form action="{{ route('checkout.place') }}" method="POST">

                            @csrf

                            <!-- Full Name -->
                            <div class="kc-form-group">

                                <label>
                                    Full Name <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    class="kc-form-control"
                                    placeholder="Enter your full name"
                                    value="{{ old('customer_name') }}"
                                    required
                                >

                                @error('customer_name')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Phone -->
                            <div class="kc-form-group">

                                <label>
                                    Phone Number <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="kc-form-control"
                                    placeholder="Enter your phone number"
                                    value="{{ old('phone') }}"
                                    required
                                >

                                @error('phone')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Email -->
                            <div class="kc-form-group">

                                <label>
                                    Email Address
                                    <small style="color:#999; font-weight:400;">
                                        (Optional)
                                    </small>
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="kc-form-control"
                                    placeholder="Enter your email address"
                                    value="{{ old('email') }}"
                                >

                                @error('email')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Address -->
                            <div class="kc-form-group">

                                <label>
                                    Delivery Address <span>*</span>
                                </label>

                                <textarea
                                    name="address"
                                    rows="4"
                                    class="kc-form-control"
                                    placeholder="Enter your complete delivery address"
                                    required
                                >{{ old('address') }}</textarea>

                                @error('address')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Order Notes -->
                            <div class="kc-form-group">

                                <label>
                                    Order Notes
                                    <small style="color:#999; font-weight:400;">
                                        (Optional)
                                    </small>
                                </label>

                                <textarea
                                    name="order_notes"
                                    rows="3"
                                    class="kc-form-control"
                                    placeholder="Any special instructions for your order?"
                                >{{ old('order_notes') }}</textarea>

                                @error('order_notes')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror

                            </div>

                            <button type="submit" class="kc-place-order-btn">
                                PLACE ORDER
                            </button>

                            <p class="kc-checkout-note">
                                Please review your information before placing the order.
                            </p>

                        </form>

                    </div>

                </div>

                <!-- Order Summary -->
                <div class="col-lg-5">

                    <div class="kc-checkout-card">

                        <h4 class="kc-checkout-card-title">
                            Your Order
                        </h4>

                        <!-- Product Heading -->
                        <div class="kc-order-summary-row"
                             style="padding-top:0; font-weight:700; color:#333;">

                            <span>Product</span>
                            <span>Total</span>

                        </div>

                        <!-- Products -->
                        <ul class="kc-order-list">

                            @foreach($cart as $item)

                                <li>

                                    <div class="kc-order-product-name">

                                        {{ $item['name'] }}

                                        <small>
                                            Quantity: {{ $item['quantity'] }}
                                            | SKU: {{ $item['sku'] }}
                                        </small>

                                    </div>

                                    <span class="kc-order-product-price">
                                    ৳{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </span>

                                </li>

                            @endforeach

                        </ul>

                        <!-- Subtotal -->
                        <div class="kc-order-summary-row">

                            <span>Subtotal</span>

                            <strong>
                                ৳{{ number_format($subtotal, 2) }}
                            </strong>

                        </div>

                        <!-- Delivery -->
                        <div class="kc-order-summary-row">

                            <span>Delivery Charge</span>

                            <strong>Free</strong>

                        </div>

                        <!-- Total -->
                        <div class="kc-order-summary-row kc-order-grand-total">

                            <span>Total</span>

                            <span>
                            ৳{{ number_format($subtotal, 2) }}
                        </span>

                        </div>

                        <!-- Payment Method -->
                        <div class="kc-payment-box">

                            <div class="kc-payment-title">

                                <i class="fa fa-money"></i>

                                Cash on Delivery

                                <span class="kc-cod-badge">AVAILABLE</span>

                            </div>

                            <p>
                                Pay cash directly to the delivery person when
                                your order arrives at your doorstep.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
