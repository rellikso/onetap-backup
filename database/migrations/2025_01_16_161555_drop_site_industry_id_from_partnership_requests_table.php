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
        Schema::table('partnership_requests', function (Blueprint $table) {
            $table->dropForeign('beta_testers_site_industry_id_foreign');
            $table->dropColumn('site_industry_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partnership_requests', function (Blueprint $table) {
            $table
                ->foreignId('site_industry_id')
                ->after('email')
                ->nullable()
                ->constrained('site_industries', 'id', 'beta_testers_site_industry_id_foreign')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }
};
