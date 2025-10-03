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
        Schema::create('slug_redirects', function (Blueprint $table) {
            $table->id();

            $table->string('model_type');        // Например: App\Models\Page
            $table->unsignedBigInteger('model_id');

            // Локаль и старый slug
            $table->string('locale', 2);        // Например: 'en', 'ru'
            $table->string('old_slug');          // Например: 'about-old'

            // Предотвращаем дублирование (один slug + локаль — одна запись)
            $table->unique(['model_type', 'model_id', 'old_slug', 'locale']);
            $table->index(['model_type', 'model_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slug_redirects');
    }
};
