<?php

namespace App\Services;

use App\Models\PageBlockItems;
use App\Models\PageBlocks;
use App\Models\Pages;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class Page404Service
{
    public function getPageData(): array
    {
        $locale = app()->getLocale();
        $locKeys = config('languages');
        $locValues = [];

        foreach($locKeys as $locKey) {
            $locValues[] = strtoupper($locKey == 'uk' ? 'ua' : $locKey);
        }

        $locales = array_combine($locKeys, $locValues);
        $codeForRemove = 'UA';
        $codeToRemove = 'ru';

        $remoteAddr = request()->server('HTTP_CF_CONNECTING_IP') ?: request()->server('REMOTE_ADDR');
        $excludedIPs = explode(',', env('LOCAL_IPS'));

        if (in_array($remoteAddr, $excludedIPs)) {
            $remoteAddr = '94.124.162.25';
        }

        $addrData = Http::retry(3, 200)->timeout(30)->get(env('IP_API_URL') . $remoteAddr);

        if ($addrData->status() === 200 && $addrData->json()['countryCode'] === $codeForRemove) {
            unset($locales[$codeToRemove]);
        }

        $currLocale = $locales[$locale];
        unset($locales[$locale]);
        $locales = array_merge([$locale => $currLocale], $locales);

        $ourProject = 0;
        $segments = request()->segments();
        $lastSegmentKey = array_key_last($segments);

        foreach ($locales as $key => $lang) {
            if (!is_null($lastSegmentKey) && array_key_exists($lastSegmentKey, $segments) && $segments[$lastSegmentKey] == $key) {
                unset($segments[$lastSegmentKey]);
            }
        }

        $styleName = 'landing';
        $pageIdentifier = 'landing';

        $page = Pages::with('translations')
            ->where(['id_name' => $pageIdentifier, 'enabled' => 1])
            ->firstOrFail();

        $page = json_decode(json_encode($page->translate($locale)), true);

        // SEO
        SEOTools::jsonLd()->setTitle($page['meta_title'] ?: env('APP_NAME'));
        SEOTools::opengraph()->setTitle($page['meta_title'] ?: env('APP_NAME'));
        SEOTools::metatags()->setTitle($page['meta_title'] ?: env('APP_NAME'));

        SEOTools::jsonLd()->setUrl(route('landing', ['page' => $pageIdentifier]));
        SEOTools::opengraph()->setUrl(route('landing', ['page' => $pageIdentifier]));
        SEOTools::metatags()->setCanonical(route('landing', ['page' => $pageIdentifier]));

        if ($page['meta_description']) {
            SEOTools::jsonLd()->setDescription($page['meta_description']);
            SEOTools::opengraph()->setDescription($page['meta_description']);
            SEOTools::metatags()->setDescription($page['meta_description']);
        }

        if ($page['meta_keywords']) {
            SEOTools::metatags()->setKeywords($page['meta_keywords']);
        }

        if ($page['og_image']) {
            $image = Storage::disk('public')->url($page['og_image']);
            SEOTools::jsonLd()->addImage($image);
            SEOTools::opengraph()->addImage($image);
        }

        $seo = [
            'jsonLd'    => SEOTools::jsonLd()->generate(),
            'opengraph' => SEOTools::opengraph()->generate(),
            'metaTags'  => SEOTools::metatags()->generate(),
        ];

        // Page blocks
        $pageBlocks = PageBlocks::with('translations')
            ->where(['enabled' => 1])
            ->where(function ($query) use ($page) {
                $query->where(['page_id' => $page['id']])
                    ->orWhereNull('page_id');
            })
            ->whereIn('id_name', ['header', 'common', 'banner', 'modal', 'cookie_consent', 'menu_templates' ])
            ->orderBy('sort_order')
            ->get();

        $page['pageBlocks'] = $pageBlocks->map(function ($pageBlock) use ($locale, $locales) {
            $pageBlock = $pageBlock->translate($locale);
            $pageBlock = json_decode(json_encode($pageBlock), true);

            foreach ($locales as $key => $lang) {
                if ($pageBlock['image_' . $key]) {
                    $pageBlock['image_' . $key] = Storage::disk('public')->url($pageBlock['image_' . $key]);
                }
            }

            return $pageBlock;
        })->toArray();

        foreach ($page['pageBlocks'] as $key => $pageBlock) {
            $items = PageBlockItems::with('translations')
                ->where([
                    'enabled' => 1,
                    'page_id' => $page['id'],
                    'page_block_id' => $pageBlock['id'],
                ])
                ->orderBy('sort_order');

            if ($pageBlock['id_name'] == 'header') {
                $items = $items
                    ->orderBy('our_project');
            }

            $items = $items
                ->get();

            $page['pageBlocks'][$key]['pageBlockItems'] = $items->map(function ($item) use ($locale, $locales) {
                $item = json_decode(json_encode($item->translate($locale)), true);

                foreach ($locales as $key => $lang) {
                    if ($item['image_' . $key]) {
                        $item['image_' . $key] = Storage::disk('public')->url($item['image_' . $key]);
                    }

                    if ($item['images_' . $key]) {
                        $item['images_' . $key] = json_decode($item['images_' . $key], true);
                        foreach ($item['images_' . $key] as $k => $img) {
                            $item['images_' . $key][$k] = Storage::disk('public')->url($img);
                        }
                    }
                }

                return $item;
            })->toArray();

            if ($page['pageBlocks'][$key]['id_name'] == 'common') {
                $common = $page['pageBlocks'][$key];
                unset($page['pageBlocks'][$key]);
            }
        }

        $url = implode('/', $segments);
        $urlToSwitch = [];

        foreach ($locales as $key => $lang) {
            if ($key != $locale) {
                $urlToSwitch[$key] = ($url ? '/' . $url : '') . '/' . $key;
            }
        }

        $appStoreURL = '#';

        if (setting('site.app_store_url')) {
            $appStoreURL = setting('site.app_store_url');
        }

        $user = request()->user();

        return [
            'page' => $page,
            'common' => $common,
            'appStoreURL' => $appStoreURL,
            'user' => $user,
            'seo' => $seo,
            'styleName' => $styleName,
            'ourProject' => $ourProject,
            'locale' => $locale,
            'locales' => $locales,
            'urlToSwitch' => $urlToSwitch,
        ];
    }
}