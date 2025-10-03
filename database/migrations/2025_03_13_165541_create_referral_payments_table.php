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
        Schema::create('referral_payments', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('referral_id')
                ->nullable()
                ->constrained('users', 'referral_id')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->foreignId('tariff_id')
                ->nullable()
                ->constrained('tariffs')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->enum('status', ['waiting', 'active', 'canceled'])
                ->default('waiting');

            $table
                ->unsignedDecimal('amount')
                ->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_payments');
    }
};
