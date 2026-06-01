<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WhatsApp Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the WhatsApp number and display settings for your
    | application. These values are used throughout the system to generate
    | links and display contact information.
    |
    */

    'number' => env('WHATSAPP_NUMBER', '5511964900341'),
    'display_number' => env('WHATSAPP_DISPLAY_NUMBER', '(11) 96490-0341'),
    'message_default' => env('WHATSAPP_MESSAGE_DEFAULT', 'Olá! Vim pelo site da Fusion Streaming e gostaria de conhecer os planos de streaming IPTV.'),
];
