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

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Customer Orders</h4>

                        {{-- Order Status Filter Buttons --}}
                        <div class="mb-4">

                            <label style="display:block; font-weight:600; margin-bottom:12px;">
                                Filter by Order Status
                            </label>

                            <div style="display:flex; flex-wrap:wrap; gap:8px;">

                                {{-- All Orders --}}
                                <a href="{{ route('admin.orders.index') }}"
                                   class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">
                                    All Orders
                                </a>

                                {{-- Pending --}}
                                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                                   class="btn btn-sm {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">
                                    Pending
                                </a>

                                {{-- Processing --}}
                                <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}"
                                   class="btn btn-sm {{ request('status') == 'processing' ? 'btn-info' : 'btn-outline-secondary' }}">
                                    Processing
                                </a>

                                {{-- Shipped --}}
                                <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}"
                                   class="btn btn-sm {{ request('status') == 'shipped' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                    Shipped
                                </a>

                                {{-- Delivered --}}
                                <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}"
                                   class="btn btn-sm {{ request('status') == 'delivered' ? 'btn-success' : 'btn-outline-secondary' }}">
                                    Delivered
                                </a>

                                {{-- Cancelled --}}
                                <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}"
                                   class="btn btn-sm {{ request('status') == 'cancelled' ? 'btn-danger' : 'btn-outline-secondary' }}">
                                    Cancelled
                                </a>

                            </div>

                        </div>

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

                                        <td>
                                            {{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}
                                        </td>

                                        <td>
                                            {{ $order->order_number }}
                                        </td>

                                        <td>
                                            {{ $order->customer_name }}
                                        </td>

                                        <td>
                                            {{ $order->phone }}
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

                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $orders->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
