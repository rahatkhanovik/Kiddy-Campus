@extends('layouts.app')

@section('title', 'Payment Details')

@section('body')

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

        $orderStatusColors = [
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
        ];

        $currentPaymentStatus = $payment->payment_status;

        $isPaymentLocked = in_array(
            $currentPaymentStatus,
            ['paid', 'refunded']
        );
    @endphp

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">

                <div class="page-title-box d-flex justify-content-between">

                    <h4 class="font-size-18">
                        Payment Details
                    </h4>

                    <a href="{{ route('admin.payments.index') }}"
                       class="btn btn-secondary btn-sm">

                        <i class="fas fa-arrow-left"></i>
                        Back to Payments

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
                    Please check the following errors:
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
                            {{ $payment->customer_name }}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            {{ $payment->phone }}
                        </p>

                        <p>
                            <strong>Email:</strong>
                            {{ $payment->email ?: 'Not provided' }}
                        </p>

                        <p>
                            <strong>Address:</strong>
                            {{ $payment->address }}
                        </p>

                        <p class="mb-0">
                            <strong>Order Notes:</strong>
                            {{ $payment->order_notes ?: 'None' }}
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
                            {{ $payment->order_number }}
                        </p>

                        <p>
                            <strong>Order Date:</strong>
                            {{ $payment->created_at->format('d M Y, h:i A') }}
                        </p>

                        <p>
                            <strong>Order Status:</strong>

                            <span class="badge badge-{{ $orderStatusColors[$payment->status] ?? 'secondary' }}">

                                {{ ucfirst($payment->status) }}

                            </span>

                        </p>

                        <hr>

                        <p>
                            <strong>Subtotal:</strong>
                            ৳{{ number_format($payment->subtotal, 2) }}
                        </p>

                        <p>
                            <strong>Delivery Charge:</strong>
                            ৳{{ number_format($payment->delivery_charge, 2) }}
                        </p>

                        <h4 class="mb-0">

                            <strong>Grand Total:</strong>

                            ৳{{ number_format($payment->total, 2) }}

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

                            {{ $paymentMethods[$payment->payment_method] ?? $payment->payment_method }}

                        </p>

                        <p>
                            <strong>Transaction ID:</strong>

                            {{ $payment->payment_transaction_id ?: 'N/A' }}

                        </p>

                        <p>
                            <strong>Sender Number / Account Number:</strong>

                            {{ $payment->payment_sender_number ?: 'N/A' }}

                        </p>

                        <p>
                            <strong>Payment Amount:</strong>

                            <span class="text-success">

                                <strong>
                                    ৳{{ number_format($payment->total, 2) }}
                                </strong>

                            </span>

                        </p>

                        <p>
                            <strong>Payment Status:</strong>

                            <span class="badge badge-{{ $paymentStatusColors[$payment->payment_status] ?? 'secondary' }}">

                                {{ ucfirst($payment->payment_status) }}

                            </span>

                        </p>

                        <p class="mb-0">

                            <strong>Payment Verified At:</strong>

                            @if($payment->payment_verified_at)

                                {{ $payment->payment_verified_at->format('d M Y, h:i A') }}

                            @else

                                <span class="text-muted">
                                    Not verified yet
                                </span>

                            @endif

                        </p>

                    </div>
                </div>

            </div>

            {{-- Update Payment Status --}}
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">

                            <i class="fas fa-edit"></i>

                            Update Payment Status

                        </h4>

                        {{-- Payment Status Information --}}
                        @if($currentPaymentStatus === 'paid')

                            <div class="alert alert-success">

                                <i class="fas fa-check-circle"></i>

                                This payment has been marked as Paid.
                                Its status is locked.

                            </div>

                        @elseif($currentPaymentStatus === 'refunded')

                            <div class="alert alert-info">

                                <i class="fas fa-info-circle"></i>

                                This payment has been marked as Refunded.
                                Its status is locked.

                            </div>

                        @else

                            <div class="alert alert-warning">

                                <i class="fas fa-info-circle"></i>

                                Please verify the payment information before
                                marking this payment as Paid.

                            </div>

                        @endif

                        {{-- Update Payment Form --}}
                        <form action="{{ route('admin.payments.updateStatus', $payment->id) }}"
                              method="POST">

                            @csrf

                            {{-- Payment Status --}}
                            <div class="form-group">

                                <label for="payment_status">

                                    <strong>Payment Status</strong>

                                </label>

                                @if($isPaymentLocked)

                                    <input type="text"
                                           class="form-control"
                                           value="{{ ucfirst($currentPaymentStatus) }}"
                                           disabled>

                                    <input type="hidden"
                                           name="payment_status"
                                           value="{{ $currentPaymentStatus }}">

                                @else

                                    <select name="payment_status"
                                            id="payment_status"
                                            class="form-control @error('payment_status') is-invalid @enderror"
                                            required>

                                        <option value="pending"
                                            {{ old('payment_status', $currentPaymentStatus) === 'pending' ? 'selected' : '' }}>

                                            Pending

                                        </option>

                                        <option value="paid"
                                            {{ old('payment_status', $currentPaymentStatus) === 'paid' ? 'selected' : '' }}>

                                            Paid

                                        </option>

                                        <option value="failed"
                                            {{ old('payment_status', $currentPaymentStatus) === 'failed' ? 'selected' : '' }}>

                                            Failed

                                        </option>

                                    </select>

                                    @error('payment_status')

                                    <span class="invalid-feedback">

                                            {{ $message }}

                                        </span>

                                    @enderror

                                @endif

                            </div>

                            {{-- Admin Note --}}
                            <div class="form-group">

                                <label for="payment_admin_note">

                                    <strong>Admin Note</strong>

                                </label>

                                <textarea name="payment_admin_note"
                                          id="payment_admin_note"
                                          rows="4"
                                          maxlength="2000"
                                          class="form-control @error('payment_admin_note') is-invalid @enderror"
                                          placeholder="Write payment verification notes here...">{{ old('payment_admin_note', $payment->payment_admin_note) }}</textarea>

                                <small class="text-muted">

                                    Example: Transaction ID verified successfully.

                                </small>

                                @error('payment_admin_note')

                                <span class="invalid-feedback">

                                        {{ $message }}

                                    </span>

                                @enderror

                            </div>

                            {{-- Update Button --}}
                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="fas fa-save"></i>

                                @if($isPaymentLocked)

                                    Update Admin Note

                                @else

                                    Update Payment

                                @endif

                            </button>

                        </form>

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

                                @forelse($payment->items as $item)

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

                                ৳{{ number_format($payment->subtotal, 2) }}

                            </p>

                            <p>

                                <strong>Delivery Charge:</strong>

                                ৳{{ number_format($payment->delivery_charge, 2) }}

                            </p>

                            <h4>

                                Grand Total:

                                ৳{{ number_format($payment->total, 2) }}

                            </h4>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection
