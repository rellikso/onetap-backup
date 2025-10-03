@extends('landing.layouts.landing')

@php
    use Carbon\Carbon;

    $ourProject = 0;
    $layout = 'thin';
    $upperVideoBlock = false;
@endphp

@section('content')
    @foreach ($page['pageBlocks'] as $pageBlock)
        @switch($pageBlock['id_name'])
            @case('banner')
                @if ($pageBlock['pageBlockItems'])
                  <section class="{{ $pageBlock['id_name'] }}{{ $page['id_name'] === 'connect' ? ' connect' : '' }}" id="{{ $pageBlock['id_name'] }}">
                        <div class="container">
                            @if ($page['id_name'] === 'onetaplite' || $page['id_name'] === 'connect')
                                <div class="content">
                                    <div class="banner__content">
                                        <div class="banner__content-text">
                                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                                @if ($pageBlockItem['sort_order'] == 20)
                                                    <h1 class="banner-title">{{ $pageBlockItem['title'] }}</h1>
                                                    <p class="banner-subtitle">{!! $pageBlockItem['content'] !!}</p>
                                                @endif
                                            @endforeach
                                            @isset($common['pageBlockItems'][0])
                                                <div class="buttons_container">
                                                    <button class="banner__button order-btn button__black show__form">{{ $common['pageBlockItems'][0]['title'] }}</button>
                                                        @php
                                                            $link = $common['pageBlockItems'][7]['content'];
                                                            $isAnchor = Str::startsWith($link, '#');
                                                        @endphp

                                                        <a class="banner__button order-btn button__black order_demo" href="{{ $link }}" @if($isAnchor) data-scroll="true" @else target="_blank" rel="nofollow" @endif >
                                                            {{ $common['pageBlockItems'][7]['title'] }}
                                                        </a>

                                                </div>
                                            @endisset
                                        </div>
                                        <div class="banner__content-img">
                                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                                @if ($pageBlockItem['title'] == 'banner_right_photo')
                                                    <img class="mobile-{{ $pageBlockItem['sort_order'] == 30 ? 'left' : 'right' }}"
                                                        src="{{ $pageBlockItem['image_' . $locale] }}"
                                                        alt="{{ $pageBlockItem['content'] }}">
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div
                                    class="banner__block{{ in_array($page['id_name'], ['affiliate', 'connect']) ? ' ' . $page['id_name'] : '' }}">
                                    @if (!in_array($page['id_name'], ['taptoearn', 'affiliate']))
                                        <div class="banner__left">
                                        @else
                                            @if ($page['id_name'] == 'taptoearn')
                                                <div class="banner__content">
                                                    <div class="banner__pretitle">
                                                        <div class="upper-rectangle"></div>
                                                        <div class="lower-rectangle"></div>
                                                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                                            @if ($pageBlockItem['sort_order'] == 10)
                                                                <p>{!! $pageBlockItem['title'] !!}</p>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                            @endif
                                    @endif
                                    <div class="banner__text{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
                                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                            @if ($pageBlockItem['sort_order'] == 20)
                                                <h2
                                                    class="banner__{{ !in_array($page['id_name'], ['taptoearn', 'affiliate']) ? 'left-' : '' }}title{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}{{ $page['id_name'] == 'taptoearn' ? ' section__title' : '' }}">
                                                    @if ($page['id_name'] == 'affiliate')
                                                        {!! $pageBlockItem['title'] !!}
                                                    @else
                                                        {{ $pageBlockItem['title'] }}
                                                    @endif
                                                </h2>
                                                @if ($page['id_name'] == 'affiliate')
                                                    <h3 class="banner__subtitle affiliate">{{ $pageBlockItem['content'] }}</h3>
                                                @else
                                                    <p
                                                        class="{{ $page['id_name'] == 'taptoearn' ? 'section__subtitle banner__subtitle' : 'banner__left-subtitle' }}">
                                                        {{ $pageBlockItem['content'] }}</p>
                                                @endif
                                            @endif
                                            @if ($pageBlockItem['sort_order'] == 30)
                                                @if (in_array($page['id_name'], ['affiliate', 'connect']))
                                                    @if (setting('site.account_switch'))
                                                        <a href=""
                                                            class="presentation__content-button button__black banner__btn affiliate {{ $page['id_name'] == 'connect' ? 'show__form' : 'loggin show__login-popup-form' }}">
                                                            {{ $pageBlockItem['title'] }}
                                                        </a>
                                                    @endif
                                                @elseif($page['id_name'] != 'taptoearn')
                                                    <div class="banner__left-group">
                                                        <button
                                                            class="banner__left-button button__black show__form">{{ $pageBlockItem['title'] }}</button>
                                                        @php
                                                            $blocks = collect($pageBlock['pageBlockItems']);
                                                            $videoBlock = $blocks->firstWhere('title', 'video_banner');

                                                            if ($videoBlock) {
                                                                $upperVideoBlock = true;
                                                            }
                                                        @endphp
                                                        @if ($videoBlock)
                                                            <button class="button-bunner video-card" data-type="youtube"
                                                                data-src="{!! $videoBlock['content'] !!}">{{ $pageBlockItem['content'] }}
                                                                <div class="circle video-preview-wrapper">
                                                                    <svg width="16" height="16" viewBox="0 0 16 16"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M5 2.89102V12.109C5 12.8119 5.75466 13.239 6.33583 12.8564L13.3966 8.2474C13.9345 7.90039 13.9345 7.09961 13.3966 6.7437L6.33583 2.14361C5.75466 1.76101 5 2.1881 5 2.89102Z"
                                                                            fill="white" />
                                                                    </svg>
                                                                </div>
                                                            </button>
                                                            <div id="video-modal" class="video-modal">
                                                                <div class="video-modal-overlay"></div>
                                                                <div class="video-modal-content">
                                                                    <span class="video-modal-close">&times;</span>
                                                                    <div class="video-container" id="video-container"></div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            @endif
                                        @endforeach
                                    </div>
                                    @if ($page['id_name'] == 'taptoearn')
                                        <div class="banner__text-decoration"></div>
                                        @isset($common['pageBlockItems'][0])
                                            <button
                                                class="button__black order-button banner__button show__form">{{ $common['pageBlockItems'][1]['title'] }}</button>
                                        @endisset
                                    @endif
                                    @if ($page['id_name'] != 'affiliate')
                                </div>
                                <div class="banner__right">
                                    @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                        @if ($pageBlockItem['title'] == 'banner_right_photo')
                                            <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="banner-photo">
                                        @endif
                                    @endforeach
                                </div>
                        </div>
                        <div class="banner__areas">
                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                @if ($pageBlockItem['sort_order'] == 50)
                                    <h2 class="banner__areas-title section__title wow">{!! $pageBlockItem['title'] !!}</h2>
                                    <p class="banner__areas-subtitle section__subtitle wow">{{ $pageBlockItem['content'] }}</p>
                                @endif
                            @endforeach
                            <div class="banner__areas-block">
                                @if ($page['id_name'] == 'taptoearn')
                                    <div class="banner__areas__row">
                                @endif

                                @php
                                    $items = collect($pageBlock['pageBlockItems'])
                                        ->where('title', 'banner_areas_item')
                                        ->values();
                                    $half = ceil($items->count() / 2);
                                    $leftItems = $items->slice(0, $half);
                                    $rightItems = $items->slice($half);
                                @endphp

                                <div class="banner__areas-left">
                                    @foreach ($leftItems as $pageBlockItem)
                                        @php $pageBlockItem['content'] = json_decode($pageBlockItem['content'], true); @endphp
                                        @if (array_key_exists('url', $pageBlockItem['content']))
                                            @if (isset($pageBlockItem['content']['url']) && trim($pageBlockItem['content']['url']) !== '')
                                                <a href="/{{ $pageBlockItem['content']['url'] }}">
                                            @endif
                                        @endif
                                        <div
                                            class="banner__areas-item wow {{ !isset($pageBlockItem['content']['url']) || trim($pageBlockItem['content']['url']) === '' ? 'active-page' : '' }}">
                                            @if ($page['id_name'] == 'taptoearn')
                                                <div class="banner__areas-item-icon">
                                            @endif
                                            <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="areas-icon">
                                            @if ($page['id_name'] == 'taptoearn')
                                        </div>
                                    @endif
                                    <div class="banner__areas-item-info">
                                        <p class="banner__areas-item-title" @if ($page['id_name'] == 'taptoearn')  @endif>
                                            {{ $pageBlockItem['content']['title'] }}
                                        </p>
                                        <p
                                            class="{{ $page['id_name'] == 'taptoearn' ? 'banner__areas-item-title' : 'banner__areas-item-subtitle' }}">
                                            {{ $pageBlockItem['content']['description'] }}</p>
                                    </div>
                                    <div class="circle">
                                        <svg width="12" height="18" viewBox="0 0 12 18" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M0.630859 15.4954L7.12628 9L0.630859 2.50459L2.63544 0.5L11.1354 9L2.63544 17.5L0.630859 15.4954Z"
                                                fill="white" />
                                        </svg>
                                    </div>
                                </div>
                                @if (isset($pageBlockItem['content']['url']) && trim($pageBlockItem['content']['url']) !== '')
                                    </a>
                                @endif
                @endforeach
                </div>
                <div class="banner__areas-right">
                    @foreach ($rightItems as $pageBlockItem)
                        @php $pageBlockItem['content'] = json_decode($pageBlockItem['content'], true); @endphp
                        @if (array_key_exists('url', $pageBlockItem['content']))
                            @if (isset($pageBlockItem['content']['url']) && trim($pageBlockItem['content']['url']) !== '')
                                <a href="/{{ $pageBlockItem['content']['url'] }}">
                            @endif
                        @endif
                        <div
                            class="banner__areas-item wow {{ !isset($pageBlockItem['content']['url']) || trim($pageBlockItem['content']['url']) === '' ? 'active-page' : '' }}">
                            @if ($page['id_name'] == 'taptoearn')
                                <div class="banner__areas-item-icon">
                            @endif
                            <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="areas-icon">
                            @if ($page['id_name'] == 'taptoearn')
                        </div>
                    @endif
                    <div class="banner__areas-item-info">
                        <p class="banner__areas-item-title" @if ($page['id_name'] == 'taptoearn')  @endif>
                            {{ $pageBlockItem['content']['title'] }}
                        </p>
                        <p
                            class="{{ $page['id_name'] == 'taptoearn' ? 'banner__areas-item-title' : 'banner__areas-item-subtitle' }}">
                            {{ $pageBlockItem['content']['description'] }}</p>
                    </div>
                    <div class="circle">
                        <svg width="12" height="18" viewBox="0 0 12 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M0.630859 15.4954L7.12628 9L0.630859 2.50459L2.63544 0.5L11.1354 9L2.63544 17.5L0.630859 15.4954Z"
                                fill="white" />
                        </svg>
                    </div>
                </div>
                @if (isset($pageBlockItem['content']['url']) && trim($pageBlockItem['content']['url']) !== '')
                    </a>
                @endif
            @endforeach

            </div>

            @if ($page['id_name'] == 'taptoearn')
                </div>
                @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                    @if ($pageBlockItem['title'] == 'spheres')
                        <div class="banner__areas-more">
                            <img src="{{ asset_versioned('/assets/img/tte-infinity.svg') }}" alt="">
                            <p>{{ $pageBlockItem['content'] }}</p>
                        </div>
                    @endif
                @endforeach
            @endif
            </div>

            @if ($page['id_name'] == 'taptoearn')
                <div class="banner__areas__block-decoration"></div>
            @endif

            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                @if ($pageBlockItem['title'] == 'spheres')
                    @if ($page['id_name'] != 'taptoearn')
                        {{-- {--<p class="banner__areas-more wow">{{ $pageBlockItem['content'] }}</p> --} --}}
                    @endif
                @endif
            @endforeach
            </div>
            @endif
            @endif
            </div>
            </section>
            @endif
        @break

        @case('affiliate_title')
            <section class="{{ $pageBlock['id_name'] }} section" id="{{ $pageBlock['id_name'] }}">
                <div class="banner__areas__block-decoration affiliate wow">
                    <h2>{{ $pageBlock['title'] }}</h2>
                </div>
            </section>
        @break

        @case('presentation')
            {!! $pageBlock['content'] !!}
        @break

        @case('features')
            @if ($pageBlock['pageBlockItems'])
                <section class="{{ $pageBlock['id_name'] }} section" id="{{ $pageBlock['id_name'] }}">
                    <div class="container">
                        @if ($page['id_name'] === 'taptoearn')
                            <div class="features__text">
                                <h2
                                    class="section__title{{ in_array($page['id_name'], ['taptoearn']) ? ' features__title' : '' }}">
                                    {!! $pageBlock['title'] !!}</h2>
                                @if ($pageBlock['content'])
                                    <p
                                        class="section__subtitle{{ in_array($page['id_name'], ['taptoearn']) ? ' features__subtitle' : '' }}">
                                        {{ $pageBlock['content'] }}</p>
                                @endif
                            </div>
                            @if ($pageBlock['pageBlockItems'])
                                @if ($page['id_name'] == 'onetaplite')
                                    <div class="features__cards">
                                        <img src="{{ $pageBlock['image_' . $locale] }}" alt="{{ $pageBlockItem['title'] }}"
                                            class="features__card-image">
                                @endif
                                @php
                                    $filteredItems = array_filter($pageBlock['pageBlockItems'], function ($item) {
                                        return !in_array($item['title'], ['bottom-item', 'bottom-last-item']);
                                    });

                                    $totalItems = count($filteredItems);
                                    $half = ceil($totalItems / 2);

                                    $leftItems = array_slice($filteredItems, 0, $half);
                                    $rightItems = array_slice($filteredItems, $half);
                                @endphp
                                <div class="features__cards-wrapper">
                                    <div class="features__column left">
                                        @foreach ($leftItems as $pageBlockItem)
                                            <div class="features__card">
                                                <img src="{{ $pageBlockItem['image_' . $locale] }}"
                                                    alt="{{ $pageBlockItem['title'] }}" class="features__card-icon">
                                                <h3 class="features__card-title">{{ $pageBlockItem['title'] }}</h3>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="features__column right">
                                        @foreach ($rightItems as $pageBlockItem)
                                            <div class="features__card">
                                                <img src="{{ $pageBlockItem['image_' . $locale] }}"
                                                    alt="{{ $pageBlockItem['title'] }}" class="features__card-icon">
                                                <h3 class="features__card-title">{{ $pageBlockItem['title'] }}</h3>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                @if ($page['id_name'] == 'onetaplite')
                    </div>
            @endif

            @if ($page['id_name'] == 'onetaplite')
                <div class="features__cards--down">
                    @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                        @if ($pageBlockItem['title'] == 'bottom-item')
                            <p class="features__cards--title">{{ $pageBlockItem['content'] }}</p>
                        @elseif($pageBlockItem['title'] == 'bottom-last-item')
                            <img class="features__cards--down-img" src="/assets/img/onetapLite/features_down-img.svg"
                                alt="">
                </div>
                <p class="features__cards--endtitle">{{ $pageBlockItem['content'] }}</p>
            @endif
            @endforeach
            @endif
            @endif
        @else
            <h2 class="features__title section__title wow">{!! $pageBlock['title'] !!}
            </h2>


            <div class="features__block">
                <div class="features__block-preview">
                    @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                        @if ($pageBlockItem['sort_order'] == 10)
                            <h4 class="features__block-preview__text">{{ $pageBlockItem['content'] }}</h4>
                        @endif
                    @endforeach
                    @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                        @if ($pageBlockItem['title'] == 'features_presentation_image')
                            <div class="features__block-preview__item">
                                <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="presentation-photo">
                            </div>
                        @endif
                    @endforeach
                    @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                        @if ($pageBlockItem['sort_order'] == 20)
                            <h4 class="features__block-preview__text">{{ $pageBlockItem['content'] }}</h4>
                        @endif
                    @endforeach
                </div>

                <div class="features__block-wrapper">
                    @php
                        $items = [];
                        foreach ($pageBlock['pageBlockItems'] as $pageBlockItem) {
                            if ($pageBlockItem['title'] == 'features_presentation_image') {
                                $items[] = $pageBlockItem;
                            }
                        }
                        $half = ceil(count($items) / 2);
                        $firstHalf = array_slice($items, 0, $half);
                        $secondHalf = array_slice($items, $half);
                    @endphp
                    <div class="features__block-info @if ($page['id_name'] == 'onetaplite') features__block-info--top @endif">
                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                            @if ($pageBlockItem['title'] === 'features_client')
                                <h4>{{ $pageBlockItem['content'] }}</h4>

                                {{-- Тільки перші 5 зображень --}}
                                @foreach ($firstHalf as $pageBlockItem)
                                    <div class="features__block-preview__item features__block-preview__item-mob">
                                        <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="presentation-photo">
                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                        <div class="features__block-img-mob @if ($page['id_name'] == 'onetaplite') merged @endif"></div>
                        <div class="features__block-list-top-wrapper">
                            <ul class="features__block-list top">
                                @foreach ($firstHalf as $pageBlockItem)
                                    <li class="features__block-list__item wow">
                                        <div class="features__block-list__image">
                                            <img src="{{ $pageBlockItem['images_' . $locale][0] }}" alt="features-icon">
                                        </div>
                                        <span>{{ $pageBlockItem['content'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <button class="scroll-btn-presentation">
                                <svg width="22" height="22" viewBox="0 0 18 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.75 13.5L11.25 9L6.75 4.5" stroke="#2F3A48" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>

                        <button class="features__arrow features__arrow--prev" data-block="top">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18.5918 9.4918L13.0958 14.9998L18.5918 20.5078L16.8998 22.1998L9.6998 14.9998L16.8998 7.7998L18.5918 9.4918Z"
                                    fill="#0070F3" />
                            </svg>
                        </button>
                        <button class="features__arrow features__arrow--next" data-block="top">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11.4082 9.4918L16.9042 14.9998L11.4082 20.5078L13.1002 22.1998L20.3002 14.9998L13.1002 7.7998L11.4082 9.4918Z"
                                    fill="#0070F3" />
                            </svg>
                        </button>
                    </div>
                    <div class="features__block-info @if ($page['id_name'] == 'onetaplite') features__block-info--bottom @endif">
                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                            @if ($pageBlockItem['title'] === 'features_business')
                                <h4>{{ $pageBlockItem['content'] }}</h4>

                                {{-- Тільки другі 5 зображень --}}
                                @foreach ($secondHalf as $pageBlockItem)
                                    <div class="features__block-preview__item features__block-preview__item-mob">
                                        <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="presentation-photo">
                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                        <div class="features__block-img-mob"></div>
                        <div class="features__block-list-bottom-wrapper">
                            <ul class="features__block-list bottom">
                                @foreach ($secondHalf as $pageBlockItem)
                                    <li class="features__block-list__item wow">
                                        <div class="features__block-list__image">
                                            <img src="{{ $pageBlockItem['images_' . $locale][0] }}" alt="features-icon">
                                        </div>
                                        <span>{{ $pageBlockItem['content'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <button class="scroll-btn-presentation">
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.75 13.5L11.25 9L6.75 4.5" stroke="#2F3A48" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>


                        <button class="features__arrow features__arrow--prev" data-block="bottom">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18.5918 9.4918L13.0958 14.9998L18.5918 20.5078L16.8998 22.1998L9.6998 14.9998L16.8998 7.7998L18.5918 9.4918Z"
                                    fill="#0070F3" />
                            </svg>
                        </button>
                        <button class="features__arrow features__arrow--next" data-block="bottom">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11.4082 9.4918L16.9042 14.9998L11.4082 20.5078L13.1002 22.1998L20.3002 14.9998L13.1002 7.7998L11.4082 9.4918Z"
                                    fill="#0070F3" />
                            </svg>
                        </button>
                    </div>
                </div>
                {{-- <ul class="features__block-list">
                                                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                                        @if ($pageBlockItem['title'] == 'features_presentation_image')
                                                            <li class="features__block-list__item wow">
                                                                    <span>{{ $pageBlockItem['content'] }}</span>
                                                                        <div class="features__block-list__image">
                                                                            <img src="{{ $pageBlockItem['images_' . $locale][0] }}"
                                                                            alt="features-icon">
                                                                    </div>
                                                                </li>

                                                        @endif
                                                    @endforeach
                                                    </ul> --}}
            </div>
            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                @if ($pageBlockItem['title'] === 'features_presentation_feedback')
                    <div class="step__feedback">
                        @if ($pageBlockItem['content'])
                            {!! $pageBlockItem['content'] !!}
                        @endif
                    </div>
                @endif
            @endforeach
            @endif
            </div>
            </section>
            @endif
        @break

        @case('step')
            @if ($pageBlock['pageBlockItems'])
                <section class="{{ $pageBlock['id_name'] }}{{ in_array($page['id_name'], ['connect', 'affiliate']) ? ' ' . $page['id_name'] : ' section' }}" id="{{ $pageBlock['id_name'] }}">
                    @if ($page['id_name'] == 'taptoearn')
                        <div class="container">
                            <div class="step__text">
                    @endif

                    <h2 class="step__title{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }} section__title wow">
                        {{ $pageBlock['title'] }}
                    </h2>

                    @if ($pageBlock['content'])
                        <p
                            class="step__subtitle{{ in_array($page['id_name'], ['affiliate']) ? ' ' . $page['id_name'] : '' }} section__subtitle wow">
                            {{ $pageBlock['content'] }}
                        </p>
                    @endif

                    @if ($page['id_name'] == 'taptoearn')
                        </div>
                        </div>
                    @endif

                    @php
                        $count = count($pageBlock['pageBlockItems']);
                        $lastIndex = $count - 1;
                        $lastItem = $pageBlock['pageBlockItems'][$lastIndex] ?? null;
                        $hasFeedback = $lastItem && (!empty($lastItem['title']) || !empty($lastItem['content']));
                    @endphp

                    @if ($page['id_name'] == 'connect')
                        @if ($pageBlock['pageBlockItems'])
                            <div class="step__block">
                                @foreach ($pageBlock['pageBlockItems'] as $index => $pageBlockItem)
                                    @if ($index === $lastIndex)
                                        @continue
                                    @endif
                                    <div class="step__block-item connect">
                                        @if ($pageBlockItem['image_' . $locale])
                                            <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="step-icon"
                                                class="step__block-image connect">
                                        @endif
                                        <h3 class="step__block-title connect">{{ $pageBlockItem['title'] }}</h3>
                                        <p class="step__block-subtitle connect">{!! $pageBlockItem['content'] !!}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @else
                        {{-- Для інших сторінок (не connect) --}}
                        <div
                            class="step__block{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }} {{ $count < 5 ? 'centered' : '' }}">
                            @foreach ($pageBlock['pageBlockItems'] as $index => $pageBlockItem)
                             @if ($page['id_name'] !== 'affiliate' && $hasFeedback && $index === $lastIndex)
                                @continue
                            @endif


                                <div
                                    class="step__block-item{{ in_array($page['id_name'], ['connect', 'affiliate']) ? ' ' . $page['id_name'] : '' }}">
                                    @if ($pageBlockItem['image_' . $locale])
                                        @if ($page['id_name'] == 'affiliate')
                                            <div class="step__block-image-wrapper">
                                                <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="step-icon"
                                                    class="step__block-image{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}">
                                            </div>
                                        @else
                                            <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="step-icon"
                                                class="step__block-image{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}">
                                        @endif
                                    @endif

                                    @if ($page['id_name'] == 'taptoearn')
                                        <div class="step__block-item-header">
                                            @if (!$loop->last)
                                                <div class="step-progress"></div>
                                            @endif
                                            <div class="step__block-item-number">{{ $loop->iteration }}</div>
                                        </div>
                                        <div class="step__block-item-content">
                                    @endif

                                    @if ($pageBlockItem['title'])
                                        <h3
                                            class="step__block-title{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}">
                                            {{ $pageBlockItem['title'] }}
                                        </h3>
                                    @endif

                                    @if ($pageBlockItem['content'])
                                        <p
                                            class="step__block-subtitle{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}">
                                            {!! $pageBlockItem['content'] !!}
                                        </p>
                                    @endif

                                    @if ($page['id_name'] == 'taptoearn')
                                </div>
                            @endif
                        </div>
                    @endforeach
                    </div>
            @endif

            {{-- Блок feedback виводимо завжди --}}
            @if ($hasFeedback && $page['id_name'] !== 'affiliate')
                <div class="step__feedback">
                    <h3 class="step__feedback-title section__title wow">{{ $lastItem['title'] ?? '' }}</h3>
                    @if (!empty($lastItem['content']))
                        {!! $lastItem['content'] !!}
                    @endif
                </div>
            @endif

            @if ($page['id_name'] == 'affiliate')
                <div class="step__block-decoration affiliate"></div>
            @endif
            </section>
            @endif
        @break

        @case('areas')
            @if ($pageBlock['pageBlockItems'])
                <section class="{{ $pageBlock['id_name'] }}" id="{{ $pageBlock['id_name'] }}">

                    <div class="site_banner">
                        <div class="container">
                            {{--
                                        <div class="site_banner-title">
                                            <h1 class="">{{ $pageBlock['title'] }}</h1>
                                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                                <p class="subtitle">{{ $pageBlockItem['content'] }}</p>
                                            @endforeach
                                            <button class="banner__button order-btn button__black show__form track_btn">{{ $common['pageBlockItems'][1]['title'] }}</button>
                                                <div class="areas__img">
                                                    <img class="img_search" src="{{ $pageBlock['image_' . $locale] }}"
                                                    alt="{{ $pageBlock['title'] }}">
                                                </div>

                                        </div>
                                        --}}
                        </div>
                        <div class="track_block-line">
                            <div class="track-wrapper">
                                {!! $pageBlock['content'] !!}
                            </div>
                            {{-- <img class="img_search" src="/assets/img/track_search.svg" alt=""> --}}


                        </div>
                    </div>
                    <div class="container">
                        <div class="areas__content">
                            <div class="areas__text">
                            </div>
                            <div class="areas__shop">

                            </div>
                        </div>

                    </div>
                </section>
            @endif
        @break

        @case('partners')
            <section
                class="{{ $pageBlock['id_name'] }}{{ in_array($page['id_name'], ['affiliate']) ? ' ' . $page['id_name'] : '' }}"
                id="{{ $pageBlock['id_name'] }}">
                <div class="container affiliate">
                    <h2 class="feedback__title affiliate wow">{{ $pageBlock['title'] }}</h2>
                    <p class="feedback__subtitle affiliate wow">{{ $pageBlock['content'] }}</p>

                    <div class="partners__benefits">
                        <div class="partners__benefits-left wow">
                            <div class="partners__benefits-content">
                                @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                    @if ($pageBlockItem['sort_order'] <= 40)
                                        <div class="partners__benefits-card">
                                            <img src="{{ $pageBlockItem['image_' . $locale] }}"
                                                alt="{{ $pageBlockItem['title'] }}" class="partners__benefits-card-img">
                                            <div class="partners__benefits-card-text">
                                                <h4 class="partners__benefits-card-title">{{ $pageBlockItem['title'] }}</h4>
                                                <p class="partners__benefits-card-subtitle">{{ $pageBlockItem['content'] }}</p>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="partners__benefits-slider">
                                <button class="partners__benefits-slider-before"><img
                                        src="{{ asset_versioned('/assets/img/benefits-slider-before.png') }}" alt="">
                                </button>
                                <div class="partners__benefits-slider-main">
                                    <button class="partners__benefits-slider-item active">
                                        <svg width="46" height="42" viewBox="0 0 46 42" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M41.6905 37.4324H24.4376C24.0406 37.4324 23.7188 37.7542 23.7188 38.1512V40.3079C23.7188 40.7049 24.0406 41.0267 24.4376 41.0267H41.6905C42.0875 41.0267 42.4094 40.7049 42.4094 40.3079V38.1512C42.4094 37.7542 42.0875 37.4324 41.6905 37.4324Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M45.3352 19.2954L39.2967 2.69666C39.0426 1.99742 38.5314 1.42144 37.8672 1.08622C37.2031 0.750992 36.436 0.681778 35.7226 0.892693C35.0091 1.10361 34.403 1.57876 34.0279 2.22123C33.6528 2.8637 33.5369 3.62508 33.7039 4.35007L36.6153 16.9806C37.6178 17.1164 38.5475 17.5787 39.2607 18.2962C40.1406 19.1775 40.6348 20.372 40.6348 21.6173C40.6348 22.8627 40.1406 24.0572 39.2607 24.9385L33.8692 30.3301C33.7345 30.4639 33.5523 30.5391 33.3624 30.5391C33.1725 30.5391 32.9903 30.4639 32.8556 30.3301C32.7217 30.1954 32.6466 30.0132 32.6466 29.8232C32.6466 29.6333 32.7217 29.4511 32.8556 29.3164L38.2471 23.9249C38.8462 23.3102 39.179 22.4843 39.1735 21.626C39.168 20.7677 38.8246 19.9461 38.2177 19.3392C37.6108 18.7323 36.7892 18.3889 35.9309 18.3834C35.0726 18.3779 34.2467 18.7107 33.632 19.3098L27.4713 25.4705C26.7359 26.2042 26.1528 27.076 25.7555 28.0358C25.3583 28.9956 25.1547 30.0245 25.1565 31.0633V35.9948H40.9717V34.3845C40.9739 33.5282 41.2796 32.7004 41.8343 32.0482L43.3511 30.2654C44.6216 28.7752 45.4744 26.975 45.823 25.048C46.1715 23.1211 46.0032 21.1362 45.3352 19.2954Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M21.5623 37.4324H4.30945C3.91243 37.4324 3.59058 37.7542 3.59058 38.1512V40.3079C3.59058 40.7049 3.91243 41.0267 4.30945 41.0267H21.5623C21.9594 41.0267 22.2812 40.7049 22.2812 40.3079V38.1512C22.2812 37.7542 21.9594 37.4324 21.5623 37.4324Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M5.02823 34.3845V35.9948H20.8434V31.0633C20.8452 30.0245 20.6416 28.9956 20.2443 28.0358C19.8471 27.076 19.264 26.2042 18.5286 25.4705L12.3679 19.3098C11.7532 18.7107 10.9273 18.3779 10.069 18.3834C9.2107 18.3889 8.38912 18.7323 7.7822 19.3392C7.17528 19.9461 6.83187 20.7677 6.82636 21.626C6.82085 22.4843 7.15367 23.3102 7.75275 23.9249L13.1443 29.3164C13.2782 29.4511 13.3533 29.6333 13.3533 29.8232C13.3533 30.0132 13.2782 30.1954 13.1443 30.3301C13.0096 30.4639 12.8274 30.5391 12.6375 30.5391C12.4476 30.5391 12.2654 30.4639 12.1307 30.3301L6.73914 24.9385C5.85925 24.0572 5.36505 22.8627 5.36505 21.6173C5.36505 20.372 5.85925 19.1775 6.73914 18.2962C7.45235 17.5787 8.38212 17.1164 9.38459 16.9806L12.296 4.35007C12.463 3.62508 12.3471 2.8637 11.972 2.22123C11.5969 1.57876 10.9908 1.10361 10.2773 0.892693C9.56387 0.681778 8.79683 0.750992 8.13267 1.08622C7.46851 1.42144 6.95726 1.99742 6.7032 2.69666L0.664685 19.2954C-0.00329107 21.1362 -0.171586 23.1211 0.176933 25.048C0.525452 26.975 1.37834 28.7752 2.64877 30.2654L4.16559 32.0482C4.72034 32.7004 5.02597 33.5282 5.02823 34.3845Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M20.1246 8.67761C20.5217 8.67761 20.8435 8.35576 20.8435 7.95874C20.8435 7.56172 20.5217 7.23987 20.1246 7.23987C19.7276 7.23987 19.4058 7.56172 19.4058 7.95874C19.4058 8.35576 19.7276 8.67761 20.1246 8.67761Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M25.8754 14.4286C26.2724 14.4286 26.5942 14.1067 26.5942 13.7097C26.5942 13.3127 26.2724 12.9908 25.8754 12.9908C25.4783 12.9908 25.1565 13.3127 25.1565 13.7097C25.1565 14.1067 25.4783 14.4286 25.8754 14.4286Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M33.0642 10.8342C33.0659 9.00662 32.57 7.21303 31.6296 5.64593C30.6891 4.07884 29.3398 2.7974 27.7262 1.93914C26.1126 1.08088 24.2958 0.678195 22.4707 0.774304C20.6457 0.870412 18.8812 1.46168 17.3667 2.48466C15.8522 3.50765 14.6449 4.92372 13.8742 6.58092C13.1036 8.23812 12.7988 10.0739 12.9925 11.8912C13.1862 13.7085 13.8711 15.4388 14.9737 16.8963C16.0763 18.3539 17.555 19.4837 19.2511 20.1645L22.4019 24.8918C22.4675 24.9902 22.5565 25.0709 22.6608 25.1268C22.7651 25.1826 22.8816 25.2118 23 25.2118C23.1183 25.2118 23.2348 25.1826 23.3392 25.1268C23.4435 25.0709 23.5324 24.9902 23.5981 24.8918L26.7489 20.1645C28.6086 19.4115 30.2021 18.1222 31.3268 16.4606C32.4514 14.7991 33.0562 12.8406 33.0642 10.8342ZM17.9679 7.95875C17.9679 7.53222 18.0944 7.11526 18.3313 6.7606C18.5683 6.40595 18.9051 6.12953 19.2992 5.9663C19.6933 5.80307 20.1269 5.76037 20.5452 5.84358C20.9636 5.92679 21.3478 6.13219 21.6495 6.4338C21.9511 6.73541 22.1565 7.11968 22.2397 7.53802C22.3229 7.95636 22.2802 8.38998 22.1169 8.78405C21.9537 9.17812 21.6773 9.51494 21.3226 9.75191C20.968 9.98888 20.551 10.1154 20.1245 10.1154C19.5525 10.1154 19.004 9.88815 18.5995 9.48371C18.1951 9.07926 17.9679 8.53072 17.9679 7.95875ZM19.9139 14.9368C19.7783 15.0678 19.5967 15.1402 19.4082 15.1386C19.2197 15.137 19.0394 15.0614 18.9061 14.9281C18.7729 14.7948 18.6973 14.6145 18.6956 14.426C18.694 14.2375 18.7664 14.0559 18.8974 13.9203L26.0861 6.73164C26.2217 6.60069 26.4033 6.52823 26.5917 6.52987C26.7802 6.53151 26.9605 6.60711 27.0938 6.7404C27.2271 6.87368 27.3027 7.05398 27.3043 7.24247C27.306 7.43095 27.2335 7.61254 27.1026 7.74812L19.9139 14.9368ZM23.7189 13.7097C23.7189 13.2832 23.8453 12.8662 24.0823 12.5116C24.3193 12.1569 24.6561 11.8805 25.0502 11.7173C25.4442 11.554 25.8779 11.5113 26.2962 11.5945C26.7145 11.6778 27.0988 11.8832 27.4004 12.1848C27.702 12.4864 27.9074 12.8706 27.9906 13.289C28.0739 13.7073 28.0311 14.1409 27.8679 14.535C27.7047 14.9291 27.4283 15.2659 27.0736 15.5029C26.719 15.7398 26.302 15.8663 25.8755 15.8663C25.3035 15.8663 24.755 15.6391 24.3505 15.2347C23.9461 14.8302 23.7189 14.2817 23.7189 13.7097Z"
                                                fill="#507FC5" />
                                        </svg>
                                    </button>
                                    <button class="partners__benefits-slider-item">
                                        <svg width="46" height="47" viewBox="0 0 46 47" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_60_416)">
                                                <path
                                                    d="M25.1706 37.7367C25.1706 34.6191 26.3844 31.6875 28.5892 29.4827C30.7939 27.278 33.7246 26.0642 36.8431 26.0642C39.4028 26.0642 41.8366 26.8836 43.8464 28.3965C43.9579 26.7686 44.027 24.9474 44.0297 22.9089C44.0243 17.7815 43.594 14.0269 43.1349 11.2678C42.3317 6.72172 38.2025 2.5925 33.6564 1.7893C30.8973 1.3293 27.1427 0.898945 22.0144 0.893555C16.887 0.898945 13.1316 1.3293 10.3725 1.7884C5.82727 2.5916 1.69805 6.72082 0.894844 11.2669C0.435742 14.026 0.00628906 17.7806 0 22.908C0.00628906 28.0354 0.435742 31.7908 0.894844 34.5499C1.69805 39.096 5.82727 43.2252 10.3734 44.0284C13.1325 44.4875 16.887 44.917 22.0153 44.9233C24.0539 44.9206 25.875 44.8514 27.503 44.74C25.99 42.7302 25.1706 40.2972 25.1706 37.7367ZM11.137 11.5329H32.8927C34.2996 11.5329 35.4407 12.6739 35.4407 14.0808C35.4407 15.4878 34.2996 16.6288 32.8927 16.6288H11.137C9.73008 16.6288 8.58906 15.4878 8.58906 14.0808C8.58906 12.6739 9.73008 11.5329 11.137 11.5329ZM11.137 27.269C9.73008 27.269 8.58906 26.128 8.58906 24.721C8.58906 23.3141 9.73008 22.173 11.137 22.173H23.9083C25.3153 22.173 26.4563 23.3141 26.4563 24.721C26.4563 26.128 25.3153 27.269 23.9083 27.269H11.137Z"
                                                    fill="#507FC5" />
                                                <path
                                                    d="M36.8432 28.5798C31.7858 28.5798 27.6863 32.6794 27.6863 37.7367C27.6863 42.794 31.7858 46.8936 36.8432 46.8936C41.9005 46.8936 46 42.794 46 37.7367C46 32.6794 41.9005 28.5798 36.8432 28.5798ZM38.5502 42.2801C38.5502 43.2226 37.7856 43.9871 36.8432 43.9871C35.9007 43.9871 35.1361 43.2226 35.1361 42.2801V37.7762C35.1361 36.8338 35.9007 36.0692 36.8432 36.0692C37.7856 36.0692 38.5502 36.8338 38.5502 37.7762V42.2801ZM38.4801 34.1223C38.4172 34.4781 38.0938 34.8015 37.738 34.8644C37.5224 34.9003 37.2277 34.9336 36.8261 34.9345C36.4245 34.9345 36.1307 34.9003 35.9142 34.8644C35.5584 34.8015 35.235 34.4781 35.1721 34.1223C35.1361 33.9067 35.1029 33.612 35.102 33.2104C35.102 32.8088 35.1361 32.515 35.1721 32.2985C35.235 31.9427 35.5584 31.6192 35.9142 31.5564C36.1298 31.5204 36.4245 31.4872 36.8261 31.4863C37.2277 31.4863 37.5215 31.5204 37.738 31.5564C38.0938 31.6192 38.4172 31.9427 38.4801 32.2985C38.516 32.5141 38.5493 32.8088 38.5502 33.2104C38.5502 33.612 38.516 33.9058 38.4801 34.1223Z"
                                                    fill="#2A5FAE" />
                                                <path
                                                    d="M36.8432 28.5798C31.7858 28.5798 27.6863 32.6794 27.6863 37.7367C27.6863 42.794 31.7858 46.8936 36.8432 46.8936C41.9005 46.8936 46 42.794 46 37.7367C46 32.6794 41.9005 28.5798 36.8432 28.5798ZM38.5502 42.2801C38.5502 43.2226 37.7856 43.9871 36.8432 43.9871C35.9007 43.9871 35.1361 43.2226 35.1361 42.2801V37.7762C35.1361 36.8338 35.9007 36.0692 36.8432 36.0692C37.7856 36.0692 38.5502 36.8338 38.5502 37.7762V42.2801ZM38.4801 34.1223C38.4172 34.4781 38.0938 34.8015 37.738 34.8644C37.5224 34.9003 37.2277 34.9336 36.8261 34.9345C36.4245 34.9345 36.1307 34.9003 35.9142 34.8644C35.5584 34.8015 35.235 34.4781 35.1721 34.1223C35.1361 33.9067 35.1029 33.612 35.102 33.2104C35.102 32.8088 35.1361 32.515 35.1721 32.2985C35.235 31.9427 35.5584 31.6192 35.9142 31.5564C36.1298 31.5204 36.4245 31.4872 36.8261 31.4863C37.2277 31.4863 37.5215 31.5204 37.738 31.5564C38.0938 31.6192 38.4172 31.9427 38.4801 32.2985C38.516 32.5141 38.5493 32.8088 38.5502 33.2104C38.5502 33.612 38.516 33.9058 38.4801 34.1223Z"
                                                    fill="#507FC5" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_60_416">
                                                    <rect width="46" height="46" fill="white"
                                                        transform="translate(0 0.893555)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </button>
                                    <button class="partners__benefits-slider-item">
                                        <svg width="44" height="47" viewBox="0 0 44 47" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10.1681 7.23009C9.37705 7.23009 8.7356 6.58864 8.7356 5.79757V2.32608C8.7356 1.53501 9.37705 0.893555 10.1681 0.893555C10.9592 0.893555 11.6006 1.53501 11.6006 2.32608V5.79757C11.6006 6.58864 10.9592 7.23009 10.1681 7.23009Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M29.173 7.23009C28.3819 7.23009 27.7405 6.58864 27.7405 5.79757V2.32608C27.7405 1.53501 28.3819 0.893555 29.173 0.893555C29.9641 0.893555 30.6055 1.53501 30.6055 2.32608V5.79757C30.6055 6.58864 29.9641 7.23009 29.173 7.23009Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M21.3037 41.5597H20.0033C19.2123 41.5597 18.5708 42.2011 18.5708 42.9922C18.5708 43.7833 19.2123 44.4247 20.0033 44.4247H21.3037C22.0948 44.4247 22.7363 43.7833 22.7363 42.9922C22.7363 42.2011 22.0948 41.5597 21.3037 41.5597Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M39.511 30.8524H38.2106C37.4195 30.8524 36.7781 31.4939 36.7781 32.2849C36.7781 33.076 37.4195 33.7175 38.2106 33.7175H39.511C40.3021 33.7175 40.9435 33.076 40.9435 32.2849C40.9435 31.4939 40.3021 30.8524 39.511 30.8524Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M39.5111 28.3837H20.0033C17.8481 28.3837 16.1021 30.1298 16.1021 32.2849V42.9922C16.1021 45.1474 17.8481 46.8935 20.0033 46.8935H39.5111C41.6663 46.8935 43.4124 45.1474 43.4124 42.9922V32.2849C43.4124 30.1313 41.6647 28.3837 39.5111 28.3837ZM32.7544 38.7249C32.7544 40.3803 31.4126 41.7221 29.7572 41.7221C28.1018 41.7221 26.76 40.3803 26.76 38.7249V36.5507C26.76 34.8953 28.1018 33.5535 29.7572 33.5535C31.4126 33.5535 32.7544 34.8953 32.7544 36.5507V38.7249Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M0.587646 14.9324V35.7358C0.587646 39.3331 3.50045 42.2459 7.09768 42.2459H13.7128V32.285C13.7128 28.8167 16.5333 25.9963 20.0016 25.9963H38.7565V14.9324H0.587646Z"
                                                fill="#507FC5" />
                                            <path
                                                d="M32.993 4.13585V5.79598C32.993 7.9018 31.2787 9.61605 29.1729 9.61605C27.0671 9.61605 25.3528 7.9018 25.3528 5.79598V4.06104H13.9881V5.79758C13.9881 7.90339 12.2739 9.61764 10.1681 9.61764C8.06225 9.61764 6.34799 7.90339 6.34799 5.79758V4.13744C3.10889 4.51308 0.587646 7.2301 0.587646 10.5711V12.5448H38.7565V10.5711C38.7565 7.2301 36.2337 4.50989 32.993 4.13585Z"
                                                fill="#507FC5" />
                                        </svg>
                                    </button>
                                    <button class="partners__benefits-slider-item">
                                        <svg width="46" height="47" viewBox="0 0 46 47" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_60_430)">
                                                <path
                                                    d="M29.8904 21.2984L19.6209 11.0308C21.0872 5.20989 26.3407 0.893555 32.6178 0.893555C34.5671 0.893555 36.4147 1.31905 38.0861 2.06655L32.1061 8.04655C30.2354 9.91722 30.2354 12.9513 32.1061 14.8239C33.9767 16.6946 37.0108 16.6946 38.8834 14.8239L44.8634 8.84389C45.6109 10.5152 46.0364 12.3629 46.0364 14.3121C46.0364 19.4948 43.0694 23.9453 38.7665 26.1763L31.9029 19.2916L29.8942 21.3003L29.8904 21.2984ZM1.65407 37.2834C-0.552009 39.4895 -0.552009 43.066 1.65407 45.2721C3.86016 47.4781 7.43666 47.4781 9.64274 45.2721L22.2659 32.6489L14.2753 24.6602L1.65407 37.2834ZM31.8991 24.7101L29.8904 26.7187L15.3314 12.1597V6.69722L5.26891 0.893555L-9.03508e-06 6.16247L5.80174 16.2269H11.2662L25.8252 30.7859L23.92 32.6911L36.4703 45.2414C38.6745 47.4456 42.2452 47.4456 44.4494 45.2414C46.6536 43.0372 46.3757 39.7444 44.4494 37.2623L31.8991 24.712V24.7101Z"
                                                    fill="#507FC5" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_60_430">
                                                    <rect width="46" height="46" fill="white"
                                                        transform="translate(0 0.893555)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </button>
                                </div>
                                <button class="partners__benefits-slider-next"><img
                                        src="{{ asset_versioned('/assets/img/benefits-slider-next.png') }}" alt="">
                                </button>
                            </div>
                        </div>
                        <div class="partners__benefits-right wow">
                            <div class="partners__benefits-text">
                                @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                    @if ($pageBlockItem['sort_order'] == 50)
                                        <h3 class="partners__benefits-title">
                                            {{ $pageBlockItem['title'] }}
                                        </h3>
                                        <p class="partners__benefits-subtitle">
                                            {{ $pageBlockItem['content'] }}
                                        </p>
                                    @endif
                                @endforeach
                            </div>
                            <svg class="partners__benefits-arrow" width="174" height="94" viewBox="0 0 174 94"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M22.9104 52.4189L56.2343 84.9695L47.6047 93.1064L0 46.6064L47.6047 0.106445L55.9347 8.24367L22.9104 40.7939H174V52.4189H22.9104Z"
                                    fill="black" fill-opacity="0.1" />
                            </svg>
                            <svg class="partners__benefits-arrow-mobile" width="93" height="219" viewBox="0 0 93 219"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_60_1514)">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M40.6875 93.9104L8.13697 127.234L5.52491e-06 118.605L46.5 71L93 118.605L84.8628 126.935L52.3125 93.9104L52.3125 245L40.6875 245L40.6875 93.9104Z"
                                        fill="black" fill-opacity="0.1" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_60_1514">
                                        <rect width="93" height="219" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </div>

                    {{-- dispatch report form --}}
                    <div id="partnership_request_success" class="report affiliate" style="display: none;">
                        <img src="{{ asset_versioned('/assets/img/done.png') }}" alt="img" class="report__icon affiliate">
                        <h2 class="report__title affiliate">
                            {{ __('Thank you!') }}
                        </h2>
                        <h3 class="report__descr affiliate">
                            {{ __('Your data has been sent successfully. Our representative will contact you shortly.') }}
                        </h3>
                    </div>

                    <div id="partnership_request_block" class="partners__block affiliate">
                        <div class="partners__block-left wow">
                            <div class="partners__block-text">
                                @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                    @if ($pageBlockItem['sort_order'] == 60)
                                        <h3 class="partners__block-title">{{ $pageBlockItem['title'] }}</h3>
                                        <p class="partners__block-subtitle">{{ $pageBlockItem['content'] }}</p>
                                    @endif
                                @endforeach
                            </div>
                            <svg class="partners__block-arrow" width="338" height="180" viewBox="0 0 338 180"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M293.496 101.25L228.763 164.251L245.526 180L338 90L245.526 0L229.345 15.7495L293.496 78.75H0V101.25H293.496Z"
                                    fill="black" fill-opacity="0.1" />
                            </svg>
                            <svg class="partners__block-arrow-mobile" width="93" height="147" viewBox="0 0 93 147"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M40.6875 124.09L8.13697 90.7657L5.52491e-06 99.3953L46.5 147L93 99.3953L84.8628 91.0653L52.3125 124.09L52.3125 -27L40.6875 -27L40.6875 124.09Z"
                                    fill="black" fill-opacity="0.1" />
                            </svg>
                        </div>
                        <div class="partners__wrapper affiliate wow">
                            <form action="{{ route('partnership.request') }}" id="become-partner"
                                class="beta-test__form affiliate">
                                @csrf
                                <div class="beta-test__form-wrapper name affiliate">
                                    <label for="become-partner-name">{{ __('Your name') }}</label>
                                    <input type="text" name="name" id="become-partner-name"
                                        placeholder="{{ __('Dmytro') }}" autocomplete="off">
                                    <p class="error error-name hidden">{{ __('Please enter a valid name') }}</p>
                                </div>
                                <div class="beta-test__form-wrapper number affiliate">
                                    <label for="beta-phone">{{ __('Your phone number') }}</label>
                                    <input type="tel" name="phone" id="beta-phone" placeholder="+ 38 (063) 000 00 00"
                                        autocomplete="off">
                                    <p class="error error-phone hidden">{{ __('Please enter a valid phone number') }}</p>
                                </div>
                                <div class="beta-test__form-wrapper website affiliate">
                                    <label for="url">{{ __('Link to your website/social network') }}</label>
                                    <input type="text" id="url" name="url" placeholder="https://test.com"
                                        autocomplete="off">
                                    <p class="error error-url hidden">{{ __('Please enter a valid URL') }}</p>
                                </div>

                                <div class="beta-test__form-wrapper textarea affiliate">
                                    <label for="become-partner-message">{{ __('Your request') }}</label>
                                    <textarea name="become-partner-message" id="become-partner-message" cols="30" rows="6"></textarea>
                                    <p class="error error-message hidden">{{ __('Please enter a valid message') }}</p>
                                </div>
                                <button type="submit"
                                    class="beta-test__form-button affiliate button__black">{{ __('Send') }}</button>

                                <p class="form-message hidden">{{ __('Data sent successfully') }}</p>
                            </form>
                            <div class="beta-test__form-affiliate-error">
                                <div class="affiliate-error-content">
                                    <div class="affiliate-error-icon">
                                        <img src="{{ asset_versioned('/assets/img/affiliate-form-error.svg') }}" alt="">
                                    </div>
                                    <div class="affiliate-error-text">
                                        <h4 class="affiliate-error-title">{{ __('Sorry, an error occurred.') }}</h4>
                                        <p class="affiliate-error-subtitle">
                                            {{ __('Something went wrong. Please try submitting the form later.') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="beta-test__form-affiliate-success">
                                <div class="affiliate-success-content">
                                    <div class="affiliate-success-icon">
                                        <img src="{{ asset_versioned('/assets/img/affiliate-form-success.svg') }}"
                                            alt="">
                                    </div>
                                    <div class="affiliate-success-text">
                                        <h4 class="affiliate-success-title">{{ __('Thank you!') }}</h4>
                                        <p class="affiliate-success-subtitle">
                                            {{ __('Your application has been successfully submitted. We will contact you shortly.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @break

        @case('benefits')
            <section class="{{ $pageBlock['id_name'] }}{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
                @if ($page['id_name'] == 'onetaplite')
                    <div class="benefits__content">
                        <h2 class="benefits__title">{{ $pageBlock['title'] }}</h2>
                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                            <div class="benefits__block">
                                <div class="benefits__block-header">
                                    <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="{{ $pageBlockItem['title'] }}">
                                    <h4 class="benefits__block-title">{{ $pageBlockItem['title'] }}</h4>
                                </div>
                                <p class="benefits__block-subtitle">{{ $pageBlockItem['content'] }}</p>
                            </div>
                        @endforeach
                        {{-- @auth
                                    <form method="POST" action="{{ route('profile.create') }}">
                                        @csrf()
                                        <input type="hidden" name="tariff_id" value="{{ $tariff['id'] }}" />
                                        <button type="submit" class="benefits__button button__white">{{ __('Begin') }}</button>
                                    </form>
                                @endauth
                                @guest --}}
                        <button type="button"
                            class="benefits__button button__white show__form{{-- show__login-popup-form --}}"{{-- data-tariff_id="{{ $tariff['id'] }}" --}}>{{ __('Begin') }}
                            !
                        </button>
                        {{-- @endguest --}}
                    </div>
                    <div class="benefits__img">
                        <img src="{{ $pageBlock['image_' . $locale] }}" alt="{{ $pageBlock['title'] }}">
                    </div>
                @else
                    <div class="container{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
                        <h2 class="benefits__title{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }} wow">
                            {{ $pageBlock['title'] }}</h2>
                        <p class="benefits__subtitle{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }} wow">
                            {{ $pageBlock['content'] }}</p>

                        <div class="benefits__become-partner{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
                            <div class="benefits__become-partner-grid affiliate wow">
                                @php
                                    $cellCnt = 1;
                                @endphp
                                @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                    @if ($pageBlockItem['sort_order'] <= 40)
                                        @if ($loop->iteration <= count($pageBlock['pageBlockItems']) / 2)
                                            <div class="cell-{{ $cellCnt }}">
                                                <img src="{{ $pageBlockItem['image_' . $locale] }}"
                                                    class="benefits__become-partner-grid-img"
                                                    alt="{{ $pageBlockItem['title'] }}">
                                            </div>
                                            @php
                                                $cellCnt++;
                                            @endphp
                                            <div class="cell-{{ $cellCnt }}">
                                                <h4 class="benefits__become-partner-grid-title affiliate">
                                                    {{ $pageBlockItem['title'] }}</h4>
                                                <p class="benefits__become-partner-grid-subtitle affiliate">
                                                    {{ $pageBlockItem['content'] }}</p>
                                            </div>
                                            @php
                                                $cellCnt++;
                                            @endphp
                                        @else
                                            <div class="cell-{{ $cellCnt }}">
                                                <h4 class="benefits__become-partner-grid-title affiliate">
                                                    {{ $pageBlockItem['title'] }}</h4>
                                                <p class="benefits__become-partner-grid-subtitle affiliate">
                                                    {{ $pageBlockItem['content'] }}</p>
                                            </div>
                                            @php
                                                $cellCnt++;
                                            @endphp
                                            <div class="cell-{{ $cellCnt }}">
                                                <img src="{{ $pageBlockItem['image_' . $locale] }}"
                                                    class="benefits__become-partner-grid-img"
                                                    alt="{{ $pageBlockItem['title'] }}">
                                            </div>
                                            @php
                                                $cellCnt++;
                                            @endphp
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                @if ($pageBlockItem['sort_order'] == 50)
                                    <div
                                        class="benefits__become-partner__left{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
                                        <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="image"
                                            class="benefits__partner-img{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
                                        <h2>
                                            {{ $pageBlockItem['title'] }}
                                        </h2>
                                    </div>
                                @endif
                            @endforeach
                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                @if ($pageBlockItem['sort_order'] == 60)
                                    <div
                                        class="benefits__become-partner__right{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
                                        <h2>
                                            {{ $pageBlockItem['title'] }}
                                        </h2>
                                        <p>
                                            {{ $pageBlockItem['content'] }}
                                        </p>
                                        <a href="#become-partner" class="step__feedback-button button__black how__form wow">
                                            {{ __('Become a partner') }}
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        @break

        @case('templates')
            <section class="{{ $pageBlock['id_name'] }} section" id="{{ $pageBlock['id_name'] }}">
                <div class="container">
                    <h2 class="templates__title section__title wow">{{ $pageBlock['title'] }}</h2>
                    <p class="templates__subtitle section__subtitle wow">{{ $pageBlock['content'] }}</p>
                    <div class="switch-wrapper" id="switch">
                        <div class="switch-background" id="bg"></div>
                        <button class="switch-button active">Застосунок</button>
                        <button class="switch-button">Сайт</button>
                    </div>

                    @if ($pageBlock['pageBlockItems'])
                        <div class="templates__list-wrapper wow">
                            <ul class="templates__list">
                                @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                    <li class="templates__list-item">{{ $pageBlockItem['title'] }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="templates__content">
                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                @php
                                    $pageBlockItem['content'] = json_decode($pageBlockItem['content'], true);
                                @endphp
                                <div class="templates__content-item">
                                    {{-- <div class="templates__content-left wow">
                                                <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="template-photo">
                                            </div> --}}
                                    <div class="templates__content-right wow">
                                        <div class="templates__content-images__wrapper">
                                            <div class="templates__content-images">
                                                @foreach ($pageBlockItem['images_' . $locale] as $image)
                                                    <div class="templates__content-images__item">
                                                        <img src="{{ $image }}" alt="template-photo">
                                                    </div>
                                                @endforeach
                                            </div>

                                        </div>
                                        <div class="templates__content-links">
                                            <a
                                                href="{{ $pageBlockItem['content']['app_store_url'] ?? '#' }}"{{ !empty($pageBlockItem['content']['app_store_url']) ? ' target="_blank" rel="nofollow"' : '#' }}><img
                                                    src="{{ asset_versioned('/assets/img/app-store.png') }}"
                                                    alt="app-store-icon"></a>
                                            <a
                                                href="{{ $pageBlockItem['content']['google_play_url'] ?? '#' }}"{{ !empty($pageBlockItem['content']['google_play_url']) ? ' download' : '' }}><img
                                                    src="{{ asset_versioned('/assets/img/google-play.png') }}"
                                                    alt="google-play-icon"></a>
                                        </div>
                                    </div>
                                    <button class="templates-arrow templates-arrow-right">
                                        <svg width="90" height="90" viewBox="0 0 30 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11.4082 9.4918L16.9042 14.9998L11.4082 20.5078L13.1002 22.1998L20.3002 14.9998L13.1002 7.7998L11.4082 9.4918Z"
                                                fill="#0070F3"></path>
                                        </svg>
                                    </button>
                                    <button class="templates-arrow templates-arrow-left">
                                        <svg width="90" height="90" viewBox="0 0 30 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11.4082 9.4918L16.9042 14.9998L11.4082 20.5078L13.1002 22.1998L20.3002 14.9998L13.1002 7.7998L11.4082 9.4918Z"
                                                fill="#0070F3" transform="scale(-1,1) translate(-30,0)" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach

                        </div>
                    @endif
                </div>
            </section>
        @break

        @case('results')
            <section class="{{ $pageBlock['id_name'] }}" id="{{ $pageBlock['id_name'] }}">
                <div class="results__bg">
                    <svg width="1920" height="948" viewBox="0 0 1920 948" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_459_4744)">
                            <path class="hill-bg" d="M1920 0H0V948H1920V0Z" fill="#FFF4E4" />
                            <mask id="mask0_459_4744" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                                width="1920" height="1279">
                                <path d="M1920 0H0V1279H1920V0Z" fill="white" />
                            </mask>
                            <g mask="url(#mask0_459_4744)">
                                <path opacity="0.1"
                                    d="M2028.44 248.88C1852.57 206.847 1673.81 291.834 1513.66 375.727C1353.5 459.619 1177.31 547.611 1000.09 511.692C903.593 492.133 818.358 437.354 726.088 402.997C598.559 355.511 458.931 347.834 323.507 361.338C188.083 374.841 55.6493 408.799 -76.1625 442.644C-77.1481 444.614 -81.8816 450.413 -82.8672 452.382V603.373C613.289 603.373 1312.17 631.869 2008.21 644.539L2028.44 248.88Z"
                                    fill="#F9F9F9" />
                            </g>
                            <mask id="mask1_459_4744" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                                width="1920" height="1279">
                                <path d="M1920 0H0V1279H1920V0Z" fill="white" />
                            </mask>
                            <g mask="url(#mask1_459_4744)">
                                <path opacity="0.1"
                                    d="M2048.87 376.252C2011.24 364.528 1973.61 352.805 1935.97 341.082C1869.85 320.482 1803.52 299.831 1735.36 287.535C1555.09 255.015 1364.54 283.427 1201.09 366.073C1073.8 430.435 959.821 527.516 820.25 557.015C824.763 557.015 818.125 566.454 822.638 566.454H2001.09L2048.87 376.252Z"
                                    fill="#F9F9F9" />
                            </g>
                            <mask id="mask2_459_4744" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                                width="1920" height="1279">
                                <path d="M1920 0H0V1279H1920V0Z" fill="white" />
                            </mask>
                            <g mask="url(#mask2_459_4744)">
                                <path opacity="0.1"
                                    d="M776.44 564.75C648.941 533.22 536.588 459.596 416.317 406.855C219.962 320.748 -0.691879 290.806 -212.916 321.467C-213.617 325.767 -212.133 330.821 -212.834 335.121V582.078L776.44 564.75Z"
                                    fill="#F9F9F9" />
                            </g>
                            <mask id="mask3_459_4744" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                                width="1920" height="1279">
                                <path d="M1920 0H0V1279H1920V0Z" fill="white" />
                            </mask>
                            <g mask="url(#mask3_459_4744)">
                                <path class="hill-1"
                                    d="M-303.435 484.531L-39.1687 371.133C-26.7143 365.789 -9.56738 365.607 3.23264 370.685L264.775 474.425C277.972 479.658 295.725 479.29 308.2 473.519L337.274 460.074C350.015 454.183 368.217 453.935 381.445 459.473L511.843 514.058C524.234 519.246 541.104 519.389 553.766 514.414L580.446 503.934C593.008 498.999 609.727 499.099 622.105 504.179L645.954 513.971C658.652 519.185 675.875 519.141 688.488 513.864L899.883 425.398C912.819 419.985 930.549 420.09 943.28 425.656L989.529 445.872C1003.83 452.127 1024.15 451.4 1036.94 444.176C1049.79 436.919 1070.22 436.224 1084.53 442.557L1189.49 489.039C1202.73 494.901 1221.4 494.792 1234.42 488.778L1290.17 463.021C1302.49 457.335 1319.96 456.892 1333.12 461.939L1368.03 475.323C1380.48 480.101 1396.9 479.983 1409.14 475.028L1672.28 368.57C1682.17 364.569 1694.97 363.666 1706.3 366.165L1929.95 415.514C1941.53 418.069 1954.64 417.062 1964.59 412.849L2082.45 362.937C2095.34 357.478 2113.09 357.532 2125.88 363.067L2211.24 400.015C2220.11 403.855 2225.31 409.807 2225.31 416.118V864.164C2225.31 875.371 2209.22 884.454 2189.38 884.454H-281.69C-301.538 884.454 -317.625 875.371 -317.625 864.164V500.685C-317.625 494.344 -312.374 488.368 -303.435 484.531Z"
                                    fill="#F5EBC9" />
                                <path class="hill-2"
                                    d="M-66.9961 563.947L94.7985 492.297C123.65 479.52 156.021 477.052 186.48 485.306L384.537 538.976C405.324 544.608 427.145 545.281 448.24 540.943L464.457 537.607C485.14 533.353 506.526 533.916 526.955 539.255L753.76 598.511C778.69 605.023 804.95 604.404 829.544 596.725L970.298 552.771C995.898 544.775 1023.28 544.44 1049.07 551.802C1076.74 559.701 1106.2 558.723 1133.29 549.008L1151.96 542.309C1172.43 534.967 1194.34 532.583 1215.91 535.348L1593.73 583.802C1612.17 586.168 1630.91 584.769 1648.8 579.691L1938.95 497.321V989.043C1938.95 1064.91 1877.41 1126.41 1801.48 1126.41H70.4759C-5.44857 1126.41 -66.9961 1064.91 -66.9961 989.043V563.947Z"
                                    fill="#E8DDB6" />
                                <path class="hill-3"
                                    d="M-66.9961 890.202C-66.9961 841.166 -30.9257 799.583 17.6529 792.62L376.206 662.469C394.697 655.757 414.829 654.994 433.776 660.287L664.982 724.884C666.759 724.549 821.936 682.043 823.728 681.807L992.619 639.186C996.896 638.621 1001.21 638.339 1005.52 638.339H1049.39C1058.75 638.339 1068.06 639.672 1077.05 642.294L1321.7 713.698C1339.29 718.832 1357.96 718.97 1375.62 714.097L1538.57 669.145C1545.78 667.158 1552.73 664.359 1559.31 660.801L1705.93 581.442C1720.35 573.632 1736.51 569.542 1752.92 569.542H1765.07C1776.57 569.542 1787.98 567.534 1798.79 563.607L1821.6 555.319C1848.68 545.479 1878.71 547.963 1903.81 562.113L1956.51 591.835V890.205C1956.51 944.652 1912.34 988.788 1857.85 988.788H31.6637C-22.8233 988.785 -66.9961 944.647 -66.9961 890.202Z"
                                    fill="#D5C692" />
                                <path class="hill-4"
                                    d="M-93.2422 662.09L61.2717 610.068C65.3063 608.709 69.2487 607.085 73.0708 605.208L118.521 582.869C131.795 576.346 146.392 572.951 161.183 572.951H185.798C208.085 572.951 229.689 580.648 246.949 594.735L401.224 720.665L618.891 884.372C631.606 893.937 646.49 900.214 662.219 902.649L811.869 925.817C816.766 926.574 821.712 926.955 826.668 926.955H983.701C999.548 926.955 1015.15 923.062 1029.14 915.621L1281.69 781.229C1284.33 779.824 1287.04 778.543 1289.79 777.389L1362.39 747.013C1377.27 740.789 1393.46 738.382 1409.5 740.012L1490.07 748.195C1501.53 749.359 1512.69 752.561 1523.02 757.649L1652.22 821.279C1673.83 831.921 1698.64 834.115 1721.78 827.436L1769.19 813.751C1789.5 807.886 1811.19 808.842 1830.9 816.47L1853.44 825.185C1870.47 831.775 1889.03 833.407 1906.96 829.887L2022.25 807.259V1023.74H3.41573C-49.9679 1023.74 -93.2422 980.494 -93.2422 927.155V662.09Z"
                                    fill="#BDAB6D" />
                                <path class="hill-5"
                                    d="M-151.66 997.336L144.148 904.655C147.338 903.655 150.412 902.319 153.318 900.667L258.475 840.917C271.316 833.622 286.842 832.783 300.395 838.651L427.041 893.486C430.151 894.834 433.4 895.84 436.728 896.49L948.024 996.185C951.94 996.95 955.937 997.211 959.92 996.965L1156 984.874C1158.87 984.697 1161.71 984.257 1164.5 983.561L1443.88 913.771C1445.05 913.48 1446.23 913.232 1447.42 913.03L1582.54 890.146C1591.29 888.665 1599.44 884.736 1606.06 878.819L1782.84 720.53C1788.91 715.094 1796.28 711.331 1804.25 709.607L1944.95 679.146V1167.24H-151.66V997.336Z"
                                    fill="#B09D5E" />
                            </g>
                            <mask id="mask4_459_4744" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                                width="1920" height="1279">
                                <path d="M1920 0H0V1279H1920V0Z" fill="white" />
                            </mask>
                            <g mask="url(#mask4_459_4744)">
                                <path
                                    d="M719.523 490.225C719.523 490.225 723.768 501.849 746.892 507.031L759.938 514.322L768.076 513.263L761.612 507.044C761.612 507.044 775.618 500.324 783.055 492.435L796.546 487.616C796.546 487.616 774.1 490.908 762.718 500.212L754.718 504.317L733.158 499.01C733.158 499.01 723.44 494.065 719.523 490.225Z"
                                    fill="#281F32" />
                                <path
                                    d="M38.2773 206.814C38.2773 206.814 41.8076 216.481 61.0409 220.791L71.8927 226.856L78.6613 225.976L73.2854 220.804C73.2854 220.804 84.9359 215.215 91.1183 208.653L102.339 204.645C102.339 204.645 83.6713 207.385 74.2018 215.123L67.5484 218.538L49.6181 214.122C49.6181 214.122 41.5362 210.009 38.2773 206.814Z"
                                    fill="#281F32" />
                                <path
                                    d="M490.789 448.512C490.789 448.512 496.191 466.656 531.022 476.709L550.268 489.051L562.794 488.189L553.501 478.092C553.501 478.092 575.512 469.129 587.598 457.769L608.646 451.658C608.646 451.658 574.068 454.607 555.821 467.761L543.223 473.291L510.795 463.189C510.795 463.189 496.413 454.738 490.789 448.512Z"
                                    fill="#281F32" />
                                <path
                                    d="M584.473 365.134C584.473 365.134 587.806 376.248 609.169 382.372L620.981 389.916L628.658 389.373L622.949 383.196C622.949 383.196 636.433 377.676 643.826 370.697L656.721 366.927C656.721 366.927 635.527 368.776 624.357 376.86L616.642 380.264L596.75 374.11C596.756 374.11 587.929 368.945 584.473 365.134Z"
                                    fill="#281F32" />
                                <path
                                    d="M365.715 487.021C365.715 487.021 367.591 493.277 379.616 496.723L386.264 500.969L390.585 500.662L387.372 497.186C387.372 497.186 394.96 494.078 399.123 490.151L406.38 488.028C406.38 488.028 394.451 489.069 388.164 493.62L383.819 495.536L372.624 492.073C372.624 492.073 367.658 489.164 365.715 487.021Z"
                                    fill="#281F32" />
                                <path
                                    d="M880.43 441.539C880.43 441.539 882.306 447.796 894.33 451.242L900.979 455.488L905.3 455.181L902.087 451.705C902.087 451.705 909.675 448.597 913.838 444.67L921.095 442.549C921.095 442.549 909.166 443.591 902.878 448.141L898.537 450.057L887.342 446.594C887.344 446.589 882.375 443.683 880.43 441.539Z"
                                    fill="#281F32" />
                                <path
                                    d="M504.102 392.11L496.069 393.446L470.182 395.382L480.896 398.293L473.159 401.204L456.793 396.868L438.348 395.382L424.66 396.868L437.742 394.213L455.667 394.778L460.966 392.862L478.779 393.446L504.102 392.11Z"
                                    fill="#281F32" />
                                <path
                                    d="M986.822 605.668L976.539 607.377L943.405 609.855L957.116 613.582L947.214 617.307L926.268 611.759L902.655 609.855L885.137 611.759L901.879 608.362L924.824 609.083L931.608 606.63L954.41 607.377L986.822 605.668Z"
                                    fill="#281F32" />
                                <path
                                    d="M796.549 307.18L790.51 308.182L771.06 309.635L779.108 311.825L773.294 314.012L760.996 310.753L747.134 309.635L736.848 310.753L746.678 308.758L760.149 309.183L764.132 307.742L777.518 308.182L796.549 307.18Z"
                                    fill="#281F32" />
                                <path
                                    d="M570.855 293.282L566.58 293.991L552.805 295.022L558.506 296.572L554.389 298.119L545.68 295.812L535.865 295.022L528.582 295.812L535.54 294.4L545.081 294.699L547.9 293.681L557.379 293.991L570.855 293.282Z"
                                    fill="#281F32" />
                                <path
                                    d="M786.283 427.615L776.002 429.324L742.868 431.8L756.577 435.527L746.675 439.254L725.729 433.703L702.118 431.8L684.598 433.703L701.34 430.306L724.285 431.028L731.069 428.577L753.871 429.324L786.283 427.615Z"
                                    fill="#281F32" />
                                <path
                                    d="M262.014 266.47L251.73 268.178L218.596 270.655L232.308 274.382L222.406 278.109L201.46 272.558L177.846 270.655L160.328 272.558L177.071 269.161L200.016 269.882L206.797 267.432L229.599 268.178L262.014 266.47Z"
                                    fill="#281F32" />
                                <path
                                    d="M281.664 348.4L309.417 354.127L337.651 367.112L342.031 372.284L348.142 371.596L348.99 365.582L367.849 349.139L393.022 345.479L365.612 345.819L345.674 357.128L335.8 357.849L311.662 351.001L281.664 348.4Z"
                                    fill="#281F32" />
                            </g>
                            <g mask="url(#mask5_459_4744)">
                                <path class="hill-sun"
                                    d="M258.646 277.764C284.856 251.575 284.856 209.113 258.646 182.924C232.436 156.734 189.941 156.734 163.731 182.923C137.521 209.113 137.521 251.575 163.731 277.764C189.941 303.954 232.436 303.954 258.646 277.764Z"
                                    fill="white" />
                            </g>
                        </g>
                        <defs>
                            <clipPath id="clip0_459_4744">
                                <rect width="1920" height="948" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </div>
                <div class="results__text">
                    <img src="{{ $pageBlock['image_' . $locale] }}" alt="sun" class="results__text-sun">
                    <h2 class="results__title section__title">{{ $pageBlock['title'] }}</h2>
                    <div class="results__text-block wow">
                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                            <div class="results__text-item">
                                <p><strong>{{ $pageBlockItem['title'] }} </strong>{{ $pageBlockItem['content'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @break

        @case('solution')
        @case('client')

        @case('integrations')
            <section class="{{ $pageBlock['id_name'] }} section" id="{{ $pageBlock['id_name'] }}">
                <div class="container">
                    @if (in_array($pageBlock['id_name'], ['client', 'solution']))
                        <div class="{{ $pageBlock['id_name'] }}__text">
                    @endif

                    <h2 class="{{ $pageBlock['id_name'] }}__title section__title wow">{{ $pageBlock['title'] }}</h2>
                    <p class="{{ $pageBlock['id_name'] }}__subtitle section__subtitle wow">{{ $pageBlock['content'] }}</p>

                    @if (in_array($pageBlock['id_name'], ['client', 'solution']))
                </div>
                @endif

                @php
                    $lastItem = end($pageBlock['pageBlockItems']);
                @endphp

                <div class="{{ $pageBlock['id_name'] }}__block">
                    @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                        @if ($loop->last)
                            @continue
                        @endif

                        @if ($pageBlock['id_name'] != 'solution')
                            <div class="{{ $pageBlock['id_name'] }}__block-item wow">
                        @endif

                        <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="company-logo">

                        @if ($pageBlock['id_name'] != 'solution')
                </div>
                @endif

                @if (in_array($pageBlock['id_name'], ['client', 'solution']) && $loop->last)
                    <div class="{{ $pageBlock['id_name'] }}__block-decoration"></div>
                @endif
                @endforeach
                </div>

                @php
                    $feedbackClass = $pageBlock['id_name'] . '__feedback';
                    if ($page['id_name'] === 'connect') {
                        $feedbackClass .= ' integrations__feedback-сonnect';
                    }
                @endphp

                @if (!empty($lastItem['title']) || !empty($lastItem['content']))
                    <div class="{{ $feedbackClass }}">
                        @if (!empty($lastItem['title']))
                            <h3 class="{{ $pageBlock['id_name'] }}__feedback-title section__title wow">
                                {{ $lastItem['title'] }}
                            </h3>
                        @endif
                        @if (!empty($lastItem['content']))
                            {!! $lastItem['content'] !!}
                        @endif
                    </div>
                @endif

                </div>
            </section>
        @break

        @case('why_us')
            <section class="whyUs section">
                <div class="container">
                    @if ($page['id_name'] != 'taptoearn')
                        <h2 class="whyUs__title mobile section__title wow">{{ $pageBlock['title'] }}
                            <span>ONE TAP</span>
                        </h2>
                        <div class="whyUs__block">
                    @endif
                    <div class="whyUs__image wow">
                        <img src="{{ $pageBlock['image_' . $locale] }}" alt="whyUs-image">
                        @if ($page['id_name'] == 'taptoearn')
                            <img class="whyUs__image-decoration"
                                src="{{ asset_versioned('/assets/img/tte-whyUs-decoration.png') }}" alt="">
                        @endif
                    </div>
                    <div class="whyUs__text wow">
                        <h2 class="whyUs__title section__title">{{ $pageBlock['title'] }}@if ($page['id_name'] != 'taptoearn')
                                <span>ONE TAP</span>
                            @endif
                        </h2>
                        @if ($page['id_name'] == 'taptoearn')
                            <div class="whyUs__block">
                        @endif
                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                            <div class="whyUs__text-item">
                                <div class="{{ $page['id_name'] == 'taptoearn' ? 'whyUs__text-item' : 'whyUs__text-group' }}">
                                    @if ($page['id_name'] == 'taptoearn')
                                        <div class="whyUs__text-item-header">
                                    @endif
                                    <img src="{{ $pageBlockItem['image_' . $locale] }}" alt="icon"
                                        @if ($page['id_name'] == 'taptoearn') class="whyUs__text-item-icon" @endif>
                                    <h4 @if ($page['id_name'] == 'taptoearn') class="whyUs__text-item-title" @endif>
                                        {{ $pageBlockItem['title'] }}</h4>
                                    @if ($page['id_name'] == 'taptoearn')
                                </div>
                        @endif
                    </div>
                    <p @if ($page['id_name'] == 'taptoearn') class="whyUs__text-item-subtitle" @endif>
                        {{ $pageBlockItem['content'] }}</p>
                </div>
                @endforeach
                @if ($page['id_name'] == 'taptoearn')
                    </div>
                @endif
                @if ($page['id_name'] != 'taptoearn')
                    {{--
                                            @isset($common['pageBlockItems'][2])
                                                <button class="whyUs__text-button button__black show__form">{{ $common['pageBlockItems'][2]['title'] }}</button>
                                            @endisset
                                            --}}
                    </div>
                @endif
                </div>
                </div>
            </section>
        @break

        @case('tariffs')
            <section class="{{ $pageBlock['id_name'] }} section" id="{{ $pageBlock['id_name'] }}">
                <div class="container">
                    @switch($page['id_name'])
                        {{-- @case('connect')
                    <div class="tariffs__block connect">
                        <div class="tariffs__block-card connect">
                            @foreach ($tariffs as $tariff)
                                <div class="tariffs__block-item connect wow">
                                    <div class="tariffs__block-item-left connect">
                                        <h3 class="tariffs__block-title connect">{{ $tariff['name'] }}</h3>
                                        @if ($tariff['discount'])
                                            @php $total = round($tariff['amount'] - ($tariff['amount'] / 100 * $tariff['discount'])); @endphp
                                        @else
                                            @php $total = round($tariff['amount']); @endphp
                                        @endif

                                        <div class="tariffs__block-price connect">
                                            <strong>{{ $tariff['currency']['symbol_left'] }}{{ $total }}{{ $tariff['currency']['symbol_right'] }}</strong>
                                            <span>/{{ __('month') }}</span>
                                        </div>
                                        <button
                                            class="tariffs__block-button button__black show__form connect-desktop-btn">{{ __('Select') }}</button>
                                    </div>

                                    <div class="tariffs__block-item-right connect">
                                        {!! $tariff['description'] !!}
                                        <button
                                            class="tariffs__block-button button__black show__form connect-mobile-btn">{{ __('Select') }}</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="tariffs__block-figure">
                            <div class="tariffs__block-figure-item torus"><img
                                    src="{{ asset_versioned('/assets/img/torus.png') }}" alt=""></div>
                            <div class="tariffs__block-figure-item cylinder"><img
                                    src="{{ asset_versioned('/assets/img/cylinder.png') }}" alt=""></div>
                            <div class="tariffs__block-figure-item star"><img
                                    src="{{ asset_versioned('/assets/img/star-tariffs.png') }}" alt=""></div>
                        </div>
                    </div>
                @break --}}
                        @case('onetaplite')
                        @case('taptoearn')

                            @default
                                <h2 class="tariffs__title section__title wow">{{ $pageBlock['title'] }}</h2>
                                <div class="free-mob">14 днів безкоштовно у всіх тарифах! 🎁</div>
                                <p class="tariffs__subtitle section__subtitle wow">{{ $pageBlock['content'] }}</p>

                                <div class="tariffs__block">
                                    <div class="tarrif_left">
                                        <div class="tariffs__block-item wow">
                                            <div class="tarrifs_day-free">{{ __('14 days free!') }} 🎁</div>
                                            <div class="tariffs__block-content">
                                                @foreach ($tariffs as $tariff)
                                                    @if ($loop->first)
                                                        <h3 class="tariffs__block-title">{!! __('The tariff <span id="tariffs__block-title-static">:tariff</span> includes:', [
                                                            'tariff' => $tariff['name'],
                                                        ]) !!}</h3>
                                                        <div class="tariffs__block-more">
                                                            <h4>{{ __('Services included in the tariff') }}</h4>
                                                            <img src="{{ asset_versioned('assets/img/arrow-small.svg') }}" alt="arrow"
                                                                class="tariffs__block-arrow">
                                                        </div>
                                                        {!! $tariff['description'] !!}
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tarrif_right-list-wrapper">
                                        @foreach ($tariffs as $tariff)
                                            @php
                                                $isPromoted = $tariff['promoted'] ? 'promoted' : '';
                                                $hasDiscount = $tariff['discount'];
                                                $total = $hasDiscount
                                                    ? round(
                                                        $tariff['amount'] -
                                                            ($tariff['amount'] / 100) * $tariff['discount'],
                                                    )
                                                    : round($tariff['amount']);
                                            @endphp
                                            <div class="tariffs__block-item wow tarrif-right {{ $isPromoted }}" id="tarrif-right">
                                                <div class="tariffs__block-content">
                                                    <div class="tariff__block-content">
                                                        <div class="tarrif-right-info">
                                                            <p class="tarrif-right-info-title">{{ $tariff['name'] }}</p>
                                                            <div class="tariffs__block-more">
                                                                <h4>{{ __('Services included in the tariff') }}</h4>
                                                                <img src="{{ asset_versioned('assets/img/arrow-small.svg') }}"
                                                                    alt="arrow" class="tariffs__block-arrow">
                                                            </div>
                                                            {!! $tariff['description'] !!}
                                                        </div>

                                                        <div class="tariffs-price {{ $hasDiscount ? 'discount' : '' }}">
                                                            @if ($hasDiscount)
                                                                <span class="tariffs__block-label">-{{ $tariff['discount'] }}%</span>
                                                            @endif
                                                            <div class="tariffs__block-price">
                                                                <strong>
                                                                    {{ $tariff['currency']['symbol_left'] }}{{ $total }}{{ $tariff['currency']['symbol_right'] }}
                                                                </strong>
                                                                <span>/{{ __('month') }}</span>
                                                            </div>
                                                        </div>

                                                        @auth
                                                            <form method="POST" action="{{ route('profile.create') }}">
                                                                @csrf
                                                                <input type="hidden" name="tariff_id" value="{{ $tariff['id'] }}">
                                                                <button type="submit" class="tariffs__block-button button__black tarriff_button"
                                                                    data-trial="0">{{ __('Select') }}</button>
                                                            </form>
                                                        @endauth

                                                        @guest
                                                            <button
                                                                class="tariffs__block-button button__black tarriff_button {{ setting('site.account_switch') ? 'show__login-popup-form' : 'show__form' }}"
                                                                data-tariff_id="{{ $tariff['id'] }}"
                                                                data-trial="0">{{ __('Select') }}</button>
                                                        @endguest

                                                        @if (is_array($tariff['details_' . $locale]) && array_key_exists('download_link', $tariff['details_' . $locale]))
                                                            <a href="{!! $tariff['details_' . $locale]['download_link'] !!}" target="_blank"
                                                                class="tariffs__block-link">{{ __('Tariff details') }}</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="tariffs__feedback">
                                    @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                        <h3 class="tariffs__feedback-title section__title wow">{{ $pageBlockItem['title'] }}</h3>
                                        <p class="tariffs__feedback-subtitle section__subtitle wow">{{ $pageBlockItem['content'] }}</p>
                                    @endforeach

                                    @isset($common['pageBlockItems'][3])
                                        <button
                                            class="tariffs__feedback-button button__black show__form wow">{{ $common['pageBlockItems'][3]['title'] }}</button>
                                    @endisset
                                </div>
                            @break
                        @endswitch
                    </div>
                </section>
            @break

            @case('videos')
                @if (isset($videos) && !empty($videos))
                    <section class="{{ $pageBlock['id_name'] }}{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}"
                        id="{{ $pageBlock['id_name'] }}">
                        <div class="container">
                            <div class="videos_landing-block">
                                <h2 class="section__title wow">{{ $pageBlock['title'] }}</h2>
                                <p class="section__subtitle wow">{{ $pageBlock['content'] }}</p>

                                <div class="video_line">
                                    @foreach ($videos as $video)
                                        <div class="video-card"
                                            data-type="{{ str($video['src'])->contains('youtube') ? 'youtube' : 'local' }}"
                                            data-src="{!! $video['src'] !!}">
                                            <div class="video-preview-wrapper">
                                                <img class="video-preview" src="{!! $video['preview'] !!}"
                                                    alt="{{ $video['title'] }}">
                                                <div class="tariffs__feedback-button button__black play-button">
                                                    <svg width="21" height="24" viewBox="0 0 21 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M19.1883 8.99929L5.27598 0.967264C2.96699 -0.362424 0.0830078 1.30418 0.0830078 3.96804V20.0321C0.0830078 22.696 2.96699 24.3626 5.27598 23.0329L19.1883 15.0009C21.4973 13.6667 21.4973 10.3335 19.1883 8.99929Z"
                                                            fill="#2F3A48" />
                                                    </svg>
                                                </div>
                                                <div class="duration-video">{{ $video['duration'] }}</div>
                                            </div>
                                            <div class="video-block-info">
                                                <p class="video-block-title">{{ $video['title'] }}</p>
                                                <span class="video-date">{{ $video['created_at'] }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <a href="{{ route('profile.videos') }}"
                                    class="tariffs__feedback-button button__black wow"@guest id="loginToWatch" @endguest>{{ __('Watch all videos') }}</a>
                            </div>
                            <div id="video-modal" class="video-modal">
                                <div class="video-modal-overlay"></div>
                                <div class="video-modal-content">
                                    <span class="video-modal-close">&times;</span>
                                    <div class="video-container" id="video-container"></div>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
            @break

            @case('faq')
                <section class="{{ $pageBlock['id_name'] }}{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}"
                    id="{{ $pageBlock['id_name'] }}">
                    <div class="container">
                        @if ($page['id_name'] == 'taptoearn')
                            <div class="faq__content">
                                <h2 class="section__title faq__title">{{ $pageBlock['title'] }}</h2>
                                <div class="faq__header">
                                    <p class="section__subtitle faq__subtitle">{{ $pageBlock['content'] }}</p>
                                    @isset($common['pageBlockItems'][6])
                                        <button
                                            class="button__black order-button faq__button show__form">{{ $common['pageBlockItems'][7]['title'] }}</button>
                                    @endisset
                                </div>
                                <div class="faq__accordion">
                                    <div class="faq__accordion-group">
                                        @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                            <div class="faq__accordion-item wow">
                                                <div class="faq__accordion-header">
                                                    <h3 class="faq__accordion-title">{{ $pageBlockItem['title'] }}</h3>
                                                    <img src="{{ asset_versioned('/assets/img/arrow.svg') }}" alt="arrow"
                                                        class="faq__accordion-arrow">
                                                </div>
                                                <div class="faq__accordion-content">
                                                    <p>{!! nl2br($pageBlockItem['content']) !!}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('profile.videos') }}"
                                        class="tariffs__feedback-button button__black wow"@guest id="loginToWatch" @endguest>{{ __('Watch all videos') }}</a>
                                </div>
                                @if ($upperVideoBlock === false)
                                    <div id="video-modal" class="video-modal">
                                        <div class="video-modal-overlay"></div>
                                        <div class="video-modal-content">
                                            <span class="video-modal-close">&times;</span>
                                            <div class="video-container" id="video-container"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="faq__img">
                                <img src="{{ $pageBlock['image_' . $locale] }}" alt="">
                                <img class="faq__img-decoration" src="{{ asset_versioned('/assets/img/tte-faq-decoration.png') }}"
                                    alt="">
                            </div>
                        @else
                            <h2
                                class="faq__title{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }} section__title wow">
                                {{ $pageBlock['title'] }}</h2>
                            <div class="faq__accordion">
                                @php
                                    $divIteration = ceil(count($pageBlock['pageBlockItems']) / 2);

                                    if ($page['id_name'] == 'onetaplite') {
                                        $sortOrders = [];
                                        foreach ($pageBlock['pageBlockItems'] as $id => $pageBlockItem) {
                                            $sortOrders[$pageBlockItem['sort_order']] = $id;
                                        }

                                        ksort($sortOrders);

                                        $finalQuestion =
                                            $pageBlock['pageBlockItems'][$sortOrders[array_key_last($sortOrders)]];

                                        unset($pageBlock['pageBlockItems'][$sortOrders[array_key_last($sortOrders)]]);
                                    }
                                @endphp
                                @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                    @if ($loop->first || $loop->iteration == $divIteration + 1)
                                        <div class="faq__accordion-group">
                                    @endif
                                    <div
                                        class="faq__accordion-item{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }} wow">
                                        <div class="faq__accordion-header">
                                            <h3
                                                class="faq__accordion-title{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}">
                                                {{ $pageBlockItem['title'] }}</h3>
                                            <img src="{{ asset_versioned('/assets/img/arrow' . (in_array($page['id_name'], ['connect', 'onetaplite']) ? '-black' : '') . '.svg') }}"
                                                alt="arrow" class="faq__accordion-arrow">
                                        </div>
                                        <div
                                            class="faq__accordion-content{{ $page['id_name'] == 'connect' ? ' ' . $page['id_name'] : '' }}">
                                            <p>{!! nl2br($pageBlockItem['content']) !!}</p>
                                        </div>
                                    </div>
                                    @if ($loop->last || $loop->iteration == $divIteration)
                            </div>
                        @endif
                        @endforeach
                    </div>
                    @endif
                    </div>
                    {{--
                        @if ($page['id_name'] == 'onetaplite' && isset($finalQuestion))
                            <div class="remain_question">
                                <h1>{{ $finalQuestion['title'] }}</h1>
                                <p class="subtitle">{{ $finalQuestion['content'] }}</p>
                                <img class="remain_question-img" src="{{ asset_versioned('/assets/img/onetapLite/freepeack.jpg') }}"
                                    alt="">

                                <button class="banner__button order-btn button__black show__form track_btn">{{ $common['pageBlockItems'][1]['title'] }}</button>
                                <img class="remain_question-img" src="/assets/img/onetapLite/freepeack.jpg" alt="">
                            </div>
                        @endif
                        --}}
                </section>
            @break

            @case('contact')
                <section class="{{ $pageBlock['id_name'] }}" id="{{ $pageBlock['id_name'] }}">
                    <div class="container">
                        <div class="contact__block">
                            <div class="contact__block-text">
                                <h2 class="section__title contact__block-title">{!! $pageBlock['title'] !!}</h2>
                                {!! $pageBlock['content'] !!}
                            </div>
                            <div class="contact__block-figure">
                                <div class="contact__block-figure-item emojistar"><img
                                        src="{{ asset_versioned('/assets/img/emojistar.png') }}" alt=""></div>
                                <div class="contact__block-figure-item helix"><img
                                        src="{{ asset_versioned('/assets/img/helix.png') }}" alt=""></div>
                            </div>
                        </div>
                    </div>
                </section>
            @break

            @case('releases')
                <section class="{{ $pageBlock['id_name'] }} section" id="{{ $pageBlock['id_name'] }}">
                    <div class="container">
                        <h2 class="releases__title section__title wow">{{ $pageBlock['title'] }}</h2>
                        <p class="section__subtitle releases__subtitle wow">{{ $pageBlock['content'] }}</p>
                        <div class="roadmap">
                            @foreach ($pageBlock['pageBlockItems'] as $pageBlockItem)
                                <div class="roadmap__item-wrapper">
                                    <div class="roadmap__item{{ $loop->first ? ' active' : '' }}">
                                        @if (!$loop->first)
                                            @php
                                                $createdFormat = $updatedFormat = 'F Y';

                                                if (
                                                    Carbon::parse($pageBlockItem['created_at'])->translatedFormat(
                                                        'Y',
                                                    ) ==
                                                    Carbon::parse($pageBlockItem['updated_at'])->translatedFormat('Y')
                                                ) {
                                                    $createdFormat = 'F';
                                                }
                                            @endphp
                                            <div class="roadmap__item-date">
                                                <span>{{ Carbon::parse($pageBlockItem['created_at'])->translatedFormat($createdFormat) }}&nbsp;&mdash;&nbsp;{{ Carbon::parse($pageBlockItem['updated_at'])->translatedFormat($updatedFormat) }}</span>
                                            </div>
                                        @endif
                                        <h4 class="roadmap__item-title{{ $loop->first ? ' active' : '' }}">
                                            {{ $pageBlockItem['title'] }}</h4>
                                        <p class="roadmap__item-subtitle{{ $loop->first ? ' active' : '' }}">
                                            {{ $pageBlockItem['content'] }}</p>
                                    </div>
                                    <div class="roadmap__item-line"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @break

        @endswitch
        @endforeach
    @endsection
