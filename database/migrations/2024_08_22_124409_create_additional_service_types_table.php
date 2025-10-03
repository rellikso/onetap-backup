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
        Schema::create('additional_service_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            $table
                ->integer('sort_order')
                ->default(0);

            $table
                ->boolean('enabled')
                ->default(true);

            $table->timestamps();
        });

        Schema::disableForeignKeyConstraints();

        Schema::table('additional_services', function (Blueprint $table) {
            $table
                ->foreignId('additional_service_type_id')
                ->after('currency_id')
                ->constrained('additional_service_types')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('additional_services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('additional_service_type_id');
        });

        Schema::dropIfExists('additional_service_types');
    }
};
