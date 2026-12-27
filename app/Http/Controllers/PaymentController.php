<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Order;

class PaymentController extends Controller
{
    // Show All Payments
    public function index(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'nullable|in:cod,bkash,nagad,bank_transfer',
            'payment_status' => 'nullable|in:pending,paid,failed,refunded',
        ]);

        $query = Order::latest();

        // Filter by Payment Method
        if ($request->filled('payment_method')) {
            $query->where(
                'payment_method',
                $validated['payment_method']
            );
        }

        // Filter by Payment Status
        if ($request->filled('payment_status')) {
            $query->where(
                'payment_status',
                $validated['payment_status']
            );
        }

        $payments = $query
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    // Show Payment Details
    public function show($id)
    {
        $payment = Order::with('items')->findOrFail($id);

        return view(
            'admin.payments.show',
            compact('payment')
        );
    }

    // Update Payment Status
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'payment_admin_note' => 'nullable|string|max:2000',
        ]);

        $newStatus = $validated['payment_status'];

        DB::transaction(function () use ($validated, $newStatus, $id) {

            $payment = Order::lockForUpdate()->findOrFail($id);

            $currentStatus = $payment->payment_status;

            // Paid or Refunded payments cannot be
            // changed to another status manually.
            if (
                in_array($currentStatus, ['paid', 'refunded'])
                && $currentStatus !== $newStatus
            ) {
                throw ValidationException::withMessages([
                    'payment_status' =>
                        'A paid or refunded payment cannot be changed from this page. Use the appropriate refund process if necessary.',
                ]);
            }

            // A pending or failed payment cannot
            // be marked as refunded directly.
            if (
                $newStatus === 'refunded'
                && $currentStatus !== 'refunded'
            ) {
                throw ValidationException::withMessages([
                    'payment_status' =>
                        'A payment cannot be marked as refunded directly from this page. Use the refund process.',
                ]);
            }

            $payment->payment_status = $newStatus;

            // Record the time when Admin verifies
            // the payment as Paid.
            if ($newStatus === 'paid' && $currentStatus !== 'paid') {
                $payment->payment_verified_at = now();
            }

            // Keep the original verification time
            // if only the Admin Note is updated.
            if (
                $newStatus !== 'paid'
                && $currentStatus !== $newStatus
            ) {
                $payment->payment_verified_at = null;
            }

            // Update Admin Note only when submitted.
            if (array_key_exists('payment_admin_note', $validated)) {
                $payment->payment_admin_note =
                    $validated['payment_admin_note'];
            }

            $payment->save();
        });

        return redirect()
            ->route('admin.payments.show', $id)
            ->with('success', 'Payment updated successfully.');
    }
}
