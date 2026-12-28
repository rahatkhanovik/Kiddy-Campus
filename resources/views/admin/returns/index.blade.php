@extends('layouts.app')

@section('title', 'Return Requests')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">Return Management</h4>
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

        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Customer Return Requests
                        </h4>

                        {{-- Return Status Filter Buttons --}}
                        <div class="mb-4">

                            <label style="display:block; font-weight:600; margin-bottom:12px;">
                                Filter by Return Status
                            </label>

                            <div style="display:flex; flex-wrap:wrap; gap:8px;">

                                {{-- All Requests --}}
                                <a href="{{ route('admin.returns.index') }}"
                                   class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">
                                    All Requests
                                </a>

                                {{-- Pending --}}
                                <a href="{{ route('admin.returns.index', ['status' => 'pending']) }}"
                                   class="btn btn-sm {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">
                                    Pending
                                </a>

                                {{-- Approved --}}
                                <a href="{{ route('admin.returns.index', ['status' => 'approved']) }}"
                                   class="btn btn-sm {{ request('status') == 'approved' ? 'btn-success' : 'btn-outline-secondary' }}">
                                    Approved
                                </a>

                                {{-- Rejected --}}
                                <a href="{{ route('admin.returns.index', ['status' => 'rejected']) }}"
                                   class="btn btn-sm {{ request('status') == 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">
                                    Rejected
                                </a>

                                {{-- Completed --}}
                                <a href="{{ route('admin.returns.index', ['status' => 'completed']) }}"
                                   class="btn btn-sm {{ request('status') == 'completed' ? 'btn-info' : 'btn-outline-secondary' }}">
                                    Completed
                                </a>

                            </div>

                        </div>

                        {{-- Return Requests Table --}}
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead class="thead-light">

                                <tr>
                                    <th>#</th>
                                    <th>Order Number</th>
                                    <th>Customer Name</th>
                                    <th>Phone</th>
                                    <th>Order Total</th>
                                    <th>Return Status</th>
                                    <th>Refund Status</th>
                                    <th>Request Date</th>
                                    <th>Action</th>
                                </tr>

                                </thead>

                                <tbody>

                                @forelse($returns as $return)

                                    @php

                                        // Return Status Colors
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'rejected' => 'danger',
                                            'completed' => 'info',
                                        ];

                                        // Refund Status Colors
                                        $refundColors = [
                                            'not_required' => 'secondary',
                                            'pending' => 'warning',
                                            'approved' => 'primary',
                                            'rejected' => 'danger',
                                            'processing' => 'info',
                                            'refunded' => 'success',
                                        ];

                                        // Get Actual Refund Status
                                        // From OrderReturn Model Accessor
                                        $refundStatus = $return->effective_refund_status;

                                        // Refund Status Labels
                                        $refundLabels = [
                                            'not_required' => 'Not Required',
                                            'pending' => 'Pending',
                                            'approved' => 'Approved',
                                            'rejected' => 'Rejected',
                                            'processing' => 'Processing',
                                            'refunded' => 'Refunded',
                                        ];

                                    @endphp

                                    <tr>

                                        <td>
                                            {{ $loop->iteration + ($returns->currentPage() - 1) * $returns->perPage() }}
                                        </td>

                                        <td>
                                            {{ $return->order->order_number ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $return->user->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $return->user->phone ?? $return->order->phone ?? 'N/A' }}
                                        </td>

                                        <td>
                                            ৳{{ number_format($return->order->total ?? 0, 2) }}
                                        </td>

                                        {{-- Return Status --}}
                                        <td>

                                            <span class="badge badge-{{ $statusColors[$return->status] ?? 'secondary' }}">

                                                {{ ucfirst($return->status) }}

                                            </span>

                                        </td>

                                        {{-- Synchronized Refund Status --}}
                                        <td>

                                            <span class="badge badge-{{ $refundColors[$refundStatus] ?? 'secondary' }}">

                                                {{ $refundLabels[$refundStatus] ?? ucfirst($refundStatus ?? 'not_required') }}

                                            </span>

                                        </td>

                                        <td>
                                            {{ $return->created_at->format('d M Y') }}
                                        </td>

                                        <td>

                                            <a href="{{ route('admin.returns.show', $return->id) }}"
                                               class="btn btn-sm btn-primary">

                                                View Details

                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No return requests found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $returns->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
