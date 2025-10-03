<?php

use App\Models\Servers;
use App\Models\Sites;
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
                ->boolean('shared')
                ->default(false)
                ->after('promoted');
        });

        Schema::table('servers', function (Blueprint $table) {
            $table
                ->boolean('shared')
                ->default(false)
                ->after('site_id');
        });

        Schema::table('servers', function (Blueprint $table) {
            $table->dropForeign('servers_site_id_foreign');
            $table->dropColumn('site_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tariffs', function (Blueprint $table) {
            $table->dropColumn('shared');
        });

        Schema::table('servers', function (Blueprint $table) {
            $table->dropColumn('shared');
        });

        Schema::table('servers', function (Blueprint $table) {
            $table
                ->foreignId('site_id')
                ->after('mysql_password')
                ->nullable()
                ->constrained('sites', 'id', 'servers_site_id_foreign')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        $sites = Sites::all(['id', 'server_id']);

        foreach ($sites as $site) {
            Servers::where([
                'id' => $site->server_id
            ])
                ->update([
                    'site_id' => $site->id,
                ]);
        }
    }
};
