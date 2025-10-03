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
        Schema::create('page_blocks', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('page_id')
                ->nullable()
                ->constrained('pages')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string('id_name');

            $table
                ->string('title')
                ->nullable();

            $table
                ->text('content')
                ->nullable();

            $table
                ->string('image', 2048)
                ->nullable();

            $table->integer('sort_order');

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
        Schema::dropIfExists('page_blocks');
    }
};
