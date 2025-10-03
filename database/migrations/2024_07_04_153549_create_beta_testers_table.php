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
        Schema::create('beta_testers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email');

            $table
                ->foreignId('site_industry_id')
                ->nullable()
                ->constrained('site_industries')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table
                ->text('message')
                ->nullable();

            $table
                ->enum('status', ['pending', 'processing', 'accepted', 'declined'])
                ->default('pending');

            $table
                ->text('admin_comment')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beta_testers');
    }
};
