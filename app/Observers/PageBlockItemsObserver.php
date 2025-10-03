<?php

namespace App\Observers;

use App\Models\PageBlockItems;

class PageBlockItemsObserver
{
    /**
     * Handle the PageBlockItems "created" event.
     */
    public function created(PageBlockItems $pageBlockItem): void
    {
        //
    }

    /**
     * Handle the PageBlockItems "updated" event.
     */
    public function updated(PageBlockItems $pageBlockItem): void
    {
        //
    }

    /**
     * Handle the PageBlockItems "deleted" event.
     */
    public function deleted(PageBlockItems $pageBlockItem): void
    {
        //
    }

    /**
     * Handle the PageBlockItems "restored" event.
     */
    public function restored(PageBlockItems $pageBlockItem): void
    {
        //
    }

    /**
     * Handle the PageBlockItems "force deleted" event.
     */
    public function forceDeleted(PageBlockItems $pageBlockItem): void
    {
        //
    }

    /**
     * Handle the PageBlockItems "saving" event.
     */
    public function saving(PageBlockItems $pageBlockItem): void
    {
        $locales = config('languages');

        foreach ($locales as $locale) {
            $prop = 'image_' . $locale;

            if ($pageBlockItem->{$prop}) {
                $pageBlockItem->{$prop} = str_replace('\\', '/', $pageBlockItem->{$prop});
            }

            $prop = 'images_' . $locale;

            if ($pageBlockItem->{$prop}) {
                $pageBlockItem->{$prop} = str_replace('\\\\', '/', $pageBlockItem->{$prop});
            }
        }
    }

    /**
     * Handle the PageBlockItems "saved" event.
     */
    public function saved(PageBlockItems $pageBlockItem): void
    {
        //
    }
}
