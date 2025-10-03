<div class="js-cookie-consent cookie-consent">
    <div class="cookie-consent-wrapper">
        <button class="js-cookie-consent-close cookie-consent__close">
            {{-- @lang('cookie-consent::texts.close') --}}
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
                <path d="M21 7L7 21" stroke="#10182F" stroke-width="2.66667" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M7 7L21 21" stroke="#10182F" stroke-width="2.66667" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>
        <span class="cookie-consent__message">
            {!! sprintf($cookie_consent, $locale) !!}
        </span>
        <div class="cookie-btns">
            <button class="js-cookie-consent-agree cookie-consent__agree">
                @lang('cookie-consent::texts.agree')
            </button>

            <button class="js-cookie-consent-decline cookie-consent__decline" onclick="declineCookies()">
                @lang('cookie-consent::texts.decline')
            </button>
        </div>

    </div>
</div>
