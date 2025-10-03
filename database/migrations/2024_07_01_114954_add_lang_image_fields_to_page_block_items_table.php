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
            $table->renameColumn('image', 'image_en');
            $table->renameColumn('images', 'images_en');
        });

        Schema::table('page_block_items', function (Blueprint $table) {
            $table
                ->string('image_uk', 2048)
                ->after('image_en')
                ->nullable();

            $table
                ->text('images_uk')
                ->after('images_en')
                ->nullable();
        });

        Schema::table('page_blocks', function (Blueprint $table) {
            $table->renameColumn('image', 'image_en');
        });

        Schema::table('page_blocks', function (Blueprint $table) {
            $table
                ->string('image_uk', 2048)
                ->after('image_en')
                ->nullable();
        });

        DB::statement('UPDATE `page_block_items` SET `image_uk` = `image_en`, `images_uk` = `images_en`;');

        DB::statement('UPDATE `page_blocks` SET `image_uk` = `image_en`;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_blocks', function (Blueprint $table) {
            $table->dropColumn('image_uk');
        });

        Schema::table('page_blocks', function (Blueprint $table) {
            $table->renameColumn('image_en', 'image');
        });

        Schema::table('page_block_items', function (Blueprint $table) {
            $table->dropColumn(['images_uk', 'image_uk']);
        });

        Schema::table('page_block_items', function (Blueprint $table) {
            $table->renameColumn('images_en', 'images');
            $table->renameColumn('image_en', 'image');
        });
    }
};
