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
        Schema::table('servers', function (Blueprint $table) {
            $table
                ->string('panel_login')
                ->nullable()
                ->after('ip');

            $table
                ->string('panel_password')
                ->nullable()
                ->after('panel_login');

            $table
                ->string('root_password')
                ->nullable()
                ->after('panel_password');

            $table
                ->string('mysql_password')
                ->nullable()
                ->after('root_password');

            $table
                ->foreignId('site_id')
                ->after('mysql_password')
                ->nullable()
                ->constrained('sites', 'id', 'servers_site_id_foreign')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $table->dropColumn(['panel_login', 'panel_password','root_password', 'mysql_password']);
            $table->dropForeign('servers_site_id_foreign');
        });
    }
};
