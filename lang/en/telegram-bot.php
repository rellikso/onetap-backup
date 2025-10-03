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

    'message' => "Preorder is received from :name.\nContact phone number: :phone.\nTariff: :tariff.\n\n:message\n\nStatus: :status.",
    'partnership_request_message' => "Partnership request is received from :name.\nContact phone number: :phone.\nLink to your website/social network: :url.\n\n:message\n\nStatus: :status.",
    'process_partnership_request_button_title' => 'Process request',
    'process_preorder_button_title' => 'Process pre-order',
    'no_tariff' => 'Not selected',
    'balance_exceeded' => 'There is not enough money on the TurboSMS balance for users to log in to the site ' . env('APP_URL') . '. Please top up your balance.',
    'balance_exceeded_button_title' => 'Top up',
    'withdrawal' => "A withdrawal request has been received from user :phone (:name).\n\nRequest status: :status.",
    'withdrawal_button_title' => 'Process',
    'no_free_servers_left_phone' => "There are no free servers left for deploying customer projects.\n\nPhone: :phone",
    'no_free_servers_left_phone_name' => "There are no free servers left for deploying customer projects.\n\nPhone: :phone\nName: :name",
    'no_free_servers_left_phone_tariff' => "There are no free servers left for deploying customer projects.\n\nPhone: :phone\nTariff: :tariff",
    'no_free_servers_left_phone_name_tariff' => "There are no free servers left for deploying customer projects.\n\nPhone: :phone\nName: :name\nTariff: :tariff",

];
