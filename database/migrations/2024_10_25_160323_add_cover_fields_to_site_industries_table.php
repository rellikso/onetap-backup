<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_industries', function (Blueprint $table) {
            $table
                ->string('site_cover_ru', 2048)
                ->after('site_cover_en')
                ->nullable();

            $table
                ->string('mobile_cover_ru', 2048)
                ->after('mobile_cover_en')
                ->nullable();
        });

        DB::statement('UPDATE `site_industries` SET `site_cover_ru` = `site_cover_uk`, `mobile_cover_ru` = `mobile_cover_uk`;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_industries', function (Blueprint $table) {
            $table
                ->dropColumn(['mobile_cover_ru', 'site_cover_ru']);
        });
    }
};
