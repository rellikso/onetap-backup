@php
    use App\Models\Servers;
    use App\Models\Tariffs;

    $servers = Servers::where(['enabled' => 1])
        ->where(function ($query) {
        $query->where([
            'shared'=> 1
            ])
              ->orWhereDoesntHave('sites');
        })
        ->count();

    $userData = [
        'phone' => request()->user()->phone,
        'name' => request()->user()->name,
    ];

    if (request()->old('tariff_id')) {
        $tariff = Tariffs::with('translations')
            ->find(request()->old('tariff_id'));
        $tariff = json_decode(json_encode($tariff->translate($locale)), true);

        $userData['tariff'] = $tariff['name'];
    }
@endphp

<!DOCTYPE html>
<html lang="{{ $locale == 'uk' ? 'ua' : $locale }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link
            href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@700&family=Montserrat:wght@100..900&display=swap"
            rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @vite('resources/css/landing.css')
    <title>{{ $title }} - {{ env('APP_NAME') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17023886970"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        if (document.cookie.includes("{{ config('cookie-consent.cookie_name') }}=1")) {
            gtag('config', 'AW-17023886970');
        }
    </script>

    <!-- Event snippet for Отправка формы для потенциальных клиентов conversion page -->
    <script>
        gtag('event', 'conversion', {
            'send_to': 'AW-17023886970/PabJCJjexrsaEPrMz7U_',
            'value': 20,
            'currency': 'USD'
        });
    </script>
    <script src="//recorder.ugc-up.com/api/get_script/2.js"></script>
</head>

<body>
<div class="loader">
    <img src="{{ asset_versioned('/assets/img/loader-image.png') }}" alt="loader-image" class="loader__image">
    <h4 class="loader__text">{{ __('loader_text') }} <img src="{{ asset_versioned('/assets/img/loader-stars.png') }}"
                                                          alt="stars">
    </h4>
</div>
<div class="profile">
    <nav class="profile__nav">
        <div class="profile__nav-top">
            <div class="profile__nav-logo">
                <img src="{{ asset_versioned('/assets/img/logo.png') }}" alt="logo">
            </div>
            <div class="profile__nav-logo mobile">
                <img src="{{ asset_versioned('/assets/img/footer-logo.png') }}" alt="logo">
            </div>
            <button class="profile__nav-close">
                <img src="{{ asset_versioned('/assets/img/cross-white.svg') }}" alt="cross-icon">
            </button>
        </div>
        <ul class="profile__nav-links">
            @foreach($sidebarLinks as $key => $sidebarLink)
                <li>
                    <a href="{{ route('profile.' . $sidebarLink) }}" {!! strpos(URL::current(), $sidebarLink) !== false ? ' class="active"' : '' !!}>
                        <img src="{{ asset_versioned('/assets/img/profile-link-' . ($key + 1) . '.svg') }}"
                             alt="profile-link-icon">
                        {{ __('profile.sidebar.' . $sidebarLink) }}
                    </a>
                </li>
            @endforeach
        </ul>
        {{--<div class="profile__nav-promo">
            <h4>{{ __('profile.pro_banner') }}</h4>
            <a href="#" class="button__black">{{ __('profile.pro_button') }}</a>
        </div>--}}
    </nav>
    <div class="profile__content">
        <div class="profile__header-mobile">
            <div class="profile__header-mobile__logo">
                <img src="{{ asset_versioned('/assets/img/logo.png') }}" alt="logo">
            </div>
            <div class="profile__header-mobile__group">
                <div class="header__group-lang">
                    <div class="current-lang">
                        <span class="">{{ app()->getLocale() }}</span> {{-- Текущий язык --}}
                        <img src="{{ asset_versioned('/assets/img/arrow-header.svg') }}" alt="Arrow" class="arrow-flag">
                    </div>
                    <div class="dropdown-lang">
                        @php
                            $languageNames = [
                                'en' => 'English',
                                'uk' => 'Ukrainian',
                                'ru' => 'Russian',
                            ];
                        @endphp
                        @foreach($locales as $key => $lang)
                            @if(array_key_exists($key, $urlToSwitch))
                                <a href="{{ $urlToSwitch[$key] }}" class="dropdown-item">
                                    <span>{{ $languageNames[$key] ?? $lang }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <button class="profile__open">
                    <img src="{{ asset_versioned('/assets/img/burger-icon.svg') }}" alt="burger-icon">
                </button>
            </div>
        </div>
        <div class="profile__header">
            <h1 class="profile__header-title">{{ $title }}</h1>
            <div class="profile__header-group">
                <div class="header__group-lang">
                    <div class="current-lang current-lang-proffile">
                        <span class="">{{ app()->getLocale() }}</span> {{-- Текущий язык --}}
                        <img src="{{ asset_versioned('/assets/img/arrow-header.svg') }}" alt="Arrow" class="arrow-flag">
                    </div>
                    <div class="dropdown-lang">
                        @php
                            $languageNames = [
                                'en' => 'English',
                                'uk' => 'Ukrainian',
                                'ru' => 'Russian',
                            ];
                        @endphp
                        @foreach($locales as $key => $lang)
                            @if(array_key_exists($key, $urlToSwitch))
                                <a href="{{ $urlToSwitch[$key] }}" class="dropdown-item">
                                    <span>{{ $languageNames[$key] ?? $lang }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <a href="/logout" class="profile__header-logout loggin loggout"
                   id="main-logout-link">{{ __('profile.header.logout') }}</a>
                <form method="POST" action="/logout" id="main-logout-form">
                    @csrf
                </form>


                <button class="profile__header-new create-project-js button__black"
                        data-create-route="{{ route('profile.create') }}"
                        onClick="{{  !$servers ? 'freeServerFalse()' : 'createButtonRoute()' }}">{{ __('profile.header.project_create') }}</button>
            </div>@if($errors->has('generalErrors'))
                <div class="general__errors-group">
                    @foreach($errors->get('generalErrors') as $error)
                        <p class="create__error-subtitle">{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>
        @yield('content')
    </div>

    <div class="modal" id="free-server"
         @if($errors->has('generalErrors') && array_key_exists('no_free_servers', $errors->get('generalErrors')))style="display:block"@endif>
        <div class="modal__container">
            <div class="modal__block free-server__block">
                <button class="free-server__close">
                    <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                </button>
                <h2 class="free-server__title">{{__('Error')}}</h2>
                <p class="free-server__subtitle">{{__('To create a project, please contact support!')}}</p>
                <a href="{{ route('profile.support') }}" class="projects-free-server-button button__black"
                   id="no_servers">
                    {{ __('profile.projects.support') }}</a>
            </div>
        </div>
    </div>

</div>

@yield('footer_upper_scripts')

<script src="{{ asset_versioned('/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset_versioned('/assets/js/wow.min.js') }}"></script>
<script src="{{ asset_versioned('/assets/js/maskinput.js') }}"></script>
<script type="text/javascript">
    let noFreeServersURL = '{{ route('nofreeservers') }}';

    @isset($userData)
        let userData = {!! json_encode($userData) !!};
    @endisset

    function freeServerFalse() {
        $("#free-server").show();
    }

    function createButtonRoute() {
        window.location.href = $(".create-project-js").data("create-route");
    }

    document.addEventListener("DOMContentLoaded", function () {
        var cardInput = document.getElementById("card-number");

        if (!cardInput) return; // Перевіряємо, чи існує елемент

        // Функція для маски номера картки
        cardInput.addEventListener("input", function (e) {
            let value = e.target.value.replace(/\D/g, ""); // Видаляємо всі нечислові символи
            let formattedValue = value.replace(/(\d{4})/g, "$1 ").trim(); // Додаємо пробіли кожні 4 цифри

            e.target.value = formattedValue.substring(0, 19); // Обрізаємо зайві символи
        });
    });
</script>


@vite('resources/js/main.js')

@yield('footer_scripts')
</body>

</html>
