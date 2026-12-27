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
        Schema::create('order_refunds', function (Blueprint $table) {
            $table->id();

            // Order and Customer Information
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Optional Related Return Request
            $table->foreignId('order_return_id')
                ->nullable()
                ->constrained('order_returns')
                ->nullOnDelete();

            // Refund Request Information
            $table->string('reason');
            $table->text('customer_note')->nullable();

            // Refund Amount
            $table->decimal('requested_amount', 12, 2);
            $table->decimal('approved_amount', 12, 2)->nullable();

            // Refund Receiving Information
            $table->string('refund_method', 50);
            $table->string('refund_account', 150)->nullable();

            // Refund Status
            $table->string('status', 30)->default('pending');

            // Admin Information
            $table->text('admin_note')->nullable();

            // Refund Completion Date
            $table->timestamp('refunded_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_refunds');
    }
};
