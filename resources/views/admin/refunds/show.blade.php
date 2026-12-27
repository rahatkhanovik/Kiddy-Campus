@extends('layouts.app')

@section('title', 'Refund Request Details')

@section('body')

    @php
        $order = $refund->order;

        $paymentMethods = [
            'cod' => 'Cash on Delivery',
            'bkash' => 'bKash',
            'nagad' => 'Nagad',
            'bank_transfer' => 'Bank Transfer',
        ];

        $refundMethods = [
            'bkash' => 'bKash',
            'nagad' => 'Nagad',
            'bank_transfer' => 'Bank Transfer',
        ];

        $refundReasons = [
            'order_cancelled' => 'Order Cancelled',
            'duplicate_payment' => 'Duplicate Payment',
            'incorrect_payment' => 'Incorrect Payment',
            'other' => 'Other',
        ];

        $refundStatusColors = [
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'processing' => 'primary',
            'refunded' => 'info',
        ];

        $paymentStatusColors = [
            'pending' => 'warning',
            'paid' => 'success',
            'failed' => 'danger',
            'refunded' => 'info',
        ];

        $orderStatusColors = [
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
        ];

        $maxRefundAmount = number_format(
            min(
                (float) $refund->requested_amount,
                (float) ($order->total ?? 0)
            ),
            2,
            '.',
            ''
        );

        $canManageRefund = $order
            && $order->status === 'cancelled'
            && $order->payment_status === 'paid'
            && is_null($refund->order_return_id);
    @endphp

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">

                <div class="page-title-box d-flex justify-content-between">

                    <h4 class="font-size-18">
                        Refund Request Details
                    </h4>

                    <a href="{{ route('admin.refunds.index') }}"
                       class="btn btn-secondary btn-sm">

                        <i class="fas fa-arrow-left"></i>
                        Back to Refund Requests

                    </a>

                </div>

            </div>
        </div>

        {{-- Success Message --}}
        @if(session('success'))

            <div class="alert alert-success">

                <i class="fas fa-check-circle"></i>

                {{ session('success') }}

            </div>

        @endif

        {{-- Error Message --}}
        @if(session('error'))

            <div class="alert alert-danger">

                <i class="fas fa-exclamation-circle"></i>

                {{ session('error') }}

            </div>

        @endif

        {{-- Validation Errors --}}
        @if($errors->any())

            <div class="alert alert-danger">

                <strong>
                    <i class="fas fa-exclamation-triangle"></i>
                    Please fix the following errors:
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <div class="row">

            {{-- Customer Information --}}
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-user"></i>
                            Customer Information

                        </h4>

                        <p>
                            <strong>Customer Name:</strong>
                            {{ $order->customer_name ?? $refund->user->name ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            {{ $order->phone ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Email:</strong>
                            {{ $order->email ?? 'Not provided' }}
                        </p>

                        <p class="mb-0">
                            <strong>Address:</strong>
                            {{ $order->address ?? 'N/A' }}
                        </p>

                    </div>
                </div>

            </div>

            {{-- Order Information --}}
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-shopping-cart"></i>
                            Order Information

                        </h4>

                        <p>
                            <strong>Order Number:</strong>
                            {{ $order->order_number ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Order Date:</strong>

                            {{ $order && $order->created_at
                                ? $order->created_at->format('d M Y, h:i A')
                                : 'N/A' }}

                        </p>

                        <p>
                            <strong>Order Status:</strong>

                            <span class="badge badge-{{ $orderStatusColors[$order->status ?? ''] ?? 'secondary' }}">

                                {{ ucfirst($order->status ?? 'N/A') }}

                            </span>

                        </p>

                        <hr>

                        <p>
                            <strong>Subtotal:</strong>
                            ৳{{ number_format($order->subtotal ?? 0, 2) }}
                        </p>

                        <p>
                            <strong>Delivery Charge:</strong>
                            ৳{{ number_format($order->delivery_charge ?? 0, 2) }}
                        </p>

                        <h4 class="mb-0">

                            <strong>Grand Total:</strong>

                            ৳{{ number_format($order->total ?? 0, 2) }}

                        </h4>

                    </div>
                </div>

            </div>

        </div>

        <div class="row">

            {{-- Payment Information --}}
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-money-bill-wave"></i>
                            Payment Information

                        </h4>

                        <p>
                            <strong>Payment Method:</strong>

                            {{ $paymentMethods[$order->payment_method ?? '']
                                ?? $order->payment_method
                                ?? 'N/A' }}

                        </p>

                        <p>
                            <strong>Transaction ID:</strong>
                            {{ $order->payment_transaction_id ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Sender Number / Account Number:</strong>
                            {{ $order->payment_sender_number ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Order Payment Amount:</strong>

                            <span class="text-success">

                                <strong>
                                    ৳{{ number_format($order->total ?? 0, 2) }}
                                </strong>

                            </span>

                        </p>

                        <p>
                            <strong>Payment Status:</strong>

                            <span class="badge badge-{{ $paymentStatusColors[$order->payment_status ?? ''] ?? 'secondary' }}">

                                {{ ucfirst($order->payment_status ?? 'N/A') }}

                            </span>

                        </p>

                        <p class="mb-0">

                            <strong>Payment Verified At:</strong>

                            @if($order && $order->payment_verified_at)

                                {{ $order->payment_verified_at->format('d M Y, h:i A') }}

                            @else

                                <span class="text-muted">
                                    Not verified yet
                                </span>

                            @endif

                        </p>

                    </div>
                </div>

            </div>

            {{-- Refund Information --}}
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-money-check-alt"></i>
                            Refund Information

                        </h4>

                        <p>
                            <strong>Refund ID:</strong>
                            #{{ $refund->id }}
                        </p>

                        <p>
                            <strong>Requested Amount:</strong>

                            <strong class="text-primary">
                                ৳{{ number_format($refund->requested_amount, 2) }}
                            </strong>

                        </p>

                        <p>
                            <strong>Approved Amount:</strong>

                            @if($refund->approved_amount !== null)

                                <strong class="text-success">
                                    ৳{{ number_format($refund->approved_amount, 2) }}
                                </strong>

                            @else

                                <span class="text-muted">
                                    Not approved yet
                                </span>

                            @endif

                        </p>

                        <p>
                            <strong>Refund Method:</strong>

                            {{ $refundMethods[$refund->refund_method]
                                ?? $refund->refund_method }}

                        </p>

                        <p>
                            <strong>Refund Account Number:</strong>
                        </p>

                        <div class="alert alert-light"
                             style="white-space: pre-line;">{{ $refund->refund_account ?: 'N/A' }}</div>

                        <p class="mb-0">

                            <strong>Refunded At:</strong>

                            @if($refund->refunded_at)

                                {{ $refund->refunded_at->format('d M Y, h:i A') }}

                            @else

                                <span class="text-muted">
                                    Not refunded yet
                                </span>

                            @endif

                        </p>

                    </div>
                </div>

            </div>

        </div>

        {{-- Refund Request Information --}}
        <div class="row">

            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-file-alt"></i>
                            Refund Request Information

                        </h4>

                        <p>
                            <strong>Request ID:</strong>
                            #{{ $refund->id }}
                        </p>

                        <p>
                            <strong>Order Number:</strong>
                            {{ $order->order_number ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Request Date:</strong>
                            {{ $refund->created_at->format('d M Y, h:i A') }}
                        </p>

                        <p>
                            <strong>Refund Status:</strong>

                            <span class="badge badge-{{ $refundStatusColors[$refund->status] ?? 'secondary' }}">

                                {{ ucfirst($refund->status) }}

                            </span>

                        </p>

                        <p>
                            <strong>Refund Reason:</strong>
                        </p>

                        <div class="alert alert-light">

                            {{ $refundReasons[$refund->reason]
                                ?? $refund->reason }}

                        </div>

                        <p>
                            <strong>Additional Customer Note:</strong>
                        </p>

                        <div class="alert alert-light"
                             style="white-space: pre-line;">{{ $refund->customer_note ?: 'No additional note provided.' }}</div>

                        @if($refund->admin_note)

                            <p>
                                <strong>Previous Admin Note:</strong>
                            </p>

                            <div class="alert alert-info"
                                 style="white-space: pre-line;">{{ $refund->admin_note }}</div>

                        @endif

                    </div>
                </div>

            </div>

        </div>

        {{-- Refund Management --}}
        <div class="row">

            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-edit"></i>
                            Refund Management

                        </h4>

                        <p>

                            <strong>Current Refund Status:</strong>

                            <span class="badge badge-{{ $refundStatusColors[$refund->status] ?? 'secondary' }}">

                                {{ ucfirst($refund->status) }}

                            </span>

                        </p>

                        @if(in_array($refund->status, ['refunded', 'rejected']))

                            <div class="alert alert-secondary mb-0">

                                <i class="fas fa-lock"></i>

                                This refund request is already
                                <strong>{{ ucfirst($refund->status) }}</strong>.

                                Its status can no longer be changed.

                            </div>

                        @elseif(!$canManageRefund)

                            <div class="alert alert-warning mb-0">

                                <i class="fas fa-exclamation-triangle"></i>

                                This refund request cannot be updated.

                                Standalone refunds require a cancelled order
                                with a Paid payment status.

                            </div>

                        @elseif($refund->status === 'pending')

                            <div class="alert alert-warning">

                                <i class="fas fa-info-circle"></i>

                                Please verify the original payment,
                                refund reason, amount and customer account
                                before approving this request.

                            </div>

                            <hr>

                            {{-- Approve Refund --}}
                            <h5 class="mb-3">

                                <i class="fas fa-check-circle text-success"></i>
                                Approve Refund

                            </h5>

                            <form action="{{ route('admin.refunds.updateStatus', $refund->id) }}"
                                  method="POST">

                                @csrf

                                <input type="hidden"
                                       name="status"
                                       value="approved">

                                <div class="form-group">

                                    <label for="approved_amount">

                                        <strong>Approved Refund Amount (৳)</strong>

                                    </label>

                                    <input type="number"
                                           name="approved_amount"
                                           id="approved_amount"
                                           class="form-control"
                                           step="0.01"
                                           min="0.01"
                                           max="{{ $maxRefundAmount }}"
                                           value="{{ old('approved_amount') }}"
                                           placeholder="Enter approved refund amount"
                                           required>

                                    <small class="text-muted">

                                        Requested Amount:
                                        ৳{{ number_format($refund->requested_amount, 2) }}

                                        |

                                        Order Total:
                                        ৳{{ number_format($order->total, 2) }}

                                    </small>

                                </div>

                                <div class="form-group">

                                    <label for="approve_admin_note">

                                        <strong>Admin Note (Optional)</strong>

                                    </label>

                                    <textarea name="admin_note"
                                              id="approve_admin_note"
                                              class="form-control"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Write refund approval notes here..."></textarea>

                                    <small class="text-muted">

                                        This note will be visible to the customer.

                                    </small>

                                </div>

                                <button type="submit"
                                        class="btn btn-success"
                                        onclick="return confirm('Are you sure you want to approve this refund request?')">

                                    <i class="fas fa-check-circle"></i>
                                    Approve Refund

                                </button>

                            </form>

                            <hr class="mt-4 mb-4">

                            {{-- Reject Refund --}}
                            <h5 class="mb-3">

                                <i class="fas fa-times-circle text-danger"></i>
                                Reject Refund

                            </h5>

                            <form action="{{ route('admin.refunds.updateStatus', $refund->id) }}"
                                  method="POST">

                                @csrf

                                <input type="hidden"
                                       name="status"
                                       value="rejected">

                                <div class="form-group">

                                    <label for="reject_admin_note">

                                        <strong>Rejection Reason</strong>

                                    </label>

                                    <textarea name="admin_note"
                                              id="reject_admin_note"
                                              class="form-control"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Explain why this refund request is being rejected..."
                                              required></textarea>

                                    <small class="text-muted">

                                        The customer will be able to see this reason.

                                    </small>

                                </div>

                                <button type="submit"
                                        class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to reject this refund request?')">

                                    <i class="fas fa-times-circle"></i>
                                    Reject Refund

                                </button>

                            </form>

                        @elseif($refund->status === 'approved')

                            <div class="alert alert-success">

                                <i class="fas fa-check-circle"></i>

                                This refund request has been approved.

                                You can now move it to Processing.

                            </div>

                            <p>

                                <strong>Approved Refund Amount:</strong>

                                <strong class="text-success">
                                    ৳{{ number_format($refund->approved_amount, 2) }}
                                </strong>

                            </p>

                            <hr>

                            <h5 class="mb-3">

                                Move to Processing

                            </h5>

                            <form action="{{ route('admin.refunds.updateStatus', $refund->id) }}"
                                  method="POST">

                                @csrf

                                <input type="hidden"
                                       name="status"
                                       value="processing">

                                <div class="form-group">

                                    <label for="processing_admin_note">

                                        <strong>Admin Note (Optional)</strong>

                                    </label>

                                    <textarea name="admin_note"
                                              id="processing_admin_note"
                                              class="form-control"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Write processing notes here..."></textarea>

                                    <small class="text-muted">

                                        This note will be visible to the customer.

                                    </small>

                                </div>

                                <button type="submit"
                                        class="btn btn-primary"
                                        onclick="return confirm('Move this refund request to Processing?')">

                                    <i class="fas fa-spinner"></i>
                                    Mark as Processing

                                </button>

                            </form>

                        @elseif($refund->status === 'processing')

                            <div class="alert alert-warning">

                                <i class="fas fa-exclamation-triangle"></i>

                                This refund is currently being processed.

                                Please transfer the approved amount to the
                                customer's specified refund account manually.

                            </div>

                            <p>

                                <strong>Amount to Refund:</strong>

                                <strong class="text-success">
                                    ৳{{ number_format($refund->approved_amount, 2) }}
                                </strong>

                            </p>

                            <p>

                                <strong>Refund Method:</strong>

                                {{ $refundMethods[$refund->refund_method]
                                    ?? $refund->refund_method }}

                            </p>

                            <p>

                                <strong>Refund Account:</strong>

                                <span style="white-space: pre-line;">{{ $refund->refund_account }}</span>

                            </p>

                            <hr>

                            <h5 class="mb-3">

                                Complete Refund

                            </h5>

                            <form action="{{ route('admin.refunds.updateStatus', $refund->id) }}"
                                  method="POST">

                                @csrf

                                <input type="hidden"
                                       name="status"
                                       value="refunded">

                                <div class="form-group">

                                    <label for="refunded_admin_note">

                                        <strong>Admin Note (Optional)</strong>

                                    </label>

                                    <textarea name="admin_note"
                                              id="refunded_admin_note"
                                              class="form-control"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Write refund completion notes here..."></textarea>

                                    <small class="text-muted">

                                        Example: Refund successfully transferred
                                        to the customer's bKash account.

                                        This note will be visible to the customer.

                                    </small>

                                </div>

                                <button type="submit"
                                        class="btn btn-success"
                                        onclick="return confirm('Have you already transferred the refund amount to the customer? This action cannot be reversed.')">

                                    <i class="fas fa-check-circle"></i>
                                    Mark as Refunded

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

                        <h4 class="card-title mb-4">

                            <i class="fas fa-box"></i>
                            Ordered Products

                        </h4>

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

                                @forelse($order->items ?? [] as $item)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $item->product_name }}</td>

                                        <td>{{ $item->sku ?: 'N/A' }}</td>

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

                                        <td colspan="6"
                                            class="text-center">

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

                                ৳{{ number_format($order->subtotal ?? 0, 2) }}

                            </p>

                            <p>

                                <strong>Delivery Charge:</strong>

                                ৳{{ number_format($order->delivery_charge ?? 0, 2) }}

                            </p>

                            <h4>

                                Grand Total:

                                ৳{{ number_format($order->total ?? 0, 2) }}

                            </h4>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection
