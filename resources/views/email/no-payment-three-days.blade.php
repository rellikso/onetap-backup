@extends('email.head.head')
@section('content')
<body style="margin: 0; padding: 0">
        <div
            style="
                font-size: 0px;
                font-color: #ffffff;
                opacity: 0;
                visibility: hidden;
                width: 0;
                height: 0;
                display: none;
            "
        >
            Відсутність оплати три дні
        </div>
        <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff">
            <tr>
                <td>
                    <table
                        class="main table-700"
                        cellpadding="0"
                        cellspacing="0"
                        width="700"
                        align="center"
                    >
                        <tr>
                            <td>
                                <img
                                    src="{{ asset_versioned('/assets/img/email-decoration.png') }}"
                                    alt=""
                                    class="email-decoration"
                                />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <table
                                    class="main table-523"
                                    cellpadding="0"
                                    cellspacing="0"
                                    width="523"
                                    align="center"
                                >
                                    <tr>
                                        <td height="65" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td align="center">
                                            <img
                                                src="{{ asset_versioned('/assets/img/email-logo.png') }}"
                                                alt="logo"
                                                style="
                                                    width: 163px;
                                                    height: auto;
                                                "
                                            />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td height="32" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td class="main-title">Вітаємо!</td>
                                    </tr>
                                    <tr>
                                        <td height="24" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td height="12" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            <span class="semi-bold"
                                                >Давайте разом підсумуємо
                                                результати вашого бізнесу за
                                                період використання нашого
                                                сервісу:</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Ваші клієнти зробили
                                            <span class="semi-bold"
                                                >X покупок</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Покупок здійснено на суму:
                                            <span class="bold">Y</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Кількість нових клієнтів:
                                            <span class="semi-bold">Z</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            <span class="semi-bold"
                                                >Як бачите, OneTap-це Must Have
                                                інструмент для вашого
                                                бізнесу.</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            <span class="semi-bold"
                                                >Бачимо, що, на жаль, досі не
                                                оплатили вашу підписку.</span
                                            >
                                            😔Рекомендуємо зробити це якомога
                                            скоріше, щоб наш сервіс і далі
                                            працював на вас та покращував ваші
                                            результати
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            <span class="semi-bold"
                                                >З повагою, ваш OneTap 💜</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td
                                            class="main-button-block"
                                            align="center"
                                        >
                                            <button class="main-button">
                                                <a
                                                    href="https://onetap.com.ua"
                                                    target="blank"
                                                    >Перейти до сплати</a
                                                >
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="main-img" align="center">
                                            <img
                                                src="{{ asset_versioned('/assets/img/email-no-payment-three-days.png') }}"
                                                alt="logo"
                                                style="width: 375; height: auto"
                                            />
                                        </td>
                                    </tr>
                                    <tr class="social-icon">
                                        <td
                                            style="text-align: center"
                                            class="social-icon-list"
                                        >
                                            <img
                                                src="{{ asset_versioned('/assets/img/email-instagram.png') }}"
                                                alt="Instagram"
                                                style="
                                                    width: 24px;
                                                    height: 24px;
                                                    display: inline-block;
                                                "
                                            />
                                            <img
                                                src="{{ asset_versioned('/assets/img/email-tiktok.png') }}"
                                                alt="Tiktok"
                                                style="
                                                    width: 24px;
                                                    height: 24px;
                                                    display: inline-block;
                                                "
                                            />
                                            <img
                                                src="{{ asset_versioned('/assets/img/email-facebook.png') }}"
                                                alt="Facebook"
                                                style="
                                                    width: 24px;
                                                    height: 24px;
                                                    display: inline-block;
                                                "
                                            />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="copyright" align="center">
                                            © 2022 MaxOpen . All rights
                                            reserved.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="footer-description">
                                            Lorem ipsum dolor sit amet,
                                            consectetur adipiscing elit. Sit
                                            nisl, viverra potenti sem vel nam
                                            eros neque. Nulla viverra sit
                                            feugiat volutpat in eros diam quam
                                            sed. Lorem ipsum dolor sit amet,
                                            consectetur adipiscing elit. Sit
                                            nisl, viverra potenti sem vel nam
                                            eros neque. Nulla viverra sit
                                            feugiat volutpat in eros diam quam
                                            sed.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td
                                            style="text-align: center"
                                            class="link-list"
                                        >
                                            <a href="">Privacy policy</a>
                                            <span style="margin: 0 5px">•</span>
                                            <a href="">Terms of service</a>
                                            <span style="margin: 0 5px">•</span>
                                            <a href="">Help center</a>
                                            <span style="margin: 0 5px">•</span>
                                            <a href="">Unsubscribe</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td height="60" width="523"></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
@endsection