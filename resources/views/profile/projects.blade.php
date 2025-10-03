@extends('profile.layouts.profile')

@php
    use App\Models\Servers;

    $servers = Servers::where(['enabled' => 1])
        ->where(function ($query) {
        $query->where([
            'shared'=> 1
            ])
              ->orWhereDoesntHave('sites');
        })
        ->count();
@endphp

@section('content')
@if(!$projectsTotal)
    <div class="projects-empty">
        <div class="projects-empty-block">
            <img class="projects-empty-img" src="{{ asset_versioned('/assets/img/empty-projects.png') }}" alt="">
            <h2 class="projects-empty-title">{{ __('profile.projects.empty') }}</h2>
            <p class="projects-empty-subtitle">{{ __('profile.projects.empty_text') }}</p>
            <button data-create-route="{{ route('profile.create') }}"  class="projects-empty-button create-project-js button__black" onClick="{{ !$servers ? 'freeServerFalse()' : 'createButtonRoute()' }}"><span>+</span> {{ __('profile.header.project_create') }}</button>
        </div>
    </div>
@else
    <div class="projects">
        <ul class="projects__tabs">
            @foreach($services as $service)
                @if(!empty($service['data']))
                    <li class="projects__tabs-item">{{ $service['name'] }}</li>
                @endif
            @endforeach
        </ul>
        <div class="projects__content">
            @foreach($services as $service)
                @if(!empty($service['data']))
                <div class="projects__content-item">
                    <div class="projects__content-block">
                        @foreach($service['data'] as $site)
                            <div class="projects__content-card
                            @if(array_key_exists('processing', $site) && $site['processing'])
                            in-process
                            @endif
                            ">
                                <div class="projects__content-card__image">
                                    <img src="{{ array_key_exists('processing', $site) ? $site['industry']['mobile_cover_' . $locale] : $site['industry']['site_cover_' . $locale] }}" alt="{{ $site['industry']['name'] }}" class="sites-img">
                                    <div class="projects__content-card__reminder">
                                        @if(array_key_exists('processing', $site) && $site['processing'])
                                            <p>{{ __('profile.projects.app_in_process') }}</p>
                                        @else
                                            <p>{{ __('profile.projects.paid_until') }} {{ date('d.m.y', strtotime($site['expires_at'] . ' 00:00:00')) }}</p>
                                        @endif
                                    </div>
                                </div>
                                <p class="projects__content-card__creation">{{ __('profile.projects.creation_date') }} {{ date('d.m.Y', strtotime($site['created_at'])) }}</p>
                                <h4 class="projects__content-card__title">{{ $site['industry']['name'] }}<br />{{ $site['order']['order_status']['display_status'] }}</h4>
                                @if(array_key_exists('processing', $site))
                                    <button class="projects__content-card__download">{{ __('profile.projects.download_app') }}</button>
                                    <a href="{{ $site['direct_app_url'] }}" class="hidden" download>&nbsp;</a>
                                    <div class="projects__content-card__socials">
                                        <a href="{{ $site['app_store_url'] }}" target="_blank" rel="nofollow"><img src="{{ asset_versioned('/assets/img/app-store.png') }}" alt="app-store-icon"></a>
                                        <a href="{{ $site['google_play_url'] }}" download><img src="{{ asset_versioned('/assets/img/google-play.png') }}" alt="google-play-icon"></a>
                                    </div>
                                @endif
                                <div class="projects__content-card__tariffs">
                                    <div class="projects__content-card__group">
                                        <h2>{{ $site['order']['tariff']['name'] }}</h2>
                                        <a href="#">{{ __('profile.projects.change_tariff') }}</a>
                                    </div>
                                    {!! $site['order']['tariff']['description'] !!}
                                    @if($site['order']['tariff']['discount'])
                                        @php
                                            $total = round($site['order']['tariff']['amount'] - ($site['order']['tariff']['amount'] / 100 * $site['order']['tariff']['discount']));
                                        @endphp
                                    @else
                                        @php
                                            $total = round($site['order']['tariff']['amount']);
                                        @endphp
                                    @endif
                                    <div class="tariffs__block-price">
                                        <strong>
                                            {{ $site['order']['tariff']['currency']['symbol_left'] }}{{ $total }}{{ $site['order']['tariff']['currency']['symbol_right'] }}
                                        </strong>
                                        <span>/{{__('month')}}</span>
                                    </div>
                                </div>
                                <a href="{{ route('profile.extend', ['id' => $site['id']]) }}" class="projects__content-card__pay button__black">{{ __('profile.projects.pay') }}</a>
                                <a href="https://{{ $site['domain'] }}/admin" target="_blank" class="projects__content-card__link">{{ __('profile.projects.admin_panel') }}</a>
                            </div>
                        @endforeach
                    </div>
                    {!! $service['pagination'] !!}
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif
@endsection

@section('footer_scripts')
    <script type="text/javascript">
        $(function () {
            $('button.projects__content-card__download').on('click', function (e) {
                e.preventDefault();
                $(this).siblings('a.hidden').trigger('click');
            });
        });
    </script>
@endsection
