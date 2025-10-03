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
            Тариф закінчеться через 5 днів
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
                                    src="{{asset_versioned('/assets/img/email-decoration.png')}}"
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
                                                src="{{asset_versioned('/assets/img/email-logo.png')}}"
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
                                        <td class="main-title">Вітаю👋🏼</td>
                                    </tr>
                                    <tr>
                                        <td height="24" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td height="12" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Інформуємо вас, що термін дії вашого
                                            тарифного плану
                                            <span class="bold"
                                                >*назва тарифу*</span
                                            >
                                            закінчиться через 5 днів. 🔎
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Зручно можна внести платіж через
                                            особистий кабінет, в розділі

                                            <span class="bold"
                                                >“Мої проєкти”>”Сплатити”</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Також,
                                            <span class="bold"
                                                >[тут дата списання]</span
                                            >
                                            з підвʼязаної картки буде списано
                                            <span class="bold"
                                                >[цена тарифа].</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Будь ласка, перевірте актуальність
                                            поточного основного методу оплати в
                                            вашому кабінету, в розділі
                                            <span class="bold"
                                                >“Платіжна інформація”.</span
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
                                                src="{{asset_versioned('/assets/img/email-expired.png')}}"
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
                                                src="{{asset_versioned('/assets/img/email-instagram.png')}}"
                                                alt="Instagram"
                                                style="
                                                    width: 24px;
                                                    height: 24px;
                                                    display: inline-block;
                                                "
                                            />
                                            <img
                                                src="{{asset_versioned('/assets/img/email-tiktok.png')}}"
                                                alt="Tiktok"
                                                style="
                                                    width: 24px;
                                                    height: 24px;
                                                    display: inline-block;
                                                "
                                            />
                                            <img
                                                src="{{asset_versioned('/assets/img/email-facebook.png')}}"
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