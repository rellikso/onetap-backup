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
        Schema::create('page_block_items', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('page_id')
                ->constrained('pages')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreignId('page_block_id')
                ->constrained('page_blocks')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->integer('sort_order');

            $table
                ->string('title')
                ->nullable();

            $table
                ->text('content')
                ->nullable();

            $table
                ->string('image', 2048)
                ->nullable();

            $table
                ->text('images')
                ->nullable();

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
        Schema::dropIfExists('page_block_items');
    }
};
