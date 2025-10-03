@extends('profile.layouts.profile')

@section('content')
    <div class="referal__content">
        <div class="referal__description">
            <div class="referal__statistic">
                <div class="referal__statistic-text">
                    <h2 class="referal__statistic-title">@lang('profile.referral.payments.stats')</h2>
                    <ul class="referal__statistic-list">
                        <li class="referal__statistic-list-item">
                            <p>@lang('profile.referral.payments.total')</p>
                            <span>{{ $incomes }}</span>
                        </li>
                        <li class="referal__statistic-list-item">
                            <p>@lang('profile.referral.payments.paid')</p>
                            <span>{{ $withdrawals }}</span>
                        </li>
                        <li class="referal__statistic-list-item">
                            <p>@lang('profile.referral.payments.active_users_number')</p>
                            <span>{{ $activeUsersCount }}</span>
                        </li>
                    </ul>
                </div>
                <div class="referal__statistic-balance">
                    <h3 class="referal__statistic-balance-title">@lang('profile.referral.payments.current_balance')</h3>
                    <input class="referal__statistic-balance-count" value="{{ $balance }}" readonly>
                    <button class="button__black referal__button">@lang('profile.referral.payments.payout_request')</button>
                    <p class="referal__statistic-balance-hint">@lang('profile.referral.payments.min_withdrawal_amount') –
                        {{ $minWithdrawalAmount }}
                    </p>
                </div>
            </div>
            <div class="referal__column">
                <div class="referal__hiw">
                    <h2 class="referal__hiw-title">@lang('profile.referral.about.h2')</h2>
                    <ul class="referal__hiw-list">
                        @foreach($aboutList as $item)
                            <li class="referal__hiw-list-item">{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="referal__link">
                    <h2 class="referal__link-title">@lang('profile.referral.referral_link.title')</h2>
                    <div class="referal__link-block">
                        <div class="referal__link-input">
                            <p class="referal__link-input-text">
                                {{ env('APP_URL') }}/r/{{ request()->user()->referral_code }}
                            </p>
                        </div>
                        <button class="referal__link-button button__purple">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M15 1.25H10.944C9.106 1.25 7.65 1.25 6.511 1.403C5.339 1.561 4.39 1.893 3.641 2.641C2.893 3.39 2.561 4.339 2.403 5.511C2.25 6.651 2.25 8.106 2.25 9.944V16C2.24982 16.8935 2.56866 17.7577 3.1491 18.4369C3.72954 19.1162 4.53343 19.5659 5.416 19.705C5.553 20.469 5.818 21.121 6.348 21.652C6.95 22.254 7.708 22.512 8.608 22.634C9.475 22.75 10.578 22.75 11.945 22.75H15.055C16.422 22.75 17.525 22.75 18.392 22.634C19.292 22.512 20.05 22.254 20.652 21.652C21.254 21.05 21.512 20.292 21.634 19.392C21.75 18.525 21.75 17.422 21.75 16.055V10.945C21.75 9.578 21.75 8.475 21.634 7.608C21.512 6.708 21.254 5.95 20.652 5.348C20.121 4.818 19.469 4.553 18.705 4.416C18.5659 3.53343 18.1162 2.72954 17.4369 2.1491C16.7577 1.56866 15.8935 1.24982 15 1.25ZM17.13 4.271C16.9779 3.827 16.6909 3.44166 16.3089 3.16893C15.927 2.89619 15.4693 2.74971 15 2.75H11C9.093 2.75 7.739 2.752 6.71 2.89C5.705 3.025 5.125 3.279 4.702 3.702C4.279 4.125 4.025 4.705 3.89 5.71C3.752 6.739 3.75 8.093 3.75 10V16C3.74971 16.4693 3.89619 16.927 4.16892 17.3089C4.44166 17.6908 4.827 17.9779 5.271 18.13C5.25 17.52 5.25 16.83 5.25 16.055V10.945C5.25 9.578 5.25 8.475 5.367 7.608C5.487 6.708 5.747 5.95 6.348 5.348C6.95 4.746 7.708 4.488 8.608 4.367C9.475 4.25 10.578 4.25 11.945 4.25H15.055C15.83 4.25 16.52 4.25 17.13 4.271ZM7.408 6.41C7.685 6.133 8.073 5.953 8.808 5.854C9.562 5.753 10.564 5.751 11.999 5.751H14.999C16.434 5.751 17.435 5.753 18.191 5.854C18.925 5.953 19.313 6.134 19.59 6.41C19.867 6.687 20.047 7.075 20.146 7.81C20.247 8.564 20.249 9.566 20.249 11.001V16.001C20.249 17.436 20.247 18.437 20.146 19.193C20.047 19.927 19.866 20.315 19.59 20.592C19.313 20.869 18.925 21.049 18.19 21.148C17.435 21.249 16.434 21.251 14.999 21.251H11.999C10.564 21.251 9.562 21.249 8.807 21.148C8.073 21.049 7.685 20.868 7.408 20.592C7.131 20.315 6.951 19.927 6.852 19.192C6.751 18.437 6.749 17.436 6.749 16.001V11.001C6.749 9.566 6.751 8.564 6.852 7.809C6.951 7.075 7.132 6.687 7.408 6.41Z"
                                    fill="white" />
                            </svg>
                            <span>@lang('profile.referral.referral_link.copy_button')</span>
                            <div class="copy-notification">Link copy</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @if(!empty($tariffs))
            <div class="referal__promo">
                <div class="referal__promo-text">
                    <h3 class="referal__promo-title">@lang('profile.referral.promotions.block_title')</h3>
                    <p class="referal__promo-subtitle">@lang('profile.referral.promotions.block_description')</p>
                </div>
                <div class="referal__promo-row">
                    <div class="referal__promo-tariff">
                        <h3 class="referal__promo-tariff-title">@lang('profile.referral.promotions.tariff_choice')</h3>
                        <ul class="referal__promo-tariffs-block">
                            @foreach($tariffs as $tariff)
                                <li class="referal__promo-tariffs{{ $loop->first ? ' active' : '' }}" data-tariff-id="{{ $tariff['id'] }}">
                                    {{ $tariff['name'] }}
                                </li>
                            @endforeach
                        </ul>
                        <div class="referal__promo-tariff-description">
                            @foreach($promotionsBannersDescription as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                    <div class="referal__promo-banner">
                        <h3 class="referal__promo-banner-title">@lang('profile.referral.promotions.banner_demo_title')</h3>
                        <div class="referal__promo-banner-block">
                            <img id="promoBanner" src="" alt="" class="referal__promo-banner-img">
                        </div>
                    </div>
                </div>
                @foreach($tariffs as $tariff)
                    @php
                        $loopFirst = false;

                        if ($loop->first) {
                            $loopFirst = true;
                        }
                    @endphp

                    <div class="referal__promo-downloads{{ $loopFirst ? ' active' : ''}}" data-tariff-id="{{ $tariff['id'] }}">
                        @foreach($tariff['promos'] as $promo)
                            @php
                                if ($loop->first) {
                                    $selectedPromoId = $promo['id'];
                                }
                            @endphp
                            <div class="referal__promo-download{{ $tariff['promoted'] ? ' promo-tariff' : '' }} data-promo-id="{{ $promo['id'] }}" data-download-type="{{ strpos($promo['download_' . $locale], '.pdf') !== false ? 'pdf' : 'image' }}" data-preview-src="{{ $promo['preview_' . $locale] }}">
                            <div class="referal__promo-download-text">
                                <h4 class="referal__promo-download-title">{{ $promo['name'] }}</h4>
                                <p class="referal__promo-download-size">{{ $promo['width'] }}{{  (($promo['width'] && $promo['height']) ? '×' : 'PDF') }}{{ $promo['height'] }}</p>
                            </div>
                            <a href="{{ $promo['download_' . $locale] }}" class="referal__promo-download-icon" download>
                                <img src="{{ asset_versioned('/assets/img/download-promo-icon.svg') }}" alt="download-icon">
                            </a>
                        </div>
                    @endforeach
                    </div>
                @endforeach
            </div>
        @endif
        <div class="referal__history">
            <div class="referal__history-text">
                <h3 class="referal__history-title">
                    @lang('profile.referral.history.title')
                </h3>
            </div>
            <div class="referal__history-table-block">
                <table class="referal__history-table">
                    <thead>
                        <tr class="referal__history-table-header">
                            <th>@lang('profile.referral.history.date')</th>
                            <th>@lang('profile.referral.history.friend')</th>
                            <th>@lang('profile.referral.history.tariff')</th>
                            <th>@lang('profile.referral.history.status')</th>
                            <th>@lang('profile.referral.history.reward')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @empty($referralPayments)
                            <tr class="referal__history-empty">
                                <td colspan="5" style="border-bottom: none;">
                                    <div class="empty-message">
                                        <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                    d="M61.1944 51.7275C61.1944 52.3481 60.69 52.8525 60.0694 52.8525H16.5863C15.9656 52.8525 15.4613 52.3481 15.4613 51.7275C15.4613 51.1069 15.9656 50.6025 16.5863 50.6025H60.0694C60.69 50.6025 61.1944 51.1069 61.1944 51.7275ZM60.0694 61.8581H16.5863C15.9656 61.8581 15.4613 62.3625 15.4613 62.9831C15.4613 63.6038 15.9656 64.1081 16.5863 64.1081H60.0694C60.69 64.1081 61.1944 63.6038 61.1944 62.9831C61.1944 62.3625 60.69 61.8581 60.0694 61.8581ZM57.1744 73.1138H16.5863C15.9656 73.1138 15.4613 73.6181 15.4613 74.2388C15.4613 74.8594 15.9656 75.3638 16.5863 75.3638H57.1744C57.795 75.3638 58.2994 74.8594 58.2994 74.2388C58.2994 73.6181 57.795 73.1138 57.1744 73.1138ZM38.3269 37.2619C36.7069 37.2619 35.3888 36.1688 35.3888 34.8225C35.3888 34.2019 34.8844 33.6975 34.2638 33.6975C33.6431 33.6975 33.1388 34.2019 33.1388 34.8225C33.1388 37.0594 34.8806 38.9325 37.2019 39.3994V42.0225C37.2019 42.6431 37.7063 43.1475 38.3269 43.1475C38.9475 43.1475 39.4519 42.6431 39.4519 42.0225V39.3994C41.7731 38.9344 43.515 37.0594 43.515 34.8225C43.515 32.3156 41.3194 31.3481 39.3806 30.4969C39.1856 30.4106 38.9869 30.3244 38.7881 30.2344C38.5837 30.1425 38.3794 30.0525 38.1769 29.9625C36.2362 29.1094 35.3869 28.6369 35.3869 27.6956C35.3869 26.3513 36.705 25.2562 38.325 25.2562C39.945 25.2562 41.2631 26.3494 41.2631 27.6956C41.2631 28.3163 41.7675 28.8206 42.3881 28.8206C43.0088 28.8206 43.5131 28.3163 43.5131 27.6956C43.5131 25.4588 41.7712 23.5856 39.45 23.1188V20.4956C39.45 19.875 38.9456 19.3706 38.325 19.3706C37.7044 19.3706 37.2 19.875 37.2 20.4956V23.1188C34.8787 23.5837 33.1369 25.4588 33.1369 27.6956C33.1369 30.2025 35.3325 31.17 37.2712 32.0212C37.4662 32.1075 37.665 32.1937 37.8619 32.2837C38.0662 32.3756 38.2706 32.4656 38.4731 32.5556C40.4137 33.4106 41.2631 33.8831 41.2631 34.8225C41.265 36.1669 39.9469 37.2619 38.3269 37.2619ZM89.8594 79.0612C89.8594 86.85 83.5219 93.1875 75.7331 93.1875C70.2525 93.1875 65.4937 90.0469 63.1519 85.4737C63.0769 85.4756 63.0019 85.4812 62.9269 85.4812H13.7269C9.54375 85.4812 6.14062 82.0781 6.14062 77.895V10.3987C6.14062 6.21562 9.54562 2.8125 13.7269 2.8125H50.6513V2.81438C50.9438 2.81438 51.2325 2.92688 51.4463 3.14062L70.1812 21.8756C70.3969 22.0912 70.5075 22.3781 70.5075 22.6706H70.5094V65.9362C72.1256 65.2913 73.8844 64.9331 75.7275 64.9331C83.5219 64.9331 89.8594 71.2706 89.8594 79.0612ZM51.7781 16.2113C51.7781 19.1531 54.1725 21.5475 57.1144 21.5475H66.6731L51.7781 6.6525V16.2113ZM62.235 83.2312C61.8263 81.9131 61.605 80.5106 61.605 79.0594C61.605 74.01 64.2694 69.5756 68.2631 67.0762V23.7975H57.1144C52.9312 23.7975 49.5281 20.3944 49.5281 16.2113V5.0625H13.7269C10.785 5.0625 8.39062 7.45687 8.39062 10.3987V77.895C8.39062 80.8369 10.785 83.2312 13.7269 83.2312H62.235ZM87.6094 79.0612C87.6094 72.5119 82.2806 67.185 75.7331 67.185C69.1856 67.185 63.8569 72.5137 63.8569 79.0612C63.8569 85.6087 69.1819 90.9375 75.7312 90.9375C82.2806 90.9375 87.6094 85.6087 87.6094 79.0612ZM81.3506 73.4419C80.9119 73.0031 80.1994 73.0031 79.7606 73.4419L75.7331 77.4694L71.7056 73.4419C71.2669 73.0031 70.5544 73.0031 70.1156 73.4419C69.6769 73.8806 69.6769 74.5931 70.1156 75.0319L74.1431 79.0594L70.1156 83.0869C69.6769 83.5256 69.6769 84.2381 70.1156 84.6769C70.335 84.8962 70.6237 85.0069 70.9106 85.0069C71.1975 85.0069 71.4863 84.8962 71.7056 84.6769L75.7331 80.6494L79.7606 84.6769C79.98 84.8962 80.2688 85.0069 80.5556 85.0069C80.8425 85.0069 81.1312 84.8962 81.3506 84.6769C81.7894 84.2381 81.7894 83.5256 81.3506 83.0869L77.3231 79.0594L81.3506 75.0319C81.7894 74.5931 81.7894 73.8806 81.3506 73.4419Z"
                                                    fill="black" fill-opacity="0.2" />
                                        </svg>
                                        <div class="empty-message-text">
                                            <p class="empty-message-title">@lang('profile.referral.history.empty_title')</p>
                                            <p class="empty-message-subtitle">@lang('profile.referral.history.empty_text')</p>

                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @foreach($referralPayments as $payment)
                                <tr>
                                    <td>{{ $payment['created_at'] }}</td>
                                    <td>{{ $payment['friend'] }}</td>
                                    <td>{{ $payment['tariff'] }}</td>
                                    <td>
                                        <div class="referal__history-table-badge {{ $payment['status'] }}">@lang('profile.referral.history.statuses.' . $payment['status'])</div>
                                    </td>
                                    <td>
                                        <p class="referal__history-table-reward">{{ $payment['amount'] }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        @endempty
                    </tbody>
                </table>
            </div>
            <div class="referal__history-pagination">
                {!! $pagination !!}
            </div>
        </div>
    </div>

    <div class="modal" id="payment-request">
        <div class="modal__container">
            <div class="modal__block payment-request__block">
                <button class="payment-request__close">
                    <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                </button>
                <h3 class="payment-request__title">@lang('profile.referral.withdrawals.withdrawal_request')</h3>
                <form action="" class="payment-request__form" method="POST" id="withdrawal-request-form">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <input type="hidden" name="currency_id" value="{{ setting('site.currency_id') }}">
                    <div class="payment-request__method">
                        <h4 class="payment-request__method-title">@lang('profile.referral.withdrawals.withdrawal_method')</h4>
                        <div class="payment-request__methods-block">
                            <div class="payment-request__methods">
                                @foreach($withdrawalMethods as $method)
                                    <label>
                                        <div class="payment-request__method-item">
                                            <img src="{{ $method['logo'] }}" alt="{{ $method['name'] }}">
                                            <input type="radio" name="withdrawal_method_id" value="{{ $method['id'] }}" />
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <div class="error-withdrawal_method_id"></div>
                        </div>
                    </div>
                    <div class="payment-request__inputs">
                        <h4 class="payment-request__inputs-title">@lang('profile.referral.withdrawals.withdrawal_data')</h4>
                        <div class="payment-request__form-block">
                            <div class="payment-request__form-wrapper">
                                <label for="card_number">@lang('profile.payments.form.your_card_number')</label>
                                <input type="text" id="card_number" name="card_number" maxlength="19"
                                    placeholder="4444 4543 1111 0000">
                                <div class="error-card_number"></div>
                            </div>
                            {{--
                            <div class="payment-request__form-wrapper">
                                <label for="card_validity">{{ __('profile.payments.form.validity') }}</label>
                                <input type="text" id="card_validity" name="card_validity" maxlength="5"
                                    placeholder="MM/YY">
                            </div>
                            <div class="payment-request__form-wrapper">
                                <label for="card_cvv">CVV/CVC2</label>
                                <input type="password" id="card_cvv" name="cvv" maxlength="3" placeholder="000">
                            </div>
                            --}}
                            <div class="payment-request__form-wrapper">
                                <label for="card_owner">@lang('profile.referral.withdrawals.card_owner_name')</label>
                                <input type="text" id="card_owner" name="card_holder_name" value="{{ $user->name }}" placeholder="{{ $user->name }}">
                                <div class="error-card_holder_name"></div>
                            </div>
                            <div class="payment-request__form-wrapper">
                                <label for="card_payment">@lang('profile.referral.withdrawals.withdrawal_amount')</label>
                                <input type="number" id="card_payment" name="amount" placeholder="@lang('profile.referral.withdrawals.withdrawal_amount')" min="{{ setting('site.min_withdrawal_amount') }}"
                                    max="{{ $minBalance }}">
                                <div class="error-amount"></div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="button__black payment-request__button">@lang('profile.referral.withdrawals.withdrawal_send')</button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="payment-request-success">
        <div class="modal__container">
            <div class="modal__block payment-request-success__block">
                <button class="payment-request-success__close">
                    <img src="{{ asset_versioned('/assets/img/cross.svg') }}" alt="cross-icon">
                </button>
                <div class="payment-request-success__icon">
                    <svg width="57" height="58" viewBox="0 0 57 58" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M23.5052 36.8417C22.3336 38.0133 20.4341 38.0133 19.2625 36.8417L13.0815 30.6607C12.1645 29.7436 10.6776 29.7436 9.76057 30.6607C8.84352 31.5777 8.84352 33.0645 9.76057 33.9816L19.2625 43.4836C20.4341 44.6552 22.3336 44.6552 23.5052 43.4836L48.1886 18.8001C49.1057 17.8831 49.1057 16.3963 48.1886 15.4792C47.2716 14.5621 45.7847 14.5621 44.8677 15.4792L23.5052 36.8417Z"
                            fill="#5E3AED" />
                    </svg>
                </div>
                <div class="payment-request-success-text">
                    <h3 class="payment-request-success__title">@lang('profile.referral.withdrawals.success.request_accepted')</h3>
                    <p class="payment-request-success__subtitle">@lang('profile.referral.withdrawals.success.withdrawal_description')</p>
                </div>
                <div class="payment-request-success-links">
                    <p class="payment-request-success-links-title">@lang('profile.support.messengers_title')</p>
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

            </div>
        </div>
    </div>
@endsection

@section('footer_upper_scripts')
    <script type="text/javascript">
        let minWithdrawalAmount = {{ setting('site.min_withdrawal_amount') }};
        let minBalance = {{ $minBalance }};

        @if($selectedTariffId)
            let selectedTariffId = {{ $selectedTariffId }};
        @else
            let selectedTariffId = null;
        @endif

        @if($selectedPromoId)
            let selectedPromoId = {{ $selectedPromoId }};
        @else
            let selectedPromoId = null;
        @endif
    </script>
@endsection