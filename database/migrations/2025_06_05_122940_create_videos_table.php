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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');

            $table
                ->string('preview', 2048)
                ->nullable();

            $table
                ->string('src', 2048)
                ->nullable();

            $table
                ->string('youtube_url', 2048)
                ->nullable();

            $table->string('duration', 7);

            $table
                ->boolean('enabled')
                ->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
