@extends('landing.layouts.landing')

@php
    $ourProject = 0;
@endphp

@section('content')
    @foreach($page['pageBlocks'] as $pageBlock)
        @switch($pageBlock['id_name'])
            @case('banner')
                <section class="{{ $pageBlock['id_name'] }} {{ $pageBlock['id_name'] }}__blog wow" id="{{ $pageBlock['id_name'] }}">
                    <div class="banner__blog-figure">
                        <img src="{{ asset_versioned('/assets/img/torus.png') }}" alt="" class="banner__blog-torus">
                        <img src="{{ asset_versioned('/assets/img/helix-blog.png') }}" alt="" class="banner__blog-helix">
                    </div>
                    <div class="banner__blog-text">
                        <h3 class="banner__blog-title">{{ $pageBlock['title'] }}</h3>
                        <p class="banner__blog-subtitle">{{ $pageBlock['content'] }}</p>
                    </div>
                </section>
                @break
            @case('most_popular')
                @if(!empty($mostPopular))
                    <section class="{{ $pageBlock['id_name'] }} {{ $pageBlock['id_name'] }}__blog wow" id="{{ $pageBlock['id_name'] }}">
                        <div class="container">
                            <div class="banner__blog-main-new">
                                <div class="main-new-right">
                                    @if($mostPopular['article_cover_' . $locale])
                                        <a href="{{ route('blog.article', ['slug' => $mostPopular['slug']]) }}">
                                            <img src="{{ $mostPopular['article_cover_' . $locale] }}" alt="{{ $mostPopular['title'] }}">
                                        </a>
                                    @endif
                                </div>
                                <div class="main-new-left">
                                    <div class="main-new-left-top">
                                        <p class="main-new-left-bagde">@lang('blog.most_popular')</p>
                                        <p class="main-new-left-date">{{ $mostPopular['published_at'] }}</p>
                                    </div>
                                    <div class="main-new-left-text">
                                        <h4 class="main-new-left-title">
                                            <a href="{{ route('blog.article', ['slug' => $mostPopular['slug']]) }}">
                                                {{ $mostPopular['title'] }}
                                            </a>
                                        </h4>
                                        <p class="main-new-left-subtitle">{{ $mostPopular['content'] }}</p>
                                    </div>
                                    <div class="main-new-left-bottom">
                                        <div class="main-new-left-author">
                                            @if(array_key_exists('author', $mostPopular))
                                                @if($mostPopular['author']['slug'] !== $authorSlug)
                                                    {{--<a href="{{ route('blog.author', ['authorSlug' => $mostPopular['author']['slug']]) }}">--}}
                                                @endif
                                                <img src="{{ $mostPopular['author']['avatar'] }}" alt="{{ $mostPopular['author']['name'] }}" class="main-new-left-author-avatar">
                                                @if($mostPopular['author']['slug'] !== $authorSlug)
                                                    {{--</a>--}}
                                                @endif
                                                <div class="main-new-left-author-text">
                                                    <h5 class="main-new-left-author-name">{{ $mostPopular['author']['name'] }}</h5>
                                                    {{--<div class="main-new-left-author-status">
                                                        <img src="{{ asset_versioned('/assets/img/article-status.svg') }}" alt="@lang('blog.verified_writer')" class="author-status-img"><span>@lang('blog.verified_writer')</span>
                                                    </div>--}}
                                                </div>
                                            @endif
                                        </div>
                                        <a href="{{ route('blog.article', ['slug' => $mostPopular['slug']]) }}" class="main-new-left-button button__purple">@lang('blog.read')</a>
                                    </div>
                                </div>
                            </div>
                        </div>    
                    </section>
                @endif
                @break
            @case('articles')
                @if($articles || $categories)
                    <section class="{{ $pageBlock['id_name'] }}" id="{{ $pageBlock['id_name'] }}">
                        <div class="container">
                            <div class="articles wow">
                                @if($articles)
                                    <div class="articles__list">
                                        <h3 class="articles__list-title">@lang('blog.articles')</h3>
                                        <div class="articles__list-block">
                                            @foreach($articles as $article)
                                                <span class="article__card">
                                                    @if($article['article_cover_' . $locale])
                                                        <a href="{{ route('blog.article', ['slug' => $article['slug']]) }}">
                                                            <img src="{{ $article['article_cover_' . $locale] }}" alt="article-image" class="article__card-img">
                                                        </a>
                                                    @endif
                                                    <div class="article__card-badges">
                                                        @foreach($article['categories'] as $category)
                                                            @if($category['slug'] === $categorySlug)
                                                                <span class="article__card-badge">
                                                                    {{ $category['name'] }}
                                                                </span>
                                                            @else
                                                                <a class="article__card-badge" href="{{ route('blog.category', ['categorySlug' => $category['slug']]) }}">
                                                                    {{ $category['name'] }}
                                                                </a>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    <h4 class="article__card-title"><a href="{{ route('blog.article', ['slug' => $article['slug']]) }}">{{ $article['title'] }}</a></h4>
                                                    <p class="article__card-description">{!! $article['intro'] !!}</p>

                                                    <div class="article__card-bottom">
                                                        @if(array_key_exists('author', $article))
                                                            <div class="article__card-author">
                                                            @if($article['author']['slug'] !== $authorSlug)
                                                                    {{--<a href="{{ route('blog.author', ['authorSlug' => $article['author']['slug']]) }}">--}}
                                                                @endif
                                                                    <img src="{{ $article['author']['avatar'] }}" alt="{{ $article['author']['name'] }}" class="article__card-author-img">
                                                            @if($article['author']['slug'] !== $authorSlug)
                                                                    {{--</a>--}}
                                                                @endif

                                                            <div class="article__card-author-text">
                                                                <h5 class="article__card-author-name">
                                                                @if($article['author']['slug'] !== $authorSlug)
                                                                        {{--<a href="{{ route('blog.author', ['authorSlug' => $article['author']['slug']]) }}">--}}
                                                                    @endif
                                                                    {{ $article['author']['name'] }}
                                                                    @if($article['author']['slug'] !== $authorSlug)
                                                                        {{--</a>--}}
                                                                    @endif
                                                                </h5>
                                                                {{--<div class="article__card-author-status">
                                                                    <img src="{{ asset_versioned('/assets/img/article-status.svg') }}" alt="@lang('blog.verified_writer')" class="article__card-author-status-img">
                                                                    <span>@lang('blog.verified_writer')</span>
                                                                </div>--}}
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <p class="article__card-date">{{ $article['published_at'] }}</p>
                                                    </div>
                                                </span>
                                            @endforeach
                                        </div>

                                    </div>
                                @endif
                                <div class="articles__filter">
                                    <h3 class="articles__list-title-mobile">@lang('blog.articles')</h3>

                                    <form method="POST" action="{{ route('blog.filter') }}" id="blog_filter_form">
                                        @csrf
                                        <div class="articles__filter-block">
                                            @if($categories)
                                                <div class="articles__filter-category">
                                                    <h4 class="articles__filter-title">@lang('blog.categories')</h4>
                                                    <div class="articles__filter-category-list">
                                                        <input type="hidden" name="category_id" />
                                                        @foreach($categories as $category)
                                                            @if($loop->first || $loop->odd)
                                                                <div class="row">
                                                                    @endif
                                                                    <input type="radio" id="category{{ $category['id'] }}" name="category_id" value="{{ $category['id'] }}" @checked(isset($categoryId) && $category['id'] == $categoryId)>
                                                                    <label for="category{{ $category['id'] }}" class="articles__filter-category-item"><p>{{ $category['name'] }}</p></label>
                                                                    @if($loop->even || $loop->last)
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                                <div class="articles__filter-time">
                                                    <h4 class="articles__filter-title">@lang('blog.publication_period')</h4>
                                                    
                                                    <div class="custom-select-wrapper">
                                                        <div class="custom-select custom-select-trigger">
                                                            <span class="custom-select-text">
                                                                       {{ $period ? __('blog.period', ['period' => $period]) : __('blog.publication_period') }}
                                                            </span>
                                                        </div>
                                                        <ul class="custom-options">
                                                            @foreach($periods as $interval)
                                                                <li class="custom-option" data-value="{{ $interval }}">
                                                                    @lang('blog.period', ['period' => $interval])
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                        <input type="hidden" name="period" id="period" value="{{ $period }}">
                                                    </div>
                                                </div>

                                            {{-- <div class="articles__filter-time">
                                                <h4 class="articles__filter-title">@lang('blog.publication_period')</h4>
                                                <div class="custom-select">
                                                    <select name="period" id="filter-time" class="filter-time">
                                                        <option></option>
                                                        @foreach($periods as $interval)
                                                            <option value="{{ $interval }}" @selected($interval == $period)>@lang('blog.period', ['period' => $interval])</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div> --}}

                                            @if($authors)
                                                <div class="articles__filter-author">
                                                    <h4 class="articles__filter-title">@lang('blog.author')</h4>
                                                    <div class="custom-select">
                                                        <select name="author_id" id="filter-author" class="filter-author">
                                                            <option></option>
                                                            @foreach($authors as $key => $author)
                                                                <option value="{{ $key }}" @selected(isset($authorId) && $authorId == $key)>{{ $author }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            @endif
                                           
                                        </div>
                                        <input type="hidden" name="per_page" id="per_page" value="{{$perPage}}">
                                    </form>
                                </div>
                            </div>
                            <div class="articles__pagination">
                                <div class="articles__pagination-left">
                                    <p>@lang('pagination.show_on_page')</p>
                                    <div class="articles__pagination-left-input">
                                        <div class="custom-select custom-select-wrapper" id="show-on-page-wrapper">
                                            <div class="custom-select-trigger">
                                                <span class="custom-select-text">{{ $perPage }}</span>
                                            </div>
                                            <ul class="custom-options">
                                                @foreach($perPages as $quant)
                                                    <li data-value="{{ $quant }}" class="{{ $perPage == $quant ? 'selected' : '' }}">{{ $quant }}</li>
                                                @endforeach
                                            </ul>
                                            <input type="hidden" name="per_page" id="show-on-page" value="{{ $perPage }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="articles__pagination-right">
                                    {!! $pagination !!}
                                </div>
                            </div>
                        </div>    
                    </section>
                @endif
                @break
            @case('article')
                <section class="{{ $pageBlock['id_name'] }}__block" id="{{ $pageBlock['id_name'] }}">
                    <div class="container">
                        <div class="article__block-top">
                            <div class="article__block-left">
                                <div class="article__block-header">
                                    @if($mostPopular)
                                        <p class="article__block-badge">@lang('blog.most_popular')</p>
                                    @endif
                                    <p class="article__block-date">{{ $article['published_at'] }}</p>
                                </div>
                                @if(array_key_exists('author', $article))
                                    <div class="article__block-author">
                                        {{--<a href="{{ route('blog.author', ['authorSlug' => $article['author']['slug']]) }}">--}}
                                        <img src="{{ $article['author']['avatar'] }}" alt="{{ $article['author']['name'] }}" class="article__block-author-img">
                                        {{--</a>--}}
                                        <div class="article__card-author-text">
                                            <h5 class="article__block-author-name">{{--<a href="{{ route('blog.author', ['authorSlug' => $article['author']['slug']]) }}">--}}{{ $article['author']['name'] }}{{--</a>--}}</h5>
                                            {{--<div class="article__block-author-status">
                                                <img src="{{ asset_versioned('/assets/img/article-status.svg') }}" alt="@lang('blog.verified_writer')" class="article__block-author-status-img"><span>@lang('blog.verified_writer')</span>
                                            </div>--}}
                                        </div>
                                    </div>
                                @endif
                                <h3>{{ $article['title'] }}</h3>
                                <p>{!! $article['intro'] !!}</p>
                            </div>
                            <div class="article__block-right">
                                <img src="{{ $article['article_cover_' . $locale] }}" alt="{{ $article['title'] }}">
                                {{-- <img src="{{ asset_versioned('/assets/img/main-news2x.png') }}" alt="">--}}
                            </div>
                        </div>
                        <div class="article__block-main">
                            {!! $article['content'] !!}
                        </div>
                    </div>        
                </section>
                @break
            @case('comments')
                <section class="{{ $pageBlock['id_name'] }}" id="{{ $pageBlock['id_name'] }}">
                    <div class="container">
                        <div class="article__comment wow">
                            <h4 class="article__comment-title">@lang('blog.comments')</h4>
                            @auth
                                <form method="POST" action="{{ route('blog.comment', ['id' => $article['id']]) }}" class="article__comment-add">
                                    @csrf
                                    <div class="article__comment-avatar-wrapper">
                                        <img src="{{ $avatar }}" alt="" class="article__comment-avatar">
                                    </div>
                                    <textarea name="comment[]" id="article-comment-text" class="article__comment-text" placeholder="Add a comment" rows="1" cols="1"></textarea>
                                    <textarea name="comment[]" id="article-comment-text-mobile" class="article__comment-text-mobile" placeholder="Add a comment" rows="5" cols="1"></textarea>
                                    <button class="article__comment-button button__purple public-comment-js" type="submit">@lang('blog.publish')</button>
                                    <input type="hidden" name="parent_id" value="0" />
                                </form>
                            @endauth
                            @if(!empty($article['comments']))
                                <div class="article__comment-block">
                                    @foreach($article['comments'] as $comment)
                                        <div class="article__comment-item" id="comment{{ $comment['id'] }}">
                                            <img src="{{ $comment['author']['avatar'] }}" alt="{{ $comment['author']['name'] }}" class="article__comment-author-img">
                                            <div class="article__comment-content">
                                                <div class="article__comment-header">
                                                    <h5 class="article__comment-author">{{ $comment['author']['name'] }}</h5>
                                                    <p class="article__comment-date">{{ $comment['created_at'] }}</p>
                                                </div>
                                                <div class="article__comment-message">
                                                    <p>{!! $comment['message'] !!}</p>
                                                </div>
                                                <div class="article__comment-bottom">
                                                    <div class="article__comment-actions">
                                                        <div class="article__comment-action" id="article__comment-block{{ $comment['id'] }}">
                                                            @auth
                                                                <button class="article__comment-like-btn{{ $comment['liked'] ? ' active' : '' }}" id="comment-like-btn{{ $comment['id'] }}" data-comment_id="{{ $comment['id'] }}" data-user_id="{{ $user_id }}"></button>
                                                            @endauth
                                                            @guest
                                                                <span class="article__comment-like-btn{{ $comment['liked'] ? ' active' : '' }}">
                                                                </span>
                                                            @endguest
                                                            <p class="like-count" id="like-count{{ $comment['id'] }}">{{ $comment['likes'] }}</p>
                                                        </div>
                                                        <div class="article__comment-action">
                                                            @auth
                                                                <button class="article__comment-answer-btn" id="comment-parent-button{{ $comment['id'] }}" data-parent_id="{{ $comment['id'] }}"></button>
                                                            @endauth
                                                            @guest
                                                                <span class="article__comment-answer-btn"></span>
                                                            @endguest
                                                            <p class="answer-count{{ $comment['id'] }}">{{ count($comment['children']) }}</p>
                                                        </div>
                                                    </div>
                                                    <p class="article__comment-date-mobile">{{ $comment['created_at'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        @if(!empty($comment['children']))
                                            <div class="article__comment-answers">
                                                @foreach($comment['children'] as $child)
                                                    <div class="article__comment-answer" id="comment{{ $child['id'] }}">
                                                        <img src="{{ $child['author']['avatar'] }}" alt="{{ $child['author']['name'] }}" class="article__comment-author-img">
                                                        <div class="article__comment-answer-content">
                                                            <div class="article__comment-answer-header">
                                                                <h5 class="article__comment-answer-author">{{ $child['author']['name'] }}</h5>
                                                                <p class="article__comment-answer-date">{{ $child['created_at'] }}</p>
                                                            </div>
                                                            <div class="article__comment-answer-message">
                                                                <p>{!! $child['message'] !!}</p>
                                                            </div>
                                                            <div class="article__comment-actions">
                                                                <div class="article__comment-action">
                                                                    @auth
                                                                        <button class="article__comment-like-btn{{ $child['liked'] ? ' active' : '' }}" id="comment-like-btn{{ $child['id'] }}" data-comment_id="{{ $child['id'] }}" data-user_id="{{ $user_id }}"></button>
                                                                    @endauth
                                                                    @guest
                                                                        <span class="article__comment-like-btn{{ $child['liked'] ? ' active' : '' }}">
                                                                </span>
                                                                    @endguest
                                                                    <p class="like-count" id="like-count{{ $child['id'] }}">{{ $child['likes'] }}</p>
                                                                </div>
                                                            </div>
                                                            <p class="article__comment-answer-date-mobile">{{ $child['created_at'] }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            <button class="article__comment-button-more button__purple">@lang('blog.see_more_comments')</button>
                        </div>
                    </div>    
                </section>
                @break
            @case('related')
                <section class="{{ $pageBlock['id_name'] }}" id="{{ $pageBlock['id_name'] }}">
                    @if($related)
                        <h3 class="similar__articles-section-title">@lang('blog.similar')</h3>
                        <div class="similar__articles-block">
                            @foreach($related as $article)
                                <div class="similar__articles-item">
                                    <a href="{{ route('blog.article', ['slug' => $article['slug']]) }}">
                                        <img src="{{ $article['article_cover_' . $locale] }}" alt="{{ $article['title'] }}" class="similar__articles-img">
                                    </a>
                                    @foreach($article['categories'] as $category)
                                        <a class="similar__articles-badge" href="{{ route('blog.category', ['categorySlug' => $category['slug']]) }}">{{ $category['name'] }}</a>
                                    @endforeach
                                    <h4 class="similar__articles-title"><a href="{{ route('blog.article', ['slug' => $article['slug']]) }}">{{ $article['title'] }}</a></h4>
                                    <p class="similar__articles-description">{{ $article['content'] }}</p>
                                    <div class="similar__articles-bottom">
                                        @if(array_key_exists('author', $article))
                                            <div class="similar__articles-author">
                                            {{--<a href="{{ route('blog.author', ['authorSlug' => $article['author']['slug']]) }}">--}}
                                                <img src="{{ $article['author']['avatar'] }}" alt="{{ $article['author']['name'] }}" class="similar__articles-author-img">
                                            {{--</a>--}}
                                            <div class="similar__articles-author-text">
                                                <h5 class="similar__articles-author-name">{{--<a href="{{ route('blog.author', ['authorSlug' => $article['author']['slug']]) }}">--}}{{ $article['author']['name'] }}{{--</a>--}}</h5>
                                                {{--<div class="similar__articles-author-status">
                                                    <img src="{{ asset_versioned('/assets/img/article-status.svg') }}" alt="@lang('blog.verified_writer')" class="similar__articles-author-status-img"><span>@lang('blog.verified_writer')</span>
                                                </div>--}}
                                            </div>
                                        </div>
                                        @endif
                                        <p class="similar__articles-date">{{ $article['published_at'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
                @break
            @case('blog__promo')
                @if($pageBlock['pageBlockItems'])
                    <section class="{{ $pageBlock['id_name'] }} {{ $pageBlock['id_name'] }}__blog wow" id="{{ $pageBlock['id_name'] }}">
                        @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                            @if($pageBlockItem['title'] == 'video_banner')
                                {!! $pageBlockItem['content'] !!}
                            @endif
                        @endforeach
                        <div class="container">
                            <div class="blog__promo wow animated" style="visibility: visible;">
                                <div class="blog__promo-left">
                                    @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                                        @if($pageBlockItem['sort_order'] == 10)
                                            <h3 class="blog__promo-title">
                                                {!! $pageBlockItem['title'] !!}
                                            </h3>
                                            <p class="blog__promo-subtitle">{{ $pageBlockItem['content'] }}</p>
                                        @endif
                                        @if($pageBlockItem['sort_order'] == 20)
                                            <div class="blog__promo-buttons">
                                                <button class="blog__promo-button button__black show__form">{{ $pageBlockItem['title'] }}</button>
                                                {{--
                                                <div class="blog__promo-play">
                                                    <p>{{ $pageBlockItem['content'] }}</p>
                                                    <button class="blog__promo-play__button button__black">
                                                        <svg width="9" height="11" viewBox="0 0 9 11"
                                                             fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0 0.891015V10.109C0 10.8119 0.754657 11.239 1.33583 10.8564L8.39665 6.2474C8.93445 5.90039 8.93445 5.09961 8.39665 4.7437L1.33583 0.143612C0.754657 -0.238987 0 0.188101 0 0.891015Z"
                                                                  fill="white"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                                --}}
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                                <div class="blog__promo-right">
                                    @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                                        @if($pageBlockItem['title'] == 'banner_right_photo')
                                            <img src="{{ $pageBlockItem['image_' . $locale] }}"
                                                 alt="banner-photo">
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
                @break
        @endswitch
    @endforeach
@endsection
