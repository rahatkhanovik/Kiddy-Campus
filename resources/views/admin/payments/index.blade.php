@extends('layouts.app')

@section('title', 'All Payments')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">All Payments</h4>
                </div>
            </div>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Customer Payments
                        </h4>

                        {{-- Payment Method and Status Filters --}}
                        <form action="{{ route('admin.payments.index') }}"
                              method="GET"
                              class="mb-4">

                            <div class="row align-items-end">

                                {{-- Payment Method Filter --}}
                                <div class="col-md-4 mb-3">

                                    <label for="payment_method"
                                           class="font-weight-bold">
                                        Filter by Payment Method
                                    </label>

                                    <select name="payment_method"
                                            id="payment_method"
                                            class="form-control">

                                        <option value="">
                                            All Payment Methods
                                        </option>

                                        <option value="cod"
                                            {{ request('payment_method') == 'cod' ? 'selected' : '' }}>
                                            Cash on Delivery
                                        </option>

                                        <option value="bkash"
                                            {{ request('payment_method') == 'bkash' ? 'selected' : '' }}>
                                            bKash
                                        </option>

                                        <option value="nagad"
                                            {{ request('payment_method') == 'nagad' ? 'selected' : '' }}>
                                            Nagad
                                        </option>

                                        <option value="bank_transfer"
                                            {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                            Bank Transfer
                                        </option>

                                    </select>

                                </div>

                                {{-- Payment Status Filter --}}
                                <div class="col-md-4 mb-3">

                                    <label for="payment_status"
                                           class="font-weight-bold">
                                        Filter by Payment Status
                                    </label>

                                    <select name="payment_status"
                                            id="payment_status"
                                            class="form-control">

                                        <option value="">
                                            All Payment Statuses
                                        </option>

                                        <option value="pending"
                                            {{ request('payment_status') == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="paid"
                                            {{ request('payment_status') == 'paid' ? 'selected' : '' }}>
                                            Paid
                                        </option>

                                        <option value="failed"
                                            {{ request('payment_status') == 'failed' ? 'selected' : '' }}>
                                            Failed
                                        </option>

                                        <option value="refunded"
                                            {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>
                                            Refunded
                                        </option>

                                    </select>

                                </div>

                                {{-- Filter Buttons --}}
                                <div class="col-md-4 mb-3">

                                    <button type="submit"
                                            class="btn btn-primary">
                                        <i class="bx bx-filter-alt"></i>
                                        Filter
                                    </button>

                                    <a href="{{ route('admin.payments.index') }}"
                                       class="btn btn-outline-secondary">
                                        Reset
                                    </a>

                                </div>

                            </div>

                        </form>

                        {{-- Payment Table --}}
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead class="thead-light">

                                <tr>
                                    <th>#</th>
                                    <th>Order Number</th>
                                    <th>Customer Name</th>
                                    <th>Payment Method</th>
                                    <th>Transaction ID</th>
                                    <th>Total Amount</th>
                                    <th>Payment Status</th>
                                    <th>Order Date</th>
                                    <th>Action</th>
                                </tr>

                                </thead>

                                <tbody>

                                @php
                                    $paymentMethods = [
                                        'cod' => 'Cash on Delivery',
                                        'bkash' => 'bKash',
                                        'nagad' => 'Nagad',
                                        'bank_transfer' => 'Bank Transfer',
                                    ];

                                    $paymentStatusColors = [
                                        'pending' => 'warning',
                                        'paid' => 'success',
                                        'failed' => 'danger',
                                        'refunded' => 'info',
                                    ];
                                @endphp

                                @forelse($payments as $payment)

                                    <tr>

                                        {{-- Serial Number --}}
                                        <td>
                                            {{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}
                                        </td>

                                        {{-- Order Number --}}
                                        <td>
                                            {{ $payment->order_number }}
                                        </td>

                                        {{-- Customer Name --}}
                                        <td>
                                            {{ $payment->customer_name }}
                                        </td>

                                        {{-- Payment Method --}}
                                        <td>
                                            {{ $paymentMethods[$payment->payment_method] ?? $payment->payment_method }}
                                        </td>

                                        {{-- Transaction ID --}}
                                        <td>
                                            {{ $payment->payment_transaction_id ?: 'N/A' }}
                                        </td>

                                        {{-- Total Amount --}}
                                        <td>
                                            ৳{{ number_format($payment->total, 2) }}
                                        </td>

                                        {{-- Payment Status --}}
                                        <td>
                                            <span class="badge badge-{{ $paymentStatusColors[$payment->payment_status] ?? 'secondary' }}">
                                                {{ ucfirst($payment->payment_status) }}
                                            </span>
                                        </td>

                                        {{-- Order Date --}}
                                        <td>
                                            {{ $payment->created_at->format('d M Y') }}
                                        </td>

                                        {{-- Action --}}
                                        <td>
                                            <a href="{{ route('admin.payments.show', $payment->id) }}"
                                               class="btn btn-sm btn-primary">
                                                View Details
                                            </a>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No payments found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $payments->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
