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

    'message' => "Получен предварительный заказ от :name.\nКонтактный телефон: :phone.\nТариф: :tariff.\n\n:message\n\nСтатус: :status.",
    'partnership_request_message' => "Получен запрос на партнерство от :name.\nКонтактный телефон: :phone.\nСсылка на ваш сайт/социальную сеть: :url.\n\n:message\n\nСтатус: :status.",
    'process_partnership_request_button_title' => 'Обработать запрос',
    'process_preorder_button_title' => 'Оформить предварительный заказ',
    'no_tariff' => 'Не выбран',
    'balance_exceeded' => 'Средств на балансе TurboSMS недостаточно для осуществления пользователями входа на сайт' . env('APP_URL') . '. Пополните, пожалуйста, баланс.',
    'balance_exceeded_button_title' => 'Пополнить',
    'withdrawal' => "Поступил запрос на вывод средств от пользователя :phone (:name).\n\nСтатус запроса: :status.",
    'withdrawal_button_title' => 'Обработать',
    'no_free_servers_left_phone' => "Закончились свободные серверы для развертывания проектов клиентов.\n\nТелефон: :phone",
    'no_free_servers_left_phone_name' => "Закончились свободные серверы для развертывания проектов клиентов.\n\nТелефон: :phone\nИмя: :name",
    'no_free_servers_left_phone_tariff' => "Закончились свободные серверы для развертывания проектов клиентов.\n\nТелефон: :phone\nТариф: :tariff",
    'no_free_servers_left_phone_name_tariff' => "Закончились свободные серверы для развертывания проектов клиентов.\n\nТелефон: :phone\nИмя: :name\nТариф: :tariff",

];
