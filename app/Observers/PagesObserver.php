<?php

namespace App\Observers;

use App\Models\Pages;
use Illuminate\Support\Str;

class PagesObserver
{
    /**
     * Handle the Pages "creating" event.
     */
    public function creating(Pages $page): void
    {
        if (!$page->slug){
            $page->slug = Str::slug($page->meta_title);
        }
    }

    /**
     * Handle the Pages "created" event.
     */
    public function created(Pages $page): void
    {
        //
    }

    /**
     * Handle the Pages "updating" event.
     */
    public function updating(Pages $page): void
    {
        //
    }

    /**
     * Handle the Pages "updated" event.
     */
    public function updated(Pages $page): void
    {
        //
    }

    /**
     * Handle the Pages "deleted" event.
     */
    public function deleted(Pages $page): void
    {
        //
    }

    /**
     * Handle the Pages "restored" event.
     */
    public function restored(Pages $page): void
    {
        //
    }

    /**
     * Handle the Pages "force deleted" event.
     */
    public function forceDeleted(Pages $page): void
    {
        //
    }

    /**
     * Handle the Pages "saving" event.
     */
    public function saving(Pages $page): void
    {
        //
    }

    /**
     * Handle the Pages "saved" event.
     */
    public function saved(Pages $page): void
    {
        //
    }
}
