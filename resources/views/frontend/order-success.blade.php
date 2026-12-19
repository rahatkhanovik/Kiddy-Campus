@extends('layouts.frontend')

@section('title', 'Order Successful - Kiddy Campus')

@section('body')

    <section class="checkout spad">
        <div class="container">

            <div class="text-center mb-5">

                <div style="font-size: 65px; color: #7fad39;">
                    <i class="fa fa-check-circle"></i>
                </div>

                <h2 class="mt-3">Thank You for Your Order!</h2>

                <p class="mt-2">
                    Your order has been placed successfully.
                </p>

                <p>
                    We will contact you soon to confirm your order.
                </p>

            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card p-4">

                        <h4 class="mb-3">Order Information</h4>

                        <p>
                            <strong>Order Number:</strong>
                            {{ $order->order_number }}
                        </p>

                        <p>
                            <strong>Customer Name:</strong>
                            {{ $order->customer_name }}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            {{ $order->phone }}
                        </p>

                        <p>
                            <strong>Delivery Address:</strong>
                            {{ $order->address }}
                        </p>

                        <p>
                            <strong>Payment Method:</strong>
                            Cash on Delivery
                        </p>

                        <p>
                            <strong>Order Status:</strong>
                            {{ ucfirst($order->status) }}
                        </p>

                        <hr>

                        <h4 class="mb-3">Ordered Products</h4>

                        @foreach($order->items as $item)

                            <div class="d-flex justify-content-between mb-3">

                                <div>
                                    <strong>{{ $item->product_name }}</strong>

                                    <br>

                                    <small>
                                        SKU: {{ $item->sku }}
                                    </small>

                                    <br>

                                    <small>
                                        Quantity: {{ $item->quantity }}
                                    </small>
                                </div>

                                <div>
                                    ৳{{ number_format($item->total, 2) }}
                                </div>

                            </div>

                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between">
                            <strong>Subtotal</strong>
                            <strong>
                                ৳{{ number_format($order->subtotal, 2) }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <strong>Delivery Charge</strong>
                            <strong>
                                ৳{{ number_format($order->delivery_charge, 2) }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <h4>Total</h4>
                            <h4>
                                ৳{{ number_format($order->total, 2) }}
                            </h4>
                        </div>

                        <div class="text-center mt-4">

                            <a href="{{ route('home') }}" class="site-btn">
                                CONTINUE SHOPPING
                            </a>

                        </div>

                    </div>

                </div>
            </div>

        </div>
    </section>

@endsection
