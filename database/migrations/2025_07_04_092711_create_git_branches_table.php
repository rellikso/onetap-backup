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
        Schema::create('git_branches', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('tariff_id')
                ->constrained('tariffs', 'id', 'git_branches_tariff_id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreignId('industry_id')
                ->constrained('site_industries', 'id', 'git_branches_industry_id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->string('git_branch');

            $table->timestamps();
        });

        Schema::table('git_branches', function (Blueprint $table) {
            $table
                ->index(['tariff_id', 'industry_id'], 'git_branches_tariff_id_industry_id_unique')
                ->unique();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('git_branches');
    }
};
