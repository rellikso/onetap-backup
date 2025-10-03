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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('site_id')
                ->nullable()
                ->constrained('sites')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->foreignId('tariff_id')
                ->constrained('tariffs')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unsignedDecimal('subtotal');
            $table->unsignedDecimal('total');

            $table
                ->foreignId('order_status_id')
                ->constrained('order_statuses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
