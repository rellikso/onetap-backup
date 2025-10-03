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
        Schema::table('tariffs', function (Blueprint $table) {
            $table
                ->string('details_uk')
                ->nullable()
                ->after('description');

            $table
                ->string('details_en')
                ->nullable()
                ->after('details_uk');
            $table
                ->string('details_ru')
                ->nullable()
                ->after('details_en');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tariffs', function (Blueprint $table) {
            $table->dropColumn(['details_uk', 'details_en', 'details_ru']);
        });
    }
};
