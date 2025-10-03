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
        Schema::table('blog_articles', function (Blueprint $table) {
            $table
                ->dropIndex('blog_articles_slug_unique');

            $table
                ->string('slug')
                ->nullable()
                ->change();

            $table
                ->string('meta_title')
                ->after('user_id')
                ->nullable();
        });

        Schema::table('blog_categories', function (Blueprint $table) {
            $table
                ->dropIndex('blog_categories_slug_unique');

            $table
                ->string('slug')
                ->nullable()
                ->change();

            $table
                ->string('meta_title')
                ->after('slug')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_articles', function (Blueprint $table) {
            $table
                ->string('slug')
                ->nullable(false)
                ->unique('blog_articles_slug_unique')
                ->change();

            $table->dropColumn('meta_title');
        });

        Schema::table('blog_categories', function (Blueprint $table) {
            $table
                ->string('slug')
                ->nullable(false)
                ->unique('blog_categories_slug_unique')
                ->change();

            $table->dropColumn('meta_title');
        });
    }
};
