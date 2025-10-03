@extends('profile.layouts.profile')

@section('content')
    <div class="support">
    <div class="support__links">
      <h2 class="support__links-title">{{ __('profile.support.messengers_title') }}</h2>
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
    <div class="support__faq">
      <h2 class="support__faq-title">{{ __('profile.support.faq_title') }}</h2>
      <div class="support__faq-block">
          @foreach($profileFaq as $question)
              @if ($loop->odd)
                  <div class="support__faq-group">
              @endif
              <div class="support__faq-item">
                  <div class="support__faq-header">
                      <h3>{{ $question['question'] }}</h3>
                      <img src="{{ asset_versioned('/assets/img/arrow-pagination.svg') }}" alt="arrow" class="support__faq-arrow">
                  </div>
                  <div class="support__faq-content">
                      <p>{{ nl2br($question['answer']) }}</p>
                  </div>
              </div>
              @if ($loop->even || $loop->last)
                  </div>
              @endif
          @endforeach
      </div>
    </div>
    </div>
@endsection
