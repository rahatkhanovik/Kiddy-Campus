@extends('layouts.app')

@section('title', 'All Refund Requests')

@section('body')

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">
                        All Refund Requests
                    </h4>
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
                            Customer Refund Requests
                        </h4>


                        {{-- ================================= --}}
                        {{-- Search and Filter Form --}}
                        {{-- ================================= --}}

                        <form action="{{ route('admin.refunds.index') }}"
                              method="GET"
                              class="mb-4">

                            <div class="row align-items-end">

                                {{-- Search --}}
                                <div class="col-md-4 mb-3">

                                    <label for="search"
                                           class="font-weight-bold">
                                        Search Refund Request
                                    </label>

                                    <input type="text"
                                           name="search"
                                           id="search"
                                           class="form-control"
                                           placeholder="Order Number, Customer or Refund ID"
                                           value="{{ request('search') }}"
                                           maxlength="100">

                                </div>


                                {{-- Refund Status Filter --}}
                                <div class="col-md-3 mb-3">

                                    <label for="status"
                                           class="font-weight-bold">
                                        Filter by Refund Status
                                    </label>

                                    <select name="status"
                                            id="status"
                                            class="form-control">

                                        <option value="">
                                            All Refund Statuses
                                        </option>

                                        <option value="pending"
                                            {{ request('status') == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="approved"
                                            {{ request('status') == 'approved' ? 'selected' : '' }}>
                                            Approved
                                        </option>

                                        <option value="rejected"
                                            {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                            Rejected
                                        </option>

                                        <option value="processing"
                                            {{ request('status') == 'processing' ? 'selected' : '' }}>
                                            Processing
                                        </option>

                                        <option value="refunded"
                                            {{ request('status') == 'refunded' ? 'selected' : '' }}>
                                            Refunded
                                        </option>

                                    </select>

                                </div>


                                {{-- Refund Method Filter --}}
                                <div class="col-md-3 mb-3">

                                    <label for="refund_method"
                                           class="font-weight-bold">
                                        Filter by Refund Method
                                    </label>

                                    <select name="refund_method"
                                            id="refund_method"
                                            class="form-control">

                                        <option value="">
                                            All Refund Methods
                                        </option>

                                        <option value="bkash"
                                            {{ request('refund_method') == 'bkash' ? 'selected' : '' }}>
                                            bKash
                                        </option>

                                        <option value="nagad"
                                            {{ request('refund_method') == 'nagad' ? 'selected' : '' }}>
                                            Nagad
                                        </option>

                                        <option value="bank_transfer"
                                            {{ request('refund_method') == 'bank_transfer' ? 'selected' : '' }}>
                                            Bank Transfer
                                        </option>

                                    </select>

                                </div>


                                {{-- Filter Buttons --}}
                                <div class="col-md-2 mb-3">

                                    <button type="submit"
                                            class="btn btn-primary">
                                        <i class="bx bx-filter-alt"></i>
                                        Filter
                                    </button>

                                    <a href="{{ route('admin.refunds.index') }}"
                                       class="btn btn-outline-secondary">
                                        Reset
                                    </a>

                                </div>

                            </div>

                        </form>


                        {{-- ================================= --}}
                        {{-- Refund Requests Table --}}
                        {{-- ================================= --}}

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead class="thead-light">

                                <tr>
                                    <th>Refund ID</th>
                                    <th>Order Number</th>
                                    <th>Customer Name</th>
                                    <th>Requested Amount</th>
                                    <th>Approved Amount</th>
                                    <th>Refund Method</th>
                                    <th>Refund Status</th>
                                    <th>Request Date</th>
                                    <th>Action</th>
                                </tr>

                                </thead>

                                <tbody>

                                @php

                                    $refundMethods = [
                                        'bkash' => 'bKash',
                                        'nagad' => 'Nagad',
                                        'bank_transfer' => 'Bank Transfer',
                                    ];

                                    $refundStatusColors = [
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'processing' => 'primary',
                                        'refunded' => 'info',
                                    ];

                                @endphp


                                @forelse($refunds as $refund)

                                    <tr>

                                        {{-- Refund ID --}}
                                        <td>
                                            <strong>
                                                #{{ $refund->id }}
                                            </strong>
                                        </td>


                                        {{-- Order Number --}}
                                        <td>
                                            {{ $refund->order->order_number ?? 'N/A' }}
                                        </td>


                                        {{-- Customer Name --}}
                                        <td>
                                            {{ $refund->order->customer_name ?? 'N/A' }}
                                        </td>


                                        {{-- Requested Amount --}}
                                        <td>
                                            ৳{{ number_format($refund->requested_amount, 2) }}
                                        </td>


                                        {{-- Approved Amount --}}
                                        <td>

                                            @if($refund->approved_amount !== null)

                                                ৳{{ number_format($refund->approved_amount, 2) }}

                                            @else

                                                <span class="text-muted">
                                                    Not Approved
                                                </span>

                                            @endif

                                        </td>


                                        {{-- Refund Method --}}
                                        <td>
                                            {{ $refundMethods[$refund->refund_method] ?? $refund->refund_method }}
                                        </td>


                                        {{-- Refund Status --}}
                                        <td>

                                            <span class="badge badge-{{ $refundStatusColors[$refund->status] ?? 'secondary' }}">

                                                {{ ucfirst($refund->status) }}

                                            </span>

                                        </td>


                                        {{-- Request Date --}}
                                        <td>
                                            {{ $refund->created_at->format('d M Y') }}
                                        </td>


                                        {{-- Action --}}
                                        <td>

                                            <a href="{{ route('admin.refunds.show', $refund->id) }}"
                                               class="btn btn-sm btn-primary">

                                                <i class="bx bx-show"></i>
                                                View Details

                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9"
                                            class="text-center">

                                            No refund requests found.

                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>


                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $refunds->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
