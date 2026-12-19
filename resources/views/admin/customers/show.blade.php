@extends('layouts.app')

@section('title', 'Customer Details')

@section('body')

    <div class="container-fluid">

        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex justify-content-between">
                    <h4 class="font-size-18">Customer Details</h4>

                    <a href="{{ route('admin.customers.index') }}"
                       class="btn btn-secondary btn-sm">
                        Back to Customers
                    </a>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Customer Information</h4>

                        <p>
                            <strong>Name:</strong>
                            {{ $customer->customer_name }}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            {{ $customer->phone }}
                        </p>

                        <p>
                            <strong>Email:</strong>
                            {{ $customer->email ?? 'Not provided' }}
                        </p>

                        <p>
                            <strong>Address:</strong>
                            {{ $customer->address }}
                        </p>

                        <p>
                            <strong>Total Orders:</strong>
                            {{ $orders->count() }}
                        </p>

                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Order History -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Order History</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">

                                <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Order Number</th>
                                    <th>Products</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($orders as $order)
                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $order->order_number }}</td>

                                        <td>
                                            @foreach($order->items as $item)
                                                <div>
                                                    {{ $item->product_name }}
                                                    ({{ $item->quantity }})
                                                </div>
                                            @endforeach
                                        </td>

                                        <td>
                                            ৳{{ number_format($order->total, 2) }}
                                        </td>

                                        <td>
                                            {{ strtoupper($order->payment_method) }}
                                            <br>
                                            <small>
                                                {{ ucfirst($order->payment_status) }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ ucfirst($order->status) }}
                                        </td>

                                        <td>
                                            {{ $order->created_at->format('d M Y') }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                               class="btn btn-sm btn-primary">
                                                View Order
                                            </a>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            No orders found.
                                        </td>
                                    </tr>
                                @endforelse

                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
