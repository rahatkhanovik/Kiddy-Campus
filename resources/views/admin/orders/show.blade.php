@extends('layouts.app')

@section('title', 'Order Details')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex justify-content-between">

                    <h4 class="font-size-18">Order Details</h4>

                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-secondary btn-sm">
                        Back to Orders
                    </a>

                </div>
            </div>
        </div>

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

        <div class="row">

            {{-- Customer Information --}}
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Customer Information</h4>

                        <p>
                            <strong>Name:</strong>
                            {{ $order->customer_name }}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            {{ $order->phone }}
                        </p>

                        <p>
                            <strong>Email:</strong>
                            {{ $order->email ?? 'Not provided' }}
                        </p>

                        <p>
                            <strong>Address:</strong>
                            {{ $order->address }}
                        </p>

                        <p>
                            <strong>Order Notes:</strong>
                            {{ $order->order_notes ?? 'None' }}
                        </p>

                    </div>
                </div>

            </div>

            {{-- Order Information --}}
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Order Information</h4>

                        <p>
                            <strong>Order Number:</strong>
                            {{ $order->order_number }}
                        </p>

                        <p>
                            <strong>Order Date:</strong>
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </p>

                        <p>
                            <strong>Payment Method:</strong>
                            {{ strtoupper($order->payment_method) }}
                        </p>

                        <p>
                            <strong>Payment Status:</strong>
                            {{ ucfirst($order->payment_status) }}
                        </p>

                        {{-- Order Status Badge --}}
                        <p>
                            <strong>Order Status:</strong>

                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'shipped' => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger',
                                ];
                            @endphp

                            <span class="badge badge-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                {{ ucfirst($order->status) }}
                            </span>

                        </p>

                        <hr>

                        {{-- Cancelled Order Protection --}}
                        @if($order->status === 'cancelled')

                            <div class="alert alert-danger mb-0">

                                <h5>
                                    <i class="fas fa-ban"></i>
                                    Order Cancelled
                                </h5>

                                <p class="mb-0">
                                    This order has been cancelled.
                                    Its status can no longer be changed.
                                </p>

                            </div>

                        @else

                            {{-- Update Order Status --}}
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                  method="POST">

                                @csrf

                                <div class="form-group">

                                    <label>
                                        <strong>Update Order Status</strong>
                                    </label>

                                    <select name="status" class="form-control" required>

                                        <option value="pending"
                                            {{ $order->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="processing"
                                            {{ $order->status == 'processing' ? 'selected' : '' }}>
                                            Processing
                                        </option>

                                        <option value="shipped"
                                            {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                            Shipped
                                        </option>

                                        <option value="delivered"
                                            {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                            Delivered
                                        </option>

                                        <option value="cancelled"
                                            {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>

                                    </select>

                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Update Status
                                </button>

                            </form>

                        @endif

                    </div>
                </div>

            </div>

        </div>

        {{-- Ordered Products --}}
        <div class="row">

            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Ordered Products</h4>

                        <div class="table-responsive">

                            <table class="table table-bordered">

                                <thead class="thead-light">

                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>

                                </thead>

                                <tbody>

                                @forelse($order->items as $item)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $item->product_name }}</td>

                                        <td>{{ $item->sku ?? 'N/A' }}</td>

                                        <td>
                                            ৳{{ number_format($item->price, 2) }}
                                        </td>

                                        <td>{{ $item->quantity }}</td>

                                        <td>
                                            ৳{{ number_format($item->total, 2) }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No products found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- Order Total --}}
                        <div class="text-right mt-4">

                            <p>
                                <strong>Subtotal:</strong>
                                ৳{{ number_format($order->subtotal, 2) }}
                            </p>

                            <p>
                                <strong>Delivery Charge:</strong>
                                ৳{{ number_format($order->delivery_charge, 2) }}
                            </p>

                            <h4>
                                Grand Total:
                                ৳{{ number_format($order->total, 2) }}
                            </h4>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection
