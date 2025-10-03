<?php


return [

    /*
    |--------------------------------------------------------------------------
    | Telegram bot Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'message' => "Отримано попереднє замовлення від :name.\nКонтактний телефон: :phone.\nТариф: :tariff.\n\n:message\n\nСтатус: :status.",
    'partnership_request_message' => "Отримано запит на партнерство від :name.\nКонтактний телефон: :phone.\nПосилання на ваш сайт/соціальну мережу: :url.\n\n:message\n\nСтатус: :status.",
    'process_partnership_request_button_title' => 'Опрацювати запит',
    'process_preorder_button_title' => 'Оформити попереднє замовлення',
    'no_tariff' => 'Не обрано',
    'balance_exceeded' => 'Коштів на балансі TurboSMS недостатньо для здійснення користувачами входу на сайт ' . env('APP_URL') . '. Поповніть, будь-ласка, баланс.',
    'balance_exceeded_button_title' => 'Поповнити',
    'withdrawal' => "Надійшов запит на вивід коштів від користувача :phone (:name).\n\nСтатус запиту: :status.",
    'withdrawal_button_title' => 'Опрацювати',
    'no_free_servers_left_phone' => "Закінчилися вільні сервери для розгортання проектів клієнтів.\n\nТелефон: :phone",
    'no_free_servers_left_phone_name' => "Закінчилися вільні сервери для розгортання проектів клієнтів.\n\nТелефон: :phone\nІм'я: :name",
    'no_free_servers_left_phone_tariff' => "Закінчилися вільні сервери для розгортання проектів клієнтів.\n\nТелефон: :phone\nТариф: :tariff",
    'no_free_servers_left_phone_name_tariff' => "Закінчилися вільні сервери для розгортання проектів клієнтів.\n\nТелефон: :phone\nІм'я: :name\nТариф: :tariff",

];
