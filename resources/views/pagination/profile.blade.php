@if ($paginator->hasPages())
    <div class="profile__pagination">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="profile__pagination-arrow prev disabled">
                <img src="{{ asset_versioned('/assets/img/arrow-pagination.svg') }}">
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="profile__pagination-arrow prev" aria-label="{{ __('pagination.previous') }}">
                <img src="{{ asset_versioned('/assets/img/arrow-pagination.svg') }}" alt="arrow">
            </a>
        @endif
        <div role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="profile__pagination-block">
            <div class="navigation__buttons-wrapper">
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="profile__pagination-dots">{{ $element }}</span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="profile__pagination-item current">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="profile__pagination-item" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>
        </div>
        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="profile__pagination-arrow next" aria-label="{{ __('pagination.next') }}">
                <img src="{{ asset_versioned('/assets/img/arrow-pagination.svg') }}">
            </a>
        @else
            <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="profile__pagination-arrow next disabled">
                <img src="{{ asset_versioned('/assets/img/arrow-pagination.svg') }}">
            </span>
        @endif
    </div>
@endif
