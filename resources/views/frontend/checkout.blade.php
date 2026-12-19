@extends('layouts.frontend')

@section('title', 'Checkout - Kiddy Campus')

@section('body')

    <!-- Breadcrumb Section -->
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
    <section class="checkout spad">
        <div class="container">

            <div class="row">

                <!-- Customer Information -->
                <div class="col-lg-7">
                    <div class="checkout__form">

                        <h4>Billing Details</h4>

                        <form action="{{ route('checkout.place') }}" method="POST">
                            @csrf

                            <div class="checkout__input">
                                <p>Full Name <span>*</span></p>
                                <input type="text" name="customer_name"
                                       value="{{ old('customer_name') }}" required>
                                @error('customer_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="checkout__input">
                                <p>Phone Number <span>*</span></p>
                                <input type="text" name="phone"
                                       value="{{ old('phone') }}" required>
                                @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="checkout__input">
                                <p>Email Address (Optional)</p>
                                <input type="email" name="email"
                                       value="{{ old('email') }}">
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="checkout__input">
                                <p>Delivery Address <span>*</span></p>
                                <textarea name="address" rows="4"
                                          class="form-control"
                                          required>{{ old('address') }}</textarea>
                                @error('address')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="checkout__input">
                                <p>Order Notes (Optional)</p>
                                <textarea name="order_notes" rows="3"
                                          class="form-control">{{ old('order_notes') }}</textarea>
                            </div>

                            <button type="submit" class="site-btn">
                                PLACE ORDER
                            </button>

                        </form>

                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-5">
                    <div class="checkout__order">

                        <h4>Your Order</h4>

                        <div class="checkout__order__products">
                            Product <span>Total</span>
                        </div>

                        <ul>
                            @foreach($cart as $item)
                                <li>
                                    {{ $item['name'] }} × {{ $item['quantity'] }}

                                    <span>
                                    ৳{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="checkout__order__subtotal">
                            Subtotal
                            <span>৳{{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="checkout__order__subtotal">
                            Delivery Charge
                            <span>Free</span>
                        </div>

                        <div class="checkout__order__total">
                            Total
                            <span>৳{{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="checkout__input__checkbox">
                            <label>
                                Cash on Delivery (COD)
                                <input type="radio" checked disabled>
                                <span class="checkmark"></span>
                            </label>
                        </div>

                        <p>
                            Pay cash directly to the delivery person when
                            your order arrives.
                        </p>

                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection
