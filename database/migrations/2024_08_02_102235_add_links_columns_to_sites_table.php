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
        Schema::table('sites', function (Blueprint $table) {
            $table
                ->string('direct_app_url', 2048)
                ->after('expires_at')
                ->nullable();

            $table
                ->string('google_play_url', 2048)
                ->after('direct_app_url')
                ->nullable();

            $table
                ->string('app_store_url', 2048)
                ->after('google_play_url')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table
                ->dropColumn(['direct_app_url', 'google_play_url', 'app_store_url']);
        });
    }
};
