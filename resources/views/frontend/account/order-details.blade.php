@extends('layouts.frontend')
@section('title', 'Order Details - Kiddy Campus')
@push('styles')
    <style>
        .kc-order-details-section{padding:55px 0 75px;background:#f8f9fa;min-height:650px}
        .kc-details-heading{margin-bottom:30px}.kc-details-heading h2{font-size:30px;font-weight:700;color:#222;margin-bottom:8px}.kc-details-heading p{color:#777;margin:0}
        .kc-details-card{background:#fff;border:1px solid #eee;border-radius:10px;padding:25px;margin-bottom:22px}.kc-details-card h4{font-size:18px;font-weight:700;color:#222;margin-bottom:20px}
        .kc-order-overview{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:20px}.kc-order-overview h3{font-size:21px;font-weight:700;color:#7fad39;margin-bottom:7px}.kc-order-overview p{color:#888;font-size:13px;margin:0}
        .kc-order-status{display:inline-block;padding:8px 15px;border-radius:20px;font-size:12px;font-weight:700;text-transform:capitalize;background:#f0f5e9;color:#7fad39}
        .kc-status-cancelled{background:#fdecec;color:#dc3545}.kc-status-shipped{background:#eaf2ff;color:#2875d0}.kc-status-delivered{background:#e7f7ed;color:#218838}.kc-status-processing{background:#fff4df;color:#b7791f}
        .kc-cancel-order,.kc-return-button,.kc-refund-button{display:inline-block;padding:12px 20px;background:#7fad39;color:#fff;border:none;border-radius:5px;font-size:13px;font-weight:700;cursor:pointer;transition:.2s}.kc-cancel-order{background:#dc3545;margin-top:12px}.kc-return-button{margin-top:12px}.kc-cancel-order:hover{background:#b02a37;color:#fff}.kc-return-button:hover,.kc-refund-button:hover{background:#638d28;color:#fff}
        .kc-alert{padding:13px 17px;border-radius:6px;margin-bottom:20px;font-size:14px}.kc-alert-success{background:#e7f7ed;color:#218838;border:1px solid #c3e6cb}.kc-alert-error{background:#fdecec;color:#dc3545;border:1px solid #f5c6cb}
        .kc-info-item{margin-bottom:17px}.kc-info-item:last-child{margin-bottom:0}.kc-info-item label{display:block;color:#888;font-size:12px;margin-bottom:5px}.kc-info-item p{color:#333;font-size:14px;font-weight:600;margin:0;word-break:break-word}
        .kc-products-table-wrapper{overflow-x:auto}.kc-products-table{width:100%;border-collapse:collapse;min-width:550px}.kc-products-table th{background:#f8f9fa;color:#777;font-size:12px;font-weight:700;text-transform:uppercase;padding:14px 12px;white-space:nowrap}.kc-products-table td{padding:16px 12px;border-bottom:1px solid #eee;color:#555;font-size:13px;vertical-align:middle}.kc-products-table tr:last-child td{border-bottom:none}.kc-product-name{color:#222;font-weight:700;margin-bottom:4px}.kc-product-sku{color:#999;font-size:11px}
        .kc-total-box{max-width:420px;margin-left:auto}.kc-total-row{display:flex;justify-content:space-between;padding:11px 0;border-bottom:1px solid #eee;color:#777;font-size:14px}.kc-total-row:last-child{border-bottom:none}.kc-total-row strong{color:#333}.kc-grand-total{margin-top:8px;padding-top:17px;border-top:2px solid #eee;color:#222;font-size:17px;font-weight:700}.kc-grand-total strong{color:#7fad39;font-size:20px}
        .kc-payment-badge,.kc-return-status{display:inline-block;padding:7px 13px;border-radius:20px;font-size:12px;font-weight:700;text-transform:capitalize;background:#fff4df;color:#b7791f}.kc-payment-paid,.kc-return-status.approved,.kc-return-status.completed,.kc-return-status.refunded{background:#e7f7ed;color:#218838}.kc-payment-failed,.kc-return-status.rejected{background:#fdecec;color:#dc3545}.kc-payment-refunded{background:#eaf2ff;color:#2875d0}.kc-payment-unknown{background:#f0f0f0;color:#666}
        .kc-payment-message{padding:13px 15px;border-radius:6px;font-size:13px;line-height:1.6;margin-bottom:22px}.kc-payment-message i{margin-right:5px}.kc-payment-message.pending{background:#fff4df;color:#b7791f;border:1px solid #f4dfb5}.kc-payment-message.paid{background:#e7f7ed;color:#218838;border:1px solid #c3e6cb}.kc-payment-message.failed{background:#fdecec;color:#dc3545;border:1px solid #f5c6cb}.kc-payment-message.refunded{background:#eaf2ff;color:#2875d0;border:1px solid #c9dcfa}.kc-payment-message.unknown{background:#f0f0f0;color:#666;border:1px solid #ddd}.kc-payment-amount{color:#7fad39!important;font-size:20px!important;font-weight:700!important}
        .kc-back-orders{display:inline-block;background:#7fad39;color:#fff;padding:11px 22px;border-radius:5px;font-size:13px;font-weight:700;text-decoration:none}.kc-back-orders:hover{background:#222;color:#fff}
        .kc-return-form label,.kc-refund-form label{display:block;color:#555;font-size:13px;font-weight:700;margin-bottom:8px}.kc-return-form textarea,.kc-refund-form textarea,.kc-refund-form input,.kc-refund-form select{width:100%;border:1px solid #ddd;border-radius:5px;padding:12px;font-size:13px;margin-bottom:18px;background:#fff;color:#333}.kc-return-form textarea,.kc-refund-form textarea{resize:vertical}.kc-return-form textarea:focus,.kc-refund-form textarea:focus,.kc-refund-form input:focus,.kc-refund-form select:focus{outline:none;border-color:#7fad39}.kc-refund-help{display:block;color:#888;font-size:12px;margin-top:-10px;margin-bottom:18px}.kc-refund-balance{margin-top:20px;padding:16px;border:1px solid #e5e5e5;border-radius:8px;background:#f8f9fa}.kc-refund-balance .kc-info-item p{font-size:16px}.kc-refund-balance .kc-refund-remaining{color:#218838;font-weight:700}
        @media(max-width:767px){.kc-order-details-section{padding:35px 0 50px}.kc-details-heading h2{font-size:25px}.kc-details-card{padding:20px 15px}.kc-order-overview h3{font-size:18px}}
    </style>
@endpush
@section('body')
    @php
        $paymentMethods=['cod'=>'Cash on Delivery','bkash'=>'bKash','nagad'=>'Nagad','bank_transfer'=>'Bank Transfer'];
        $paymentStatusClasses=['pending'=>'kc-payment-pending','paid'=>'kc-payment-paid','failed'=>'kc-payment-failed','refunded'=>'kc-payment-refunded'];
        $paymentMessages=[
        'pending'=>['class'=>'pending','icon'=>'fa-clock-o','message'=>'Your payment has not yet been confirmed. Please wait for payment confirmation.'],
        'paid'=>['class'=>'paid','icon'=>'fa-check-circle','message'=>'Your payment has been confirmed successfully.'],
        'failed'=>['class'=>'failed','icon'=>'fa-times-circle','message'=>'Your payment could not be confirmed. Please contact us for assistance.'],
        'refunded'=>['class'=>'refunded','icon'=>'fa-refresh','message'=>'Your payment has been marked as refunded.']];
        $paymentMethod=strtolower($order->payment_method??'');
        $paymentStatus=strtolower($order->payment_status??'pending');
        $paymentMethodName=$paymentMethods[$paymentMethod]??($order->payment_method?:'N/A');
        $paymentStatusClass=$paymentStatusClasses[$paymentStatus]??'kc-payment-unknown';
        $paymentMessage=$paymentMessages[$paymentStatus]??['class'=>'unknown','icon'=>'fa-info-circle','message'=>'Please contact us for information about your payment status.'];
        $returnRequest=$order->orderReturn;
        $refundRequest=$order->orderRefunds()->whereNull('order_return_id')->latest('id')->first();
        // Use one balance summary for both workflows.
        $refundBalance=$order->getRefundBalanceSummary();
        $originalPaidAmount=$refundBalance['paid_amount'];
        $totalRefundedAmount=$refundBalance['total_refunded'];
        $remainingRefundableAmount=$refundBalance['remaining_refundable'];
        $hasRemainingRefundBalance=(float)$remainingRefundableAmount>0;
        $hasCompletedRefund=(float)$totalRefundedAmount>0;
        $hasActiveNewRefund=$order->orderRefunds()->whereIn('status',['pending','approved','processing'])->exists();
        $hasActiveLegacyRefund=\App\Models\OrderReturn::where('order_id',$order->id)->whereIn('refund_status',['pending','processing'])->exists();
        $hasActiveRefund=$hasActiveNewRefund||$hasActiveLegacyRefund;
        $canRequestRefund=$order->status==='cancelled'&&$paymentStatus==='paid'&&$hasRemainingRefundBalance&&!$hasActiveRefund;
        // A successfully refunded return is closed even when the order
        // still has a remaining balance or a later request was rejected.
        $hasCompletedLinkedReturnRefund = $returnRequest
            && $order->orderRefunds()
                ->where('order_return_id', $returnRequest->id)
                ->where('status', 'refunded')
                ->exists();
        $hasCompletedReturnRefund = $returnRequest
            && ($hasCompletedLinkedReturnRefund
                || $returnRequest->refund_status === 'refunded');
        $canRequestReturnRefund = $returnRequest
            && $order->status === 'delivered'
            && $returnRequest->status === 'completed'
            && $paymentStatus === 'paid'
            && $hasRemainingRefundBalance
            && !$hasActiveRefund
            && !$hasCompletedReturnRefund;
        $showRefundBalance=(in_array($order->status,['cancelled','delivered'],true)&&in_array($paymentStatus,['paid','refunded'],true))||$refundRequest!==null||$hasCompletedRefund||$returnRequest!==null;
        $refundReasons=['order_cancelled'=>'Order Cancelled','duplicate_payment'=>'Duplicate Payment','incorrect_payment'=>'Incorrect Payment','other'=>'Other','product_return'=>'Product Return'];
        $refundMethods=['bkash'=>'bKash','nagad'=>'Nagad','bank_transfer'=>'Bank Transfer'];
    @endphp
    <section class="kc-order-details-section">
        <div class="container">
            <div class="kc-details-heading"><h2>Order Details</h2><p>Here you can view the complete information about your order.</p></div>
            @if(session('success'))<div class="kc-alert kc-alert-success"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>@endif
            @if(session('error'))<div class="kc-alert kc-alert-error"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
            @if($errors->any())<div class="kc-alert kc-alert-error"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <div class="kc-details-card"><div class="kc-order-overview">
                    <div><h3>Order #{{ $order->order_number }}</h3><p>Placed on {{ $order->created_at->format('d F Y, h:i A') }}</p></div>
                    <div><span class="kc-order-status kc-status-{{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span>
                        @if($order->status==='pending')
                            <form action="{{ route('customer.orders.cancel',$order->order_number) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">@csrf @method('PUT')<button type="submit" class="kc-cancel-order"><i class="fa fa-times"></i> Cancel Order</button></form>
                        @endif</div></div></div>
            <div class="row">
                <div class="col-md-6 mb-3"><div class="kc-details-card h-100"><h4>Customer Information</h4>
                        <div class="kc-info-item"><label>Full Name</label><p>{{ $order->customer_name }}</p></div>
                        <div class="kc-info-item"><label>Phone Number</label><p>{{ $order->phone }}</p></div>
                        <div class="kc-info-item"><label>Email Address</label><p>{{ $order->email?:'Not Provided' }}</p></div></div></div>
                <div class="col-md-6 mb-3"><div class="kc-details-card h-100"><h4>Delivery Information</h4>
                        <div class="kc-info-item"><label>Delivery Address</label><p>{{ $order->address }}</p></div>
                        <div class="kc-info-item"><label>Order Notes</label><p>{{ $order->order_notes?:'No Additional Notes' }}</p></div></div></div></div>
            <div class="kc-details-card"><h4>Ordered Products</h4><div class="kc-products-table-wrapper"><table class="kc-products-table">
                        <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th></tr></thead>
                        <tbody>@foreach($order->items as $item)<tr><td><div class="kc-product-name">{{ $item->product_name }}</div><div class="kc-product-sku">SKU: {{ $item->sku?:'N/A' }}</div></td><td>৳{{ number_format($item->price,2) }}</td><td>{{ $item->quantity }}</td><td><strong>৳{{ number_format($item->total,2) }}</strong></td></tr>@endforeach</tbody>
                    </table></div></div>
            <div class="row">
                <div class="col-md-6 mb-3"><div class="kc-details-card h-100"><h4>Payment Information</h4>
                        <div class="kc-payment-message {{ $paymentMessage['class'] }}" role="status"><i class="fa {{ $paymentMessage['icon'] }}"></i> {{ $paymentMessage['message'] }}</div>
                        <div class="kc-info-item"><label>Payment Method</label><p>{{ $paymentMethodName }}</p></div>
                        <div class="kc-info-item"><label>Payment Amount (Order Total)</label><p class="kc-payment-amount">৳{{ number_format($order->total,2) }}</p></div>
                        <div class="kc-info-item"><label>Payment Status</label><p><span class="kc-payment-badge {{ $paymentStatusClass }}">{{ ucfirst($paymentStatus) }}</span></p></div>
                        @if($paymentMethod!=='cod')
                            <div class="kc-info-item"><label>Transaction ID</label><p>{{ $order->payment_transaction_id?:'Not Provided' }}</p></div>
                            <div class="kc-info-item"><label>Sender Number / Account Number</label><p>{{ $order->payment_sender_number?:'Not Provided' }}</p></div>
                        @endif
                        @if($order->payment_verified_at)<div class="kc-info-item"><label>Payment Verified Date</label><p><i class="fa fa-calendar"></i> {{ $order->payment_verified_at->format('d M Y, h:i A') }}</p></div>
                        @elseif($paymentStatus==='paid')<div class="kc-info-item"><label>Payment Verified Date</label><p>Not Available</p></div>@endif
                    </div></div>
                <div class="col-md-6 mb-3"><div class="kc-details-card h-100"><h4>Order Summary</h4><div class="kc-total-box">
                            <div class="kc-total-row"><span>Subtotal</span><strong>৳{{ number_format($order->subtotal,2) }}</strong></div>
                            <div class="kc-total-row"><span>Delivery Charge</span><strong>৳{{ number_format($order->delivery_charge,2) }}</strong></div>
                            <div class="kc-total-row kc-grand-total"><span>Grand Total</span><strong>৳{{ number_format($order->total,2) }}</strong></div>
                        </div></div></div></div>
            {{-- Return request and return-specific refund information --}}
            @if($order->status==='delivered'&&!$returnRequest)
                <div class="kc-details-card"><h4>Return This Order</h4><p style="color:#777;font-size:13px;margin-bottom:20px;">If you are not satisfied with your order, you can submit a return request. Please explain why you want to return this order.</p>
                    <form action="{{ route('customer.orders.return',$order->order_number) }}" method="POST" class="kc-return-form">@csrf
                        <label for="reason">Reason for Return *</label><textarea name="reason" id="reason" rows="4" minlength="10" maxlength="2000" required placeholder="Please explain why you want to return this order...">{{ old('reason') }}</textarea>
                        <label for="customer_note">Additional Note (Optional)</label><textarea name="customer_note" id="customer_note" rows="3" maxlength="2000" placeholder="Any additional information...">{{ old('customer_note') }}</textarea>
                        <button type="submit" class="kc-return-button"><i class="fa fa-undo"></i> Submit Return Request</button></form></div>
            @elseif($returnRequest)
                <div class="kc-details-card"><h4>Return Request Information</h4>
                    <div class="kc-info-item"><label>Return Status</label><p><span class="kc-return-status {{ $returnRequest->status }}">{{ ucfirst($returnRequest->status) }}</span></p></div>
                    <div class="kc-info-item"><label>Reason for Return</label><p>{{ $returnRequest->reason }}</p></div>
                    <div class="kc-info-item"><label>Customer Note</label><p>{{ $returnRequest->customer_note?:'No Additional Note' }}</p></div>
                    <div class="kc-info-item"><label>Return Refund Status</label><p><span class="kc-return-status {{ $returnRequest->return_refund_status }}">{{ ucfirst(str_replace('_',' ',$returnRequest->return_refund_status??'not_required')) }}</span></p></div>
                    @if($returnRequest->return_refund_amount!==null)<div class="kc-info-item"><label>Return Refund Amount</label><p>৳{{ number_format($returnRequest->return_refund_amount,2) }}</p></div>@endif
                    @if($returnRequest->return_refund)<div class="kc-info-item"><label>Return Refund Request ID</label><p>#{{ $returnRequest->return_refund->id }}</p></div>
                    <div class="kc-info-item"><label>Requested Return Refund Amount</label><p>৳{{ number_format($returnRequest->return_refund->requested_amount,2) }}</p></div>
                    @if($returnRequest->return_refund->admin_note)<div class="kc-info-item"><label>Refund Admin Note</label><p>{{ $returnRequest->return_refund->admin_note }}</p></div>@endif
                    @endif
                    @if($returnRequest->admin_note)<div class="kc-info-item"><label>Admin Note</label><p>{{ $returnRequest->admin_note }}</p></div>@endif
                </div>
            @endif
            {{-- Unified refund balance --}}
            @if($showRefundBalance)
                <div class="kc-details-card"><h4><i class="fa fa-money"></i> Refund Balance</h4><div class="kc-refund-balance">
                        <div class="kc-info-item"><label>Original Paid Amount (Order Total)</label><p>৳{{ number_format((float)$originalPaidAmount,2) }}</p></div>
                        <div class="kc-info-item"><label>Total Refunded Amount (Completed)</label><p>৳{{ number_format((float)$totalRefundedAmount,2) }}</p></div>
                        <div class="kc-info-item"><label>Remaining Refundable Amount</label><p class="kc-refund-remaining">৳{{ number_format((float)$remainingRefundableAmount,2) }}</p></div>
                    </div>
                    @if($hasCompletedRefund&&!$hasRemainingRefundBalance)<p style="color:#218838;font-size:13px;margin-top:15px;margin-bottom:0;">Your full refund has been completed.</p>
                    @elseif($hasActiveRefund)<p style="color:#777;font-size:13px;margin-top:15px;margin-bottom:0;">@if($hasCompletedRefund) Your order has been partially refunded. @endif Your current refund request must be resolved before another request can be submitted.</p>
                    @elseif($hasCompletedRefund&&$hasRemainingRefundBalance)<p style="color:#777;font-size:13px;margin-top:15px;margin-bottom:0;">Your order has been partially refunded. @if($canRequestRefund||$canRequestReturnRefund) You can request the remaining refundable amount below. @elseif($hasCompletedReturnRefund) A refund has already been completed for this return. The remaining order balance does not allow another refund request for the same return. @endif</p>
                    @endif</div>
            @endif
            {{-- Latest standalone refund only --}}
            @if($refundRequest)
                <div class="kc-details-card"><h4>Latest Refund Request Information</h4>
                    <div class="kc-info-item"><label>Refund Request ID</label><p>#{{ $refundRequest->id }}</p></div>
                    <div class="kc-info-item"><label>Refund Status</label><p><span class="kc-return-status {{ $refundRequest->status }}">{{ ucfirst($refundRequest->status) }}</span></p></div>
                    <div class="kc-info-item"><label>Reason for Refund</label><p>{{ $refundReasons[$refundRequest->reason]??ucfirst(str_replace('_',' ',$refundRequest->reason)) }}</p></div>
                    <div class="kc-info-item"><label>Requested Amount</label><p>৳{{ number_format($refundRequest->requested_amount,2) }}</p></div>
                    @if($refundRequest->approved_amount!==null)<div class="kc-info-item"><label>Approved Refund Amount</label><p>৳{{ number_format($refundRequest->approved_amount,2) }}</p></div>@endif
                    <div class="kc-info-item"><label>Refund Method</label><p>{{ $refundMethods[$refundRequest->refund_method]??ucfirst(str_replace('_',' ',$refundRequest->refund_method)) }}</p></div>
                    <div class="kc-info-item"><label>Customer Note</label><p>{{ $refundRequest->customer_note?:'No Additional Note' }}</p></div>
                    @if($refundRequest->admin_note)<div class="kc-info-item"><label>Admin Note</label><p>{{ $refundRequest->admin_note }}</p></div>@endif
                    @if($refundRequest->refunded_at)<div class="kc-info-item"><label>Refunded Date</label><p>{{ $refundRequest->refunded_at->format('d M Y, h:i A') }}</p></div>@endif
                </div>
            @endif
            {{-- Standalone refund form: cancelled and paid only --}}
            @if($canRequestRefund)
                <div class="kc-details-card"><h4><i class="fa fa-money"></i> {{ $hasCompletedRefund?'Request Another Refund':'Request a Refund' }}</h4>
                    <p style="color:#777;font-size:13px;margin-bottom:20px;">You have cancelled a paid order. You can submit a refund request using the form below. Your request will be reviewed before any refund is processed.</p>
                    <form action="{{ route('customer.orders.refund',$order->order_number) }}" method="POST" class="kc-refund-form" onsubmit="return confirm('Are you sure you want to submit this refund request?');">@csrf
                        <label for="refund_reason">Reason for Refund *</label><select name="reason" id="refund_reason" required><option value="">Select Refund Reason</option>@foreach($refundReasons as $value=>$label)@if($value!=='product_return')<option value="{{ $value }}" {{ old('reason')===$value?'selected':'' }}>{{ $label }}</option>@endif @endforeach</select>
                        <label for="requested_amount">Requested Refund Amount (৳) *</label><input type="number" name="requested_amount" id="requested_amount" min="0.01" max="{{ $remainingRefundableAmount }}" step="0.01" value="{{ old('requested_amount',$remainingRefundableAmount) }}" placeholder="Enter refund amount" required>
                        <small class="kc-refund-help">Maximum refundable amount: ৳{{ number_format((float)$remainingRefundableAmount,2) }}</small>
                        <label for="refund_method">Refund Method *</label><select name="refund_method" id="refund_method" required><option value="">Select Refund Method</option>@foreach($refundMethods as $value=>$label)<option value="{{ $value }}" {{ old('refund_method')===$value?'selected':'' }}>{{ $label }}</option>@endforeach</select>
                        <label for="refund_account">Refund Account / Number *</label><input type="text" name="refund_account" id="refund_account" maxlength="150" value="{{ old('refund_account') }}" placeholder="Enter mobile number or bank account" required>
                        <small class="kc-refund-help">Please provide the correct account information for your selected refund method.</small>
                        <label for="refund_customer_note">Additional Note (Optional)</label><textarea name="customer_note" id="refund_customer_note" rows="3" maxlength="2000" placeholder="Any additional information...">{{ old('customer_note') }}</textarea>
                        <button type="submit" class="kc-refund-button"><i class="fa fa-paper-plane"></i> Submit Refund Request</button></form></div>
            @endif
            {{-- New return-based refund form --}}
            @if($canRequestReturnRefund)
                <div class="kc-details-card">
                    <h4><i class="fa fa-money"></i> Request Refund for Returned Products</h4>
                    <p style="color:#777;font-size:13px;margin-bottom:20px;">Your return has been completed. You can now submit a refund request. Your request will be reviewed before any refund is processed.</p>
                    <form action="{{ route('customer.orders.returnRefund',$order->order_number) }}" method="POST" class="kc-refund-form" onsubmit="return confirm('Are you sure you want to submit this return refund request?');">@csrf
                        <label for="return_requested_amount">Requested Refund Amount (৳) *</label>
                        <input type="number" name="requested_amount" id="return_requested_amount" min="0.01" max="{{ $remainingRefundableAmount }}" step="0.01" value="{{ old('requested_amount',$remainingRefundableAmount) }}" placeholder="Enter refund amount" required>
                        <small class="kc-refund-help">Maximum refundable amount: ৳{{ number_format((float)$remainingRefundableAmount,2) }}</small>
                        <label for="return_refund_method">Refund Method *</label>
                        <select name="refund_method" id="return_refund_method" required><option value="">Select Refund Method</option>@foreach($refundMethods as $value=>$label)<option value="{{ $value }}" {{ old('refund_method')===$value?'selected':'' }}>{{ $label }}</option>@endforeach</select>
                        <label for="return_refund_account">Refund Account / Number *</label>
                        <input type="text" name="refund_account" id="return_refund_account" maxlength="150" value="{{ old('refund_account') }}" placeholder="Enter mobile number or bank account" required>
                        <small class="kc-refund-help">Please provide the correct account information for your selected refund method.</small>
                        <label for="return_refund_customer_note">Additional Note (Optional)</label>
                        <textarea name="customer_note" id="return_refund_customer_note" rows="3" maxlength="2000" placeholder="Any additional information...">{{ old('customer_note') }}</textarea>
                        <button type="submit" class="kc-refund-button"><i class="fa fa-paper-plane"></i> Submit Return Refund Request</button>
                    </form></div>
            @elseif($hasCompletedReturnRefund)
                <div class="kc-details-card">
                    <h4><i class="fa fa-check-circle"></i> Return Refund Completed</h4>
                    <p style="color:#777;font-size:13px;margin-bottom:0;">A refund has already been completed for this return. No further refund requests can be submitted for the same return.</p>
                </div>
            @endif
            <div class="text-center mt-3"><a href="{{ route('customer.orders') }}" class="kc-back-orders"><i class="fa fa-arrow-left"></i> Back to My Orders</a></div>
        </div></section>
@endsection

