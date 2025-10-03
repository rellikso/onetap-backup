<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use TCG\Voyager\Models\DataType;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('beta_testers')->truncate();

        Schema::table('beta_testers', function (Blueprint $table) {
            $table->rename('partnership_requests');
        });

        Schema::table('partnership_requests', function (Blueprint $table) {
            $table->renameColumn('email', 'url');
        });

        Schema::table('partnership_requests', function (Blueprint $table) {
            $table
                ->string('url', 2048)
                ->nullable()
                ->change();
        });

        DB::transaction(function () {
            $dataType = DataType::where([
                'name' => 'beta_testers',
                'slug' => 'beta-testers',
            ])
                ->first();

            DB::statement("UPDATE data_types SET name='partnership_requests', slug='partnership-requests', display_name_singular='Запит на партнерство', display_name_plural='Запити на партнерство', model_name=REPLACE(model_name, 'BetaTesters', 'PartnershipRequests') WHERE name='beta_testers' AND slug='beta-testers';");
            DB::statement("UPDATE translations SET value='Partnership Requests' WHERE table_name='data_types' AND column_name='display_name_plural' AND value='Beta Testers';");
            DB::statement("UPDATE translations SET value='Partnership Request' WHERE table_name='data_types' AND column_name='display_name_singular' AND value='Beta Tester';");
            DB::statement("UPDATE data_rows SET field='url', display_name='URL' WHERE data_type_id=" . $dataType->id . " AND field='email' AND display_name='Email';");
            DB::statement("UPDATE translations SET value='URL' WHERE table_name='data_rows' AND column_name='display_name' AND value='Email';");
            DB::statement("UPDATE permissions SET `key`=REPLACE(`key`, 'beta_testers', 'partnership_requests'), table_name=REPLACE(table_name, 'beta_testers', 'partnership_requests') WHERE table_name='beta_testers';");
            DB::statement("UPDATE menu_items SET title='Запити на партнерство', route='voyager.partnership-requests.index' WHERE title='Бета-тестери';");
            DB::statement("UPDATE translations SET value='Partnership Requests' WHERE table_name='menu_items' AND column_name='title' AND value='Beta Testers';");
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('partnership_requests')->truncate();

        Schema::table('partnership_requests', function (Blueprint $table) {
            $table->rename('beta_testers');
        });

        Schema::table('beta_testers', function (Blueprint $table) {
            $table->renameColumn('url', 'email');
        });

        Schema::table('beta_testers', function (Blueprint $table) {
            $table
                ->string('email', 255)
                ->nullable(false)
                ->change();
        });

        DB::transaction(function () {
            $dataType = DataType::where([
                'name' => 'partnership_requests',
                'slug' => 'partnership-requests',
            ])
                ->first();

            DB::statement("UPDATE data_types SET name='beta_testers', slug='beta-testers', display_name_singular='Бета-тестер', display_name_plural='Бета-тестери', model_name=REPLACE(model_name, 'PartnershipRequests', 'BetaTesters') WHERE name='partnership_requests';");
            DB::statement("UPDATE translations SET value='Beta Testers' WHERE table_name='data_types' AND column_name='display_name_plural' AND value='Partnership Requests';");
            DB::statement("UPDATE translations SET value='Beta Tester' WHERE table_name='data_types' AND column_name='display_name_singular' AND value='Partnership Request';");
            DB::statement("UPDATE data_rows SET field='email', display_name='Email' WHERE data_type_id=" . $dataType->id . " AND field='url' AND display_name='URL';");
            DB::statement("UPDATE translations SET value='Email' WHERE table_name='data_rows' AND column_name='display_name' AND value='URL';");
            DB::statement("UPDATE permissions SET `key`=REPLACE(`key`, 'partnership_requests', 'beta_testers'), table_name=REPLACE(table_name, 'partnership_requests', 'beta_testers') WHERE table_name='partnership_requests';");
            DB::statement("UPDATE menu_items SET title='Бета-тестери', route='voyager.beta-testers.index' WHERE title='Запити на партнерство';");
            DB::statement("UPDATE translations SET value='Beta Testers' WHERE table_name='menu_items' AND column_name='title' AND value='Partnership Requests';");
        });

        Schema::enableForeignKeyConstraints();
    }
};
