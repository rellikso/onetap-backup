@extends('profile.layouts.profile') @section('content')
<div class="video_content">
    <form class="video-search-form" method="GET" action="{{ route('profile.videos') }}">
        <div class="custom-select-wrapper">
            <div class="custom-select-trigger-wrapper">
                <div class="custom-select-trigger">
                <span class="custom-select-text">
                    {{ $selectedName }}
                </span>
                    <div class="category-buttons">
                        <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.415 0.210938L6 4.79594L10.585 0.210938L12 1.62594L6 7.62594L0 1.62594L1.415 0.210938Z"
                                fill="#3C3B3B"
                            />
                        </svg>
                        <button type="button" class="clear-select"title="Скинути фільтр">
                            ✕
                        </button>
                    </div>
                </div>
            </div>
            <ul class="custom-options">
                @foreach($categories as $category)
                <li data-value="{{ $category['id'] }}" @if((request()->has('category_id') && request()->get('category_id') == $category['id']) || old('category_id') == $category['id'])class="selected"@endif>
                    {{ $category["name"] }}
                </li>
                @endforeach
            </ul>
        </div>
        <input type="hidden" name="category_id" id="category_id"value="{{ request()->get('category_id') ?? old('category_id') ?? '' }}" />

        <label class="search-label">
            <div class="search-block">
                <input type="text" class="search-input" placeholder="{{ __('profile.videos.provide_video_title') }}" name="title" value="{{ request()->query('title') ?? old('title') }}" />
                <img src="{{ asset('/assets/img/newLanding/search.svg') }}" alt="{{ __('profile.videos.search') }}" />
            </div>
        </label>
        <button type="submit" class="search-video-button button__black">
            {{ __("profile.videos.search") }}
        </button>
    </form>
    <div class="video-cards">
        @foreach($videos as $video)
        <div class="video-card" data-type="{{ str($video['src'])->contains('youtube') ? 'youtube' : 'local' }}" data-src="{!! $video['src'] !!}">
            <div class="video-preview-wrapper">
                <img class="video-preview" src="{!! $video['preview'] !!}" alt="{{ $video['title'] }}" />
                <div class="tariffs__feedback-button button__black play-button">
                    <svg width="21" height="24" viewBox="0 0 21 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M19.1883 8.99929L5.27598 0.967264C2.96699 -0.362424 0.0830078 1.30418 0.0830078 3.96804V20.0321C0.0830078 22.696 2.96699 24.3626 5.27598 23.0329L19.1883 15.0009C21.4973 13.6667 21.4973 10.3335 19.1883 8.99929Z"
                            fill="#2F3A48"
                        />
                    </svg>
                </div>
                <div class="duration-video">{{ $video["duration"] }}</div>
            </div>
            <div class="video-block-info">
                <p class="video-block-title">
                    {{ $video["title"] }}
                </p>
                <span class="video-date">{{ $video["created_at"] }}</span>
            </div>
        </div>
        @endforeach
    </div>
    <div id="video-modal" style="display: none">
        <div class="video-modal-overlay"></div>
        <div class="video-modal-content">
            <button class="video-modal-close">×</button>
            <div class="video-container" id="video-container"></div>
        </div>
    </div>
    {!! $pagination !!}
</div>
@endsection

@section('footer_upper_scripts')
    <script type="text/javascript">
        let defaultText = ' {{__("profile.videos.category") }}';
    </script>
@endsection

