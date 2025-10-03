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
        Schema::table('site_industries', function (Blueprint $table) {
            $table
                ->string('site_cover_uk', 2048)
                ->after('name')
                ->nullable();

            $table
                ->string('site_cover_en', 2048)
                ->after('site_cover_uk')
                ->nullable();

            $table
                ->string('mobile_cover_uk', 2048)
                ->after('site_cover_en')
                ->nullable();

            $table
                ->string('mobile_cover_en', 2048)
                ->after('mobile_cover_uk')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_industries', function (Blueprint $table) {
            $table
                ->dropColumn(['mobile_cover_en', 'mobile_cover_uk', 'site_cover_en', 'site_cover_uk']);
        });
    }
};
