<?php

namespace App\Models;

use App\Observers\BlogCategoriesObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use TCG\Voyager\Traits\Translatable;

#[ObservedBy([BlogCategoriesObserver::class])]
class BlogCategories extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['name', 'slug', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $fillable = ['name', 'slug', 'meta_title', 'meta_description', 'meta_keywords', 'og_image', 'enabled'];

    public function articles(): HasManyThrough
    {
        return  $this->hasManyThrough(BlogArticles::class, BlogCategoryArticles::class, 'blog_category_id', 'id', 'id', 'blog_article_id');
    }
}
