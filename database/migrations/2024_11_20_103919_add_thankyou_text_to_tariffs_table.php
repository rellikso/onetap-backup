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
        Schema::table('tariffs', function (Blueprint $table) {
            $table
                ->string('thankyou_header')
                ->nullable()
                ->after('discount');

            $table
                ->string('thankyou_mobile_header')
                ->nullable()
                ->after('thankyou_header');

            $table
                ->string('thankyou_site_access')
                ->nullable()
                ->after('thankyou_mobile_header');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tariffs', function (Blueprint $table) {
            $table->dropColumn(['thankyou_header', 'thankyou_mobile_header', 'thankyou_site_access']);
        });
    }
};
