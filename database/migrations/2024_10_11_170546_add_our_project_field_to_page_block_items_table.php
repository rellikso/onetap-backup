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
        Schema::table('page_block_items', function (Blueprint $table) {
            $table
                ->boolean('our_project')
                ->after('images_uk')
                ->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_block_items', function (Blueprint $table) {
            $table->dropColumn('our_project');
        });
    }
};
