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
        DB::statement("UPDATE page_block_items SET title = REPLACE(title, '14', '') WHERE sort_order = 1 AND page_block_id = 2 AND title like '14%'");
        DB::statement("UPDATE translations SET value = REPLACE(value, '14', '') WHERE table_name = 'page_block_items' AND column_name = 'title' AND  value like '14%'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("UPDATE page_block_items SET title = CONCAT('14', title) WHERE sort_order = 1 AND page_block_id = 2 AND title like ' %'");
        DB::statement("UPDATE translations SET value = CONCAT('14', value) WHERE table_name = 'page_block_items' AND column_name = 'title' AND  value like ' %'");
    }
};
