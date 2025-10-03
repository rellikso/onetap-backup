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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->unsignedDecimal('amount')
                ->default(0);

            $table
                ->foreignId('currency_id')
                ->nullable()
                ->constrained('currencies')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->foreignId('withdrawal_method_id')
                ->nullable()
                ->constrained('withdrawal_methods')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string('card_number', 19);
            $table->string('card_holder_name');

            $table
                ->enum('status', ['waiting', 'successful', 'canceled'])
                ->default('waiting');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
