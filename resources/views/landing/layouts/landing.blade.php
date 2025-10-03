@php
    $header = collect($page['pageBlocks'])
        ->firstWhere('id_name', 'header');
    $menuTemplates = collect($page['pageBlocks'])
        ->firstWhere('id_name', 'menu_templates');
@endphp

<!DOCTYPE html>
<html lang="{{ $locale == 'uk' ? 'ua' : $locale }}">
    <head>
        @if(setting('site.head_scripts'))
            <script type="text/javascript">
                {!! setting('site.head_scripts') !!}
            </script>
        @endif
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-5VN54MBMDM"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag("js", new Date());

            if (
                document.cookie.includes(
                    "{{ config('cookie-consent.cookie_name') }}=1"
                )
            ) {
                gtag("config", "G-5VN54MBMDM");
            }
        </script>

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17023886970"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag("js", new Date());

            if (
                document.cookie.includes(
                    "{{ config('cookie-consent.cookie_name') }}=1"
                )
            ) {
                gtag("config", "AW-17023886970");
            }
        </script>
        <!-- Google Tag Manager -->
        <script>
            (function (w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    "gtm.start": new Date().getTime(),
                    event: "gtm.js",
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != "dataLayer" ? "&l=" + l : "";
                j.async = true;
                j.src = "https://www.googletagmanager.com/gtm.js?id=" + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, "script", "dataLayer", "GTM-M6ZL327J");
        </script>
        <!-- End Google Tag Manager -->

        <script src="//medskin.ugc-up.com/api/get_script/2.js"></script>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@700&family=Montserrat:wght@100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        @vite('resources/css/' . $styleName . '.css')
        {!! $seo['jsonLd'] !!}
        {!! $seo['opengraph'] !!}
        {!! $seo['metaTags'] !!}
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="manifest" href="/site.webmanifest">
    </head>
    <body class="modal-open">
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M6ZL327J"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        @if($page['id_name'] != 'taptoearn')
            <div class="loader">
                <svg
                    width="50px"
                    height="50px"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 44.47 20.61"
                >
                    <g id="body">
                        <path
                            d="M420,311h8.89a1.69,1.69,0,0,1,.11-1,2,2,0,0,1,2-1l17.65-2a5.48,5.48,0,0,1,2.35,1,5.57,5.57,0,0,1,2,3,3.39,3.39,0,0,0-3-1,3,3,0,0,0-1.54,1,15.75,15.75,0,0,1-3.46,2,19.42,19.42,0,0,1-10,1,27.87,27.87,0,0,1-5-1,41.31,41.31,0,0,0-5,0c-1.79.11-3.92.35-4,0s1-.54,1-1S420.91,311.21,420,311Z"
                            transform="translate(-412.8 -293.62)"
                        />
                    </g>
                    <g id="front_wings">
                        <path
                            d="M431.26,312.49a12.73,12.73,0,0,0-.24-2,14.36,14.36,0,0,0-1.49-3.85c-1.7-2.9-6-3.6-9.79-5.84a20.21,20.21,0,0,1-6.94-7.2,52.11,52.11,0,0,0,8.68,5c5.57,2.51,8.57,2.64,12.77,5.47A26.38,26.38,0,0,1,440,309.4Z"
                            transform="translate(-412.8 -293.62)"
                        />
                        <path d="M453,311" transform="translate(-412.8 -293.62)" />
                    </g>
                    <g id="back_wings">
                        <path
                            d="M439.76,311.09a5.23,5.23,0,0,1-.35-2.35,5.32,5.32,0,0,1,1.48-3.19c1.85-1.34,3.87-2.71,6-4.05a102.12,102.12,0,0,1,10.35-5.61l-12.1,8.76a3.75,3.75,0,0,0-2.64,3.61,2.84,2.84,0,0,0,.85,1.63Z"
                            transform="translate(-412.8 -293.62)"
                        />
                    </g>
                </svg>
                <h4 class="loader__text">Loading...</h4>
            </div>
            @endif
        <header class="header">
            <div class="container">
                <div class="header__block">
                    <div class="header__logo">
                        @if($page['id_name'] != 'landing')
                            <a class="header__logo-link" href="{{ route('landing') }}">
                                @endif
                                @if($header['pageBlockItems'])
                                    @foreach($header['pageBlockItems'] as $id => $headerItem)
                                        @if($headerItem['title'] == 'logo_url')
                                            <img src="{{ $headerItem['image_' . $locale] }}" alt="logo"
                                                 class="secondary-logo">

                                            {{-- @if($page['id_name'] === 'onetaplite')
                                                   <img src="{{asset_versioned('/assets/img/logo-big-lite.png') }}"
                                                        alt="logo" class="">
                                               @endif --}}
                                            @php
                                                unset($header['pageBlockItems'][$id]);
                                            @endphp
                                        @endif
                                    @endforeach
                                @endif
                                @if($page['id_name'] != 'landing')
                            </a>
                        @endif
                    </div>
                    @if($header['pageBlockItems'])
                        <ul class="header__links">
                            @foreach($header['pageBlockItems'] as $headerItem)
                                @php
                                    $arrRepresentation = json_decode($headerItem['content'], true);
                                    if (!is_null($arrRepresentation)) {
                                        $headerItem['content'] = $arrRepresentation;
                                    }
                                    $isArray = is_array($headerItem['content']);
                                    $url = $isArray ? ($headerItem['content']['url'] ?? null) : $headerItem['content'];
                                    $urlPath = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
                                    $isActive = $url ? request()->is($urlPath) : true;
                                @endphp

                                @if($ourProject < $headerItem['our_project'])
                                    @php
                                        $layout = 'rich';
                                    @endphp
                                    <li class="header__links-item our-products">
                                        <a onclick="return false;">{{ __('Our products') }} <img src="{{ asset_versioned('/assets/img/arrow-header.svg') }}"></a>
                                        <div class="header__links-item-backdrop">
                                            <div class="header__links-item-backdrop-list">
                                                <div class="backdrop-blocks">
                                                    <div class="header__links-item-backdrop-block">
                                                        @endif

                                                        @if($ourProject > $headerItem['our_project'])
                                                            @php
                                                                $layout = 'thin';
                                                            @endphp
                                                    </div>
                                                    <div class="header__links-item-backdrop-landing-list">
                                                        <p class="landing-list-title">@lang('Business solutions')</p>
                                                        <div class="landing-list-links">
                                                            @if($menuTemplates)
                                                                @foreach($menuTemplates['pageBlockItems'] as $menuTemplate)
                                                                    <a href="{{ $menuTemplate['content'] }}" class="landing-list-link">
                                                                        {{ $menuTemplate['title'] }}
                                                                    </a>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                        <div class="header_apps">
                                                            <a href="{{ $appStoreURL }}" target="_blank" rel="nofollow">
                                                                <img src="{{ asset_versioned('assets/img/app-store.png') }}" alt="app-store-icon">
                                                            </a>
                                                            <a href="{{ asset_versioned('assets/apk/app-demo-release.apk') }}" download>
                                                                <img src="{{ asset_versioned('assets/img/google-play.png') }}" alt="google-play-icon">
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endif

                                @switch($layout)
                                    @case('rich')
                                        @if ($url)
                                            <a href="{{ $url }}" class="header__link {{ $isActive ? 'active-page' : '' }}">
                                                @else
                                                    <div class="header__link {{ $isActive ? 'active-page' : '' }}">
                                                        @endif
                                                        <div class="header__links-img">
                                                            <img src="{{ $headerItem['image_' . $locale] }}" alt="">
                                                        </div>
                                                        <div class="header__links-text">
                                                            <p class="header__links-title">{!! $headerItem['title'] !!}</p>
                                                            @if ($isArray && !empty($headerItem['content']['description']))
                                                                <p class="header__links-subtitle">{{ $headerItem['content']['description'] }}</p>
                                                            @endif
                                                        </div>
                                                        <div class="header__link-arrow">
                                                            <svg width="6" height="12" viewBox="0 0 6 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M0.75 10.5L5.25 6L0.75 1.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            </svg>
                                                        </div>
                                                    @if ($url)
                                            </a>
                    @else
                </div>
                @endif
                @break

                @case('thin')
                    <li class="header__links-item">
                        <a href="{{ $url }}" class="{{ $isActive ? 'active' : '' }}">
                            {{ $headerItem['title'] }}
                        </a>
                    </li>
                    @break
                    @endswitch

                    @if($loop->last && $headerItem['our_project'])
                        </ul>
            </div>
            </li>
            @endif
            @php
                $ourProject = $headerItem['our_project'];
            @endphp
            @endforeach
            </ul>
            @endif
            <div class="header__group">
                <div class="header__group-lang">
                    <div class="current-lang">
                        <span class="">{{ app()->getLocale() === 'uk' ? 'ua' : app()->getLocale() }}</span>{{-- Текущий язык --}}
                        <img src="{{ asset_versioned('/assets/img/arrow-header.svg') }}" alt="Arrow"
                             class="arrow-flag">
                    </div>
                    <div class="dropdown-lang">
                        @foreach($locales as $key => $lang)
                            @if(array_key_exists($key, $urlToSwitch))
                                <a href="{{ $urlToSwitch[$key] }}" class="dropdown-item">
                                    <span>{{ $lang }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                @isset($common['pageBlockItems'][0])
                    @guest
                        @foreach($common['pageBlockItems'] as $commonItem)
                            @if($commonItem['content'] == '/login')
                                @if(setting('site.account_switch'))
                                    <a class="header__links-item loggin show__login-popup-form"
                                       href="{{ $commonItem['content'] }}" style="pointer-events: none;">
                                        {{ $commonItem['title'] }}
                                    </a>
                                @endif
                            @endif
                        @endforeach
                        <button class="header__group-button button__black show__form">{{ $common['pageBlockItems'][1]['title'] }}</button>
                        {{-- @if($hasTrial)
                            <button class="header__group-button button__black show__login-popup-form btn_trial" data-trial="1">{{ $common['pageBlockItems'][0]['title'] }}</button>
                        @endif --}}
                    @endguest
                    @auth
                        <button class="header__group-button button__black"
                                onclick="window.location.href='{{ route('profile.projects') }}';">
                            {{ __('Your account') }}
                        </button>
                        {{-- @if($hasTrial)
                            <form method="POST" action="{{ route('profile.create') }}">
                                @csrf()
                                <input type="hidden" name="trial" value="1" />
                                <button class="header__group-button button__black btn_trial" type="submit">{{ $common['pageBlockItems'][0]['title'] }}</button>
                            </form>
                        @endif --}}
                    @endauth
                @endisset
                <button class="burger__open">
                    <img src="{{ asset_versioned('/assets/img/burger-icon.svg') }}" alt="burger-icon">
                </button>
            </div>
            </div>
            </div>
        </header>
        <div class="burger">
            <div class="burger__header">
                {{-- <img src="{{ asset_versioned('assets/img/burger-logo-new.svg') }}" alt="logo" class="burger__logo"> --}}
                <div class="header__group-lang header__group-lang--mobile">
                    <div class="current-lang">
                        <span class="">{{ app()->getLocale() }}</span> {{-- Текущий язык --}}
                        <img src="{{ asset_versioned('assets/img/arrow-header.svg') }}" alt="Arrow" class="arrow-flag">
                    </div>
                    <div class="dropdown-lang">
                        @foreach($locales as $key => $lang)
                            @if(array_key_exists($key, $urlToSwitch))
                                <a href="{{ $urlToSwitch[$key] }}" class="dropdown-item">
                                    <span>{{ $lang }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <button class="burger__close">
                    <img src="{{ asset_versioned('assets/img/cross-black.svg') }}" alt="cross-icon">
                </button>
            </div>


            @if($header['pageBlockItems'])
                <ul class="header__links">
                    <button class="button_our-products" id="our-products-open">{{ __('Our products') }}
                        <svg width="10" height="16" viewBox="0 0 10 16" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.75 14.5L8.25 8L1.75 1.5" stroke="currentColor" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    @foreach($header['pageBlockItems'] as $headerItem)
                        @if(!$headerItem['our_project'])
                            <li class="header__links-item">
                                <a href="{{ strip_tags($headerItem['content']) }}">
                                    {!! $headerItem['title'] !!}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            @endif
            <div class="burger__entry-wrap">
                @isset($common['pageBlockItems'][0])
                    @guest
                        @foreach($common['pageBlockItems'] as $commonItem)
                            @if($commonItem['content'] == '/login')
                                @if(setting('site.account_switch'))
                                    <a class="header__links-item loggin show__login-popup-form"
                                       href="{{ $commonItem['content'] }}" style="pointer-events: none;">
                                        {{ $commonItem['title'] }}
                                    </a>
                                @endif
                            @endif
                        @endforeach
                        <button class="header__group-button button__black show__form">{{ $common['pageBlockItems'][1]['title'] }}</button>
                        {{-- @if($hasTrial)
                            <button class="header__group-button button__black show__login-popup-form btn_trial">{{ $common['pageBlockItems'][0]['title'] }}</button>
                        @endif --}}
                    @endguest
                    @auth
                        <button class="header__links-item personal-cabinet"
                                onclick="window.location.href='{{ route('profile.projects') }}';">
                            {{ __('Your account') }}
                        </button>
                        {{-- @if($hasTrial)
                            <form method="POST" action="{{ route('profile.create') }}">
                                @csrf()
                                <input type="hidden" name="trial" value="1" />
                                <button class="header__links-item personal-cabinet" type="submit">{{ $common['pageBlockItems'][0]['title'] }}</button>
                            </form>
                        @endif --}}
                    @endauth
                @endisset
            </div>


            {{-- <div class="burger__contacts">
                <ul class="burger__contacts-socials">
                    @if(setting('site.contact_insta') && filter_var(setting('site.contact_insta'), FILTER_VALIDATE_URL))
                <li><a href="{{ setting('site.contact_insta') }}">Instagram</a></li>

            @endif
            @if(setting('site.contact_facebook') && filter_var(setting('site.contact_facebook'), FILTER_VALIDATE_URL))
                <li><a href="{{ setting('site.contact_facebook') }}">Facebook</a></li>

            @endif
            @if(setting('site.contact_tiktok') && filter_var(setting('site.contact_tiktok'), FILTER_VALIDATE_URL))
                <li><a href="{{ setting('site.contact_tiktok') }}">TikTok</a></li>

            @endif
            </ul>
            @if(setting('site.contact_phone'))
                <a href="tel:{{ preg_replace('#[^\d\+]#', '', setting('site.contact_phone')) }}" class="burger__contacts-phone">{{ setting('site.contact_phone') }}</a>

            @endif
            @if(setting('site.contact_email') && filter_var(setting('site.contact_email'), FILTER_VALIDATE_EMAIL))
                <a href="mailto:{{ setting('site.contact_email') }}" class="burger__contacts-mail">{{ setting('site.contact_email') }}</a>

            @endif
            </div> --}}
        </div>
        <div class="backdrop-blocks" id="backdrop-blocks-burger">
            <button class="backdrop-blocks-close" id="our-products-close">
                <svg width="28" height="14" viewBox="0 0 28 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.3751 13.5625C8.46297 13.4754 8.53271 13.3717 8.58031 13.2574C8.6279 13.1432 8.65241 13.0207 8.65241 12.8969C8.65241 12.7731 8.6279 12.6506 8.58031 12.5364C8.53271 12.4221 8.46297 12.3184 8.3751 12.2313L4.0626 7.91878L26.1313 7.91878C26.38 7.91878 26.6184 7.82001 26.7943 7.6442C26.9701 7.46838 27.0688 7.22992 27.0688 6.98128C27.0688 6.73264 26.9701 6.49419 26.7943 6.31837C26.6184 6.14256 26.38 6.04378 26.1313 6.04378L4.08135 6.04378L8.3751 1.75941C8.54971 1.58375 8.64772 1.34614 8.64772 1.09847C8.64772 0.850795 8.54971 0.613184 8.3751 0.437532C8.19945 0.262922 7.96184 0.164914 7.71416 0.164914C7.46649 0.164914 7.22887 0.262922 7.05322 0.437532L1.09072 6.40003C1.01047 6.47703 0.946614 6.56946 0.902993 6.67176C0.859372 6.77406 0.836886 6.88413 0.836886 6.99534C0.836886 7.10656 0.859372 7.21663 0.902993 7.31893C0.946614 7.42123 1.01047 7.51366 1.09072 7.59066L7.04385 13.5625C7.131 13.6504 7.23469 13.7201 7.34893 13.7677C7.46317 13.8153 7.58571 13.8398 7.70947 13.8398C7.83323 13.8398 7.95577 13.8153 8.07001 13.7677C8.18425 13.7201 8.28794 13.6504 8.3751 13.5625Z"
                          fill="currentColor"/>
                </svg>
                {{ __('Our products') }}
            </button>
            <div class="header__links-item-backdrop-block">
                @foreach($header['pageBlockItems'] as $headerItem)
                    @if($headerItem['our_project'])
                        @php
                            $arrRepresentation = json_decode($headerItem['content'], true);
                            if (!is_null($arrRepresentation)) {
                                $headerItem['content'] = $arrRepresentation;
                            }

                            $isArray = is_array($headerItem['content']);
                            $url = $isArray ? ($headerItem['content']['url'] ?? null) : $headerItem['content'];
                            $urlPath = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
                            $isActive = $url ? request()->is($urlPath) : true;
                            $activeClass = $isActive ? 'active-page' : '';
                        @endphp

                        @if($url)
                            <a href="{{ $url }}" class="header__link {{ $activeClass }}">
                        @else
                            <div class="header__link {{ $activeClass }}">
                        @endif

                        <div class="header__links-img">
                            <img src="{{ $headerItem['image_' . $locale] }}" alt="">
                        </div>
                        <div class="header__links-text">
                            <p class="header__links-title">{!! $headerItem['title'] !!}</p>
                            @if ($isArray && !empty($headerItem['content']['description']))
                                <p class="header__links-subtitle">{!! $headerItem['content']['description'] !!}</p>
                            @endif
                        </div>
                        <div class="header__link-arrow">
                            <svg width="6" height="13" viewBox="0 0 6 13" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.75 10.5L5.35 6L0.749999 1.5"
                                      stroke="black" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        @if($url)
                            </a>
                        @else
                            </div>
                       @endif
            @endif
            @endforeach
        </div>

        <div class="header__links-item-backdrop-landing-list">
            <p class="landing-list-title">@lang('Business solutions')</p>
            <div class="landing-list-links">
                @if($menuTemplates)
                    @foreach($menuTemplates['pageBlockItems'] as $menuTemplate)
                        <a href="{{ $menuTemplate['content'] }}" class="landing-list-link">
                            {{ $menuTemplate['title'] }}
                        </a>
                    @endforeach
                @endif
            </div>
            <div class="header_apps">
                <a href="{{ $appStoreURL }}" target="_blank" rel="nofollow">
                    <picture>
                        <source srcset="{{ asset_versioned('assets/img/app-store2.png') }}"
                                media="(max-width: 580px)">
                        <img src="{{ asset_versioned('assets/img/app-store.png') }}" alt="app-store-icon">
                    </picture>
                </a>

                <a href="{{ asset_versioned('assets/apk/app-demo-release.apk') }}" download>
                    <picture>
                        <source srcset="{{ asset_versioned('assets/img/google-play2.png') }}"
                                media="(max-width: 580px)">
                        <img src="{{ asset_versioned('assets/img/google-play.png') }}" alt="google-play-icon">
                    </picture>
                </a>
            </div>
        </div>
        </div>
        <div class="content{{ $page['id_name'] == 'affiliate' ? ' ' . $page['id_name'] : '' }}">
            <main>
            @yield('content')
            </main>
        </div>
        @foreach($page['pageBlocks'] as $pageBlock)
            @switch($pageBlock['id_name'])
                @case('footer')
                    <footer class="footer">
                        <div class="footer__wrapper wow">
                            @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                                @if($pageBlockItem['title'] == 'footer_video')
                                    {!! $pageBlockItem['content'] !!}
                                @endif
                            @endforeach

                            <div class="footer__nav">
                                <div class="container">
                                    <div class="footer__nav-block">
                                    </div>
                                    <div class="footer__list-block">
                                        <div class="footer__list footer__list-logo">
                                            <div class="footer__list-socials" id="footer__list-socials">
                                                <img src="{{ asset_versioned('/assets/img/newLanding/footer-logo.svg') }}" alt="">
                                            </div>
                                            @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                                                @if($pageBlockItem['title'] == 'slogan')
                                                    <p class="footer__list-text">{!! $pageBlockItem['content'] !!}</p>
                                                @endif
                                            @endforeach
                                            <button class="tariffs__feedback-button button__black show__form wow">{{ $common['pageBlockItems'][3]['title'] }}</button>
                                        </div>
                                        @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                                            @if($pageBlockItem['sort_order'] >= 1000)
                                                @if($pageBlockItem['title'] == 'links_block_header')
                                                    @if($pageBlockItem['sort_order'] > 1000)
                                    </div>
                                    @endif

                                    <div class="footer__list">
                                        <h4 class="footer__list-title">{{ $pageBlockItem['content'] }}</h4>
                                        @else
                                            <a href="{{ $pageBlockItem['content'] ? strip_tags($pageBlockItem['content']) : '#' }}"
                                               @if(preg_match('#\.pdf$#', $pageBlockItem['content'])) target="_blank"@endif>{{ $pageBlockItem['title'] }}</a>
                                        @endif
                                        @if($loop->last)
                                            @foreach($contactPhones as $phone)
                                                <a href="tel:{{ preg_replace('#[^\d\+]#', '', $phone) }}">{{ $phone }}</a>
                                            @endforeach
                                            @foreach($contactEmails as $email)
                                                <a href="mailto:{{ $email }}">{{ $email }}</a>
                                            @endforeach
                                            @if ((setting('site.contact_tiktok') && filter_var(setting('site.contact_tiktok'), FILTER_VALIDATE_URL)) || (setting('site.contact_insta') && filter_var(setting('site.contact_insta'), FILTER_VALIDATE_URL)) || (setting('site.contact_facebook') && filter_var(setting('site.contact_facebook'), FILTER_VALIDATE_URL)))@endif
                                            <div class="footer__list-social">
                                                @if(setting('site.contact_tiktok') && filter_var(setting('site.contact_tiktok'), FILTER_VALIDATE_URL))
                                                    <a href="{{ setting('site.contact_tiktok') }}" target="_blank"><img
                                                                src="{{ asset_versioned('/assets/img/tiktok-icon.svg') }}"
                                                                alt="TikTok"></a>
                                                @endif
                                                @if(setting('site.contact_insta') && filter_var(setting('site.contact_insta'), FILTER_VALIDATE_URL))
                                                    <a href="{{ setting('site.contact_insta') }}" target="_blank"><img
                                                                src="{{ asset_versioned('/assets/img/instagram-icon.svg') }}"
                                                                alt="Instagram"></a>
                                                @endif
                                                @if(setting('site.contact_facebook') && filter_var(setting('site.contact_facebook'), FILTER_VALIDATE_URL))
                                                    <a href="{{ setting('site.contact_facebook') }}" target="_blank"><img
                                                                src="{{ asset_versioned('/assets/img/facebook-icon.svg') }}"
                                                                alt="facebook-icon"></a>
                                                @endif
                                            </div>
                                    </div>
                                    @endif
                                    @endif
                                    @endforeach
                                    <p class="footer__nav-text footer__nav-text-mob">© {{ date('Y') }} Maxopen. All rights reserved.</p>
                                </div>
                                <div class="footer__link-block">
                                    <div class="footer__partner">
                                        @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                                            @if($pageBlockItem['title'] == 'partner_logo')
                                                <div class="footer__block-partner">
                                                    @if($pageBlockItem['content'])
                                                        <a href="{{ $pageBlockItem['content'] }}" target="_blank">
                                                            @endif
                                                            <img src="{{ $pageBlockItem['image_' . $locale] }}"
                                                                 alt="partner-logo">
                                                            @if($pageBlockItem['content'])
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                            {{-- @if($pageBlockItem['title'] == 'footer_link_download')
                                                <a href="/assets/docs/One Tap - presentation (1).pdf" download class="tariffs__feedback-button button__black download-link wow ">{{ $pageBlockItem['content'] }}</a>
                                            @endif --}}
                                        @endforeach
                                        
                                    </div>
                                    {{-- <div class="footer__app">
                                         <a href="{{ $appStoreURL }}" target="_blank" rel="nofollow"><img
                                                     src="{{ asset_versioned('/assets/img/app-store.png') }}" alt="app-store-icon"></a>
                                         <a href="{{ asset_versioned('/assets/apk/app-demo-release.apk') }}" download><img
                                                     src="{{ asset_versioned('/assets/img/google-play.png') }}" alt="google-play-icon"></a>
                                     </div>
                                     --}}
                                </div>
                            </div>
                            <div class="footer__block" id="contacts">
                                <div class="container">

                                    <div class="footer__block-row">
                                        <div class="footer__block-item-wrapper">
                                            @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                                                @if($pageBlockItem['sort_order'] >= 30 && $pageBlockItem['sort_order'] <= 50)
                                                
                                                    <div class="footer__block-item">
                                                        <div class="footer__block-animated">
                                                            <a href="{{ $pageBlockItem['content'] ? $pageBlockItem['content'] : '#' }}"
                                                            class="footer__block-link{{ !$pageBlockItem['content'] ? ' show__form' : '' }}"{{ $pageBlockItem['content'] && strpos($pageBlockItem['content'], '#') === false ? ' target="_blank"' : '' }}>{{ $pageBlockItem['title'] }}</a>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                        <p class="footer__nav-text">© {{ date('Y') }} Maxopen. All rights reserved.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                        </div>
                    </footer>
                    @break
                @case('modal')
                    <div class="modal" id="feedback">
                        <div class="modal__container">
                            <div class="modal__block feedback__block">
                                <button class="feedback__close">
                                    <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                                </button>
                                <h2 class="feedback__title">{{ __('Contact us') }}</h2>
                                <p class="feedback__subtitle">{{ __('We are open every day from 8:00 a.m. to 8:00 p.m. and are ready to help you with any questions!') }}</p>
                                <form action="{{route('preorder.create') }}" id="feedback-form" class="feedback__form">
                                    @csrf
                                    <div class="feedback__form-wrapper">
                                        <label for="feedback-form-name">{{ __('Your name') }}</label>
                                        <input type="text" name="name" id="feedback-form-name"
                                               placeholder="{{ __('Dmytro') }}"
                                               @if($user && $user['name'])value="{{ $user['name'] }}"@endif>
                                        <p class="error error-name hidden">{{ __('Please enter a valid name') }}</p>
                                    </div>
                                    <div class="feedback__form-wrapper">
                                        <label for="feedback-form-phone">{{ __('Your phone number') }}</label>
                                        <input type="tel" name="phone" id="feedback-form-phone"
                                               placeholder="+ 38 (063) 000 00 00"
                                               @if($user && $user['phone'])value="{{ $user['phone'] }}"@endif>
                                        <p class="error error-phone hidden">{{ __('Please enter a valid phone number') }}</p>
                                    </div>
                                    {{--
                                    <div class="feedback__form-wrapper select">
                                        <label for="feedback-form-theme">{{ __('Choose a topic') }}</label>
                                        <input type="text" id="feedback-form-theme" class="" readonly>
                                        <p class="error error-site_industry hidden">{{ __('Please select site industry') }}</p>
                                        <input type="hidden" id="feedback-form-site_industry_id" name="site_industry_id">
                                        <div class="feedback__form-wrapper__list" style="display: none;">
                                            @foreach($industries as $key => $industry)
                                                <li data-id="{{ $industry['id'] }}">{{ $industry['name'] }}</li>
                                            @endforeach
                                        </div>
                                    </div>
                                    --}}
                                    <div class="feedback__form-wrapper textarea">
                                        <label for="feedback-form-message">{{ __('Your request') }}</label>
                                        <textarea name="message" id="feedback-form-message" cols="30" rows="6"></textarea>
                                        <p class="error error-message hidden">{{ __('Please enter a valid message') }}</p>
                                    </div>
                                    <button
                                            type="submit"
                                            class="feedback__form-button button__black banner__left-button">{{ __('Send') }}
                                    </button>

                                    <p class="form-message hidden">{{ __('Data sent successfully') }}</p>
                                </form>
                                <div class="feedback__thank">
                                    <div class="feedback__thank-image">
                                        <img src="{{ asset_versioned('/assets/img/thank-image.png') }}" alt="thank-image">
                                    </div>
                                    <h2 class="feedback__thank-title">{{ __('Thank you for your inquiry') }}!</h2>
                                    <p class="feedback__thank-subtitle">{{ __('Our specialists are already in a hurry to help. We will contact you soon!') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @guest
                        <div class="modal" id="login-popup" @if(isset($errors) && $errors->any())
                            @style(['display:flex'])
                                @endif>
                            <div class="modal__container">
                                <div class="modal__block login-popup__block popup-auth-block">
                                    <button class="login-popup__close">
                                        <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                                    </button>
                                    <div class="popup-auth-left">
                                        <img src="/assets/img/popup-auth-img.png" alt="" class="popup-auth-img">
                                        <div class="popup-auth-left-title">
                                            {{__('auth.login_left_title_1')}} <span>{{__('auth.login_left_title_2')}}</span>
                                        </div>
                                        <div class="login-popup__subtitle">{{__('auth.login_left_subtitle')}}</div>
                                    </div>
                                    <div class="popup-auth-right">
                                        <h2 class="login-popup__title">{{__('auth.login')}}</h2>
                                        <div id="auth_by_tg_step1">
                                            <div class="login-popup__subtitle">{{__('auth.login_right_subtitle_step1')}}</div>
                                            <form method="POST" action="/login" class="login-popup__form popup-auth-form">
                                                @csrf
                                                <input type="hidden" name="login_type" id="login_type" value="sms">
                                                @isset($referralCode)
                                                    <input type="hidden" name="referral_code" id="referral_code"
                                                           value="{{ $referralCode }}">
                                                @endisset
                                                <div class="login-popup__form-wrapper">
                                                    @isset($errrors)
                                                        @error('wrongData')
                                                        <p class="error error-wrong_data">{{ $message }}</p>
                                                        @enderror
                                                        @error('expiredData')
                                                        <p class="error error-expired_data">{{ $message }}</p>
                                                        @enderror
                                                    @endisset
                                                    <label for="login-phone">{{__('Your phone number')}}</label>
                                                    <input type="tel" name="phone" id="login-phone"
                                                           placeholder="+ 38 (063) 000 00 00" value="{{ old('phone') }}">
                                                    <p class="error error-phone
                                                        @if(!isset($errors) || (isset($errors) && !$errors->has('phone')))
                                                            hidden
                                                        @endif
                                                        ">{{__('Please enter a valid phone number')}}</p>
                                                                <p class="error error-two_factor_code
                                                        @if(!isset($errors) || (isset($errors) && !$errors->has('two_factor_code')))
                                                            hidden
                                                        @endif
                                                        ">{{ __('auth.password') }}</p>
                                                            </div>
                                                            <div class="login-popup__form-wrapper" style="display:none"
                                                                id="login-password-wrapper">
                                                                {{--
                                                                <label for="login-password">{{__('auth.your-password', ['minutes' => setting('site.password_validity_term')])}}</label>
                                                                --}}
                                                                <label for="login-password">{{__('auth.your-password')}}</label>
                                                                <input type="number" name="two_factor_code" id="login-password">
                                                            </div>
                                                            <button type="submit"
                                                                    class="login-popup__form-button button__black popup-auth-apply">{{__('Send')}}</button>
                                                            <button type="button" class="resend-button" id="resendsms" disabled="true">
                                                            <span class="resend-timer">{{__('Send for: ')}}<span
                                                                        id="counter"></span></span> <span
                                                                        class="resend">{{__('Resend')}}</span></button>
                                                            {{--<p class="form-message hidden">{{__('Data sent successfully')}}</p>--}}
                                            </form>
                                            <div class="popup-auth-divider">
                                                <span>{{__('auth.login_right_var')}}</span>
                                            </div>
                                            <div class="login-popup__form-button button__black popup-auth-telegram"
                                                 id="auth_by_tg_step1_button">
                                                <img src="/assets/img/popup-auth-tg.svg" alt="telegram">
                                                {{__('auth.login_by_telegram')}}
                                            </div>
                                        </div>
                                        <div id="auth_by_tg_step2" style="display:none">
                                            <div class="login-popup__subtitle">{{__('auth.login_right_subtitle_step2')}}</div>
                                            <div class="login-popup__form-button button__black popup-auth-telegram"
                                                 id="auth_by_tg_step2_button">
                                                <img src="/assets/img/popup-auth-tg.svg" alt="telegram">
                                                {{ __('Share phone number') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endguest
                    @break
                @case('cookie_consent')
                    @include('cookie-consent::index', ['locale' => $locale, 'cookie_consent' => $pageBlock['content']])
                    @break
            @endswitch
        @endforeach
        <script>
            // Обработка принятия
            document.querySelector('.js-cookie-consent-agree').addEventListener('click', function () {
                document.querySelector('.cookie-consent').style.display = 'none';
            });

            // Обработка отказа
            document.querySelector('.js-cookie-consent-decline').addEventListener('click', function () {
                // Установить куки с состоянием отказа
                document.cookie = "{{ config('cookie-consent.cookie_name') }}=0; expires=Fri, 31 Dec 9999 23:59:59 GMT; path=/;";

                // Скрыть уведомление
                document.querySelector('.cookie-consent').style.display = 'none';

                // Опционально: уведомить пользователя
                alert('@lang('cookie-consent::texts.decline_notification')');
            });

            // Обработка закрытия
            document.querySelector('.js-cookie-consent-close').addEventListener('click', function () {
                document.querySelector('.cookie-consent').style.display = 'none';
            });

            let hacker_alert = '{{ __("Mom's hacker?... Bugaga!...") }}';
        </script>

        <script src="{{ asset_versioned('/assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset_versioned('/assets/js/wow.min.js') }}"></script>
        <script src="{{ asset_versioned('/assets/js/maskinput.js') }}"></script>

        @if(in_array($page['id_name'], ['connect', 'onetaplite', 'taptoearn']))
            @vite('resources/js/' . $page['id_name'] . '.js')
        @else
            @vite('resources/js/main.js')
        @endif

        <script async src="{{ env('TELEGRAM_LOGIN_WIDGET_SRC') }}"></script>
        <script type="text/javascript">
            window.addEventListener('message', function (event) {
                let resp = JSON.parse(event.data);
                if (resp.event == "auth_result") {
                    $('#login_type').val('tg');

                    let user = resp.result;
                    user.login_type = 'tg';

                    $.ajaxSetup({
                        headers: {
                            "X-CSRF-TOKEN": $("meta[name=csrf-token]").attr("content"),
                        },
                    });

                    $.ajax({
                        type: "POST",
                        url: "{{ route('login') }}",
                        // site_industry_id: site_industry_id,
                        data: user,
                        success: function (response) {
                            if (response.login_token) {
                                window.location = `/tg-login/${response.login_token}`;
                            } else if (response.chatId) {
                                $('#auth_by_tg_step1').hide();
                                $('#auth_by_tg_step2_button').data('chatId', response.chatId)
                                $('#auth_by_tg_step2').show();
                            }
                        },
                        error: function (jqXHR, exception) {
                            // console.log(jqXHR);
                            // console.log(exception);
                        },
                    });
                }
            });

            document.querySelectorAll('#auth_by_tg_step1_button').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    Telegram.Login.auth({
                        bot_id: {{ env('TELEGRAM_AUTH_BOT_CHAT_ID') }},
                        request_access: 'write',
                        lang: '{{ $locale }}',
                        redirect_uri: '{{ route('telegram.webhook') }}'
                    });
                });
            });
        </script>

        <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.4/dist/echo.iife.js"></script>

        <script>
            $('#auth_by_tg_step2_button').on('click', function () {
                let tgBotName = '{{ env('TELEGRAM_AUTH_BOT_NAME') }}';
                let chatId = $(this).data('chatId');

                setTimeout(() => {
                    const newWindow = window.open('https://t.me/' + tgBotName + '?start=auth_' + chatId, '_blank');

                    // Закрыть вкладку через 5 секунд
                    setTimeout(() => {
                        newWindow.close();
                    }, 5000);
                }, 100);
            });

            window.Pusher = Pusher;

            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: '{{ env('PUSHER_APP_KEY') }}',
                cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
                forceTLS: true
            });

            window.Echo.channel('{{ env('PUSHER_CHANNEL') }}')
                .listen('.UserAuthenticated', function (data) {
                    window.location.href = `{{ route('profile.projects') }}?token=${data.token}`;
                });
        </script>
        @yield('footer_scripts')
        @if(setting('site.body_scripts'))
            <script type="text/javascript">
                {!! setting('site.body_scripts') !!}
            </script>
        @endif
    </body>
</html>
