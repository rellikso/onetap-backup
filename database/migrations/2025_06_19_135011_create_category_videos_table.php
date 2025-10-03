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
        Schema::create('category_videos', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('category_id')
                ->constrained('video_categories', 'id', 'category_videos_category_id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreignId('video_id')
                ->constrained('videos', 'id', 'category_videos_video_id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_videos');
    }
};
