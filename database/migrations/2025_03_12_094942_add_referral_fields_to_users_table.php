<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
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
                ->string('referral_code', 12)
                ->after('subscribed');

            $table
                ->foreignId('referral_id')
                ->after('referral_code')
                ->nullable()
                ->constrained('users', 'id', 'users_referral_code_foreign')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Artisan::call('db:seed', ['--class' => 'UsersReferralCodesSeeder']);

        Schema::table('users', function (Blueprint $table) {
            $table
                ->string('referral_code', 12)
                ->unique()
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_referral_code_foreign');
            $table->dropColumn(['referral_id', 'referral_code']);
        });
    }
};
