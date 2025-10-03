@extends('profile.layouts.profile')

@section('content')
    <div class="payment">
        <div class="payment__cards">
            @foreach($cards as $card)
                <div class="payment__cards-item">
                    <div class="payment__cards-group">
                        <div class="payment__cards-image"><img src="{{ asset_versioned('/assets/img/card-icon.svg') }}" alt="card-icon"></div>
                        <div class="payment__cards-info">
                            <div class="payment__cards-text">
                                <h3 class="payment__cards-title">{{ __('profile.payments.visible_card_number', ['digits' => substr($card['card_number'], -3)]) }}</h3>
                                <h4 class="payment__cards-date">{{ $card['exp_month'] }}/{{ $card['exp_year'] }}</h4>
                            </div>
                            <form method="POST" action="{{ route('setcardmain') }}" id="main_card_form_{{ $card['id'] }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $card['id'] }}" />
                                <label class="payment__cards-main">
                                    <input type="radio" value="1" name="main"
                                           @if($card['main'])
                                               checked
                                            @endif
                                    >
                                    {{ __('profile.payments.form.main') }}
                                </label>
                            </form>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('deletecard') }}" id="delete_card_form_{{ $card['id'] }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ $card['id'] }}" />
                        <button class="payment__cards-delete"><img src="{{ asset_versioned('/assets/img/delete-icon.svg') }}" alt="delete-icon"></button>
                    </form>
                </div>
            @endforeach
          <button class="payment__cards-add button__black">
            <img src="{{ asset_versioned('/assets/img/plus-icon.svg') }}" alt="plus-icon">
              {{ __('profile.payments.form.add_card') }}
        </button>
        </div>
        <div class="payment__history">
          <h2 class="payment__history-title">{{ __('profile.payments.history') }}</h2>
          <div class="payment__history-table__overlay">
            <table class="payment__history-table">
              <colgroup>
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: 20%;">
                <col style="width: 110px;">
              </colgroup>
              <thead>
                <tr>
                  <th>{{ __('profile.date') }}</th>
                  <th>{{ __('profile.payments.order_id') }}</th>
                  <th>{{ __('profile.payments.tariff') }}</th>
                  <th>{{ __('profile.payments.total') }}</th>
                  <th>{{ __('profile.payments.actions') }}</th>
                </tr>
              </thead>
              <tbody>
              @foreach($orders as $order)
                  <tr>
                      <td>{{ date('d.m.y', strtotime($order['created_at'])) }}</td>
                      <td>{{ $order['id'] }}</td>
                      <td>{{ $order['tariff']['name'] }}</td>
                      <td>{{ $order['tariff']['currency']['symbol_left'] }}{{ $order['total'] }}{{ $order['tariff']['currency']['symbol_right'] }}</td>
                      <td>
                          <button class="payment__history-table__download"><img src="{{ asset_versioned('/assets/img/download-icon.svg') }}" alt="download-icon"></button>
                      </td>
                  </tr>
              @endforeach
              </tbody>
            </table>
          </div>
            {!! $ordersPagination !!}
        </div>
        <div class="modal" id="payment__new">
            <div class="modal__container">
                <div class="modal__block payment__new-block">
                  <button class="payment__new-close">
                      <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                  </button>
                  <form method="POST" action="{{ route('profile.addcard') }}" class="payment__form">
                      @csrf
                    <h2 class="payment__form-title">{{ __('profile.payments.form.add_card') }}</h2>
                    <div class="payment__form-block">
                      <div class="payment__form-wrapper">
                        <label for="card_number">{{ __('profile.payments.form.your_card_number') }}</label>
                        <input type="text" value="{{ old('card_number') }}" id="card_number" name="card_number" maxlength="19" placeholder="4444 4543 1111 0000">
                      </div>
                      <div class="payment__form-wrapper">
                        <label for="card_validity">{{ __('profile.payments.form.validity') }}</label>
                        <input type="text" value="{{ old('card_validity') }}" id="card_validity" name="card_validity" maxlength="5" placeholder="MM/YY">
                      </div>
                      <div class="payment__form-wrapper">
                        <label for="card_cvv">CVV/CVC2</label>
                        <input type="password" value="{{ old('cvv') }}" id="card_cvv" name="cvv" maxlength="3" placeholder="000">
                      </div>
                    </div>
                    <input type="hidden" name="main" value="0">
                    <label class="payment__cards-main">
                      <input type="checkbox" name="main" value="1">
                        {{ __('profile.payments.form.main') }}
                    </label>
                    <button type="submit" class="payment__form-button button__black">{{ __('profile.add') }}</button>
                  </form>
                </div>
            </div>
        </div>
        <div class="modal" id="delete-card">
          <div class="modal__container">
            <div class="modal__block delete-card__block">
              <button class="delete-card__close">
                  <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
              </button>
              <p class="delete-card__subtitle">{{ __('profile.delete_card_question') }}</p>
              <button class="projects-delete-card-button button__black">{{ __('profile.delete_card_button') }}</button>
          </div>
        </div>
    </div>
    </div>
@endsection

@section('footer_upper_scripts')
    <script type="text/javascript">
        let deleteCardQuestion = '{{ __('profile.delete_card_question') }}';
    </script>
@endsection
