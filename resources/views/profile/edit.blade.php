@extends('profile.layouts.profile')

@section('content')
    <div class="settings">
        <div class="settings__main">
            <div class="settings__main-header">
                <div class="settings__main-icon">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_2_832)">
                        <path d="M18.4003 33.3V42.2C18.4003 42.642 18.0423 43 17.6003 43C17.1583 43 16.8003 42.642 16.8003 42.2V33.3C16.8003 32.858 17.1583 32.5 17.6003 32.5C18.0423 32.5 18.4003 32.858 18.4003 33.3Z" fill="#5E3AED"/>
                        <path d="M22.3003 4.2V-0.2C22.3003 -0.642 22.6583 -1 23.1003 -1C23.5423 -1 23.9003 -0.642 23.9003 -0.2V4.2C23.9003 4.642 23.5423 5 23.1003 5C22.6583 5 22.3003 4.642 22.3003 4.2Z" fill="#5E3AED"/>
                        <path d="M23.9003 31.3V46.2C23.9003 46.642 23.5423 47 23.1003 47C22.6583 47 22.3003 46.642 22.3003 46.2V31.3C22.3003 30.858 22.6583 30.5 23.1003 30.5C23.5423 30.5 23.9003 30.858 23.9003 31.3Z" fill="#5E3AED"/>
                        <path d="M29.1002 33.3V42.2C29.1002 42.642 28.7422 43 28.3002 43C27.8582 43 27.5002 42.642 27.5002 42.2V33.3C27.5002 32.858 27.8582 32.5 28.3002 32.5C28.7422 32.5 29.1002 32.858 29.1002 33.3Z" fill="#5E3AED"/>
                        <path d="M28.3203 7.72095C29.0733 4.44795 31.0053 1.64695 33.7603 -0.168053C34.1293 -0.411053 34.6253 -0.309053 34.8683 0.0599469C35.1113 0.428947 35.0093 0.924947 34.6403 1.16795C32.2303 2.75495 30.5403 5.20995 29.8803 8.07895C29.7787 8.51735 29.3418 8.77795 28.9213 8.67995C28.4903 8.58095 28.2213 8.15095 28.3203 7.72095Z" fill="#5E3AED"/>
                        <path d="M33.6712 11.02C34.5492 10.244 35.5232 9.594 36.5652 9.088C36.9622 8.895 37.4412 9.06 37.6342 9.458C37.8272 9.855 37.6622 10.334 37.2642 10.527C36.3522 10.97 35.5002 11.539 34.7302 12.219C34.4001 12.5122 33.8945 12.4812 33.6012 12.149C33.3082 11.818 33.3402 11.313 33.6712 11.02Z" fill="#5E3AED"/>
                        <path d="M31.0664 26.6799C31.4028 28.6485 29.3362 30.1304 27.5844 29.21L23.1004 26.8529L18.6164 29.21C16.8635 30.1338 14.7983 28.6469 15.1344 26.6799L15.9904 21.688L12.3634 18.1519C10.9397 16.765 11.7256 14.3452 13.6934 14.0579L18.7064 13.3299L20.9484 8.78795C21.827 7.00485 24.373 7.00485 25.2524 8.78745L27.4944 13.3299L32.5074 14.0579C34.4723 14.3451 35.2635 16.7626 33.8374 18.1519L30.2104 21.688L31.0664 26.6799Z" fill="#5E3AED"/>
                        <path d="M2.50935 32.4009C2.39945 32.8333 1.96005 33.0887 1.53735 32.9799C1.10935 32.8709 0.850346 32.4359 0.958346 32.0079C2.31385 26.6668 5.99705 22.352 11.5923 22.2999C12.0373 22.2969 12.3963 22.6509 12.4003 23.0919C12.4043 23.5339 12.0493 23.8959 11.6083 23.8999C7.25135 23.9409 3.85035 27.1189 2.50935 32.4009Z" fill="#5E3AED"/>
                        <path d="M0.881183 19.433C-0.246617 18.5307 -0.238617 16.8207 0.881183 15.927C1.52218 15.416 2.10518 14.832 2.61618 14.192C3.51728 13.0636 5.22998 13.072 6.12218 14.192C6.63318 14.832 7.21718 15.416 7.85718 15.927C8.97968 16.8212 8.98298 18.534 7.85718 19.433C7.21718 19.944 6.63318 20.528 6.12218 21.168C5.22648 22.2902 3.51698 22.2939 2.61618 21.168C2.10518 20.528 1.52218 19.944 0.881183 19.433Z" fill="#5E3AED"/>
                        <path d="M0.0252995 9.19796C-0.0847005 8.76996 0.174299 8.33396 0.6023 8.22496C4.8762 7.13116 9.2876 8.15606 12.5293 11.02C12.8603 11.313 12.8923 11.818 12.5993 12.149C12.3058 12.4814 11.8001 12.5119 11.4703 12.219C8.6123 9.69496 4.7953 8.80396 0.9983 9.77496C0.5703 9.88496 0.134299 9.62596 0.0252995 9.19796Z" fill="#5E3AED"/>
                        <path d="M12.9573 37.3331C12.3173 37.8441 11.7333 38.4281 11.2223 39.0681C10.3266 40.1903 8.61708 40.194 7.71628 39.0681C7.20528 38.4281 6.62228 37.8441 5.98128 37.3331C4.85348 36.4308 4.86148 34.7208 5.98128 33.8271C6.62228 33.3161 7.20528 32.7321 7.71628 32.0921C8.61738 30.9637 10.3301 30.9721 11.2223 32.0921C11.7333 32.7321 12.3173 33.3161 12.9573 33.8271C14.0798 34.7213 14.0831 36.4341 12.9573 37.3331Z" fill="#5E3AED"/>
                        <path d="M1.40039 3.39995C1.40039 2.95795 1.75839 2.59995 2.20039 2.59995H2.80039V1.99995C2.80039 1.55795 3.15839 1.19995 3.60039 1.19995C4.04239 1.19995 4.40039 1.55795 4.40039 1.99995V2.59995H5.00039C5.44239 2.59995 5.80039 2.95795 5.80039 3.39995C5.80039 3.84195 5.44239 4.19995 5.00039 4.19995H4.40039V4.79995C4.40039 5.24195 4.04239 5.59995 3.60039 5.59995C3.15839 5.59995 2.80039 5.24195 2.80039 4.79995V4.19995H2.20039C1.75839 4.19995 1.40039 3.84195 1.40039 3.39995Z" fill="#5E3AED"/>
                        <path d="M11.3322 0.0599469C11.5752 -0.309053 12.0712 -0.411053 12.4402 -0.168053C15.1952 1.64695 17.1272 4.44795 17.8802 7.72095C17.9944 8.21695 17.6196 8.69995 17.0992 8.69995C16.7352 8.69995 16.4062 8.44995 16.3202 8.07895C15.6602 5.20995 13.9702 2.75495 11.5602 1.16795C11.1912 0.924947 11.0892 0.428947 11.3322 0.0599469Z" fill="#5E3AED"/>
                        <path d="M43.8003 17.1V17.7H44.4003C44.8423 17.7 45.2003 18.058 45.2003 18.5C45.2003 18.942 44.8423 19.3 44.4003 19.3H43.8003V19.9C43.8003 20.342 43.4423 20.7 43.0003 20.7C42.5583 20.7 42.2003 20.342 42.2003 19.9V19.3H41.6003C41.1583 19.3 40.8003 18.942 40.8003 18.5C40.8003 18.058 41.1583 17.7 41.6003 17.7H42.2003V17.1C42.2003 16.658 42.5583 16.3 43.0003 16.3C43.4423 16.3 43.8003 16.658 43.8003 17.1Z" fill="#5E3AED"/>
                        <path d="M41.9573 41.733C41.3173 42.244 40.7333 42.828 40.2223 43.468C39.3288 44.5874 37.6189 44.5962 36.7163 43.468C36.2053 42.828 35.6213 42.244 34.9813 41.733C33.8535 40.8307 33.8615 39.1207 34.9813 38.227C35.6213 37.716 36.2053 37.132 36.7163 36.492C37.3891 35.6495 38.5313 35.4307 39.4433 35.87C40.3331 36.2954 40.2696 36.8795 41.9573 38.227C43.0798 39.1212 43.0831 40.834 41.9573 41.733Z" fill="#5E3AED"/>
                        <path d="M46.2573 7.83299C45.6173 8.34399 45.0333 8.92799 44.5223 9.56799C43.6288 10.6875 41.9188 10.6961 41.0163 9.56799C40.5053 8.92799 39.9213 8.34399 39.2813 7.83299C38.1538 6.93099 38.1612 5.22089 39.2813 4.32699C39.9213 3.81599 40.5053 3.23199 41.0163 2.59199C41.6903 1.74799 42.8327 1.53149 43.7433 1.96999C44.6331 2.39549 44.5696 2.97939 46.2573 4.32699C47.3799 5.22139 47.3829 6.93419 46.2573 7.83299Z" fill="#5E3AED"/>
                        <path d="M45.6953 34.512C45.7482 34.9861 45.3759 35.4001 44.8993 35.4001C44.4973 35.4001 44.1503 35.0971 44.1053 34.6881C43.5143 29.358 40.3433 23.954 34.5923 23.9C34.1513 23.896 33.7963 23.534 33.8003 23.092C33.8043 22.653 34.1623 22.3 34.6003 22.3C41.0512 22.3 44.99 28.1515 45.6953 34.512Z" fill="#5E3AED"/>
                        </g>
                        <defs>
                        <clipPath id="clip0_2_832">
                        <rect width="48" height="48" fill="white"/>
                        </clipPath>
                        </defs>
                    </svg>
                </div>
                <div class="settings__main-text">
                    <h2 class="settings__main-title">{{ __('profile.settings.welcome') }}</h2>
                    <p class="settings__main-subtitle">{{ __('profile.settings.start_use') }}</p>
                </div>


            </div>
            <form method="post" action="{{ route('profile.update') }}" class="settings__main-form">
                @csrf
                @method('patch')

                <div class="settings__main-form-block">
                    <div class="settings__main-form__wrapper">
                        <label for="initials"{{ !$user->name ? ' class="label-error"' : '' }}>{{ __('profile.settings.name') }}</label>
                        <input type="text" id="initials" name="name"{{ !$user->name ? ' class="input-error"' : '' }} placeholder="Бандера Степан Андрійович" value="{{ old('name', $user->name) }}"  autofocus autocomplete="name">
                        @error('name')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="settings__main-form__wrapper">
                        <label for="settings-phone"{{ !$user->phone ? ' class="label-error"' : '' }}>{{ __('profile.settings.phone') }}</label>
                        <input type="tel" id="settings-phone" name="phone"{{ !$user->phone ? ' class="input-error"' : '' }} placeholder="+ 38 (063) 000 00 00" value="{{ old('phone', $user->phone) }}" required autocomplete="username">
                        @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="settings__main-form__wrapper">
                        <label for="settings-email"{{ !$user->email ? ' class="label-error"' : '' }}>{{ __('profile.settings.email') }}</label>
                        <input type="email" id="settings-email" name="email"{{ !$user->email ? ' class="input-error"' : '' }} placeholder="test@gmail.com" value="{{ old('email', $user->email) }}"  autofocus autocomplete="name">
                        @error('email')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <span id="emailFeedback">{{ __('profile.settings.email_feedback') }}</span>

                    </div>
                </div>

                <!-- схована розсилка без неї не зберігається -->
                <div class="settings__main-form__wrapper hide">
                    <p class="settings__distribution-text">{{ __('profile.settings.subscription') }}</p>
                    <div class="settings__distribution-switch">
                        <input type="hidden" id="settings-subscribed-hidden" name="subscribed" value="0">
                        <input type="checkbox" id="settings-subscribed" name="subscribed" value="1"
                        @if($user->subscribed || old('subscribed'))
                            checked
                        @endif
                        >
                        <label for="settings-subscribed"></label>
                    </div>
                </div>
                <button type="submit" class="settings__main-form__button button__black">{{ __('profile.settings.save') }}</button>
            </form>
        </div>
        <div class="settings__password" style="display:none;width:0;height:0;">
            <h2 class="settings__password-title">Налаштування паролю</h2>
            <form action="#" class="settings__password-form">
                <div class="settings__password-form__wrapper">
                    <label for="cur-password">Введіть ваш пароль</label>
                    <input type="password" id="cur-password" name="cur-password">
                    <button type="button" class="settings__password-form__open">
                        <img src="{{ asset_versioned('/assets/img/eye-close.svg') }}" alt="eye-close-icon">
                    </button>
                    <button type="button" class="settings__password-form__close">
                        <img src="{{ asset_versioned('/assets/img/eye-open.svg') }}" alt="eye-open-icon">
                    </button>
                </div>
                <div class="settings__password-form__wrapper">
                    <label for="new-password">Введіть новий пароль</label>
                    <input type="password" id="new-password" name="new-password">
                    <button type="button" class="settings__password-form__open">
                        <img src="{{ asset_versioned('/assets/img/eye-close.svg') }}" alt="eye-close-icon">
                    </button>
                    <button type="button" class="settings__password-form__close">
                        <img src="{{ asset_versioned('/assets/img/eye-open.svg') }}" alt="eye-open-icon">
                    </button>
                </div>
                <div class="settings__password-form__wrapper">
                    <label for="rep-password">Підтвердіть новий пароль</label>
                    <input type="password" id="rep-password" name="rep-password">
                    <button type="button" class="settings__password-form__open">
                        <img src="{{ asset_versioned('/assets/img/eye-close.svg') }}" alt="eye-close-icon">
                    </button>
                    <button type="button" class="settings__password-form__close">
                        <img src="{{ asset_versioned('/assets/img/eye-open.svg') }}" alt="eye-open-icon">
                    </button>
                </div>
                <button type="submit" class="settings__password-form__button button__black">Зберегти</button>
            </form>
        </div>
        <div class="settings__distribution" style="display:none;width:0;height:0;">
            <p class="settings__distribution-text">Розсилка по email останніх новин, знижок та акцій</p>
            <div class="settings__distribution-switch">
                <input type="checkbox" id="settings-distribution">
                <label for="settings-distribution"></label>
            </div>
        </div>
    </div>
@endsection
