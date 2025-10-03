<?php

namespace App\Observers;

use App\Models\BlogCategories;
use Illuminate\Support\Str;
use TCG\Voyager\Models\Translation;

class BlogCategoriesObserver
{
    /**
     * Handle the BlogCategories "creating" event.
     */
    public function creating(BlogCategories $blogCategories): void
    {
        if (!$blogCategories->slug) {
            $blogCategories->slug = Str::slug($blogCategories->name);

            if ($blogCategories->id) {
                $blogCategories->slug .= '-' . $blogCategories->id;
            }
        }
    }

    /**
     * Handle the BlogCategories "created" event.
     */
    public function created(BlogCategories $blogCategories): void
    {
        $checkFor = '-' . $blogCategories->id;

        if (!Str::endsWith($blogCategories->slug, $checkFor)) {
            $blogCategories->slug .= $checkFor;

            $blogCategories->saveQuietly();
        }
    }

    /**
     * Handle the BlogCategories "updating" event.
     */
    public function updating(BlogCategories $blogCategories): void
    {
        $checkFor = '-' . $blogCategories->id;

        if (!Str::endsWith($blogCategories->slug, $checkFor)) {
            $blogCategories->slug .= $checkFor;

            $blogCategories->saveQuietly();
        }
        /*if ($blogCategories->isDirty('slug')) {
            $blogCategories->slug = $blogCategories->getOriginal('slug');
        }*/
    }

    /**
     * Handle the BlogCategories "updated" event.
     */
    public function updated(BlogCategories $blogCategories): void
    {
        //
    }

    /**
     * Handle the BlogCategories "deleted" event.
     */
    public function deleted(BlogCategories $blogCategories): void
    {
        //
    }

    /**
     * Handle the BlogCategories "restored" event.
     */
    public function restored(BlogCategories $blogCategories): void
    {
        //
    }

    /**
     * Handle the BlogCategories "force deleted" event.
     */
    public function forceDeleted(BlogCategories $blogCategories): void
    {
        //
    }

    /**
     * Handle the BlogCategories "saving" event.
     */
    public function saving(BlogCategories $blogCategories): void
    {
        //
    }

    /**
     * Handle the BlogCategories "saved" event.
     */
    public function saved(BlogCategories $blogCategories): void
    {
        //
    }
}
