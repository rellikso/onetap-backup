<?php

namespace App\Observers;

use App\Models\PageBlocks;

class PageBlocksObserver
{
    /**
     * Handle the PageBlocks "created" event.
     */
    public function created(PageBlocks $pageBlock): void
    {
        //
    }

    /**
     * Handle the PageBlocks "updated" event.
     */
    public function updated(PageBlocks $pageBlock): void
    {
        //
    }

    /**
     * Handle the PageBlocks "deleted" event.
     */
    public function deleted(PageBlocks $pageBlock): void
    {
        //
    }

    /**
     * Handle the PageBlocks "restored" event.
     */
    public function restored(PageBlocks $pageBlock): void
    {
        //
    }

    /**
     * Handle the PageBlocks "force deleted" event.
     */
    public function forceDeleted(PageBlocks $pageBlock): void
    {
        //
    }

    /**
     * Handle the PageBlocks "saving" event.
     */
    public function saving(PageBlocks $pageBlock): void
    {
        $locales = config('languages');

        foreach ($locales as $locale) {
            $prop = 'image_' . $locale;

            if ($pageBlock->{$prop}) {
                $pageBlock->{$prop} = str_replace('\\', '/', $pageBlock->{$prop});
            }
        }
    }

    /**
     * Handle the PageBlocks "saved" event.
     */
    public function saved(PageBlocks $pageBlock): void
    {
        //
    }
}
