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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            $table
                ->unsignedBigInteger('parent_id')
                ->default(0);

            $table
                ->foreignId('user_id')
                ->constrained('users', 'id', 'comment_user_id_index')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreignId('article_id')
                ->constrained('blog_articles', 'id', 'comment_article_id_index')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->longText('comment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
