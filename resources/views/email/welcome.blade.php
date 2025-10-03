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
            Успішна реєстрація OneTap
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
                                        <td class="main-title">Вітаю👋🏼</td>
                                    </tr>
                                    <tr>
                                        <td height="24" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Ви успішно зареєструвалися на сайті
                                            <a
                                                class="secondary-text"
                                                href="https://onetap.com.ua"
                                                target="blank"
                                                >OneTap.com.ua!</a
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td height="12" width="523"></td>
                                    </tr>
                                    <tr>
                                        <td class="secondary-text">
                                            Ми дуже раді вас бачити серед наших
                                            клієнтів, та сподіваємось, що наш
                                            сервіс допоможе вашому бізнесу вийти
                                            на новий рівень!
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="main-img" align="center">
                                            <img
                                                src="{{ asset_versioned('/assets/img/email-welcome.png') }}"
                                                alt="logo"
                                                style="width: 375; height: auto"
                                            />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="list-title">
                                            Ось декілька порад, з чого почати:
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <ol class="start-list">
                                                <li>
                                                    <span class="bold"
                                                        >Обрати тариф,</span
                                                    >
                                                    який найкраще відповідає
                                                    запиту вашого бізнесу. Від
                                                    сайту до сайту та застосунку
                                                    на iOS та Android. Наші
                                                    тарифи зроблені з думкою про
                                                    вас, щоб ви мали змогу
                                                    обрати саме те, що вам
                                                    потрібно. 💙
                                                </li>
                                                <li>
                                                    <span class="bold"
                                                        >Замовити Telegram
                                                        WebApp.</span
                                                    >
                                                    Такі застосунки зараз
                                                    популяризуються дуже швидко
                                                    серед бізнесу, оскільки
                                                    надають можливість робити
                                                    розсилку прямо в мессенджер,
                                                    при цьому дають експірієнс
                                                    повногоцінного застосунку
                                                    вашим юзерам. Він буде у вас
                                                    вього за 2 дні з моменту
                                                    оплати. Круто? 😎
                                                </li>
                                                <li>
                                                    <span class="bold"
                                                        >Вже маєте сайт? Не
                                                        проблема!</span
                                                    >
                                                    Ми можемо підключити наш
                                                    застосунок до вашого
                                                    існуючого сайту. Всього за
                                                    5-10 днів ваш сайт та
                                                    застосунок гармонійно
                                                    працюватимуть разом ☯️
                                                </li>
                                            </ol>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="list-subtitle bold">
                                            Ви можете обрати будь-яку послугу в
                                            вашому особистому кабінеті, і
                                            продукт буде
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