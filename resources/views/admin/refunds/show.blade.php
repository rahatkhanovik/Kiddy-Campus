@extends('layouts.app')

@section('title', 'Refund Request Details')

@section('body')

    @php
        $order = $refund->order;
        $returnRequest = $refund->orderReturn;

        $isReturnRefund = $refund->order_return_id !== null;
        $isStandaloneRefund = !$isReturnRefund;

        $refundType = $isReturnRefund
            ? 'Return-Based Refund'
            : 'Standalone Refund';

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
            'product_return' => 'Product Return',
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

        $returnStatusColors = [
            'pending' => 'warning',
            'approved' => 'primary',
            'rejected' => 'danger',
            'completed' => 'success',
        ];

        /*
        |--------------------------------------------------------------------------
        | Unified Refund Balance
        |--------------------------------------------------------------------------
        */

        $refundBalance = $order
            ? $order->getRefundBalanceSummary()
            : [
                'paid_amount' => '0.00',
                'total_refunded' => '0.00',
                'remaining_refundable' => '0.00',
                'fully_refunded' => false,
            ];

        $originalPaidAmount = $refundBalance['paid_amount'];

        $totalRefundedAmount = $refundBalance['total_refunded'];

        $remainingRefundableAmount =
            $refundBalance['remaining_refundable'];

        $isFullyRefunded = $refundBalance['fully_refunded'];

        /*
        |--------------------------------------------------------------------------
        | Other Active Refund Requests
        |--------------------------------------------------------------------------
        */

        $otherActiveRefunds = $order
            ? $order->orderRefunds()
                ->where('id', '!=', $refund->id)
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'processing',
                ])
                ->orderBy('id')
                ->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | Active Legacy Return Refunds
        |--------------------------------------------------------------------------
        */

        $activeLegacyReturns = $order
            ? \App\Models\OrderReturn::query()
                ->where('order_id', $order->id)
                ->whereIn('refund_status', [
                    'pending',
                    'processing',
                ])
                ->orderBy('id')
                ->get()
            : collect();

        $hasOtherActiveRefund =
            $otherActiveRefunds->isNotEmpty();

        $hasActiveLegacyRefund =
            $activeLegacyReturns->isNotEmpty();

        $hasRefundConflict =
            $hasOtherActiveRefund || $hasActiveLegacyRefund;

        /*
        |--------------------------------------------------------------------------
        | Return Relationship Validation
        |--------------------------------------------------------------------------
        */

        $validReturnRelationship = $isReturnRefund
            && $order
            && $returnRequest
            && (string) $returnRequest->order_id
                === (string) $order->id
            && (string) $returnRequest->user_id
                === (string) $refund->user_id;

        $isCompletedReturn = $validReturnRelationship
            && $returnRequest->status === 'completed';

        $hasCompletedLegacyReturnRefund =
            $validReturnRelationship
            && $returnRequest->refund_status === 'refunded';

        /*
        |--------------------------------------------------------------------------
        | Amount Calculation
        |--------------------------------------------------------------------------
        */

        $toPaisa = static function ($amount): int {
            $parts = explode('.', (string) ($amount ?? '0'));

            return ((int) $parts[0] * 100)
                + (int) str_pad(
                    substr($parts[1] ?? '', 0, 2),
                    2,
                    '0'
                );
        };

        $requestedPaisa =
            $toPaisa($refund->requested_amount);

        $remainingPaisa =
            $toPaisa($remainingRefundableAmount);

        $approvedPaisa =
            $toPaisa($refund->approved_amount);

        $maxPaisa = max(
            0,
            min($requestedPaisa, $remainingPaisa)
        );

        $maxRefundAmount = sprintf(
            '%d.%02d',
            intdiv($maxPaisa, 100),
            $maxPaisa % 100
        );

        $hasRefundableBalance =
            $remainingPaisa > 0 && $requestedPaisa > 0;

        $approvedAmountWithinBalance =
            $approvedPaisa > 0
            && $approvedPaisa <= $remainingPaisa
            && $approvedPaisa <= $requestedPaisa;

        /*
        |--------------------------------------------------------------------------
        | Refund Eligibility
        |--------------------------------------------------------------------------
        */

        $eligibleStandaloneRefund =
            $isStandaloneRefund
            && $order
            && $order->status === 'cancelled';

        $eligibleReturnRefund =
            $isReturnRefund
            && $order
            && $order->status === 'delivered'
            && $isCompletedReturn;

        $validRefundWorkflow =
            $eligibleStandaloneRefund
            || $eligibleReturnRefund;

        // Paid status is required for approval,
        // processing and completion.
        $canManageRefund =
            $validRefundWorkflow
            && $order->payment_status === 'paid';

        // Match the backend's rejection rule:
        // pending requests may be rejected even if unpaid.
        $canRejectRefund =
            $validRefundWorkflow
            && $refund->status === 'pending';

        // UI safety protection for existing legacy refunds.
        $canProcessRefund =
            $canManageRefund
            && !$hasRefundConflict
            && !$hasCompletedLegacyReturnRefund;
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


        {{-- Refund Type --}}
        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-exchange-alt"></i>
                            Refund Workflow Information

                        </h4>

                        <p>

                            <strong>Refund Type:</strong>

                            <span class="badge badge-{{ $isReturnRefund ? 'primary' : 'info' }}">

                                {{ $refundType }}

                            </span>

                        </p>

                        <p>

                            <strong>Refund ID:</strong>
                            #{{ $refund->id }}

                        </p>

                        <p>

                            <strong>Order Number:</strong>
                            {{ $order->order_number ?? 'N/A' }}

                        </p>

                        @if($isReturnRefund)

                            <hr>

                            <h5 class="mb-3">

                                <i class="fas fa-box"></i>
                                Related Return Information

                            </h5>

                            <p>

                                <strong>Return ID:</strong>

                                #{{ $refund->order_return_id }}

                            </p>

                            @if($validReturnRelationship)

                                <p>

                                    <strong>Return Status:</strong>

                                    <span class="badge badge-{{ $returnStatusColors[$returnRequest->status] ?? 'secondary' }}">

                                        {{ ucfirst($returnRequest->status) }}

                                    </span>

                                </p>

                                <p>

                                    <strong>Legacy Refund Status:</strong>

                                    <span class="badge badge-{{ $refundStatusColors[$returnRequest->refund_status] ?? 'secondary' }}">

                                        {{ ucfirst(str_replace('_', ' ', $returnRequest->refund_status)) }}

                                    </span>

                                </p>

                                <a href="{{ route('admin.returns.show', $returnRequest->id) }}"
                                   class="btn btn-info btn-sm">

                                    <i class="fas fa-eye"></i>
                                    View Return Details

                                </a>

                                @if($isCompletedReturn)

                                    <div class="alert alert-success mt-3 mb-0">

                                        <i class="fas fa-check-circle"></i>

                                        The related return has been completed.

                                    </div>

                                @else

                                    <div class="alert alert-warning mt-3 mb-0">

                                        This return must be completed before
                                        the refund can be processed.

                                    </div>

                                @endif

                            @else

                                <div class="alert alert-danger mt-3 mb-0">

                                    <i class="fas fa-exclamation-triangle"></i>

                                    The related return could not be verified.
                                    Refund processing is unavailable.

                                </div>

                            @endif

                        @else

                            <div class="alert alert-info mt-3 mb-0">

                                This is a standalone refund request
                                associated with a cancelled order.

                            </div>

                        @endif

                    </div>

                </div>

            </div>
        </div>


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

                            <strong class="text-success">

                                ৳{{ number_format($order->total ?? 0, 2) }}

                            </strong>

                        </p>

                        <hr>

                        <h5 class="mb-3">

                            Unified Order Refund Balance

                        </h5>

                        <p>

                            <strong>Original Paid Amount:</strong>

                            ৳{{ number_format((float) $originalPaidAmount, 2) }}

                        </p>

                        <p>

                            <strong>Total Refunded Amount (Completed):</strong>

                            <strong class="text-success">

                                ৳{{ number_format((float) $totalRefundedAmount, 2) }}

                            </strong>

                        </p>

                        <p>

                            <strong>Remaining Refundable Amount:</strong>

                            <strong class="text-primary">

                                ৳{{ number_format((float) $remainingRefundableAmount, 2) }}

                            </strong>

                        </p>

                        @if($isFullyRefunded)

                            <span class="badge badge-success">

                                Fully Refunded

                            </span>

                        @elseif($toPaisa($totalRefundedAmount) > 0)

                            <span class="badge badge-warning">

                                Partially Refunded

                            </span>

                        @else

                            <span class="badge badge-secondary">

                                No Completed Refund

                            </span>

                        @endif

                        <p class="small text-muted mt-2">

                            Completed Standalone Refunds, Return-Based Refunds
                            and eligible completed Legacy Return Refunds
                            are included according to the Order model.
                            Active and rejected requests are not deducted.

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

                            <strong>Refund Type:</strong>
                            {{ $refundType }}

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


        {{-- Refund Conflict and Approval Limit --}}
        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-exclamation-triangle"></i>
                            Refund Conflict &amp; Approval Limit

                        </h4>

                        <p>

                            <strong>Current Requested Amount:</strong>

                            ৳{{ number_format($refund->requested_amount, 2) }}

                        </p>

                        <p>

                            <strong>Current Remaining Refundable Amount:</strong>

                            ৳{{ number_format((float) $remainingRefundableAmount, 2) }}

                        </p>

                        <p>

                            <strong>Maximum Approvable Amount:</strong>

                            <strong class="text-primary">

                                ৳{{ number_format((float) $maxRefundAmount, 2) }}

                            </strong>

                        </p>


                        @if($hasCompletedLegacyReturnRefund)

                            <div class="alert alert-danger">

                                <strong>

                                    Completed Legacy Refund Detected

                                </strong>

                                <p class="mt-2 mb-0">

                                    The related return already contains a
                                    completed legacy refund record.
                                    Do not approve or transfer another refund
                                    until the records have been reviewed.

                                </p>

                            </div>

                        @endif


                        @if($hasRefundConflict)

                            <div class="alert alert-warning">

                                <strong>

                                    Active Refund Conflict Detected

                                </strong>

                                <p class="mt-2 mb-0">

                                    Another active refund exists for this order.
                                    Approval, processing and completion controls
                                    are hidden until the conflict is resolved.
                                    Eligible pending requests can still be rejected.

                                </p>

                            </div>


                            @if($hasOtherActiveRefund)

                                <h5 class="mt-3">

                                    Other Active Refund Requests

                                </h5>

                                <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead class="thead-light">

                                        <tr>

                                            <th>Refund ID</th>
                                            <th>Workflow</th>
                                            <th>Requested</th>
                                            <th>Approved</th>
                                            <th>Status</th>
                                            <th>Action</th>

                                        </tr>

                                        </thead>

                                        <tbody>

                                        @foreach($otherActiveRefunds as $otherRefund)

                                            <tr>

                                                <td>

                                                    #{{ $otherRefund->id }}

                                                </td>

                                                <td>

                                                    {{ $otherRefund->order_return_id !== null
                                                        ? 'Return-Based Refund'
                                                        : 'Standalone Refund' }}

                                                </td>

                                                <td>

                                                    ৳{{ number_format($otherRefund->requested_amount, 2) }}

                                                </td>

                                                <td>

                                                    @if($otherRefund->approved_amount !== null)

                                                        ৳{{ number_format($otherRefund->approved_amount, 2) }}

                                                    @else

                                                        —

                                                    @endif

                                                </td>

                                                <td>

                                                        <span class="badge badge-{{ $refundStatusColors[$otherRefund->status] ?? 'secondary' }}">

                                                            {{ ucfirst($otherRefund->status) }}

                                                        </span>

                                                </td>

                                                <td>

                                                    <a href="{{ route('admin.refunds.show', $otherRefund->id) }}"
                                                       class="btn btn-info btn-sm">

                                                        View

                                                    </a>

                                                </td>

                                            </tr>

                                        @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            @endif


                            @if($hasActiveLegacyRefund)

                                <h5 class="mt-4">

                                    Active Legacy Return Refunds

                                </h5>

                                <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead class="thead-light">

                                        <tr>

                                            <th>Return ID</th>
                                            <th>Return Status</th>
                                            <th>Legacy Refund Status</th>
                                            <th>Legacy Refund Amount</th>
                                            <th>Action</th>

                                        </tr>

                                        </thead>

                                        <tbody>

                                        @foreach($activeLegacyReturns as $legacyReturn)

                                            <tr>

                                                <td>

                                                    #{{ $legacyReturn->id }}

                                                </td>

                                                <td>

                                                    {{ ucfirst($legacyReturn->status) }}

                                                </td>

                                                <td>

                                                        <span class="badge badge-{{ $refundStatusColors[$legacyReturn->refund_status] ?? 'secondary' }}">

                                                            {{ ucfirst($legacyReturn->refund_status) }}

                                                        </span>

                                                </td>

                                                <td>

                                                    @if($legacyReturn->refund_amount !== null)

                                                        ৳{{ number_format($legacyReturn->refund_amount, 2) }}

                                                    @else

                                                        Not specified

                                                    @endif

                                                </td>

                                                <td>

                                                    <a href="{{ route('admin.returns.show', $legacyReturn->id) }}"
                                                       class="btn btn-info btn-sm">

                                                        View Return

                                                    </a>

                                                </td>

                                            </tr>

                                        @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            @endif

                            <p class="text-muted mb-0">

                                Review the related refund records and verify
                                whether any money has already been transferred
                                before resolving the conflict.

                            </p>

                        @else

                            <div class="alert alert-success mb-0">

                                <i class="fas fa-check-circle"></i>

                                No other active refund request was found
                                for this order.

                            </div>

                        @endif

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

                            <strong>Refund Type:</strong>
                            {{ $refundType }}

                        </p>

                        <p>

                            <strong>Order Number:</strong>
                            {{ $order->order_number ?? 'N/A' }}

                        </p>

                        @if($isReturnRefund)

                            <p>

                                <strong>Related Return ID:</strong>

                                #{{ $refund->order_return_id }}

                            </p>

                        @endif

                        <p>

                            <strong>Request Date:</strong>

                            {{ $refund->created_at
                                ? $refund->created_at->format('d M Y, h:i A')
                                : 'N/A' }}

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

                            {{ $refundReasons[$refund->reason] ?? $refund->reason }}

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

                            <strong>Refund Type:</strong>
                            {{ $refundType }}

                        </p>

                        <p>

                            <strong>Current Refund Status:</strong>

                            <span class="badge badge-{{ $refundStatusColors[$refund->status] ?? 'secondary' }}">

                                {{ ucfirst($refund->status) }}

                            </span>

                        </p>


                        {{-- Terminal Statuses --}}
                        @if(in_array($refund->status, ['refunded', 'rejected'], true))

                            <div class="alert alert-secondary mb-0">

                                <i class="fas fa-lock"></i>

                                This refund request is already

                                <strong>{{ ucfirst($refund->status) }}</strong>.

                                Its status can no longer be changed.

                            </div>


                            {{-- Invalid Refund Workflow --}}
                        @elseif(!$validRefundWorkflow)

                            <div class="alert alert-warning mb-0">

                                <i class="fas fa-exclamation-triangle"></i>

                                This refund request cannot be updated
                                through Refund Management.

                                <hr>

                                <strong>Standalone Refund Requirements:</strong>

                                <ul>

                                    <li>Order must be cancelled.</li>

                                </ul>

                                <strong>Return-Based Refund Requirements:</strong>

                                <ul class="mb-0">

                                    <li>Order must be delivered.</li>

                                    <li>Related return must be valid.</li>

                                    <li>Related return must be completed.</li>

                                </ul>

                            </div>


                            {{-- Pending Refund --}}
                        @elseif($refund->status === 'pending')

                            @if($hasRefundConflict)

                                <div class="alert alert-warning">

                                    <i class="fas fa-exclamation-triangle"></i>

                                    Approval is unavailable because another
                                    active refund exists.

                                    Review the Refund Conflict section above.

                                    You can still reject this pending request
                                    after reviewing it.

                                </div>

                            @elseif($hasCompletedLegacyReturnRefund)

                                <div class="alert alert-danger">

                                    A completed legacy return refund exists.

                                    Approval is unavailable until the records
                                    have been reviewed.

                                </div>

                            @elseif(!$canManageRefund)

                                <div class="alert alert-warning">

                                    Only paid orders can be approved
                                    for a refund.

                                </div>

                            @else

                                <div class="alert alert-warning">

                                    <i class="fas fa-info-circle"></i>

                                    Please verify the original payment,
                                    refund reason, amount and customer account
                                    before approving this request.

                                </div>

                            @endif

                            <hr>


                            {{-- Approve Refund --}}
                            @if($hasRefundableBalance && $canProcessRefund)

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

                                            <strong>

                                                Approved Refund Amount (৳)

                                            </strong>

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

                                            Remaining Refundable Amount:

                                            ৳{{ number_format((float) $remainingRefundableAmount, 2) }}

                                            |

                                            Maximum Approvable Amount:

                                            ৳{{ number_format((float) $maxRefundAmount, 2) }}

                                        </small>

                                    </div>

                                    <div class="form-group">

                                        <label for="approve_admin_note">

                                            <strong>

                                                Admin Note (Optional)

                                            </strong>

                                        </label>

                                        <textarea name="admin_note"
                                                  id="approve_admin_note"
                                                  class="form-control"
                                                  rows="3"
                                                  maxlength="2000"
                                                  placeholder="Write refund approval notes here..."></textarea>

                                        <small class="text-muted">

                                            This note will be visible
                                            to the customer.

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

                            @elseif(!$hasRefundableBalance)

                                <div class="alert alert-warning">

                                    No refundable balance remains,
                                    or the requested amount is invalid.

                                    This request cannot be approved.

                                </div>

                            @endif


                            {{-- Reject Refund --}}
                            @if($canRejectRefund)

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

                                            The customer will be able
                                            to see this reason.

                                        </small>

                                    </div>

                                    <button type="submit"
                                            class="btn btn-danger"
                                            onclick="return confirm('Are you sure you want to reject this refund request?')">

                                        <i class="fas fa-times-circle"></i>

                                        Reject Refund

                                    </button>

                                </form>

                            @endif


                            {{-- Approved: Invalid Amount --}}
                        @elseif($refund->status === 'approved' && !$approvedAmountWithinBalance)

                            <div class="alert alert-danger">

                                The approved amount is missing, invalid,
                                exceeds the original requested amount,
                                or exceeds the current remaining refundable
                                balance.

                                Do not move this request to Processing.

                                Review the refund records.

                            </div>


                            {{-- Approved: Conflict --}}
                        @elseif($refund->status === 'approved' && !$canProcessRefund)

                            <div class="alert alert-danger">

                                This refund cannot be moved to Processing.

                                Verify the payment status, active refund
                                conflicts and completed legacy refund records
                                before proceeding.

                            </div>


                            {{-- Approved: Valid --}}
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

                                        <strong>

                                            Admin Note (Optional)

                                        </strong>

                                    </label>

                                    <textarea name="admin_note"
                                              id="processing_admin_note"
                                              class="form-control"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Write processing notes here..."></textarea>

                                    <small class="text-muted">

                                        This note will be visible
                                        to the customer.

                                    </small>

                                </div>

                                <button type="submit"
                                        class="btn btn-primary"
                                        onclick="return confirm('Move this refund request to Processing?')">

                                    <i class="fas fa-spinner"></i>

                                    Mark as Processing

                                </button>

                            </form>


                            {{-- Processing: Invalid Amount --}}
                        @elseif($refund->status === 'processing' && !$approvedAmountWithinBalance)

                            <div class="alert alert-danger">

                                The approved amount is missing, invalid,
                                exceeds the original requested amount,
                                or exceeds the current remaining refundable
                                balance.

                                Do not transfer money or mark this request
                                as refunded.

                                Review the refund records.

                            </div>


                            {{-- Processing: Conflict --}}
                        @elseif($refund->status === 'processing' && !$canProcessRefund)

                            <div class="alert alert-danger">

                                This refund cannot be completed.

                                Do not transfer money or mark this request
                                as refunded until the payment status,
                                conflicts and previous refund records
                                have been verified.

                            </div>


                            {{-- Processing: Valid --}}
                        @elseif($refund->status === 'processing')

                            <div class="alert alert-warning">

                                <i class="fas fa-exclamation-triangle"></i>

                                This refund is currently being processed.

                                Please transfer the approved amount to
                                the customer's specified refund account
                                manually.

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

                                        <strong>

                                            Admin Note (Optional)

                                        </strong>

                                    </label>

                                    <textarea name="admin_note"
                                              id="refunded_admin_note"
                                              class="form-control"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Write refund completion notes here..."></textarea>

                                    <small class="text-muted">

                                        Example: Refund successfully
                                        transferred to the customer's
                                        bKash account.

                                        This note will be visible
                                        to the customer.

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

                                        <td>

                                            {{ $loop->iteration }}

                                        </td>

                                        <td>

                                            {{ $item->product_name }}

                                        </td>

                                        <td>

                                            {{ $item->sku ?: 'N/A' }}

                                        </td>

                                        <td>

                                            ৳{{ number_format($item->price, 2) }}

                                        </td>

                                        <td>

                                            {{ $item->quantity }}

                                        </td>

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
