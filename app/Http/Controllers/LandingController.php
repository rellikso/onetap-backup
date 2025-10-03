<?php

namespace App\Http\Controllers;

use App\Models\PageBlockItems;
use App\Models\PageBlocks;
use App\Models\Pages;
use App\Models\SlugRedirects;
use App\Models\Tariffs;
use App\Models\User;
use App\Models\Videos;
use App\Traits\LandingTrait;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use TCG\Voyager\Models\Translation;

class LandingController extends Controller
{
    use LandingTrait;

    public function index(Request $request) {
        $data = $this->getInitialData($request);

        if (array_key_exists(0, $data['segments']) && $data['segments'][0] === 'r' && array_key_exists(1, $data['segments'])) {
            $refCodeCount = User::where([
                'referral_code' => $data['segments'][1],
            ])
                ->count();

            if ($refCodeCount === 1) {
                $pageSlug = '';
                $data['referralCode'] = $data['segments'][1];
            } else {
                $pageSlug = $data['segments'][0];
            }
        } else {
            $pageSlug = $data['segments'][0] ?? null;
        }

        $pageId = null;

        $redirect = SlugRedirects::where([
            ['model_type', '=', Pages::class],
            ['locale', '=', $data['locale']],
            ['old_slug', '=', $pageSlug],
        ])
            ->first();

        if ($redirect) {
            $pageId = $redirect->model_id;
        }

        $pageIdentifier = Translation::where([
            'table_name' => 'pages',
            'column_name' => 'slug',
            'value' => $pageSlug,
        ])->first();

        if ($pageIdentifier) {
            $pageId = $pageIdentifier->foreign_key;
        }

        $page = Pages::with('translations')
            ->where([
                'enabled' => 1
            ]);

        if (!is_null($pageId)) {
            $page = $page
                ->where([
                    'id' => $pageId,
                ]);
        } else {
            if (!$pageSlug) {
                $page = $page
                    ->whereNull([
                        'slug'
                    ]);
            } else {
                $page = $page
                    ->where([
                        'slug' => $pageSlug,
                    ]);
            }
        }

        $page = $page
            ->firstOrFail();

        $newSlug = null;

        if ($pageSlug) {
            $newSlug = $page->getTranslatedAttribute('slug', $data['locale']);
        }

        if ($redirect) {
            return redirect()->to(str_replace($redirect->old_slug, $newSlug, $request->fullUrl()), 301);
        } elseif ($newSlug && $pageSlug && $newSlug !== $pageSlug) {
            $possibleSlugs = [];

            foreach ($data['locales'] as $lang => $locale) {
                $possibleSlugs[$lang] = $page->getTranslatedAttribute('slug', $lang);
            }

            $slugLocale = array_search($pageSlug, $possibleSlugs);

            if ($slugLocale !== false) {
                return redirect()->to(str_replace($pageSlug, $possibleSlugs[$data['locale']], $request->fullUrl()), 301);
            }

            abort(404);
        }

        $data['page'] = json_decode(json_encode($page->translate($data['locale'])), true);

        SEOTools::jsonLd()->setTitle($data['page']['meta_title'] ?: env('APP_NAME'));
        SEOTools::opengraph()->setTitle($data['page']['meta_title'] ?: env('APP_NAME'));
        SEOTools::metatags()->setTitle($data['page']['meta_title'] ?: env('APP_NAME'));

        SEOTools::jsonLd()->setUrl(route('landing', ['page' => $pageIdentifier]));
        SEOTools::opengraph()->setUrl(route('landing', ['page' => $pageIdentifier]));
        SEOTools::metatags()->setCanonical(route('landing', ['page' => $pageIdentifier]));

        if ($data['page']['meta_description']) {
            SEOTools::jsonLd()->setDescription($data['page']['meta_description']);
            SEOTools::opengraph()->setDescription($data['page']['meta_description']);
            SEOTools::metatags()->setDescription($data['page']['meta_description']);
        }

        if ($data['page']['meta_keywords']) {
            SEOTools::metatags()->setKeywords($data['page']['meta_keywords']);
        }

        if ($data['page']['og_image']) {
            $image = Storage::disk('public')->url($data['page']['og_image']);
            SEOTools::jsonLd()->addImage($image);
            SEOTools::opengraph()->addImage($image);
        }

        $data['seo'] = [
            'jsonLd'    => SEOTools::jsonLd()->generate(),
            'opengraph' => SEOTools::opengraph()->generate(),
            'metaTags'  => SEOTools::metatags()->generate(),
        ];

        $data['styleName'] = $data['page']['own_style'] ? $data['page']['id_name'] : 'landing';

        $pageBlocks = PageBlocks::with('translations')
            ->where([
                'enabled' => 1
            ])
            ->where(function ($query) use ($page) {
                $query
                    ->where(['page_id' => $page->id])
                    ->orWhereNull('page_id');
            })
            ->orderBy('sort_order')
            ->get();

        $addVideos = false;

        $data['page']['pageBlocks'] = $pageBlocks->map(function ($pageBlock) use ($data, &$addVideos) {
            $pageBlock = $pageBlock->translate($data['locale']);
            $pageBlock = json_decode(json_encode($pageBlock), true);

            foreach ($data['locales'] as $key => $lang) {
                if ($pageBlock['image_' . $key]) {
                    $pageBlock['image_' . $key] = Storage::disk('public')->url($pageBlock['image_' . $key]);
                }
            }

            if ($pageBlock['id_name'] == 'videos') {
                $addVideos = true;
            }

            return $pageBlock;
        })
            ->toArray();

        foreach ($data['page']['pageBlocks'] as $key => $pageBlock) {
            $pageBlockItems = PageBlockItems::with('translations')
                ->where([
                    'enabled' => 1,
                    'page_id' => $page->id,
                    'page_block_id' => $pageBlock['id'],
                ])
                ->orderBy('sort_order');

            if ($pageBlock['id_name'] == 'header') {
                $pageBlockItems = $pageBlockItems
                    ->orderBy('our_project');
            }

            $pageBlockItems = $pageBlockItems
                ->get();

            $data['page']['pageBlocks'][$key]['pageBlockItems'] = $pageBlockItems->map(function ($pageBlockItem) use ($data) {
                $pageBlockItem = $pageBlockItem->translate($data['locale']);
                $pageBlockItem = json_decode(json_encode($pageBlockItem), true);

                foreach ($data['locales'] as $key => $lang) {
                    if ($pageBlockItem['image_' . $key]) {
                        $pageBlockItem['image_' . $key] = Storage::disk('public')->url($pageBlockItem['image_' . $key]);
                    }

                    if ($pageBlockItem['images_' . $key]) {
                        $pageBlockItem['images_' . $key] = json_decode($pageBlockItem['images_' . $key], true);

                        foreach ($pageBlockItem['images_' . $key] as $key2 => $source) {
                            $pageBlockItem['images_' . $key][$key2] = Storage::disk('public')->url($source);
                        }
                    }
                }

                return $pageBlockItem;
            })
                ->toArray();

            if ($data['page']['pageBlocks'][$key]['id_name'] == 'common') {
                $data['common'] = $data['page']['pageBlocks'][$key];
                unset($data['page']['pageBlocks'][$key]);
            }
        }

        $tariffs = Tariffs::with([
            'translations' => [],
            'currency' => function ($query) {
                $query
                    ->with('translations')
                    ->select('id', 'symbol_left', 'symbol_right');
            }
        ])
            ->where(['tariffs.enabled' => 1]);

        switch ($data['page']['id_name']) {
            case 'connect':
                $tariffs = $tariffs
                    ->where([
                        'services.enabled' => 1,
                        'services.id_name' => 'app'
                    ])
                    ->join('services', 'services.id', '=', 'tariffs.service_id');
                break;
            case 'onetaplite':
                $tariffs = $tariffs
                    ->where([
                        'services.enabled' => 1,
                        'services.id_name' => 'webapp'
                    ])
                    ->join('services', 'services.id', '=', 'tariffs.service_id');
                break;
            case 'taptoearn':
                $tariffs = $tariffs
                    ->where([
                        'services.enabled' => 1,
                        'services.id_name' => 'game'
                    ])
                    ->join('services', 'services.id', '=', 'tariffs.service_id');
                break;
        }

        $tariffs = $tariffs
            ->orderBy('tariffs.sort_order', 'asc')
            ->get('tariffs.*');

        $data['tariffs'] = $tariffs->map(function ($tariff) use ($data) {
            $currency = $tariff->currency->translate($data['locale']);
            $currency = json_decode(json_encode($currency), true);
            $tariff = $tariff->translate($data['locale']);
            $tariff = json_decode(json_encode($tariff), true);
            $tariff['currency'] = $currency;
            unset($tariff['currency_id']);

            foreach ($data['detailsLocales'] as $key => $lang) {
                $tariff['details_' . $key] = json_decode($tariff['details_' . $key], true);

                if (is_array($tariff['details_' . $key]) && array_key_exists(0, $tariff['details_' . $key]) && array_key_exists('download_link', $tariff['details_' . $key][0])) {
                    $tariff['details_' . $key] = $tariff['details_' . $key][0];
                    $tariff['details_' . $key]['download_link'] = Storage::disk('public')
                        ->url($tariff['details_' . $key]['download_link']);
                }
            }

            return $tariff;
        })
            ->toArray();

        if ($addVideos === true) {
            $videos = Videos::with('translations')
                ->where([
                    'enabled' => 1,
                ])
                ->inRandomOrder()
                ->limit(4)
                ->get();

            $data['videos'] = $videos->map(function ($video) use ($data) {
                $formattedCreatedAt = $video->created_at->translatedFormat($data['format']);

                $video = $video->translate($data['locale']);
                $video = json_decode(json_encode($video), true);

                if ($video['youtube_url']) {
                    $video['src'] = $video['youtube_url'];
                } else {
                    $video['src'] = Storage::disk('public')
                        ->url($video['src']);
                }
                unset($video['youtube_url']);

                if ($video['preview']) {
                    $video['preview'] = Storage::disk('public')
                        ->url($video['preview']);
                } else {
                    unset($video['preview']);
                }

                $video['created_at'] = $formattedCreatedAt;

                return $video;
            })
                ->toArray();
        }

        return view('landing.index', $data);
    }
}
