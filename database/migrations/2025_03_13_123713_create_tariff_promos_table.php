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
        Schema::create('tariff_promos', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('tariff_id')
                ->constrained('tariffs')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('name');

            $table
                ->integer('width')
                ->nullable();

            $table
                ->integer('height')
                ->nullable();

            $table
                ->string('preview_uk', 2048)
                ->nullable();

            $table
                ->string('preview_en', 2048)
                ->nullable();

            $table
                ->string('preview_ru', 2048)
                ->nullable();

            $table->string('download_uk', 2048);
            $table->string('download_en', 2048);
            $table->string('download_ru', 2048);
            $table->integer('sort_order');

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
        Schema::dropIfExists('tariff_promos');
    }
};
