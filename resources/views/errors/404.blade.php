@extends('landing.layouts.landing', ['code' => 404])
@inject('response', 'Illuminate\Http\Response')

@section('content')
    @foreach($page['pageBlocks'] as $pageBlock)
        @switch($pageBlock['id_name'])
            @case('banner')
                @if($pageBlock['pageBlockItems'])
                    <section class="{{ $pageBlock['id_name'] }}-error" id="{{ $pageBlock['id_name'] }}">
                        @foreach($pageBlock['pageBlockItems'] as $pageBlockItem)
                            @if($pageBlockItem['title'] == 'video_banner')
                                {!! $pageBlockItem['content'] !!}
                            @endif
                        @endforeach
                        <div class="container">
                            <div class="banner__text-error">
                                <h2 class="banner__text-error-title">404</h2>
                                <h4 class="banner__text-error-subtitle">{{ __('errors.404.header') }}</h4>
                                <p class="banner__text-error-description">{{ __('errors.404.body') }}</p>
                                <button class="banner__text-error-button button__black error-button-js">{{ __('errors.404.button') }}</button>
                                <img src="{{ asset_versioned('/assets/img/banner-error-left.png') }}" alt=""
                                     class="banner-error-left">
                                <img src="{{ asset_versioned('/assets/img/banner-error-right.png') }}" alt=""
                                     class="banner-error-right">
                            </div>
                        </div>
                @endif
                @break
        @endswitch
    @endforeach
@endsection
