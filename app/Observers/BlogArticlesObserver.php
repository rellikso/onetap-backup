<?php

namespace App\Observers;

use App\Models\BlogArticles;
use Illuminate\Support\Str;

class BlogArticlesObserver
{
    /**
     * Handle the BlogArticles "creating" event.
     */
    public function creating(BlogArticles $blogArticle): void
    {
        if (!$blogArticle->slug){
            $blogArticle->slug = Str::slug($blogArticle->title);

            if ($blogArticle->id) {
                $blogArticle->slug .= '-' . $blogArticle->id;
            }
        }

        $blogArticle->published_at = now();
    }

    /**
     * Handle the BlogArticles "created" event.
     */
    public function created(BlogArticles $blogArticle): void
    {
        $checkFor = '-' . $blogArticle->id;

        if (!Str::endsWith($blogArticle->slug, $checkFor)) {
            $blogArticle->slug .= $checkFor;
            $blogArticle->saveQuietly();
        }
    }

    /**
     * Handle the BlogArticles "updating" event.
     */
    public function updating(BlogArticles $blogArticle): void
    {
        $checkFor = '-' . $blogArticle->id;

        if (!Str::endsWith($blogArticle->slug, $checkFor)) {
            $blogArticle->slug .= $checkFor;
            $blogArticle->saveQuietly();
        }
        /*if ($blogArticle->isDirty('slug')) {
            $blogArticle->slug = $blogArticle->getOriginal('slug');
        }*/
    }

    /**
     * Handle the BlogArticles "updated" event.
     */
    public function updated(BlogArticles $blogArticle): void
    {
        //
    }

    /**
     * Handle the BlogArticles "deleted" event.
     */
    public function deleted(BlogArticles $blogArticle): void
    {
        //
    }

    /**
     * Handle the BlogArticles "restored" event.
     */
    public function restored(BlogArticles $blogArticle): void
    {
        //
    }

    /**
     * Handle the BlogArticles "force deleted" event.
     */
    public function forceDeleted(BlogArticles $blogArticle): void
    {
        //
    }

    /**
     * Handle the BlogArticles "saving" event.
     */
    public function saving(BlogArticles $blogArticle): void
    {
        $locales = config('languages');

        foreach ($locales as $locale) {
            $prop = 'article_cover_' . $locale;

            if ($blogArticle->{$prop}) {
                $blogArticle->{$prop} = str_replace('\\', '/', $blogArticle->{$prop});
            }
        }
    }

    /**
     * Handle the BlogArticles "saved" event.
     */
    public function saved(BlogArticles $blogArticle): void
    {
        //
    }
}
