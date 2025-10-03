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
        Schema::create('blog_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');

            $table
                ->string('slug')
                ->unique('blog_articles_slug_unique');

            $table
                ->string('article_cover_uk', 2048)
                ->nullable();

            $table
                ->string('article_cover_en', 2048)
                ->nullable();

            $table
                ->string('article_cover_ru', 2048)
                ->nullable();

            $table
                ->text('content');

            $table
                ->foreignId('user_id')
                ->nullable()
                ->constrained('users', 'id', 'author_id')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->text('meta_description')
                ->nullable();

            $table
                ->text('meta_keywords')
                ->nullable();

            $table
                ->unsignedBigInteger("views")
                ->default(0);

            $table
                ->boolean('enabled')
                ->default(true);

            $table
                ->dateTime('published_at')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_articles');
    }
};
