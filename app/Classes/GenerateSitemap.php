<?php

namespace App\Classes;

use App\Models\BlogArticles;
use App\Models\BlogCategories;
use App\Models\Pages;
use App\Models\User;
use DateTime;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    private $chunkSize = 50000;

    private $periods = [3, 7, 14];

    private $perPages = [9, 18, 27];

    public function __construct()
    {
        parent::__construct();
    }

    public function generate()
    {
        $sitemapDirectory = 'sitemap';

        if (file_exists(public_path($sitemapDirectory))) {
            File::deleteDirectory(public_path($sitemapDirectory));
        }

        if (!file_exists(public_path($sitemapDirectory))) {
            mkdir(public_path($sitemapDirectory), 0755, true);
        }

        $sitemapIndex = SitemapIndex::create();

        $this->generatePages($sitemapDirectory, $sitemapIndex);

        $generateBlog = Pages::where([
            'enabled' => 1,
            'id_name' => 'blog',
            ])
            ->count();

        if ($generateBlog) {
            $this->generateBlog($sitemapDirectory, $sitemapIndex);
        }

        $sitemapIndex->writeToFile(public_path('sitemap.xml'));
    }

    private function generatePages($sitemapDirectory, $sitemapIndex)
    {
        $pagesDirectory = $sitemapDirectory . '/pages';
        $part = 1;

        if (!file_exists(public_path($pagesDirectory))) {
            mkdir(public_path($pagesDirectory), 0755, true);
        }

        $pages = Pages::with('translations')
            ->where([
                'enabled' => 1,
                'sitemap_page' => 1,
            ])
            ->orderBy('id', 'asc')
            ->get(['id', 'slug', 'updated_at']);

        $chunks = $pages->chunk($this->chunkSize);

        foreach($chunks as $chunk) {
            $sitemap = Sitemap::create();

            foreach($chunk as $page) {
                foreach (config('languages') as $locale) {
                    $parameters = ['page' => $page->getTranslatedAttribute('slug', $locale)];

                    if ($page->slug === $page->getTranslatedAttribute('slug', $locale) && $locale !== config('app.locale')) {
                        $parameters['locale'] = $locale;
                    }

                    $sitemap->add(
                        Url::create(
                            str_replace('//', '/', route('landing', $parameters, false))
                        )
                            ->setLastModificationDate($page->updated_at)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                            ->setPriority(1.0)
                    );
                }
            }

            $sitemapFile = 'pages'. $part . '.xml';
            $sitemap->writeToFile(public_path($pagesDirectory) . '/' . $sitemapFile);

            // Добавляем эту часть в индекс сайтмапа
            $sitemapIndex->add($pagesDirectory . '/' . $sitemapFile);
            $part++;
        }
    }

    private function generateBlog($sitemapDirectory, $sitemapIndex)
    {
        $combinations = [];

        $articles = BlogArticles::where([
            'enabled' => 1
        ]);
        
        $total = $articles
            ->count();

        $lastUpdatedAt = now();

        $lastUpdatedArticle = $articles
            ->orderBy('updated_at', 'desc')
            ->first();

        if ($lastUpdatedArticle) {
            $lastUpdatedAt = $lastUpdatedArticle->updated_at;
        }


        foreach ($this->perPages as $perPage) {
            /*
            foreach (config('languages') as $locale) {
                $combinations[] = [
                    'updated_at' => $lastUpdatedAt,
                    'perPage' => $perPage,
                    'routeName' => 'blog.perpage',
                    'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                    'priority' => 0.6,
                ];
            }
            */

            $totalPages = ceil($total / $perPage);

            foreach (range(1, $totalPages) as $page) {
                if ($perPage == 9) {
                    $combinations[] = [
                        'updated_at' => $lastUpdatedAt,
                        'page' => $page,
                        'routeName' => 'blog.page',
                        'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                        'priority' => 0.6,
                    ];

                    foreach (config('languages') as $locale) {
                        $combinations[] = [
                            'updated_at' => $lastUpdatedAt,
                            'page' => $page,
                            'locale' => $locale,
                            'routeName' => 'blog.page',
                            'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                            'priority' => 0.6,
                        ];
                    }
                }

                /*
                $combinations[] = [
                    'updated_at' => $lastUpdatedAt,
                    'perPage' => $perPage,
                    'page' => $page,
                    'routeName' => 'blog.perpage.page',
                    'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                    'priority' => 0.6,
                ];

                foreach (config('languages') as $locale) {
                    $combinations[] = [
                        'updated_at' => $lastUpdatedAt,
                        'perPage' => $perPage,
                        'page' => $page,
                        'locale' => $locale,
                        'routeName' => 'blog.perpage.page',
                        'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                        'priority' => 0.6,
                    ];
                }
                */
            }
        }

        $this->processChunks($sitemapDirectory, 'blog', 'blog', $sitemapIndex, $combinations);

        //$this->generateBlogAuthors($sitemapDirectory . '/blog', $sitemapIndex);

        $this->generateBlogCategories($sitemapDirectory . '/blog', $sitemapIndex);

        $this->generateBlogArticles($sitemapDirectory . '/blog', $sitemapIndex);
    }

    private function generateBlogAuthors($blogDirectory, $sitemapIndex)
    {
        $combinations = [];

        $authors = User::join('blog_articles as ba', 'users.id', '=', 'ba.user_id')
            ->distinct()
            ->orderBy('name', 'asc')
            ->get(['users.id', 'users.slug', 'users.updated_at']);

        foreach ($authors as $author) {
            $combinations[] = [
                'authorSlug' => $author->slug,
                'updated_at' => $author->updated_at,
                'routeName' => 'blog.author',
                'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                'priority' => 0.5,
            ];

            foreach (config('languages') as $locale) {
                $combinations[] = [
                    'authorSlug' => $author->slug,
                    'updated_at' => $author->updated_at,
                    'locale' => $locale,
                    'routeName' => 'blog.author',
                    'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                    'priority' => 0.5,
                ];
            }

            foreach ($this->perPages as $perPage) {
                $combinations[] = [
                    'authorSlug' => $author->slug,
                    'updated_at' => $author->updated_at,
                    'perPage' => $perPage,
                    'routeName' => 'blog.author.perpage',
                    'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                    'priority' => 0.5,
                ];

                foreach (config('languages') as $locale) {
                    $combinations[] = [
                        'authorSlug' => $author->slug,
                        'updated_at' => $author->updated_at,
                        'perPage' => $perPage,
                        'locale' => $locale,
                        'routeName' => 'blog.author.perpage',
                        'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                        'priority' => 0.5,
                    ];
                }

                $totalArticles = $author->articles()->count();

                if (!$totalArticles) {
                    $totalArticles = 1;
                }

                $totalPages = ceil($totalArticles / $perPage);

                foreach (range(1, $totalPages) as $page) {
                    if ($perPage == 9) {
                        $combinations[] = [
                            'authorSlug' => $author->slug,
                            'updated_at' => $author->updated_at,
                            'page' => $page,
                            'routeName' => 'blog.author.page',
                            'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                            'priority' => 0.5,
                        ];

                        foreach (config('languages') as $locale) {
                            $combinations[] = [
                                'authorSlug' => $author->slug,
                                'updated_at' => $author->updated_at,
                                'page' => $page,
                                'locale' => $locale,
                                'routeName' => 'blog.author.page',
                                'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                                'priority' => 0.5,
                            ];
                        }
                    }

                    $combinations[] = [
                        'authorSlug' => $author->slug,
                        'updated_at' => $author->updated_at,
                        'perPage' => $perPage,
                        'page' => $page,
                        'routeName' => 'blog.author.perpage.page',
                        'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                        'priority' => 0.5,
                    ];

                    foreach (config('languages') as $locale) {
                        $combinations[] = [
                            'authorSlug' => $author->slug,
                            'updated_at' => $author->updated_at,
                            'perPage' => $perPage,
                            'page' => $page,
                            'locale' => $locale,
                            'routeName' => 'blog.author.perpage.page',
                            'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                            'priority' => 0.5,
                        ];
                    }
                }
            }
        }

        $this->processChunks($blogDirectory, 'authors', 'blogAuthors', $sitemapIndex, $combinations);

        $this->generateBlogAuthorCategories($blogDirectory . '/authors', $sitemapIndex, $authors);
    }

    private function generateBlogCategories($blogDirectory, $sitemapIndex)
    {
        $combinations = [];

        $categories = BlogCategories::with('translations')
            ->where([
            'enabled' => 1,
        ])
            ->orderBy('name', 'asc')
            ->get(['id', 'slug', 'updated_at']);

        foreach ($categories as $category) {
            foreach (config('languages') as $locale) {
                $combinations[] = [
                    'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                    'updated_at' => $category->updated_at,
                    'routeName' => 'blog.category',
                    'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                    'priority' => 0.6,
                ];
            }

            foreach ($this->perPages as $perPage) {
                /*
                foreach (config('languages') as $locale) {
                    $combinations[] = [
                        'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                        'updated_at' => $category->updated_at,
                        'perPage' => $perPage,
                        'routeName' => 'blog.category.perpage',
                        'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                        'priority' => 0.6,
                    ];
                }
                */

                $totalArticles = $category->articles()->count();

                if (!$totalArticles) {
                    $totalArticles = 1;
                }

                $totalPages = ceil($totalArticles / $perPage);

                foreach (range(1, $totalPages) as $page) {
                    if ($perPage == 9) {
                        foreach (config('languages') as $locale) {
                            $combinations[] = [
                                'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                                'updated_at' => $category->updated_at,
                                'page' => $page,
                                'routeName' => 'blog.category.page',
                                'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                                'priority' => 0.6,
                            ];
                        }
                    }

                    /*
                    foreach (config('languages') as $locale) {
                        $combinations[] = [
                            'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                            'updated_at' => $category->updated_at,
                            'perPage' => $perPage,
                            'page' => $page,
                            'routeName' => 'blog.category.perpage.page',
                            'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                            'priority' => 0.6,
                        ];
                    }
                    */
                }
            }
        }

        $this->processChunks($blogDirectory, 'categories', 'blogCategories', $sitemapIndex, $combinations);
    }

    private function generateBlogAuthorCategories($blogAuthorsDirectory, $sitemapIndex, $authors)
    {
        $combinations = [];

        foreach ($authors as $author) {
            $categories = BlogCategories::with('translations')
                ->where([
                    'blog_categories.enabled' => 1,
                    'ba.user_id' => $author->id,
                    ])
                ->join('blog_category_articles as bca', 'blog_categories.id', '=', 'bca.blog_category_id')
                ->join('blog_articles as ba', 'ba.id', '=', 'bca.blog_article_id')
                ->orderBy('blog_categories.name', 'asc')
                ->get(['blog_categories.id', 'blog_categories.slug']);

            foreach ($categories as $category) {
                foreach (config('languages') as $locale) {
                    $combinations[] = [
                        'authorSlug' => $author->slug,
                        'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                        'updated_at' => $author->updated_at,
                        'routeName' => 'blog.author.category',
                        'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                        'priority' => 0.6,
                    ];
                }

                foreach ($this->perPages as $perPage) {
                    foreach (config('languages') as $locale) {
                        $combinations[] = [
                            'authorSlug' => $author->slug,
                            'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                            'updated_at' => $author->updated_at,
                            'perPage' => $perPage,
                            'routeName' => 'blog.author.category.perpage',
                            'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                            'priority' => 0.6,
                        ];
                    }

                    $totalArticles = $category->articles()->count();

                    if (!$totalArticles) {
                        $totalArticles = 1;
                    }

                    $totalPages = ceil($totalArticles / $perPage);

                    foreach (range(1, $totalPages) as $page) {
                        if ($perPage == 9) {
                            foreach (config('languages') as $locale) {
                                $combinations[] = [
                                    'authorSlug' => $author->slug,
                                    'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                                    'updated_at' => $author->updated_at,
                                    'page' => $page,
                                    'routeName' => 'blog.author.category.page',
                                    'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                                    'priority' => 0.6,
                                ];
                            }
                        }

                        foreach (config('languages') as $locale) {
                            $combinations[] = [
                                'authorSlug' => $author->slug,
                                'categorySlug' => $category->getTranslatedAttribute('slug', $locale) ?? $category->slug,
                                'updated_at' => $author->updated_at,
                                'perPage' => $perPage,
                                'page' => $page,
                                'routeName' => 'blog.author.category.perpage.page',
                                'changefreq' => Url::CHANGE_FREQUENCY_WEEKLY,
                                'priority' => 0.6,
                            ];
                        }
                    }
                }
            }
        }

        $this->processChunks($blogAuthorsDirectory, 'categories', 'blogAuthorCategories', $sitemapIndex, $combinations);
    }

    private function generateBlogArticles($blogDirectory, $sitemapIndex)
    {
        $combinations = [];

        $articles = BlogArticles::with('translations')
            ->where([
                'enabled' => 1,
                ])
            ->orderBy('title', 'asc')
            ->get(['id', 'slug', 'updated_at']);

        foreach ($articles as $article) {
            foreach (config('languages') as $locale) {
                $combinations[] = [
                    'slug' => $article->getTranslatedAttribute('slug', $locale) ?? $article->slug,
                    'updated_at' => $article->updated_at,
                    'routeName' => 'blog.article',
                    'changefreq' => Url::CHANGE_FREQUENCY_MONTHLY,
                    'priority' => 0.7,
                ];
            }
        }

        $this->processChunks($blogDirectory, 'articles', 'blogArticles', $sitemapIndex, $combinations);
    }

    private function processChunks($parentDirectory, $finalDirectory, $preFileName, $sitemapIndex, $combinations)
    {
        $putDirectory = $parentDirectory . '/' . $finalDirectory;
        $part = 1;

        if (!file_exists(public_path($putDirectory))) {
            mkdir(public_path($putDirectory), 0755, true);
        }

        $chunks = array_chunk($combinations, $this->chunkSize);

        foreach($chunks as $chunk) {
            $sitemap = Sitemap::create();

            foreach($chunk as $item) {
                $routeName = $item['routeName'];
                $updatedAt = $item['updated_at'];
                $changefreq = $item['changefreq'];
                $priority = $item['priority'];
                unset($item['routeName'], $item['updated_at'], $item['changefreq'], $item['priority']);

                $sitemap->add(
                    Url::create(
                        str_replace('//', '/', route($routeName, $item, false))
                    )
                        ->setLastModificationDate($updatedAt)
                        ->setChangeFrequency($changefreq)
                        ->setPriority($priority)
                );
            }

            $sitemapFile = $preFileName . $part . '.xml';
            $sitemap->writeToFile(public_path($putDirectory) . '/' . $sitemapFile);

            // Добавляем эту часть в индекс сайтмапа
            $sitemapIndex->add($putDirectory . '/' . $sitemapFile);
            $part++;
        }
    }
}