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
                ->string('demo_url', 2048)
                ->after('mobile_cover_en')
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
                ->dropColumn(['demo_url']);
        });
    }
};
