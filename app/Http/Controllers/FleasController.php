<?php

namespace App\Http\Controllers;

use App\Models\BlogArticles;
use App\Models\BlogCategories;
use App\Models\Comments;
use App\Models\PageBlockItems;
use App\Models\PageBlocks;
use App\Models\Pages;
use App\Models\SlugRedirects;
use App\Models\User;
use App\Traits\LandingTrait;
use Artesaos\SEOTools\Facades\SEOTools;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FleasController extends Controller
{
    use LandingTrait;

    public function index(Request $request, $authorSlug = null, $categorySlug = null, $period = null, $perPage = null)
    {
        $data = $this->getInitialData($request);

        $authorExists = array_search('authors', $data['segments']);

        if ($authorExists !== false) {
            $data['authorSlug'] = $authorSlug = $data['segments'][$authorExists + 1];
        } else {
            $data['authorSlug'] = $authorSlug = null;
        }

        $categoryExists = array_search('categories', $data['segments']);

        if ($categoryExists !== false) {
            $data['categorySlug'] = $categorySlug = $data['segments'][$categoryExists + 1];
        } else {
            $data['categorySlug'] = $categorySlug = null;
        }

        $periodExists = array_search('period', $data['segments']);

        if ($periodExists !== false) {
            $period = $data['period'] = $data['segments'][$periodExists + 1];
        } else {
            $period = $data['period'] = null;
        }

        $data['periods'] = [3, 7, 14];

        if (!is_null($data['period']) && !in_array($data['period'], $data['periods'])) {
            abort(404);
        }

        $perPageExists = array_search('perpage', $data['segments']);

        if ($perPageExists !== false) {
            $perPage = $data['perPage'] = $data['segments'][$perPageExists + 1];
        } else {
            $perPage = $data['perPage'] = 9;
        }

        $data['perPages'] = [9, 18, 27];

        if (!is_null($data['perPage']) && !in_array($data['perPage'], $data['perPages'])) {
            abort(404);
        }

        $pageExists = array_search('page', $data['segments']);

        if ($pageExists !== false) {
            $realPage = $data['realPage'] = (int)$data['segments'][$pageExists + 1];
        } else {
            $realPage = $data['realPage'] = 1;
        }

        $request->merge(['page' => $realPage]);

        $page = Pages::with('translations')
            ->where([
                'id_name' => 'blog',
                'enabled' => 1
            ])
            ->firstOrFail();

        $data['page'] = json_decode(json_encode($page->translate($data['locale'])), true);

        SEOTools::jsonLd()->setTitle($data['page']['meta_title'] ?: env('APP_NAME'));
        SEOTools::opengraph()->setTitle($data['page']['meta_title'] ?: env('APP_NAME'));
        SEOTools::metatags()->setTitle($data['page']['meta_title'] ?: env('APP_NAME'));

        SEOTools::jsonLd()->setUrl(route('blog'));
        SEOTools::opengraph()->setUrl(route('blog'));
        SEOTools::metatags()->setCanonical(route('blog'));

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

        $data['styleName'] = 'landing';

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

        $data['page']['pageBlocks'] = $pageBlocks->map(function ($pageBlock) use ($data) {
            $pageBlock = $pageBlock->translate($data['locale']);
            $pageBlock = json_decode(json_encode($pageBlock), true);

            foreach ($data['locales'] as $key => $lang) {
                if ($pageBlock['image_' . $key]) {
                    $pageBlock['image_' . $key] = Storage::disk('public')->url($pageBlock['image_' . $key]);
                }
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

        $mostPopular = BlogArticles::with([
            'translations',
            'author',
            'categories.translations',
            ])
            ->orderBy('views', 'desc')
            ->first(['id', 'title', 'slug', 'user_id', 'article_cover_' . $data['locale'], 'content', 'published_at']);

        if ($mostPopular) {
            $mostPopular = $mostPopular->translate($data['locale']);

            $author = json_decode(json_encode($mostPopular->author), true);

            $categories = $mostPopular->categories->map(function ($category) use ($data) {
                $category = $category->translate($data['locale']);
                $category = json_decode(json_encode($category), true);

                return $category;
            })
                ->toArray();

            $data['mostPopular'] = json_decode(json_encode($mostPopular), true);

            if (!empty($data['mostPopular'])) {
                if ($data['mostPopular']['article_cover_' . $data['locale']]) {
                    $data['mostPopular']['article_cover_' . $data['locale']] = Storage::disk('public')->url($data['mostPopular']['article_cover_' . $data['locale']]);
                }

                if ($author) {
                    $data['mostPopular']['author'] = $author;
                    $data['mostPopular']['author']['avatar'] = Storage::disk('public')->url($data['mostPopular']['author']['avatar']);
                }
                $data['mostPopular']['categories'] = $categories;
                $data['mostPopular']['published_at'] = Carbon::parse($data['mostPopular']['published_at'])->translatedFormat('d F');
                $data['mostPopular']['content'] = strip_tags($data['mostPopular']['content']);
                $preview = mb_substr($data['mostPopular']['content'], 0, 333, 'UTF-8');
                $data['mostPopular']['content'] = mb_substr($data['mostPopular']['content'], 333, null, 'UTF-8');

                if (preg_match('/^[^\s\p{P}\p{S}]*(?=[\s\p{P}\p{S}])/simUu', $data['mostPopular']['content'], $contentTail)) {
                    $contentTail = $contentTail[0];
                } else {
                    $contentTail = "";
                }

                $data['mostPopular']['content'] = $preview . $contentTail . '...';
            }
        } else {
            $data['mostPopular'] = [];
        }

        $articles = BlogArticles::with([
            'translations',
            'author',
            'categories.translations',
        ])
            ->where(['enabled' => 1]);

        if ($categorySlug) {
            $data['categoryId'] = $this->getIdBySlug($categorySlug);

            $redirect = SlugRedirects::where([
                ['model_type', '=', BlogCategories::class],
                ['model_id', '=', $data['categoryId']],
                ['locale', '=', $data['locale']],
                ['old_slug', '=', $categorySlug],
            ])
                ->first();

            $currCategory = BlogCategories::where([
                    'id' => $data['categoryId'],
                    'enabled' => 1,
                ])
                ->firstOrFail();

            $newSlug = $currCategory->getTranslatedAttribute('slug', $data['locale']);

            if ($redirect) {
                return redirect()->to(str_replace($redirect->old_slug, $newSlug, $request->fullUrl()), 301);
            } elseif ($newSlug !== $categorySlug) {
                $possibleSlugs = [];

                foreach ($data['locales'] as $lang => $locale) {
                    $possibleSlugs[$lang] = $currCategory->getTranslatedAttribute('slug', $lang);
                }

                $slugLocale = array_search($categorySlug, $possibleSlugs);

                if ($slugLocale !== false) {
                    return redirect()->to(str_replace($categorySlug, $possibleSlugs[$data['locale']], $request->fullUrl()), 301);
                }

                abort(404);
            }

            if (!$authorSlug) {
                $currCategory = $currCategory->translate($data['locale']);

                SEOTools::jsonLd()->setTitle($currCategory->meta_title ?: $currCategory->name);
                SEOTools::opengraph()->setTitle($currCategory->meta_title ?: $currCategory->name);
                SEOTools::metatags()->setTitle($currCategory->meta_title ?: $currCategory->name);

                SEOTools::jsonLd()->setUrl(route('blog.category', ['categorySlug' => $currCategory->slug]));
                SEOTools::opengraph()->setUrl(route('blog.category', ['categorySlug' => $currCategory->slug]));
                SEOTools::metatags()->setCanonical(route('blog.category', ['categorySlug' => $currCategory->slug]));

                if ($currCategory->meta_description) {
                    SEOTools::jsonLd()->setDescription($currCategory->meta_description);
                    SEOTools::opengraph()->setDescription($currCategory->meta_description);
                    SEOTools::metatags()->setDescription($currCategory->meta_description);
                }

                if ($currCategory->meta_keywords) {
                    SEOTools::metatags()->setKeywords($currCategory->meta_keywords);
                }

                if ($currCategory->og_image) {
                    $image = Storage::disk('public')->url($currCategory->og_image);
                    SEOTools::jsonLd()->addImage($image);
                    SEOTools::opengraph()->addImage($image);
                }
            }

            $articles = $articles
                ->where(['bca.blog_category_id' => $data['categoryId']])
                ->join('blog_category_articles as bca', 'blog_articles.id', '=', 'bca.blog_article_id');
        }


        if ($authorSlug) {
            $data['authorId'] = $this->getIdBySlug($authorSlug);

            $currAuthor = User::where([
                'id' => $data['authorId'],
                'slug' => $authorSlug,
            ])
                ->firstOrFail();

            SEOTools::jsonLd()->setTitle($currAuthor->name);
            SEOTools::opengraph()->setTitle($currAuthor->name);
            SEOTools::metatags()->setTitle($currAuthor->name);

            SEOTools::jsonLd()->setUrl(route('blog.author', ['authorSlug' => $currAuthor->slug]));
            SEOTools::opengraph()->setUrl(route('blog.author', ['authorSlug' => $currAuthor->slug]));
            SEOTools::metatags()->setCanonical(route('blog.author', ['authorSlug' => $currAuthor->slug]));

            /*
            if ($currAuthor->meta_description) {
                SEOTools::jsonLd()->setDescription($currAuthor->meta_description);
                SEOTools::opengraph()->setDescription($currAuthor->meta_description);
                SEOTools::metatags()->setDescription($currAuthor->meta_description);
            }

            if ($currAuthor->meta_keywords) {
                SEOTools::metatags()->setKeywords($currAuthor->meta_keywords);
            }
            */

            if ($currAuthor->avatar) {
                $image = Storage::disk('public')->url($currAuthor->avatar);
                SEOTools::jsonLd()->addImage($image);
                SEOTools::opengraph()->addImage($image);
            }

            $articles = $articles
                ->where(['blog_articles.user_id' => $data['authorId']]);
        }

        if ($period) {
            $articles = $articles
                ->where('published_at', '>=', date('Y-m-d 00:00:00', strtotime('-' . $period . ' days')));
        }

        $articles = $articles
            ->orderBy('published_at', 'desc')
            ->paginate($perPage, ['blog_articles.id', 'title', 'slug', 'user_id', 'article_cover_' . $data['locale'], 'intro', 'content', 'published_at']);

        $data['articles'] = $articles->map(function ($article) use ($data) {
            $author = json_decode(json_encode($article->author), true);

            $categories = $article->categories->map(function ($category) use ($data) {
                $category = $category->translate($data['locale']);
                $category = json_decode(json_encode($category), true);

                return $category;
            })
                ->toArray();

            $article = $article->translate($data['locale']);
            $article = json_decode(json_encode($article), true);

            if ($article['article_cover_' . $data['locale']]) {
                $article['article_cover_' . $data['locale']] = Storage::disk('public')->url($article['article_cover_' . $data['locale']]);
            }

            if ($author) {
                $article['author'] = $author;
                $article['author']['avatar'] = Storage::disk('public')->url($article['author']['avatar']);
            }

            $article['categories'] = $categories;
            $article['published_at'] = Carbon::parse($article['published_at'])->translatedFormat($data['format']);
            $preview = mb_trim(mb_substr((!empty(mb_trim(strip_tags($article['intro']), null, 'UTF-8')) ? $article['intro'] : $article['content']), 0, 333, 'UTF-8'), null, 'UTF-8');

            if (preg_match('/^[^\s\p{P}\p{S}]*(?=[\s\p{P}\p{S}])/simUu', $preview, $contentTail)) {
                $contentTail = $contentTail[0];
            } else {
                $contentTail = "";
            }

            if (preg_match('%</[^<>]+>$%iu', $preview, $closingTags)) {
                $closingTags = $closingTags[0];
                $article['intro'] = preg_replace('%</[^<>]+>$%i', '...' . $closingTags, $preview);
            } else {
                $article['intro'] = $preview . $contentTail . '...';
            }


            return $article;
        })
            ->toArray();

        $data['pagination'] = $articles
            ->onEachSide(1)
            ->withQueryString()
            ->links('pagination.blog');

        $patterns = '#\?page=#';

        $replacements = '/page/';
        $one = preg_replace($patterns, $replacements, $data['pagination']);
        $one = str_replace('/' .  $data['locale']. '/', '/', $one);

        $pattern2 = '#page/([1-9]+[0-9]*)/page/([1-9]+[0-9]*)#';
        $replacements2 = 'page/$2';
        $data['pagination'] = preg_replace($pattern2, $replacements2, $one);

        $categories = BlogCategories::with('translations')
            ->where(['enabled' => 1])
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'slug', 'meta_description', 'meta_keywords']);

        $data['categories'] = $categories->map(function ($category) use ($data) {
            $category = $category->translate($data['locale']);
            $category = json_decode(json_encode($category), true);

            return $category;
        })
            ->toArray();

        $authorPull = BlogArticles::distinct()
            ->pluck('user_id')
            ->toArray();

        $data['authors'] = User::whereIn('id', $authorPull)
            ->orderBy('name', 'asc')
            ->pluck('name', 'id')
            ->toArray();

        $data['seo'] = [
            'jsonLd'    => SEOTools::jsonLd()->generate(),
            'opengraph' => SEOTools::opengraph()->generate(),
            'metaTags'  => SEOTools::metatags()->generate(),
        ];

        return view('landing.fleas.index', $data);
    }

    public function article(Request $request, $slug)
    {
        $data = $this->getInitialData($request);

        $page = Pages::with('translations')
            ->where([
                'id_name' => 'blog_article',
                'enabled' => 1
            ])
            ->firstOrFail();

        $data['page'] = json_decode(json_encode($page->translate($data['locale'])), true);

        $data['styleName'] = 'landing';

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

        $data['page']['pageBlocks'] = $pageBlocks->map(function ($pageBlock) use ($data) {
            $pageBlock = $pageBlock->translate($data['locale']);
            $pageBlock = json_decode(json_encode($pageBlock), true);

            foreach ($data['locales'] as $key => $lang) {
                if ($pageBlock['image_' . $key]) {
                    $pageBlock['image_' . $key] = Storage::disk('public')->url($pageBlock['image_' . $key]);
                }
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

        $articleId = $this->getIdBySlug($slug);

        $redirect = SlugRedirects::where([
            ['model_type', '=', BlogArticles::class],
            ['model_id', '=', $articleId],
            ['locale', '=', $data['locale']],
            ['old_slug', '=', $slug],
        ])
            ->first();

        $article = BlogArticles::with([
            'translations',
            'author',
            'related' => function ($query) {
                $query->with([
                    'translations',
                    'categories' => function ($query2) {
                        $query2->with('translations');
                        $query2->where('enabled', '=', 1);
                        $query2->orderBy('name', 'asc');
                    },
                    'author',
                ]);
                $query->where('enabled', '=', 1);
                $query->orderBy('published_at', 'desc');
            },
            'relations' => function ($query) {
                $query->with([
                    'translations',
                    'categories' => function ($query2) {
                        $query2->with('translations');
                        $query2->where('enabled', '=', 1);
                        $query2->orderBy('name', 'asc');
                    },
                    'author',
                ]);
                $query->where('enabled', '=', 1);
                $query->orderBy('published_at', 'desc');
            },
            'comments' => function ($query) {
                $query
                    ->where([
                        'parent_id' => 0,
                    ])
                    ->withCount('likes')
                    ->withCount([
                        'likesByCurrentUser as liked' => function ($query) {
                            $query
                                ->select(DB::raw('count(*)'));
                        }
                    ])
                    ->with([
                        'author',
                        'children' => function ($query2) {
                            $query2
                                ->withCount('likes')
                                ->withCount([
                                    'likesByCurrentUser as liked' => function ($query3) {
                                        $query3
                                            ->select(DB::raw("count(*)"));
                                    }
                                ])
                                ->with([
                                    'author',
                                ])
                                ->orderBy('created_at', 'asc');
                        }
                    ])
                    ->orderBy('created_at', 'desc');
            },
        ])
            ->where([
                ['enabled', '=', 1],
                ['published_at', '<=', now()],
            ])
            ->findOrFail($articleId);

        $newSlug = $article->getTranslatedAttribute('slug', $data['locale']);

        if ($redirect) {
            return redirect()->to(str_replace($redirect->old_slug, $newSlug, $request->fullUrl()), 301);
        } elseif ($newSlug !== $slug) {
            $possibleSlugs = [];

            foreach ($data['locales'] as $lang => $locale) {
                $possibleSlugs[$lang] = $article->getTranslatedAttribute('slug', $lang);
            }

            $slugLocale = array_search($slug, $possibleSlugs);

            if ($slugLocale !== false) {
                return redirect()->to(str_replace($slug, $possibleSlugs[$data['locale']], $request->fullUrl()), 301);
            }

            abort(404);
        }

        $author = json_decode(json_encode($article->author), true);

        $comments = $article->comments->map(function ($comment) use ($data) {
            if (!filter_var($comment->author->avatar, FILTER_VALIDATE_URL)) {
                $comment->author->avatar = Storage::disk('public')->url($comment->author->avatar);
            }

            $formattedCreatedAt = $comment->created_at->translatedFormat($data['format']);

            $children = $comment->children->map(function ($child) use ($data) {
                if (!filter_var($child->author->avatar, FILTER_VALIDATE_URL)) {
                    $child->author->avatar = Storage::disk('public')->url($child->author->avatar);
                }

                $childFormattedCreatedAt = $child->created_at->translatedFormat($data['format']);

                return [
                    'id' => $child->id,
                    'message' => $child->comment,
                    'author' => [
                        'name' => $child->author->name,
                        'avatar' => $child->author->avatar,
                    ],
                    'created_at' => $childFormattedCreatedAt,
                    'likes' => numbersFormat($child->likes->count()),
                    'liked' => $child->liked,
                ];
            })
                ->toArray();

            return [
                'id' => $comment->id,
                'message' => $comment->comment,
                'author' => [
                    'name' => $comment->author->name,
                    'avatar' => $comment->author->avatar,
                ],
                'created_at' => $formattedCreatedAt,
                'likes' => numbersFormat($comment->likes->count()),
                'liked' => $comment->liked,
                'children' => $children,
            ];
        })
            ->toArray();

        if (!is_null($article->related)) {
            $relateds = $article->related->map(function ($related) use ($data) {
                $categories = $related->categories->map(function ($category) use ($data) {
                    $category = $category->translate($data['locale']);
                    $category = json_decode(json_encode($category), true);

                    return $category;
                })
                    ->toArray();

                $author = json_decode(json_encode($related->author), true);

                $related = $related->translate($data['locale']);
                $related = json_decode(json_encode($related), true);
                $related['categories'] = $categories;

                if ($author) {
                    $related['author'] = $author;
                }

                return $related;
            })
                ->toArray();
        }

        if (!is_null($article->relations)) {
            $relations = $article->relations->map(function ($relation) use ($data) {
                $categories = $relation->categories->map(function ($category) use ($data) {
                    $category = $category->translate($data['locale']);
                    $category = json_decode(json_encode($category), true);

                    return $category;
                })
                    ->toArray();

                $author = json_decode(json_encode($relation->author), true);

                $relation = $relation->translate($data['locale']);
                $relation = json_decode(json_encode($relation), true);
                $relation['categories'] = $categories;
                if ($author) {
                    $relation['author'] = $author;
                }

                return $relation;
            })
                ->toArray();
        }

        $data['article'] = $article->translate($data['locale']);
        $readingTime = $data['article']->reading_time;
        $data['article'] = json_decode(json_encode($data['article']), true);
        $data['article']['comments'] = $comments;

        if ($data['article']['article_cover_' . $data['locale']]) {
            $data['article']['article_cover_' . $data['locale']] = Storage::disk('public')->url($data['article']['article_cover_' . $data['locale']]);
        }

        if ($author) {
            $data['article']['author'] = $author;
            $data['article']['author']['avatar'] = Storage::disk('public')->url($data['article']['author']['avatar']);
        }

        $data['article']['published_at'] = mb_ucfirst(Carbon::parse($data['article']['published_at'])->translatedFormat($data['format']), 'UTF-8');
        $data['article']['reading_time'] = $readingTime;
        $data['article']['views'] = numbersFormat($data['article']['views']);

        $article->views++;
        $article->save();

        $data['related'] = [];

        if (isset($relateds)) {
            $data['related'] = array_merge($data['related'], $relateds);
        }

        if (isset($relations)) {
            $data['related'] = array_merge($data['related'], $relations);
        }

        usort($data['related'], function ($a, $b) {
            $result = $b['published_at'] <=> $a['published_at'];

            if ($result === 0) {
                return $a['title'] <=> $b['title'];
            }

            return $result;
        });

        foreach ($data['related'] as $key => $related) {
            if ($related['article_cover_' . $data['locale']]) {
                $data['related'][$key]['article_cover_' . $data['locale']] = Storage::disk('public')->url($related['article_cover_' . $data['locale']]);
            }

            if (array_key_exists('author', $data['related'][$key])) {
                $data['related'][$key]['author']['avatar'] = Storage::disk('public')->url($related['author']['avatar']);
            }

            $data['related'][$key]['published_at'] = mb_ucfirst(Carbon::parse($related['published_at'])->translatedFormat($data['format']), 'UTF-8');
            $data['related'][$key]['content'] = strip_tags($data['related'][$key]['content']);
            $preview = mb_substr($data['related'][$key]['content'], 0, 333, 'UTF-8');
            $data['related'][$key]['content'] = mb_substr($data['related'][$key]['content'], 333, null, 'UTF-8');

            if (preg_match('/^[^\s\p{P}\p{S}]*(?=[\s\p{P}\p{S}])/simUu', $data['related'][$key]['content'], $contentTail)) {
                $contentTail = $contentTail[0];
            } else {
                $contentTail = "";
            }

            $data['related'][$key]['content'] = $preview . $contentTail . '...';
        }

        $mostPopular = BlogArticles::orderBy('views', 'desc')
            ->first(['id']);

        $data['mostPopular'] = ($mostPopular->id === $article->id);

        SEOTools::jsonLd()->setTitle($data['article']['meta_title'] ?: $data['article']['title']);
        SEOTools::opengraph()->setTitle($data['article']['meta_title'] ?: $data['article']['title']);
        SEOTools::metatags()->setTitle($data['article']['meta_title'] ?: $data['article']['title']);

        SEOTools::jsonLd()->setUrl(route('blog.article', ['slug' => $data['article']['slug']]));
        SEOTools::opengraph()->setUrl(route('blog.article', ['slug' => $data['article']['slug']]));
        SEOTools::metatags()->setCanonical(route('blog.article', ['slug' => $data['article']['slug']]));

        if ($data['article']['meta_description']) {
            SEOTools::jsonLd()->setDescription($data['article']['meta_description']);
            SEOTools::opengraph()->setDescription($data['article']['meta_description']);
            SEOTools::metatags()->setDescription($data['article']['meta_description']);
        }

        if ($data['article']['meta_keywords']) {
            SEOTools::metatags()->setKeywords($data['article']['meta_keywords']);
        }

        if ($data['article']['article_cover_' . $data['locale']]) {
            SEOTools::jsonLd()->addImage($data['article']['article_cover_' . $data['locale']]);
            SEOTools::opengraph()->addImage($data['article']['article_cover_' . $data['locale']]);
        }

        $data['seo'] = [
            'jsonLd'    => SEOTools::jsonLd()->generate(),
            'opengraph' => SEOTools::opengraph()->generate(),
            'metaTags'  => SEOTools::metatags()->generate(),
        ];

        $data['avatar'] = $request->user() ? Storage::disk('public')->url($request->user()->avatar) : null;
        $data['user_id'] = $request->user() ? $request->user()->id : null;

        return view('landing.fleas.index', $data);
    }

    public function filter(Request $request): RedirectResponse
    {
        $request->validate([
            '_token' => ['required'],
            'category_id' => ['nullable', 'integer', 'min:1', 'exists:blog_categories,id'],
            'period' => ['nullable', 'integer', Rule::in([3, 7, 14])],
            'per_page' => ['nullable', 'integer', Rule::in([9, 18, 27])],
            'author_id' => ['nullable', 'integer', 'min:1', 'exists:blog_articles,user_id', 'exists:users,id'],
        ]);

        $routeToRedirect = ['blog'];
        $routeParams = [];

        if ($request->has('author_id') && $request->author_id) {
            $routeToRedirect[] = 'author';
            $routeParams['authorSlug'] = User::where(['id' => $request->author_id])
                ->first('slug')
                ->slug;
        }

        if ($request->has('category_id') && $request->category_id) {
            $routeToRedirect[] = 'category';
            $routeParams['categorySlug'] = BlogCategories::where(['id' => $request->category_id])
                ->first('slug')
                ->slug;
        }

        if ($request->has('period') && $request->period) {
            $routeToRedirect[] = 'period';
            $routeParams['period'] = $request->period;
        }

        if ($request->has('per_page') && $request->per_page) {
            $routeToRedirect[] = 'perpage';
            $routeParams['perPage'] = $request->per_page;
        }

        $routeToRedirect = implode('.', $routeToRedirect);

        return redirect()->route($routeToRedirect, $routeParams);
    }

    public function postComment(Request $request, $id): RedirectResponse
    {
        $request->validate([
            '_token' => ['required'],
            'comment' => ['required', 'array', 'size:2'],
            'comment.*' => ['nullable', 'string', 'max:1000'],

            'parent_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    if ($value != 0 && !Comments::where('id', $value)->exists()) {
                        $fail('Невірне значення parent_id.');
                    }
                },
            ],
        ]);

        $comments = collect($request->input('comment'));
        $nonEmpty = $comments->filter();
        $empty = $comments->reject(fn ($val) => $val);

        if ($nonEmpty->count() !== 1 || $empty->count() !== 1) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'comment' => 'Має бути рівно один коментар і одне порожнє поле.',
                    ]);
        }

        $data = $request->except('_token');

        if ($data['parent_id'] == 0) {
            unset($data['parent_id']);
        }

        $data['article_id'] = $id;
        $data['user_id'] = $request->user()->id;

        $data['comment'] = nl2br($nonEmpty->first(), true);

        $comment = new Comments($data);
        $comment->save();

        return redirect()
            ->back()
            ->withFragment('comment' . $comment->id);
    }
}
