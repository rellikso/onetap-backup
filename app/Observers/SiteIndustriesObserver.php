<?php

namespace App\Observers;

use App\Models\SiteIndustries;

class SiteIndustriesObserver
{
    /**
     * Handle the SiteIndustries "created" event.
     */
    public function created(SiteIndustries $siteIndustry): void
    {
        //
    }

    /**
     * Handle the SiteIndustries "updated" event.
     */
    public function updated(SiteIndustries $siteIndustry): void
    {
        //
    }

    /**
     * Handle the SiteIndustries "deleted" event.
     */
    public function deleted(SiteIndustries $siteIndustry): void
    {
        //
    }

    /**
     * Handle the SiteIndustries "restored" event.
     */
    public function restored(SiteIndustries $siteIndustry): void
    {
        //
    }

    /**
     * Handle the SiteIndustries "force deleted" event.
     */
    public function forceDeleted(SiteIndustries $siteIndustry): void
    {
        //
    }

    /**
     * Handle the SiteIndustries "saving" event.
     */
    public function saving(SiteIndustries $siteIndustry): void
    {
        $locales = config('languages');

        foreach ($locales as $locale) {
            $prop = 'site_cover_' . $locale;

            if ($siteIndustry->{$prop}) {
                $siteIndustry->{$prop} = str_replace('\\', '/', $siteIndustry->{$prop});
            }

            $prop = 'mobile_cover_' . $locale;

            if ($siteIndustry->{$prop}) {
                $siteIndustry->{$prop} = str_replace('\\', '/', $siteIndustry->{$prop});
            }
        }
    }

    /**
     * Handle the SiteIndustries "saved" event.
     */
    public function saved(SiteIndustries $siteIndustry): void
    {
        //
    }
}
