<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE TRIGGER prevent_order_refund_logs_update
            BEFORE UPDATE ON order_refund_logs
            FOR EACH ROW
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Refund audit logs cannot be modified.'
        ");

        DB::unprepared("
            CREATE TRIGGER prevent_order_refund_logs_delete
            BEFORE DELETE ON order_refund_logs
            FOR EACH ROW
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Refund audit logs cannot be deleted.'
        ");
    }

    public function down(): void
    {
        DB::unprepared("
            DROP TRIGGER IF EXISTS prevent_order_refund_logs_delete
        ");

        DB::unprepared("
            DROP TRIGGER IF EXISTS prevent_order_refund_logs_update
        ");
    }
};
