@extends('layouts.app')

@section('title', 'Return Request Details')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex justify-content-between">
                    <h4 class="font-size-18">Return Request Details</h4>
                    <a href="{{ route('admin.returns.index') }}" class="btn btn-secondary btn-sm">
                        Back to Return Requests
                    </a>
                </div>
            </div>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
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
                        <h4 class="card-title mb-4">Customer Information</h4>
                        <p><strong>Name:</strong> {{ $return->user->name ?? $return->order->customer_name ?? 'N/A' }}</p>
                        <p><strong>Phone:</strong> {{ $return->user->phone ?? $return->order->phone ?? 'N/A' }}</p>
                        <p><strong>Email:</strong> {{ $return->order->email ?? 'Not provided' }}</p>
                        <p><strong>Address:</strong> {{ $return->order->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            {{-- Order Information --}}
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Order Information</h4>
                        <p><strong>Order Number:</strong> {{ $return->order->order_number ?? 'N/A' }}</p>
                        <p><strong>Order Date:</strong>
                            {{ $return->order && $return->order->created_at
                                ? $return->order->created_at->format('d M Y, h:i A')
                                : 'N/A' }}
                        </p>
                        <p><strong>Payment Method:</strong> {{ strtoupper($return->order->payment_method ?? 'N/A') }}</p>
                        <p><strong>Payment Status:</strong> {{ ucfirst($return->order->payment_status ?? 'N/A') }}</p>
                        <p><strong>Order Status:</strong>
                            <span class="badge badge-{{ ($return->order->status ?? '') === 'delivered' ? 'success' : 'secondary' }}">
                                {{ ucfirst($return->order->status ?? 'N/A') }}
                            </span>
                        </p>
                        <hr>
                        <p><strong>Order Total:</strong> ৳{{ number_format($return->order->total ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Return Request Information --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Return Request Information</h4>

                        <p><strong>Request ID:</strong> #{{ $return->id }}</p>
                        <p><strong>Request Date:</strong> {{ $return->created_at->format('d M Y, h:i A') }}</p>
                        <p><strong>Return Reason:</strong></p>
                        <div class="alert alert-light">{{ $return->reason }}</div>

                        <p><strong>Additional Customer Note:</strong></p>
                        <div class="alert alert-light">{{ $return->customer_note ?: 'No additional note provided.' }}</div>

                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'completed' => 'info',
                            ];
                        @endphp

                        <p><strong>Return Status:</strong>
                            <span class="badge badge-{{ $statusColors[$return->status] ?? 'secondary' }}">
                                {{ ucfirst($return->status) }}
                            </span>
                        </p>

                        @if($return->admin_note)
                            <p><strong>Previous Admin Note:</strong></p>
                            <div class="alert alert-info">{{ $return->admin_note }}</div>
                        @endif

                        <hr>

                        {{-- Update Return Request Status --}}
                        @if(in_array($return->status, ['pending', 'approved']))
                            <h5 class="mb-3">Update Return Request Status</h5>

                            <form action="{{ route('admin.returns.updateStatus', $return->id) }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label><strong>Select Status</strong></label>
                                    <select name="status" class="form-control" required>
                                        @if($return->status === 'pending')
                                            <option value="approved">Approve Return</option>
                                            <option value="rejected">Reject Return</option>
                                        @elseif($return->status === 'approved')
                                            <option value="completed">Mark as Completed</option>
                                        @endif
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><strong>Admin Note</strong></label>
                                    <textarea name="admin_note"
                                              class="form-control"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Write an optional note for this return request...">{{ old('admin_note', $return->admin_note) }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Update Return Status
                                </button>
                            </form>
                        @else
                            <div class="alert alert-secondary mb-0">
                                This return request is already {{ $return->status }}.
                                Its status can no longer be changed.
                            </div>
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
                                @forelse($return->order->items ?? [] as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->sku ?? 'N/A' }}</td>
                                        <td>৳{{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>৳{{ number_format($item->total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No products found.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Refund Information --}}
        @php
            $refundRequest = $return->effective_refund;
            $refundStatus = $return->effective_refund_status;
            $refundAmount = $return->effective_refund_amount;

            $refundColors = [
                'not_required' => 'secondary',
                'pending' => 'warning',
                'approved' => 'primary',
                'rejected' => 'danger',
                'processing' => 'info',
                'refunded' => 'success',
            ];

            $refundMethods = [
                'bkash' => 'bKash',
                'nagad' => 'Nagad',
                'bank_transfer' => 'Bank Transfer',
            ];

            $order = $return->order;
            $originalAmount = $order ? $order->total : 0;
            $totalRefunded = $order ? $order->getTotalRefundedAmount() : 0;
            $remainingRefundable = $order ? $order->getRemainingRefundableAmount() : 0;

            $activeNewRefunds = $order
                ? $order->orderRefunds()
                    ->whereIn('status', ['pending', 'approved', 'processing'])
                    ->orderBy('id')->get()
                : collect();

            $activeLegacyReturns = $order
                ? \App\Models\OrderReturn::query()
                    ->where('order_id', $order->id)
                    ->whereIn('refund_status', ['pending', 'processing'])
                    ->orderBy('id')->get()
                : collect();

            $otherLegacyReturns = $activeLegacyReturns->filter(
                fn ($activeReturn) => $activeReturn->id !== $return->id
            );

            $linkedActiveRefunds = $activeNewRefunds->filter(
                fn ($activeRefund) => $activeRefund->order_return_id === $return->id
            );

            $otherActiveRefunds = $activeNewRefunds->filter(
                fn ($activeRefund) => $activeRefund->order_return_id !== $return->id
            );

            $hasOtherActiveRefund = $otherActiveRefunds->isNotEmpty()
                || $otherLegacyReturns->isNotEmpty();
        @endphp

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Refund Information</h4>

                        {{-- Unified order-level refund accounting --}}
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="border rounded p-3 mb-2">
                                    <small>Original Order Amount</small>
                                    <h5 class="mb-0">৳{{ number_format($originalAmount, 2) }}</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 mb-2">
                                    <small>Total Refunded (Completed)</small>
                                    <h5 class="mb-0 text-success">৳{{ number_format($totalRefunded, 2) }}</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 mb-2">
                                    <small>Remaining Refundable Balance</small>
                                    <h5 class="mb-0">৳{{ number_format($remainingRefundable, 2) }}</h5>
                                </div>
                            </div>
                        </div>

                        @if($hasOtherActiveRefund)
                            <div class="alert alert-warning">
                                <strong>Other active refund found for this order.</strong>
                                Review it before processing another refund. This warning does not block return status updates.
                                <ul class="mb-0 mt-2">
                                    @foreach($otherActiveRefunds as $activeRefund)
                                        <li>
                                            Refund #{{ $activeRefund->id }} —
                                            {{ ucfirst($activeRefund->status) }}
                                            (<a href="{{ route('admin.refunds.show', $activeRefund->id) }}">View refund</a>)
                                        </li>
                                    @endforeach
                                    @foreach($otherLegacyReturns as $activeReturn)
                                        <li>
                                            Return #{{ $activeReturn->id }} —
                                            {{ ucfirst($activeReturn->refund_status) }}
                                            (<a href="{{ route('admin.returns.show', $activeReturn->id) }}">View return</a>)
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if($linkedActiveRefunds->isNotEmpty())
                            <div class="alert alert-info">
                                This return has {{ $linkedActiveRefunds->count() }} active linked refund request(s).
                                Manage the linked request through Refund Management.
                            </div>
                        @endif

                        <p><strong>Refund Status:</strong>
                            <span class="badge badge-{{ $refundColors[$refundStatus] ?? 'secondary' }}">
                                {{ ucwords(str_replace('_', ' ', $refundStatus)) }}
                            </span>
                        </p>

                        <p><strong>Approved Refund Amount:</strong>
                            @if($refundAmount !== null)
                                ৳{{ number_format($refundAmount, 2) }}
                            @else
                                Not Approved
                            @endif
                        </p>

                        @if($refundRequest)
                            <p><strong>Refund Request ID:</strong> #{{ $refundRequest->id }}</p>
                            <p><strong>Requested Refund Amount:</strong>
                                ৳{{ number_format($refundRequest->requested_amount, 2) }}
                            </p>
                            <p><strong>Refund Method:</strong>
                                {{ $refundMethods[$refundRequest->refund_method] ?? ucfirst($refundRequest->refund_method) }}
                            </p>
                            <p><strong>Refund Request Date:</strong>
                                {{ $refundRequest->created_at->format('d M Y, h:i A') }}
                            </p>

                            @if($refundRequest->refunded_at)
                                <p><strong>Refund Completed Date:</strong>
                                    {{ $refundRequest->refunded_at->format('d M Y, h:i A') }}
                                </p>
                            @endif

                            @if($refundRequest->admin_note)
                                <p><strong>Refund Admin Note:</strong></p>
                                <div class="alert alert-info">{{ $refundRequest->admin_note }}</div>
                            @endif

                            <hr>
                            <a href="{{ route('admin.refunds.show', $refundRequest->id) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i>
                                View & Manage Refund Request
                            </a>
                        @else
                            <div class="alert alert-secondary mb-0">
                                No separate refund request is available for this order.
                                @if(in_array($return->refund_status, ['pending', 'processing'], true))
                                    This return has a legacy refund status of {{ ucfirst($return->refund_status) }}.
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- End Refund Information --}}

    </div>

@endsection
