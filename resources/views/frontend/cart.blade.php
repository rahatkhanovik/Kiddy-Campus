@extends('layouts.frontend')

@section('title', 'Shopping Cart | Kiddy Campus')

@section('body')

    <style>
        /* Cart Page */
        .kc-cart-section {
            padding: 65px 0;
            background: #fafafa;
        }

        .kc-cart-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .kc-cart-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 10px;
        }

        .kc-cart-heading p {
            color: #888;
            font-size: 14px;
        }

        /* Cart Table */
        .kc-cart-table-wrapper {
            background: #fff;
            border-radius: 10px;
            border: 1px solid #eee;
            overflow-x: auto;
            margin-bottom: 30px;
        }

        .kc-cart-table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .kc-cart-table thead {
            background: #f7f8f6;
        }

        .kc-cart-table th {
            padding: 18px 15px;
            color: #333;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
        }

        .kc-cart-table td {
            padding: 20px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f1f1;
            color: #555;
            font-size: 14px;
        }

        .kc-cart-table tbody tr:last-child td {
            border-bottom: none;
        }

        .kc-cart-product {
            display: flex;
            align-items: center;
            min-width: 230px;
        }

        .kc-cart-product img {
            width: 85px;
            height: 85px;
            object-fit: contain;
            background: #fafafa;
            border-radius: 8px;
            margin-right: 15px;
            padding: 5px;
        }

        .kc-cart-product-info h6 {
            font-size: 14px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 7px;
        }

        .kc-cart-product-info small {
            color: #999;
            font-size: 12px;
        }

        .kc-cart-price {
            font-weight: 600;
            color: #555;
            white-space: nowrap;
        }

        .kc-cart-item-total {
            font-weight: 700;
            color: #7fad39;
            white-space: nowrap;
        }

        /* Quantity Update */
        .kc-quantity-form {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .kc-quantity-input {
            width: 65px;
            height: 36px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            outline: none;
            font-size: 13px;
        }

        .kc-quantity-input:focus {
            border-color: #7fad39;
        }

        .kc-update-btn {
            background: #7fad39;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 8px 11px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .kc-update-btn:hover {
            background: #68952d;
            color: #fff;
        }

        /* Remove Button */
        .kc-remove-btn {
            background: #fff1f0;
            color: #e74c3c;
            border: none;
            border-radius: 5px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .kc-remove-btn:hover {
            background: #e74c3c;
            color: #fff;
        }

        /* Cart Summary */
        .kc-cart-summary {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 25px;
        }

        .kc-cart-summary h4 {
            font-size: 20px;
            font-weight: 700;
            color: #252525;
            padding-bottom: 18px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .kc-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
            color: #666;
            font-size: 14px;
        }

        .kc-summary-row strong {
            color: #252525;
            font-weight: 700;
        }

        .kc-summary-total {
            border-top: 1px solid #eee;
            padding-top: 17px;
            margin-top: 5px;
        }

        .kc-summary-total span:last-child {
            color: #7fad39;
            font-size: 19px;
            font-weight: 700;
        }

        .kc-cart-checkout-btn {
            display: block;
            width: 100%;
            background: #7fad39;
            color: #fff;
            text-align: center;
            padding: 14px 15px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: 0.3s;
            margin-top: 22px;
        }

        .kc-cart-checkout-btn:hover {
            background: #68952d;
            color: #fff;
        }

        .kc-continue-btn {
            display: block;
            width: 100%;
            background: #f5f5f5;
            color: #555;
            text-align: center;
            padding: 13px 15px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 12px;
        }

        .kc-continue-btn:hover {
            background: #eee;
            color: #252525;
        }

        /* Empty Cart */
        .kc-empty-cart {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 65px 20px;
            text-align: center;
        }

        .kc-empty-cart-icon {
            font-size: 55px;
            color: #7fad39;
            margin-bottom: 20px;
        }

        .kc-empty-cart h3 {
            font-size: 23px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 12px;
        }

        .kc-empty-cart p {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .kc-empty-cart a {
            display: inline-block;
            background: #7fad39;
            color: #fff;
            padding: 13px 28px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .kc-empty-cart a:hover {
            background: #68952d;
            color: #fff;
        }

        @media (max-width: 767px) {
            .kc-cart-section {
                padding: 40px 0;
            }

            .kc-cart-heading h2 {
                font-size: 25px;
            }

            .kc-cart-summary {
                padding: 20px;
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
                        <h2>Shopping Cart</h2>
                        <div class="breadcrumb__option">
                            <a href="{{ route('home') }}">Home</a>
                            <span>Shopping Cart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="kc-cart-section">

        <div class="container">

            <!-- Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(count($cart) > 0)

                @php
                    $subtotal = 0;
                @endphp

                    <!-- Heading -->
                <div class="kc-cart-heading">
                    <h2>Your Shopping Cart</h2>
                    <p>Review your selected products before checkout.</p>
                </div>

                <div class="row">

                    <!-- Cart Items -->
                    <div class="col-lg-12">

                        <div class="kc-cart-table-wrapper">

                            <table class="kc-cart-table">

                                <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                                </thead>

                                <tbody>

                                @foreach($cart as $item)

                                    @php
                                        $itemTotal = $item['price'] * $item['quantity'];
                                        $subtotal += $itemTotal;
                                    @endphp

                                    <tr>

                                        <!-- Product -->
                                        <td>
                                            <div class="kc-cart-product">

                                                <img
                                                    src="{{ !empty($item['image'])
                                                        ? asset('storage/' . $item['image'])
                                                        : asset('ogani/img/product/product-1.jpg') }}"
                                                    alt="{{ $item['name'] }}"
                                                >

                                                <div class="kc-cart-product-info">
                                                    <h6>{{ $item['name'] }}</h6>
                                                    <small>SKU: {{ $item['sku'] }}</small>
                                                </div>

                                            </div>
                                        </td>

                                        <!-- Price -->
                                        <td>
                                            <span class="kc-cart-price">
                                                ৳{{ number_format($item['price'], 2) }}
                                            </span>
                                        </td>

                                        <!-- Quantity -->
                                        <td>

                                            <form action="{{ route('cart.update') }}"
                                                  method="POST"
                                                  class="kc-quantity-form">

                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="variant_id"
                                                    value="{{ $item['variant_id'] }}"
                                                >

                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    value="{{ $item['quantity'] }}"
                                                    min="1"
                                                    class="kc-quantity-input"
                                                    required
                                                >

                                                <button type="submit"
                                                        class="kc-update-btn">
                                                    Update
                                                </button>

                                            </form>

                                        </td>

                                        <!-- Total -->
                                        <td>
                                            <strong class="kc-cart-item-total">
                                                ৳{{ number_format($itemTotal, 2) }}
                                            </strong>
                                        </td>

                                        <!-- Remove -->
                                        <td>

                                            <form action="{{ route('cart.remove') }}"
                                                  method="POST">

                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="variant_id"
                                                    value="{{ $item['variant_id'] }}"
                                                >

                                                <button
                                                    type="submit"
                                                    class="kc-remove-btn"
                                                    onclick="return confirm('Are you sure you want to remove this product?')"
                                                >
                                                    Remove
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <!-- Cart Summary -->
                <div class="row justify-content-end">

                    <div class="col-lg-5 col-md-7">

                        <div class="kc-cart-summary">

                            <h4>Cart Summary</h4>

                            <div class="kc-summary-row">
                                <span>Subtotal</span>
                                <strong>
                                    ৳{{ number_format($subtotal, 2) }}
                                </strong>
                            </div>

                            <div class="kc-summary-row">
                                <span>Delivery Charge</span>
                                <strong>Calculated at Checkout</strong>
                            </div>

                            <div class="kc-summary-row kc-summary-total">
                                <span>Total</span>
                                <span>
                                ৳{{ number_format($subtotal, 2) }}
                            </span>
                            </div>

                            <a href="{{ route('checkout') }}"
                               class="kc-cart-checkout-btn">
                                PROCEED TO CHECKOUT
                            </a>

                            <a href="{{ route('shop') }}"
                               class="kc-continue-btn">
                                CONTINUE SHOPPING
                            </a>

                        </div>

                    </div>

                </div>

            @else

                <!-- Empty Cart -->
                <div class="kc-empty-cart">

                    <div class="kc-empty-cart-icon">
                        <i class="fa fa-shopping-cart"></i>
                    </div>

                    <h3>Your Shopping Cart is Empty!</h3>

                    <p>
                        You haven't added any products to your cart yet.
                        Explore our collection and find something lovely for your little ones.
                    </p>

                    <a href="{{ route('shop') }}">
                        START SHOPPING
                    </a>

                </div>

            @endif

        </div>

    </section>

@endsection
