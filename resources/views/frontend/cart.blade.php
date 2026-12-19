@extends('layouts.frontend')

@section('title', 'Shopping Cart | Kiddy Campus')

@section('body')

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
    <section class="shoping-cart spad">
        <div class="container">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(count($cart) > 0)

                @php
                    $subtotal = 0;
                @endphp

                <div class="row">
                    <div class="col-lg-12">

                        <div class="shoping__cart__table">

                            <table class="table">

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
                                            <div class="d-flex align-items-center">

                                                <img
                                                    src="{{ !empty($item['image'])
                                                        ? asset('storage/' . $item['image'])
                                                        : asset('ogani/img/product/product-1.jpg') }}"
                                                    alt="{{ $item['name'] }}"
                                                    style="width: 80px; height: 80px; object-fit: cover; margin-right: 15px;"
                                                >

                                                <div>
                                                    <h6>{{ $item['name'] }}</h6>
                                                    <small>SKU: {{ $item['sku'] }}</small>
                                                </div>

                                            </div>
                                        </td>

                                        <!-- Price -->
                                        <td>
                                            ৳{{ number_format($item['price'], 2) }}
                                        </td>

                                        <!-- Update Quantity -->
                                        <td>

                                            <form action="{{ route('cart.update') }}"
                                                  method="POST"
                                                  class="d-flex align-items-center">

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
                                                    style="width: 65px; padding: 5px;"
                                                    required
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-success ml-2"
                                                    title="Update Quantity"
                                                >
                                                    Update
                                                </button>

                                            </form>

                                        </td>

                                        <!-- Total -->
                                        <td>
                                            <strong>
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
                                                    class="btn btn-sm btn-danger"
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

                <!-- Cart Total -->
                <div class="row justify-content-end">

                    <div class="col-lg-4">

                        <div class="shoping__checkout">

                            <h5>Cart Total</h5>

                            <ul>

                                <li>
                                    Subtotal
                                    <span>৳{{ number_format($subtotal, 2) }}</span>
                                </li>

                                <li>
                                    Total
                                    <span>৳{{ number_format($subtotal, 2) }}</span>
                                </li>

                            </ul>

                            <a href="{{ route('checkout') }}"
                               class="primary-btn"
                               style="display: block; text-align: center; margin-bottom: 15px;">
                                PROCEED TO CHECKOUT
                            </a>

                            <a href="{{ route('shop') }}" class="primary-btn">
                                CONTINUE SHOPPING
                            </a>

                        </div>

                    </div>

                </div>

            @else

                <!-- Empty Cart -->
                <div class="text-center py-5">

                    <h3>Your Shopping Cart is Empty!</h3>

                    <p class="mt-3">
                        You haven't added any products to your cart yet.
                    </p>

                    <a href="{{ route('shop') }}" class="primary-btn mt-3">
                        START SHOPPING
                    </a>

                </div>

            @endif

        </div>
    </section>

@endsection
