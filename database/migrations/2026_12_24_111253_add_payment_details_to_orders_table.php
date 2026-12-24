<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->string('payment_transaction_id', 100)
                ->nullable()
                ->after('payment_status');

            $table->string('payment_sender_number', 30)
                ->nullable()
                ->after('payment_transaction_id');

            $table->timestamp('payment_verified_at')
                ->nullable()
                ->after('payment_sender_number');

            $table->text('payment_admin_note')
                ->nullable()
                ->after('payment_verified_at');

        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropColumn([
                'payment_transaction_id',
                'payment_sender_number',
                'payment_verified_at',
                'payment_admin_note',
            ]);

        });
    }
};
