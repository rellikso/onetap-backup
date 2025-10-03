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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('card_number', 16);
            $table->string('exp_month', 2);
            $table->string('exp_year', 2);
            $table->string('cvv', 3);

            $table
                ->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->boolean('main')
                ->default(false);

            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table
                ->foreignId('card_id')
                ->nullable()
                ->after('order_status_id')
                ->constrained('cards')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('card_id');
        });

        Schema::dropIfExists('cards');
    }
};
