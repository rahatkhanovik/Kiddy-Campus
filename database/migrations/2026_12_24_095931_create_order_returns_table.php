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
        Schema::create('order_returns', function (Blueprint $table) {
            $table->id();

            // Order and Customer Information
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Return Request Information
            $table->text('reason');
            $table->text('customer_note')->nullable();

            // Return Request Status
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'completed'
            ])->default('pending');

            // Admin Information
            $table->text('admin_note')->nullable();

            // Refund Information
            $table->enum('refund_status', [
                'not_required',
                'pending',
                'processing',
                'refunded'
            ])->default('not_required');

            $table->decimal('refund_amount', 10, 2)->nullable();

            $table->timestamps();

            // Prevent Multiple Return Requests for Same Order
            $table->unique('order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_returns');
    }
};
