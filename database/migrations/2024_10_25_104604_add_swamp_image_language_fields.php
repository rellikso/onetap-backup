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
        Schema::table('page_block_items', function (Blueprint $table) {
            $table
                ->string('image_ru', 2048)
                ->after('image_uk')
                ->nullable();

            $table
                ->text('images_ru')
                ->after('images_uk')
                ->nullable();
        });

        Schema::table('page_blocks', function (Blueprint $table) {
            $table
                ->string('image_ru', 2048)
                ->after('image_uk')
                ->nullable();
        });

        DB::statement('UPDATE `page_block_items` SET `image_ru` = `image_uk`, `images_ru` = `images_uk`;');

        DB::statement('UPDATE `page_blocks` SET `image_ru` = `image_uk`;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_blocks', function (Blueprint $table) {
            $table->dropColumn('image_ru');
        });

        Schema::table('page_block_items', function (Blueprint $table) {
            $table->dropColumn(['images_ru', 'image_ru']);
        });
    }
};
