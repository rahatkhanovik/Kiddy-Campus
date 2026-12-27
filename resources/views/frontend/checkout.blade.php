@extends('layouts.frontend')

@section('title', 'Checkout | Kiddy Campus')

@section('body')

    <style>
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

        .kc-profile-notice {
            background: #f5f9ef;
            border: 1px solid #e4ecd9;
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 22px;
            color: #638d32;
            font-size: 12px;
            line-height: 1.6;
        }

        .kc-profile-notice a {
            color: #638d32;
            font-weight: 700;
            text-decoration: underline;
        }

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

        /* Payment Method Selection */
        .kc-payment-options {
            margin-bottom: 25px;
        }

        .kc-payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            margin-bottom: 10px;
            cursor: pointer;
            color: #333;
            font-size: 14px;
            font-weight: 600;
        }

        .kc-payment-option input {
            accent-color: #7fad39;
        }

        .kc-payment-option:has(input:checked) {
            border-color: #7fad39;
            background: #f8faf5;
        }

        .kc-payment-details {
            background: #f8faf5;
            border: 1px solid #e4ecd9;
            padding: 18px;
            border-radius: 7px;
            margin-bottom: 22px;
        }

        .kc-payment-details p {
            font-size: 12px;
            color: #777;
            line-height: 1.7;
        }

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

                        @if($customer)
                            <div class="kc-profile-notice">
                                <i class="fa fa-check-circle"></i>
                                Your saved profile information has been loaded.
                                You can edit these details before placing your order.

                                <a href="{{ route('customer.profile') }}">
                                    Edit Profile
                                </a>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="kc-checkout-errors" role="alert"
                                 style="background:#fff1f1;border:1px solid #e74c3c;border-radius:6px;padding:15px;margin-bottom:20px;color:#c0392b;">
                                <strong>Please correct the following errors:</strong>
                                <ul style="margin:8px 0 0;padding-left:20px;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error'))
                            <div role="alert" style="background:#fff1f1;border:1px solid #e74c3c;padding:15px;margin-bottom:20px;color:#c0392b;">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('checkout.place') }}" method="POST">

                            @csrf

                            <!-- Full Name -->
                            <div class="kc-form-group">
                                <label>Full Name <span>*</span></label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    class="kc-form-control"
                                    placeholder="Enter your full name"
                                    value="{{ old('customer_name', $customer?->name) }}"
                                    required
                                >

                                @error('customer_name')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="kc-form-group">
                                <label>Phone Number <span>*</span></label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="kc-form-control"
                                    placeholder="Enter your phone number"
                                    value="{{ old('phone', $customer?->phone) }}"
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
                                    value="{{ old('email', $customer?->email) }}"
                                >

                                @error('email')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="kc-form-group">
                                <label>Delivery Address <span>*</span></label>

                                <textarea
                                    name="address"
                                    rows="4"
                                    class="kc-form-control"
                                    placeholder="Enter your complete delivery address"
                                    required
                                >{{ old('address', $customer?->address) }}</textarea>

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

                            <!-- Payment Method Selection -->
                            <div class="kc-form-group">

                                <label>Payment Method <span>*</span></label>

                                <div class="kc-payment-options">

                                    <label class="kc-payment-option">
                                        <input
                                            type="radio"
                                            name="payment_method"
                                            value="cod"
                                            {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}
                                        >
                                        Cash on Delivery
                                    </label>

                                    <label class="kc-payment-option">
                                        <input
                                            type="radio"
                                            name="payment_method"
                                            value="bkash"
                                            {{ old('payment_method') == 'bkash' ? 'checked' : '' }}
                                        >
                                        bKash
                                    </label>

                                    <label class="kc-payment-option">
                                        <input
                                            type="radio"
                                            name="payment_method"
                                            value="nagad"
                                            {{ old('payment_method') == 'nagad' ? 'checked' : '' }}
                                        >
                                        Nagad
                                    </label>

                                    <label class="kc-payment-option">
                                        <input
                                            type="radio"
                                            name="payment_method"
                                            value="bank_transfer"
                                            {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}
                                        >
                                        Bank Transfer
                                    </label>

                                </div>

                                @error('payment_method')
                                <small class="kc-field-error">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Online Payment Details -->
                            <div id="kc-online-payment-details"
                                 class="kc-payment-details"
                                 style="display:none;">

                                <p>
                                    Please complete your payment using your selected payment method.
                                    Enter the transaction information below.
                                </p>

                                <div class="kc-form-group">

                                    <label>Transaction ID <span>*</span></label>

                                    <input
                                        type="text"
                                        name="payment_transaction_id"
                                        class="kc-form-control"
                                        value="{{ old('payment_transaction_id') }}"
                                        placeholder="Enter Transaction ID"
                                    >

                                    @error('payment_transaction_id')
                                    <small class="kc-field-error">{{ $message }}</small>
                                    @enderror

                                </div>

                                <div class="kc-form-group mb-0">

                                    <label>Sender Number / Account Number <span>*</span></label>

                                    <input
                                        type="text"
                                        name="payment_sender_number"
                                        class="kc-form-control"
                                        value="{{ old('payment_sender_number') }}"
                                        placeholder="Enter sender number or account number"
                                    >

                                    @error('payment_sender_number')
                                    <small class="kc-field-error">{{ $message }}</small>
                                    @enderror

                                </div>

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

                    </div>

                </div>

            </div>

        </div>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const paymentOptions = document.querySelectorAll(
                'input[name="payment_method"]'
            );

            const paymentDetails = document.getElementById(
                'kc-online-payment-details'
            );

            const transactionInput = paymentDetails.querySelector(
                'input[name="payment_transaction_id"]'
            );
            const senderInput = paymentDetails.querySelector(
                'input[name="payment_sender_number"]'
            );

            function togglePaymentDetails() {
                const selected = document.querySelector(
                    'input[name="payment_method"]:checked'
                );

                const onlineMethods = ['bkash', 'nagad', 'bank_transfer'];
                const isOnline = selected && onlineMethods.includes(selected.value);

                paymentDetails.style.display = isOnline ? 'block' : 'none';

                [transactionInput, senderInput].forEach(function (input) {
                    input.required = Boolean(isOnline);
                    input.disabled = !isOnline;
                });
            }

            paymentOptions.forEach(function (option) {
                option.addEventListener('change', togglePaymentDetails);
            });

            togglePaymentDetails();

        });
    </script>

@endsection
