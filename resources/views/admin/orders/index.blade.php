@extends('layouts.app')

@section('title', 'All Orders')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">All Orders</h4>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Customer Orders</h4>

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Order Number</th>
                                    <th>Customer Name</th>
                                    <th>Phone</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Order Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($orders as $order)

                                    <tr>
                                        <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>

                                        <td>{{ $order->order_number }}</td>

                                        <td>{{ $order->customer_name }}</td>

                                        <td>{{ $order->phone }}</td>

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
                                        </td>

                                        <td>
                                            {{ $order->created_at->format('d M Y') }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                               class="btn btn-sm btn-primary">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No orders found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                        <div class="mt-3">
                            {{ $orders->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
