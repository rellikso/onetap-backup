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
        Schema::table('users', function (Blueprint $table) {
            $table
                ->string('name')
                ->nullable()
                ->change();

            $table
                ->string('email')
                ->nullable()
                ->change();

            $table
                ->string('password')
                ->nullable()
                ->change();

            $table
                ->string('phone', 13)
                ->nullable()
                ->after('email');

            $table
                ->string('two_factor_code')
                ->nullable()
                ->after('settings');

            $table
                ->dateTime('two_factor_expires_at')
                ->nullable()
                ->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'two_factor_expires_at', 'two_factor_code']);

            $table
                ->string('password')
                ->nullable(false)
                ->change();

            $table
                ->string('email')
                ->nullable(false)
                ->change();

            $table
                ->string('name')
                ->nullable(false)
                ->change();
        });
    }
};
