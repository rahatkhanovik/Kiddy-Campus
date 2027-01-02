<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderRefund;
use App\Models\OrderRefundLog;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class OrderRefundLogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a refund audit log for testing.
     */
    private function createAuditLog(): OrderRefundLog
    {
        $user = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => 'Test Customer',
            'phone' => '01700000000',
            'email' => $user->email,
            'address' => 'Test Address, Dhaka',
            'order_number' => 'TEST-' . uniqid(),
            'subtotal' => 1000,
            'delivery_charge' => 0,
            'total' => 1000,
            'payment_method' => 'bkash',
            'payment_status' => 'paid',
            'status' => 'cancelled',
        ]);

        $refund = OrderRefund::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'reason' => 'order_cancelled',
            'requested_amount' => 500,
            'refund_method' => 'bkash',
            'status' => 'pending',
        ]);

        return OrderRefundLog::create([
            'order_refund_id' => $refund->id,
            'order_id' => $order->id,
            'changed_by' => $user->id,
            'action' => 'refund_requested',
            'old_status' => null,
            'new_status' => 'pending',
            'old_amount' => null,
            'new_amount' => 500,
            'note' => 'Test audit log',
        ]);
    }

    /**
     * Audit logs can be created.
     */
    public function test_refund_audit_log_can_be_created(): void
    {
        $log = $this->createAuditLog();

        $this->assertDatabaseHas('order_refund_logs', [
            'id' => $log->id,
            'action' => 'refund_requested',
            'new_status' => 'pending',
        ]);
    }

    /**
     * Eloquent model updates are blocked.
     */
    public function test_refund_audit_log_cannot_be_updated_through_eloquent(): void
    {
        $log = $this->createAuditLog();

        try {
            $log->update([
                'new_status' => 'approved',
            ]);

            $this->fail('Audit log update should have been blocked.');
        } catch (LogicException $exception) {
            $this->assertSame(
                'Refund audit logs cannot be modified.',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseHas('order_refund_logs', [
            'id' => $log->id,
            'new_status' => 'pending',
        ]);
    }

    /**
     * Eloquent model deletes are blocked.
     */
    public function test_refund_audit_log_cannot_be_deleted_through_eloquent(): void
    {
        $log = $this->createAuditLog();

        try {
            $log->delete();

            $this->fail('Audit log deletion should have been blocked.');
        } catch (LogicException $exception) {
            $this->assertSame(
                'Refund audit logs cannot be deleted.',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseHas('order_refund_logs', [
            'id' => $log->id,
        ]);
    }

    /**
     * Direct database updates are blocked by the database trigger.
     */
    public function test_refund_audit_log_cannot_be_updated_through_database_query(): void
    {
        $log = $this->createAuditLog();

        try {
            \Illuminate\Support\Facades\DB::table('order_refund_logs')
                ->where('id', $log->id)
                ->update([
                    'new_status' => 'approved',
                ]);

            $this->fail('Database trigger should have blocked the update.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString(
                'Refund audit logs cannot be modified.',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseHas('order_refund_logs', [
            'id' => $log->id,
            'new_status' => 'pending',
        ]);
    }

    /**
     * Direct database deletes are blocked by the database trigger.
     */
    public function test_refund_audit_log_cannot_be_deleted_through_database_query(): void
    {
        $log = $this->createAuditLog();

        try {
            \Illuminate\Support\Facades\DB::table('order_refund_logs')
                ->where('id', $log->id)
                ->delete();

            $this->fail('Database trigger should have blocked the deletion.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString(
                'Refund audit logs cannot be deleted.',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseHas('order_refund_logs', [
            'id' => $log->id,
        ]);
    }
}
