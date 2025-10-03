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
            Помилка оплати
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
                                            Хотіли б проінформувати, що якщо ви
                                            все ж не зможете оплатити тариф у
                                            найближчі 10 днів, то ми будемо
                                            вимушені відключити ваш сайт 😨
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Можливо, вам потрібна допомога з
                                            оплатою, або маєте сумніви щодо
                                            продовження співпраці? Якщо так-наш
                                            менеджер допоможе вам з вирішенням
                                            будь-яких питань.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            <span class="semi-bold"
                                                >Що робити, щоб уникнути
                                                відключення?</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Перейдіть у ваш кабінет на сайті
                                            <a href="https://onetap.com.ua/"
                                                >onetap.com.ua</a
                                            >
                                            та натисніть
                                            <span class="semi-bold"
                                                >“Мої проєкти”</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            У списку оберіть ваш проєкт та
                                            натисніть
                                            <span class="semi-bold">
                                                “Сплатити”.</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Якшо вам знадобиться
                                            допомога-напишіть, будь ласка,
                                            менеджеру в особисті повідомлення,
                                            або до нашої служби турботи, і ми
                                            обовʼязково вам допоможемо!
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
                                        <td>
                                            <table
                                                class="second-table"
                                                align="center"
                                                cellpadding="0"
                                                cellspacing="0"
                                                width="523px"
                                            >
                                                <tr>
                                                    <td
                                                        align="center"
                                                        class="img-block-title"
                                                        width="523px"
                                                    >
                                                        Зв’язатися з службою
                                                        підтримки
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="center">
                                                        <a
                                                            href="#"
                                                            class="second-button"
                                                        >
                                                            <img
                                                                src="{{ asset_versioned('/assets/img/email-telegram.png') }}"
                                                                alt=""
                                                                style="
                                                                    vertical-align: middle;
                                                                    margin-right: 10px;
                                                                "
                                                            />
                                                            Telegram
                                                        </a>
                                                        <a
                                                            href="#"
                                                            class="second-button"
                                                            style="
                                                                display: inline-block;
                                                            "
                                                        >
                                                            <img
                                                                src="{{ asset_versioned('/assets/img/email-whatsapp.png') }}"
                                                                alt=""
                                                                style="
                                                                    vertical-align: middle;
                                                                    margin-right: 10px;
                                                                "
                                                            />
                                                            WhatsApp
                                                        </a>
                                                        <a
                                                            href="#"
                                                            class="second-button"
                                                            style="
                                                                display: inline-block;
                                                            "
                                                        >
                                                            <img
                                                                src="{{ asset_versioned('/assets/img/email-viber.png') }}"
                                                                alt=""
                                                                style="
                                                                    vertical-align: middle;
                                                                    margin-right: 10px;
                                                                "
                                                            />
                                                            Viber
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td
                                                        align="center"
                                                        class="second-img"
                                                    >
                                                        <img
                                                            src="{{ asset_versioned('/assets/img/email-no-payment-five-days.png') }}"
                                                            alt="logo"
                                                        />
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td height="24" width="523"></td>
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