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
        Schema::create('additional_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            $table
                ->float('price_month')
                ->default(0);

            $table
                ->float('price_year')
                ->default(0);

            $table
                ->float('price_add_to_site')
                ->default(0);

            $table
                ->foreignId('currency_id')
                ->nullable()
                ->constrained('currencies')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->integer('sort_order')
                ->default(0);

            $table
                ->boolean('enabled')
                ->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('additional_services');
    }
};
