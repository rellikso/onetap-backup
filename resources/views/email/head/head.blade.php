<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>HTML Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link
            href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;900&display=swap"
            rel="stylesheet"
        />

        <style>
            @import url("https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;900&display=swap");

            body {
                width: 100% !important;
                -webkit-text-size-adjust: 100%;
                -ms-text-size-adjust: 100%;
                margin: 0;
                padding: 0;
                line-height: 100%;
            }

            [style*="Montserrat"] {
                font-family: "Montserrat", Arial, sans-serif !important;
            }

            img {
                outline: none;
                text-decoration: none;
                border: none;
                -ms-interpolation-mode: bicubic;
                max-width: 100% !important;
                margin: 0;
                padding: 0;
                display: block;
            }

            table td {
                border-collapse: collapse;
            }

            table {
                border-collapse: collapse;
                mso-table-lspace: 0pt;
                mso-table-rspace: 0pt;
            }
            .table-700 {
                position: relative;
            }
            .email-decoration {
                position: absolute;
                top: 0;
                right: 0;
                z-index: 0;
            }
            .main {
                position: relative;
            }
            .main-title {
                font-family: Arial;
                font-size: 16px;
                font-weight: 900;
                line-height: 22px;
            }

            .secondary-text {
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 14px;
                font-weight: 400;
                line-height: 22px;
                padding-bottom: 12px;
            }
            .secondary-text a {
                color: #000000;
            }
            .main-img {
                padding-top: 24px;
                padding-bottom: 24px;
            }
            .main-button-block {
                padding-top: 12px;
            }
            .main-button {
                padding-top: 12px;
                background-color: #000000;
                border-radius: 62px;
                width: 275px;
                padding-top: 14px;
                padding-bottom: 14px;
                padding-right: 24px;
                padding-left: 24px;
            }
            .main-button a {
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 14px;
                font-weight: 600;
                line-height: 18px;
                color: #ffffff;
                text-decoration: none;
            }
            .second-button {
                display: inline-block;
                padding: 6px 17px;
                background-color: #000000;
                color: #ffffff;
                text-decoration: none;
                border-radius: 45px;
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 12px;
                font-weight: 600px;
            }
            .second-button > img {
                display: inline-block;
                vertical-align: middle;
            }
            .img-block-title {
                font-family: Arial, sans-serif;
                font-size: 20px;
                font-weight: 900;
                line-height: 28px;
                padding-top: 10px;
                padding-bottom: 16px;
            }
            .second-img {
                padding-bottom: 10px;
                padding-top: 16px;
            }
            .list-title {
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 14px;
                font-weight: 600;
                line-height: 22px;
                text-align: left;
            }
            .start-list li {
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 14px;
                font-weight: 400;
                line-height: 22px;
                text-align: left;
            }
            .bold {
                font-weight: 900;
            }
            .semi-bold {
                font-weight: 600;
            }
            .second-table {
                border: 1px solid #d4c8d7;
                border-radius: 13px;
                border-top-left-radius: 13px;
                border-top-right-radius: 13px;
                border-bottom-left-radius: 13px;
                border-bottom-right-radius: 13px;
                display: block;
            }
            .start-list {
                margin-top: 0;
                margin-bottom: 0;
                padding-right: 0;
                padding-inline-start: 20px;
                padding-top: 12px;
                padding-bottom: 12px;
            }
            .list-subtitle {
                padding-bottom: 24px;
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 14px;
                font-weight: 600;
                line-height: 22px;
            }
            .social-icon {
                border-top: 1px solid #d9d9d9;
                border-bottom: 1px solid #d9d9d9;
            }
            .social-icon-list {
                padding-top: 24px;
                padding-bottom: 24px;
            }
            .copyright {
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 12px;
                font-weight: 500;
                line-height: 14px;
                padding-top: 24px;
                padding-bottom: 24px;
            }
            .footer-description {
                padding-left: 24px;
                padding-right: 24px;
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 10px;
                font-weight: 400;
                line-height: 12px;
                text-align: center;
                padding-bottom: 8px;
            }
            .link-list a {
                position: relative;
                font-family: "Montserrat", Arial, sans-serif;
                font-size: 10px;
                font-weight: 400;
                line-height: 12px;
                text-align: center;
                color: #000000b2;
                text-decoration: underline;
            }
            .link-list span {
                color: #d9d9d9;
            }
        </style>
    </head>
@yield('content')
    </html>