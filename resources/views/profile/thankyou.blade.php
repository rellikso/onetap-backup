@extends('profile.layouts.profile')

@section('content')
    <div class="create">
        <div class="create__thank">
            <div class="create__thank-image">
              <img src="{{ asset_versioned('/assets/img/create-thank.svg') }}" alt="check mark">
            </div>
            <h3 class="create__thank-title">{{ $thankyouHeader }}</h3>

            @if($showMobileHeader)
                <h3 class="create__thank-title">{{ $thankyouMobileHeader }}</h3>
            @endif

            <div class="create__thank-link">
                {!! $thankyouSiteAccess !!}
            </div>
            <div class="create__thank-access">
              <div class="create__thank-access__item">
                <strong>{{ __('profile.thankyou.login') }}:</strong>
                <span>client</span>
              </div>
              <div class="create__thank-access__item">
                <strong>{{ __('profile.thankyou.password') }}:</strong>
                <span>{{ $clientPassword }}</span>
              </div>
            </div>
            <p class="create__thank-text">{{ __('profile.support.messengers_title') }}</p>
            <div class="support__links-block">
                @if(setting('site.viber'))
                    <div class="support__links-item">
                        <a href="viber://pa?chatURI={{ setting('site.viber') }}"><img src="{{ asset_versioned('/assets/img/support-viber.svg') }}" alt="viber-icon"></a>
                        <h3>Viber</h3>
                    </div>
                @endif
                @if(setting('site.facebook'))
                    <div class="support__links-item">
                        <a href="{{ $fbMessengerUrl }}"><img src="{{ asset_versioned('/assets/img/support-messenger.svg') }}" alt="facebook-icon"></a>
                        <h3>Facebook</h3>
                    </div>
                @endif
                @if(setting('site.telegram'))
                    <div class="support__links-item">
                        <a href="tg://resolve?domain={{ setting('site.telegram') }}"><img src="{{ asset_versioned('/assets/img/support-telegram.svg') }}" alt="telegram-icon"></a>
                        <h3>Telegram</h3>
                    </div>
                @endif
                @if(setting('site.imessage'))
                    <div class="support__links-item">
                        <a href="{{ $imessage }}"><img src="{{ asset_versioned('/assets/img/support-imessage.svg') }}" alt="imessage-icon"></a>
                        <h3>Imessage</h3>
                    </div>
                @endif
            </div>
        </div>

        <div class="modal" id="save-pass-modal">
            <div class="modal__container">
                <div class="modal__block save-pass-modal__block">
                    <button class="save-pass-modal__close">
                        <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                    </button>
                    <h2 class="save-pass-modal__title">{{ __('profile.thankyou.save_pass') }}</h2>
                    <!-- <button class="save-pass-modal__close" class="projects-save-pass-modal-button button__black">{{ __('profile.thankyou.sure') }}</button> -->
                </div>
            </div>
        </div>
        <div class="modal" id="exit-modal">
            <div class="modal__container">
                <div class="modal__block exit-modal__block">
                    <button class="exit-modal__close">
                        <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                    </button>
                    <h2 class="exit-modal__title">{{ __('profile.thankyou.modal_title') }}</h2>
                    <a href="" id="leaveButton" class="projects-exit-modal-button button__black">{{ __('profile.thankyou.sure') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer_scripts')
    <script type="text/javascript">
        $(function() {
            function disableBack() {
                window.history.forward()
            }
            window.onload = disableBack();
            window.onpageshow = function(e) {
                if (e.persisted)
                    disableBack();
            }
        });
    </script>
@endsection