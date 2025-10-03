<?php

use App\Models\Pages;
use App\Models\SlugRedirects;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use TCG\Voyager\Models\Translation;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $data = [
            1 => [
                'en' => 'landing',
                'ru' => 'landing',
                'uk' => 'landing'
            ],
            2 => [
                'en' => 'food-delivery',
                'ru' => 'dostavka-edy',
                'uk' => 'dostavka-yizhi'
            ],
            3 => [
                'en' => 'water-delivery',
                'ru' => 'dostavka-vody',
                'uk' => 'dostavka-vody'
            ],
            4 => [
                'en' => 'flower-delivery',
                'ru' => 'dostavka-tsvetov',
                'uk' => 'dostavka-kvitiv'
            ],
            5 => [
                'en' => 'grocery-store',
                'ru' => 'produkty',
                'uk' => 'produkty'
            ],
            6 => [
                'en' => 'coffee-delivery',
                'ru' => 'dostavka-kofe',
                'uk' => 'dostavka-kavy'
            ],
            7 => [
                'en' => 'shoe-store',
                'ru' => 'obuvnoj-magazin',
                'uk' => 'vzuttyevyj-magazyn'
            ],
            8 => [
                'en' => 'connect',
                'ru' => 'podklyuchenie',
                'uk' => 'pidkliuchennia'
            ],
            9 => [
                'en' => 'affiliate',
                'ru' => 'partnerskaya-programma',
                'uk' => 'partnerska-programa'
            ],
            10 => [
                'en' => 'onetaplite',
                'ru' => 'onetaplite',
                'uk' => 'onetaplite'
            ],
            11 => [
                'en' => 'taptoearn',
                'ru' => 'taptoearn',
                'uk' => 'taptoearn'
            ],
            12 => [
                'en' => 'blog',
                'ru' => 'blog',
                'uk' => 'blog'
            ],
            13 => [
                'en' => 'blog_article',
                'ru' => 'blog_article',
                'uk' => 'blog_article'
            ]
        ];

        Schema::table('pages', function (Blueprint $table) {
            $table
                ->string('slug', 2048)
                ->after('id_name')
                ->nullable();
        });

        $pages = Pages::all();

        $pages->map(function ($page) use ($data) {
            foreach (config('languages') as $locale) {
                if ($locale != config('app.locale')) {
                    $page = $page->translate($locale);
                }

                $page->slug = $data[$page->id][$locale];
                $page->save();
            }
        });

        $oldURLs = DB::select("SELECT
	'App\\\\Models\\\\Pages' AS model_type,
	id AS model_id,
	'uk' AS locale,
	id_name AS old_slug
FROM
	pages
WHERE
	pages.id_name != 'landing';");

        foreach ($oldURLs as $oldURL) {
            SlugRedirects::create((array) $oldURL);
        }

        $oldURLs = DB::select("SELECT
	'App\\\\Models\\\\Pages' AS model_type,
	id AS model_id,
	'ru' AS locale,
	id_name AS old_slug
FROM
	pages
WHERE
	pages.id_name != 'landing';");

        foreach ($oldURLs as $oldURL) {
            SlugRedirects::create((array) $oldURL);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $pages = Pages::all();

        $pages->map(function ($page) {
            $idName = $page->getTranslatedAttribute('id_name', 'en');
            $page->id_name = $idName;
            $page->save();
        });

        Translation::where([
            'table_name' => 'pages',
            'column_name' => 'id_name',
        ])
            ->delete();

        Schema::table('pages', function (Blueprint $table) {
            $table
                ->dropColumn('slug');
        });

        SlugRedirects::where([
            'model_type' => Pages::class
        ])
            ->delete();
    }
};
