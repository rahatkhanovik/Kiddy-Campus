<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderRefund;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRefundManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create an authenticated admin user.
     */
    private function createAdmin(): User
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin);

        return $admin;
    }

    /**
     * Create a cancelled and paid order.
     */
    private function createCancelledPaidOrder(
        User $customer,
        float $total = 1000
    ): Order {
        return Order::create([
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'phone' => '01700000000',
            'email' => $customer->email,
            'address' => 'Test Address, Dhaka',
            'order_number' => 'TEST-' . uniqid(),
            'subtotal' => $total,
            'delivery_charge' => 0,
            'total' => $total,
            'payment_method' => 'bkash',
            'payment_status' => 'paid',
            'status' => 'cancelled',
        ]);
    }

    /**
     * Create a pending standalone refund request.
     */
    private function createPendingRefund(
        Order $order,
        User $customer,
        float $requestedAmount = 500
    ): OrderRefund {
        return OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => $requestedAmount,
            'refund_method' => 'bkash',
            'status' => 'pending',
        ]);
    }

    /**
     * Admin can approve a pending refund successfully.
     */
    public function test_admin_can_approve_pending_refund(): void
    {
        $admin = $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
                'approved_amount' => '400.00',
                'admin_note' => 'Refund approved after verification.',
            ]
        );

        $response->assertSessionHas(
            'success',
            'Refund request status updated to Approved successfully.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'approved',
            'approved_amount' => '400.00',
        ]);

        $this->assertDatabaseHas('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'order_id' => $order->id,
            'changed_by' => $admin->id,
            'action' => 'approved',
            'old_status' => 'pending',
            'new_status' => 'approved',
            'old_amount' => null,
            'new_amount' => '400.00',
            'note' => 'Refund approved after verification.',
        ]);
    }

    /**
     * Admin cannot approve more than the customer's requested amount.
     */
    public function test_admin_cannot_approve_more_than_requested_amount(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
                'approved_amount' => '600.00',
            ]
        );

        $response->assertSessionHas(
            'error',
            'Approved amount cannot exceed the requested refund amount.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'pending',
            'approved_amount' => null,
        ]);

        $this->assertDatabaseMissing('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'approved',
        ]);
    }

    /**
     * Admin cannot approve more than the remaining refundable balance.
     */
    public function test_admin_cannot_approve_more_than_remaining_refundable_balance(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        // Previous completed refund: ৳700
        OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 700,
            'approved_amount' => 700,
            'refund_method' => 'bkash',
            'status' => 'refunded',
        ]);

        // New pending refund request: ৳500
        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
                'approved_amount' => '400.00',
            ]
        );

        $response->assertSessionHas(
            'error',
            'Approved amount cannot exceed the remaining refundable balance of ৳300.00.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'pending',
            'approved_amount' => null,
        ]);

        $this->assertDatabaseMissing('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'approved',
        ]);
    }

    /**
     * Admin cannot reject a refund without an admin note.
     */
    public function test_admin_cannot_reject_refund_without_admin_note(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'rejected',
                'admin_note' => '   ',
            ]
        );

        $response->assertSessionHas(
            'error',
            'Please provide an admin note explaining why the refund was rejected.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseMissing('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'rejected',
        ]);
    }

    /**
     * Admin can reject a pending refund with an admin note.
     */
    public function test_admin_can_reject_pending_refund_with_admin_note(): void
    {
        $admin = $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $adminNote = 'Payment transaction could not be verified.';

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'rejected',
                'admin_note' => $adminNote,
            ]
        );

        $response->assertSessionHas(
            'success',
            'Refund request status updated to Rejected successfully.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'rejected',
            'admin_note' => $adminNote,
        ]);

        $this->assertDatabaseHas('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'order_id' => $order->id,
            'changed_by' => $admin->id,
            'action' => 'rejected',
            'old_status' => 'pending',
            'new_status' => 'rejected',
            'note' => $adminNote,
        ]);
    }

    /**
     * Admin cannot move a pending refund directly to processing.
     */
    public function test_admin_cannot_move_pending_refund_directly_to_processing(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'processing',
            ]
        );

        $response->assertSessionHas(
            'error',
            'This refund request cannot be updated to the selected status.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'pending',
            'approved_amount' => null,
        ]);

        $this->assertDatabaseMissing('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'processing',
        ]);
    }
    /**
     * Admin cannot update a rejected refund.
     */
    public function test_admin_cannot_update_rejected_refund(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 500,
            'refund_method' => 'bkash',
            'status' => 'rejected',
            'admin_note' => 'Refund request rejected.',
        ]);

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
                'approved_amount' => 500,
            ]
        );

        $response->assertSessionHas(
            'error',
            'This refund request cannot be updated to the selected status.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'rejected',
            'approved_amount' => null,
        ]);
    }
    /**
     * Admin cannot move an approved refund to refunded directly.
     */
    public function test_admin_cannot_mark_approved_refund_as_refunded_directly(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 500,
            'approved_amount' => 500,
            'refund_method' => 'bkash',
            'status' => 'approved',
        ]);

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'refunded',
            ]
        );

        $response->assertSessionHas(
            'error',
            'This refund request cannot be updated to the selected status.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'approved',
            'approved_amount' => 500,
        ]);
    }
    /**
     * Admin cannot approve a refund with zero amount.
     */
    public function test_admin_cannot_approve_refund_with_zero_amount(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
                'approved_amount' => 0,
            ]
        );

        $response->assertSessionHasErrors([
            'approved_amount',
        ]);

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'pending',
            'approved_amount' => null,
        ]);
    }
    /**
     * Admin cannot approve a refund without an approved amount.
     */
    public function test_admin_cannot_approve_refund_without_approved_amount(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
            ]
        );

        $response->assertSessionHas(
            'error',
            'Please enter an approved refund amount.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'pending',
            'approved_amount' => null,
        ]);
    }
    /**
     * Admin can move an approved refund to processing.
     */
    public function test_admin_can_move_approved_refund_to_processing(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 500,
            'approved_amount' => 400,
            'refund_method' => 'bkash',
            'status' => 'approved',
        ]);

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'processing',
            ]
        );

        $response->assertSessionHas(
            'success',
            'Refund request status updated to Processing successfully.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'processing',
            'approved_amount' => 400,
        ]);

        $this->assertDatabaseHas('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'processing',
            'old_status' => 'approved',
            'new_status' => 'processing',
            'old_amount' => 400,
            'new_amount' => 400,
        ]);
    }
    /**
     * Admin can complete a processing refund.
     */
    public function test_admin_can_complete_processing_refund(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 500,
            'approved_amount' => 400,
            'refund_method' => 'bkash',
            'status' => 'processing',
        ]);

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'refunded',
            ]
        );

        $response->assertSessionHas(
            'success',
            'Refund request status updated to Refunded successfully.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'refunded',
            'approved_amount' => 400,
        ]);

        $this->assertNotNull(
            $refund->fresh()->refunded_at
        );

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);

        $this->assertDatabaseHas('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'refunded',
            'old_status' => 'processing',
            'new_status' => 'refunded',
            'old_amount' => 400,
            'new_amount' => 400,
        ]);
    }
    /**
     * Completing a full refund updates the order payment status.
     */
    public function test_completing_full_refund_updates_order_payment_status(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 1000,
            'approved_amount' => 1000,
            'refund_method' => 'bkash',
            'status' => 'processing',
        ]);

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'refunded',
            ]
        );

        $response->assertSessionHas(
            'success',
            'Refund request status updated to Refunded successfully.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'refunded',
            'approved_amount' => 1000,
        ]);

        $this->assertNotNull(
            $refund->fresh()->refunded_at
        );

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'refunded',
        ]);

        $this->assertDatabaseHas('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'refunded',
            'old_status' => 'processing',
            'new_status' => 'refunded',
            'old_amount' => 1000,
            'new_amount' => 1000,
        ]);
    }
    /**
     * Admin cannot approve another refund after full refund.
     */
    public function test_admin_cannot_approve_another_refund_after_full_refund(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 1000,
            'approved_amount' => 1000,
            'refund_method' => 'bkash',
            'status' => 'refunded',
        ]);

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            500
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
                'approved_amount' => 500,
            ]
        );

        $response->assertSessionHas(
            'error',
            'Approved amount cannot exceed the remaining refundable balance of ৳0.00.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'pending',
            'approved_amount' => null,
        ]);
    }
    /**
     * Rejected refunds do not reduce the remaining refundable balance.
     */
    public function test_rejected_refund_does_not_reduce_remaining_refundable_balance(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 500,
            'refund_method' => 'bkash',
            'status' => 'rejected',
            'admin_note' => 'Request rejected.',
        ]);

        $refund = $this->createPendingRefund(
            $order,
            $customer,
            1000
        );

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'approved',
                'approved_amount' => 1000,
            ]
        );

        $response->assertSessionHas(
            'success',
            'Refund request status updated to Approved successfully.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'approved',
            'approved_amount' => 1000,
        ]);
    }
    /**
     * Admin cannot process a refund that exceeds the updated remaining balance.
     */
    public function test_admin_cannot_process_refund_that_exceeds_updated_remaining_balance(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        // Another refund has already been completed.
        OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 700,
            'approved_amount' => 700,
            'refund_method' => 'bkash',
            'status' => 'refunded',
        ]);

        // This refund was approved before the balance changed.
        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 500,
            'approved_amount' => 500,
            'refund_method' => 'bkash',
            'status' => 'approved',
        ]);

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'processing',
            ]
        );

        $response->assertSessionHas(
            'error',
            'The approved refund amount is invalid or exceeds the remaining refundable balance.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'approved',
            'approved_amount' => 500,
        ]);
    }
    /**
     * Admin cannot complete an already refunded request again.
     */
    public function test_admin_cannot_complete_already_refunded_request_again(): void
    {
        $this->createAdmin();

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = $this->createCancelledPaidOrder(
            $customer,
            1000
        );

        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 400,
            'approved_amount' => 400,
            'refund_method' => 'bkash',
            'status' => 'refunded',
        ]);

        $response = $this->post(
            route('admin.refunds.updateStatus', $refund->id),
            [
                'status' => 'refunded',
            ]
        );

        $response->assertSessionHas(
            'error',
            'This refund request cannot be updated to the selected status.'
        );

        $this->assertDatabaseHas('order_refunds', [
            'id' => $refund->id,
            'status' => 'refunded',
            'approved_amount' => 400,
        ]);

        $this->assertDatabaseMissing('order_refund_logs', [
            'order_refund_id' => $refund->id,
            'action' => 'refunded',
        ]);
    }

}
