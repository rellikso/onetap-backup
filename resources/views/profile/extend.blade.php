@extends('profile.layouts.profile')


@section('content')
    <div class="create">
        <form method="POST" action="{{ route('payment') }}" id="creation_form">
            @csrf
            <input type="hidden" name="tariff_id" id="tariff_id" value="{{ isset($site['tariff_id']) ? $site['tariff_id'] : old('tariff_id') }}">
            <input type="hidden" name="service_id" id="service_id" value="{{ isset($site['service_id']) ? $site['service_id'] : old('service_id') }}">
            <input type="hidden" name="industry_id" id="industry_id" value="{{ isset($site['industry_id']) ? $site['industry_id'] : old('industry_id') }}">
            @if (array_key_exists('freedomain', $site))
                <input type="hidden" name="freedomain" id="freedomain" value="{{ isset($site['freedomain']) ? $site['freedomain'] : old('freedomain') }}">
            @elseif(array_key_exists('customdomain', $site))
                <input type="hidden" name="customdomain" id="customdomain" value="{{ isset($site['customdomain']) ? $site['customdomain'] : old('customdomain') }}">
            @endif

            <div class="create__payment" style="display:block;">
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
                        <div id="pre-order-data-container">{!! $html !!}</div>
                        <div class="create__payment-price__total">
                            <h3>{{ __('profile.create.step5a.total') }}</h3>
                            <span id="order_total">{{ $total }}</span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="create__payment-button button__black">{{ __('profile.confirm') }}</button>
            </div>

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
        </form>
    </div>
@endsection
