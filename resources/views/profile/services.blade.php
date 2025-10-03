@extends('profile.layouts.profile')

@section('content')
    <div class="services">
      <div class="services__tabs-wrapper">
        <ul class="services__tabs">
            @foreach($serviceTypes as $serviceType)
                @if($serviceType['additionalServices'])
                <li class="services__tabs-item">{{ $serviceType['name'] }}</li>
                @endif
            @endforeach
        </ul>
      </div>
        @foreach($serviceTypes as $serviceType)
            @if($serviceType['additionalServices'])
                <div class="services__content">
                    @foreach($serviceType['additionalServices'] as $additionalService)
                        <div class="services__content-item">
                            <div class="services__content-text">
                                <h3>{{ $additionalService['name'] }}</h3>
                                <span>{{ $additionalService['currency']['symbol_left'] }}{{ ($additionalService['price_month'] ? $additionalService['price_month'] : $additionalService['price_add_to_site']) }}{{ $additionalService['currency']['symbol_right'] }}</span>
                            </div>
                            <a href="tg://resolve?domain={{ preg_replace('#^@#', '', setting('site.spmt')) }}" class="services__content-link">
                                <img src="{{ asset_versioned('/assets/img/services-telegram.svg') }}" alt="telegram-icon">
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach
    </div>
@endsection
