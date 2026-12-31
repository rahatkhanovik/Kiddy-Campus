<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_refund_logs', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Related Refund
            $table->foreignId('order_refund_id')
                ->constrained('order_refunds')
                ->restrictOnDelete();

            // Related Order
            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            // User who performed the action
            // Nullable for future system-generated actions
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Action: requested, approved, rejected,
            // processing, refunded, etc.
            $table->string('action', 50);

            // Previous and New Refund Status
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);

            // Previous and New Approved Amount
            $table->decimal('old_amount', 12, 2)->nullable();
            $table->decimal('new_amount', 12, 2)->nullable();

            // Note at the time of the action
            $table->text('note')->nullable();

            // Created At and Updated At
            $table->timestamps();

            // Useful for displaying refund history
            $table->index(
                ['order_refund_id', 'created_at'],
                'refund_logs_refund_history_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_refund_logs');
    }
};
