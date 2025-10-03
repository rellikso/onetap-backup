<?php

namespace App\Models;

use App\Observers\BlogArticlesObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use TCG\Voyager\Traits\Translatable;

#[ObservedBy([BlogArticlesObserver::class])]
class BlogArticles extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['title', 'slug', 'intro', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $fillable = ['title', 'slug', 'article_cover_uk', 'article_cover_en', 'article_cover_ru', 'intro', 'content', 'user_id', 'meta_title', 'meta_description', 'meta_keywords', 'enabled', 'published_at'];

    protected $appends = ['reading_time'];

    public function author(): HasOne
    {
        return  $this->hasOne(User::class, 'id', 'user_id');
    }

    public function categories(): HasManyThrough
    {
        return  $this->hasManyThrough(BlogCategories::class, BlogCategoryArticles::class, 'blog_article_id', 'id', 'id', 'blog_category_id');
    }

    public function related(): HasManyThrough
    {
        return  $this->hasManyThrough(BlogArticles::class, RelatedArticles::class, 'article_id', 'id', 'id', 'related_id');
    }

    public function relations(): HasManyThrough
    {
        return  $this->hasManyThrough(BlogArticles::class, RelatedArticles::class, 'related_id', 'id', 'id', 'article_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comments::class, 'article_id', 'id');
    }

    public function getReadingTimeAttribute(): int
    {
        $locale = app()->getLocale();

        $translation = $this->translate($locale, config('app.fallback_locale'));
        $text = $translation->intro . ' ' . $translation->content;

        $baseWpm = $this->wpmForLanguage($locale);
        $adjustedWpm = $this->adjustWpmByReadability($text, $baseWpm);

        $wordCount = str_word_count(strip_tags($text));
        return ceil($wordCount / $adjustedWpm);
    }

    protected function wpmForLanguage(string $lang): int
    {
        return match ($lang) {
            'en' => 230,
            'ru' => 180,
            'uk' => 180,
            default => 200,
        };
    }

    protected function adjustWpmByReadability(string $text, int $baseWpm): int
    {
        $text = strip_tags($text);
        $words = str_word_count($text);
        $sentences = preg_match_all('/[.!?]/', $text);
        $syllables = preg_match_all('/[aeiouyаеёиоуыэюяіїєґ]{1,2}/iu', $text); // мультиязычный паттерн

        if ($words === 0 || $sentences === 0) {
            return $baseWpm;
        }

        // Flesch Reading Ease Formula
        $score = 206.835 - (1.015 * ($words / $sentences)) - (84.6 * ($syllables / $words));

        // Коррекция WPM
        return match (true) {
            $score >= 80 => (int) ($baseWpm * 1.1),
            $score >= 60 => $baseWpm,
            $score >= 40 => (int) ($baseWpm * 0.9),
            default      => (int) ($baseWpm * 0.8),
        };
    }
}
