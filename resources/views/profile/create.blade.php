@extends('profile.layouts.profile')

@section('content')
    <div class="create">
        <form method="POST" action="{{ route('payment') }}" id="creation_form">
            @csrf

            @if($processTrial === true)
                <input type="hidden" name="trial" id="trial" value="{{ isset($processTrial) ? (int)$processTrial : old('processTrial') }}">
            @endif

            {{-- ПЕРШИЙ ЕТАП --}}
            <div class="create__tariffs" data-step="1" @isset($tariff_id)style="display:none;"@endisset>
                <input type="hidden" name="tariff_id" id="tariff_id" value="{{ isset($tariff_id) ? $tariff_id : old('tariff_id') }}">
                <input type="hidden" name="service_id" id="service_id" value="{{ isset($tariff_service_id) ? $tariff_service_id : old('service_id') }}">
                <div class="create__step">
                    <span class="create__step-item active">1</span>
                    <span class="create__step-item">2</span>
                    <span class="create__step-item">3</span>
                    <span class="create__step-item">4</span>
                    {{--<span class="create__step-item">5</span>--}}
                </div>
                <h3 class="create__title">{{ __('profile.create.step1.h3') }}</h3>
                <div class="tariffs__block">
                    @foreach ($tariffs as $tariff)
                        <div class="tariffs__block-item @if ($tariff['promoted']) promoted @endif">
                            <div class="tariffs__block-content">
                                <h3 class="tariffs__block-title">{{ $tariff['name'] }}</h3>

                                <div class="tariffs__block-more">
                                    <h4>{{__('Services included in the tariff')}}</h4>
                                    <img src="{{ asset_versioned('/assets/img/arrow-small.svg') }}" alt="arrow" class="tariffs__block-arrow">
                                </div>
                                {!! $tariff['description'] !!}
                            </div>

                            <div class="tariffs__block-footer">
                                <div class="tariffs-price @if ($tariff['discount']) discount @endif">
                                @if($tariff['discount'])
                                    <span class="tariffs__block-label">-{{ $tariff['discount'] }}%</span>

                                    @php
                                        $total = round($tariff['amount'] - ($tariff['amount'] / 100 * $tariff['discount']));
                                    @endphp
                                @else
                                    @php
                                        $total = round($tariff['amount']);
                                    @endphp
                                @endif
                                    <div class="tariffs__block-price">
                                        <strong>
                                            {{ $tariff['currency']['symbol_left'] }}{{ $total }}{{ $tariff['currency']['symbol_right'] }}
                                        </strong>
                                        <span>/{{__('month')}}</span>
                                    </div>
                                    <div class="tariffs__block-price mobile">
                                        <strong>
                                            {{ $tariff['currency']['symbol_left'] }}{{ $total }}{{ $tariff['currency']['symbol_right'] }}
                                        </strong>
                                        <span>/{{__('month')}}</span>
                                    </div>
                                    <button type="button" class="tariffs__block-button button__black" data-tariff_id="{{ $tariff['id'] }}" data-tariff_service_id="{{ $tariff['service_id'] }}" data-tariff_automation="{{ $tariff['automation'] }}" data-next-step="3{{ $tariff['service_id']  == 2? 'b' : 'a'}}">{{__('Select')}}</button>

                                    @if(is_array($tariff['details_' . $locale]) && array_key_exists('download_link', $tariff['details_' . $locale]))
                                        <a href="{!! $tariff['details_' . $locale]['download_link'] !!}" target="_blank" class="tariffs__block-link">{{ __('Tariff details') }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- ПЕРШИЙ ЕТАП --}}

            {{-- ДРУГИЙ ЕТАП --}}
            {{--<div class="create__services" data-step="2">
                <input type="hidden" name="service_id" id="service_id">
                <div class="create__step">
                    <button type="button" class="create__step-return" data-back-step="1">
                        <img src="{{ asset_versioned('/assets/img/arrow-left.svg') }}" alt="arrow">
                    </button>
                    <span class="create__step-item done">1</span>
                    <span class="create__step-item active">2</span>
                    <span class="create__step-item">3</span>
                    <span class="create__step-item">4</span>
                    <span class="create__step-item">5</span>
                </div>
                <h3 class="create__title">{{ __('profile.create.step2.h3') }}</h3>
                <div class="create__services-block">
                    @foreach($services as $service)
                        <div class="create__services-item" data-service_id="{{ $service['id'] }}" data-service-slug="{{ $service['slug'] }}">
                            <h3>{{ $service['name'] }}</h3>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="create__services-button button__black">{{ __('profile.next') }}</button>
            </div>--}}
            {{-- ДРУГИЙ ЕТАП --}}

            {{-- ТРЕТІЙ ЕТАП ( САЙТ ) --}}
            <div class="create__design" data-step="3a" @isset($tariff_id)style="display:block;"@endisset>
                <div class="create__step">
                    <button type="button" class="create__step-return" data-back-step="1">
                        <img src="{{ asset_versioned('/assets/img/arrow-left.svg') }}" alt="arrow">
                    </button>
                    <span class="create__step-item done">1</span>
                    <span class="create__step-item active">2</span>
                    <span class="create__step-item">3</span>
                    <span class="create__step-item">4</span>
                    {{--<span class="create__step-item">5</span>--}}
                </div>
                <h3 class="create__title">{{ __('profile.create.step3a.h3') }}</h3>
                <div class="create__design-block">
                    @foreach($industries as $industry)
                        <div class="create__design-item">
                            <div class="create__design-image">
                                <img src="{{ $industry['site_cover_' . $locale] }}" alt="{{ $industry['name'] }}">
                            </div>
                            <div class="create__design-bottom">
                                <h4 class="create__design-title">{{ $industry['name'] }}</h4>
                                <button type="button" class="create__design-button button__black" data-industry_id="{{ $industry['id'] }}" data-next-step="4">{{ __('profile.create.step3.choose') }}</button>
                                <a href="{{ $industry['demo_url'] }}" class="create__design-link">{{ __('profile.create.step3.demo') }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- ТРЕТІЙ ЕТАП ( САЙТ ) --}}

            <input type="hidden" name="industry_id" id="industry_id" value="{{ old('industry_id') }}">

            {{-- ТРЕТІЙ ЕТАП ( ДОДАТОК ) --}}
            <div class="create__design mobile" data-step="3b">
                <div class="create__step">
                    <button type="button" class="create__step-return" data-back-step="1">
                        <img src="{{ asset_versioned('/assets/img/arrow-left.svg') }}" alt="arrow">
                    </button>
                    <span class="create__step-item done">1</span>
                    <span class="create__step-item active">2</span>
                    <span class="create__step-item">3</span>
                    <span class="create__step-item">4</span>
                    {{--<span class="create__step-item">5</span>--}}
                </div>
                <h3 class="create__title">{{ __('profile.create.step3b.h3') }}</h3>
                <div class="create__design-block">
                    @foreach($industries as $industry)
                        <div class="create__design-item">
                            <div class="create__design-image">
                                <img src="{{ $industry['mobile_cover_' . $locale] }}" alt="{{ $industry['name'] }}">
                            </div>
                            <div class="create__design-bottom">
                                <h4 class="create__design-title">{{ $industry['name'] }}</h4>
                                <button type="button" class="create__design-button button__black" data-industry_id="{{ $industry['id'] }}" data-next-step="4">{{ __('profile.create.step3.choose') }}</button>
                                <a href="{{ $industry['demo_url'] }}" class="create__design-link">{{ __('profile.create.step3.demo') }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- ТРЕТІЙ ЕТАП ( ДОДАТОК ) --}}

            {{-- ЧЕТВЕРТИЙ ЕТАП --}}
            <div class="create__settings" data-step="4">
                <div class="create__domain">
                    <div class="create__step">
                        <button type="button" class="create__step-return">
                            <img src="{{ asset_versioned('/assets/img/arrow-left.svg') }}" alt="arrow">
                        </button>
                        <span class="create__step-item done">1</span>
                        <span class="create__step-item done">2</span>
                        <span class="create__step-item active">3</span>
                        <span class="create__step-item">4</span>
                        {{--<span class="create__step-item">5</span>--}}
                    </div>
                    <h3 class="create__title" id="step4-title">{{ __('profile.create.step4.h3_name') }}</h3>
                    <div class="create__error-block">
                        <h3 class="create__title create__error-title">{{ __('profile.create.step4.h3_name') }}</h3>
                        <p class="create__error-subtitle">{{ __('profile.create.step4.error') }}</p>
                    </div>
                    <div class="create__domain-block">
                        <div class="create__domain-item" id="freedomain-block">
                            <h4 class="create__domain-title">{{ __('profile.create.step4.h4_free') }}</h4>
                            <div class="create__domain-group">
                                <input type="text" name="freedomain" id="freedomain" placeholder="{{ __('profile.create.step4.free_placeholder') }}" value="{{ old('freedomain') }}">
                                <p>{{ env('ROOT_DOMAIN') }}</p>
                                @error('freedomain')
                                    <p class="create__error-subtitle">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="create__domain-item" id="customdomain-block">
                            <h4 class="create__domain-title">{{ __('profile.create.step4.h4_ind') }}</h4>
                            <div class="create__domain-group">
                                <input type="text" name="customdomain" id="customdomain" placeholder="test.com.ua" value="{{ old('customdomain') }}">
                                <button type="button" class="button__black button__create-project-help">{{ __('profile.create.step4.need_help') }}</button>
                                @error('customdomain')
                                    <p class="create__error-subtitle">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <button type="button" class="create__domain-button button__black">{{ __('profile.next') }}</button>
                </div>
                {{--<div class="create__additional">
                    <h3 class="create__title">{{ __('profile.create.step4.additional_services') }}</h3>
                    <div class="create__additional-block">
                        @foreach($additionalServices as $additionalService)
                            <div class="create__additional-item">
                                <div class="create__additional-text">
                                    <h3>{{ $additionalService['name'] }}</h3>
                                    <span>{{ $additionalService['currency']['symbol_left'] }}{{ ($additionalService['price_month'] ? $additionalService['price_month'] : $additionalService['price_add_to_site']) }}{{ $additionalService['currency']['symbol_right'] }}</span>
                                </div>
                                <input type="checkbox" name="services[]" value="{{ $additionalService['id'] }}" @checked(is_array(old('services')) && in_array($additionalService['id'], old('services'))) />
                                <button type="button" class="create__additional-add" style="display: {{ (is_array(old('services')) && in_array($additionalService['id'], old('services')) ? 'none' : 'flex') }};">
                                    <img src="{{ asset_versioned('/assets/img/plus-icon.svg') }}" alt="plus-icon">
                                </button>
                                <button type="button" class="create__additional-delete" style="display: {{ (is_array(old('services')) && in_array($additionalService['id'], old('services')) ? 'flex' : 'none') }};">
                                    <img src="{{ asset_versioned('/assets/img/delete-icon.svg') }}" alt="delete-icon">
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>--}}
            </div>
            {{-- ЧЕТВЕРТИЙ ЕТАП --}}

            {{-- П'ЯТИЙ ЕТАП --}}
            <div class="create__payment" data-step="5a">
                <div class="create__step">
                    <button type="button" class="create__step-return" data-back-step="4">
                        <img src="{{ asset_versioned('/assets/img/arrow-left.svg') }}" alt="arrow">
                    </button>
                    <span class="create__step-item done">1</span>
                    <span class="create__step-item done">2</span>
                    <span class="create__step-item done">3</span>
                    <span class="create__step-item active">4</span>
                    {{--<span class="create__step-item ">5</span>--}}
                </div>
                <h3 class="create__title">{{ __('profile.create.step5a.h3') }}</h3>
                <div class="create__payment-wrapper">
                    <div class="create__payment-block">
                        @foreach($paymentMethods as $paymentMethod)
                            <label>
                                <div class="create__payment-item {{ (old('payment_method') == urlencode(trim($paymentMethod['name'])) ? 'active' : '') }}">
                                    <img src="{{ $paymentMethod['logo'] }}" alt="{{ $paymentMethod['name'] }}">
                                    <input type="radio" id="{{ $paymentMethod['name'] }}" name="payment_method" value="{{ urlencode(trim($paymentMethod['name'])) }}" @checked(old('payment_method') == urlencode(trim($paymentMethod['name']))) />
                                </div>
                            </label>
                        @endforeach
                        @error('payment_method')
                            <p class="create__error-subtitle">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="create__payment-price">
                        <div id="pre-order-data-container"></div>
                        <div class="create__payment-price__total">
                            <h3>{{ __('profile.create.step5a.total') }}</h3>
                            <span id="order_total"></span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="create__payment-button button__black">{{ __('profile.confirm') }}</button>
            </div>
            {{-- П'ЯТИЙ ЕТАП --}}

            {{-- П'ЯТИЙ ЕТАП ( ОПЛАТА КАРТКОЮ ) --}}
            <div class="create__cards" data-step="5b">
                <div class="create__step">
                    <button type="button" class="create__step-return" data-back-step="5a">
                        <img src="{{ asset_versioned('/assets/img/arrow-left.svg') }}" alt="arrow">
                    </button>
                    <span class="create__step-item done">1</span>
                    <span class="create__step-item done">2</span>
                    <span class="create__step-item done">3</span>
                    <span class="create__step-item active">4</span>
                    {{--<span class="create__step-item active">5</span>--}}
                </div>
                <h3 class="create__title">{{ __('profile.create.step5b.h3') }}</h3>
                <div class="create__cards-block">
                    <div class="create__cards-choice">
                        <h2 class="create__cards-choice__title">{{ __('profile.create.step5b.saved_card') }}</h2>
                        @foreach($cards as $card)
                            <label>
                                <div class="create__cards-choice__item {{ (((old('card_id') == $card['id']) || (!old('card_id') && $card['main'])) ? 'active' : '') }}">
                                    <img src="{{ asset_versioned('/assets/img/card-icon.svg') }}" alt="card-icon">
                                    <input type="radio" name="card_id" value="{{ $card['id'] }}" @checked(((old('card_id') == $card['id']) || (!old('card_id') && $card['main']))) />
                                    <h3>{{ __('profile.payments.visible_card_number', ['digits' => substr($card['card_number'], -3)]) }}</h3>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <div class="payment__form">
                        <h2 class="payment__form-title">{{ __('profile.create.step5b.manual_input') }}</h2>
                        <div class="payment__form-block">
                            <div class="payment__form-wrapper">
                                <label for="card_number">{{ __('profile.payments.form.your_card_number') }}</label>
                                <input type="text" id="card_number" name="card_number" maxlength="19" placeholder="4444 4543 1111 0000">
                            </div>
                            <div class="payment__form-wrapper">
                                <label for="card_validity">{{ __('profile.payments.form.validity') }}</label>
                                <input type="text" id="card_validity" name="card_validity" maxlength="5" placeholder="MM/YY">
                            </div>
                            <div class="payment__form-wrapper">
                                <label for="card_cvv">CVV/CVC2</label>
                                <input type="password" id="card_cvv" name="cvv" maxlength="3" placeholder="000">
                            </div>
                        </div>
                        <input type="hidden" name="main" value="0">
                        <label class="payment__cards-main">
                            <input type="checkbox" name="main" value="1" @checked(old('main') == 1)>
                            {{ __('profile.payments.form.main') }}
                        </label>
                    </div>
                </div>
                <button type="submit" class="create__cards-button button__black">{{ __('profile.confirm') }}</button>
            </div>
            {{-- П'ЯТИЙ ЕТАП ( ОПЛАТА КАРТКОЮ ) --}}

            {{-- ШОСТИЙ ЕТАП АНІМАЦІЯ ПРОГРУЗКИ --}}
            <div class="create__animation" data-step="6">
                <div class="create__animation-block">
                    <div class="create__animation-loader">
                        <img src="{{ asset_versioned('/assets/img/create-animation-left.png') }}" alt="" class="create-animation-left">
                        <img src="{{ asset_versioned('/assets/img/create-animation-right.png') }}" alt="" class="create-animation-right">
                    </div>
                    <div class="create__animation-text">
                        <p>{{ __('profile.create.step6.p') }}</p>
                    </div>
                </div>
            </div>
            {{-- ШОСТИЙ ЕТАП  --}}
        </form>
    </div>
    <div class="modal" id="feedback">
        <div class="modal__container">
            <div class="modal__block feedback__block">
                <button type="button" class="feedback__close">
                    <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                </button>
                <div class="feedback__thank">
                    <div class="feedback__thank-image">
                        <img src="{{ asset_versioned('/assets/img/thank-image.png') }}" alt="thank-image">
                    </div>
                    <div class="feedback__thank-content">
                        <h2 class="feedback__thank-title">{{__('Thank you for your inquiry')}}!</h2>
                        <p class="feedback__thank-subtitle">{{__('Our specialists are already in a hurry to help. We will contact you soon!')}}</p>
                    </div>
                    <div class="feedback__thank-errors">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@php
$helpData = [
    'name' => $user['name'],
    'phone' => $user['phone'],
    'message' => __('profile.create.step4.help_request_message'),
    'tariff_id' => 0,
    'site_industry_id' => 0,
];

$helpData = json_encode($helpData);
@endphp

@section('footer_upper_scripts')
    <script type="text/javascript">
        let chooseServiceAlert = '@lang('profile.create.step2.h3')!';
        let freeDomainRoot = '.{{ env('ROOT_DOMAIN') }}';
        let helpData = {!! $helpData !!};
        let waterIndustryId = {{ $waterIndustryId }};
    </script>
@endsection
