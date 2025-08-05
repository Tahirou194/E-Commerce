<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PayDunya Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for PayDunya. You'll need to
    | set these in your .env file.
    |
    */

    'master_key' => env('PAYDUNYA_MASTER_KEY'),
    'public_key' => env('PAYDUNYA_PUBLIC_KEY'),
    'private_key' => env('PAYDUNYA_PRIVATE_KEY'),
    'token' => env('PAYDUNYA_TOKEN'),
    'mode' => env('PAYDUNYA_MODE', 'test'), // 'test' ou 'live'
    'store' => [
        'name' => env('APP_NAME', 'Mon E-commerce'),
        'tagline' => 'Achetez en toute sécurité',
        'postal_address' => '',
        'phone_number' => '',
        'logo_url' => env('APP_URL') . '/images/logo.png',
    ],
    'currency' => 'XOF',
    'return_url' => env('APP_URL') . '/paiement/confirmation',
    'cancel_url' => env('APP_URL') . '/paiement/annulation',
    'callback_url' => env('APP_URL') . '/api/paydunya/webhook',
    'items' => [
        /*
        |--------------------------------------------------------------------------
        | Default Items
        |--------------------------------------------------------------------------
        |
        | These are the default items that will be added to the invoice.
        | You can override these values when creating an invoice.
        |
        */
        'tax' => 0,
        'shipping' => 0,
    ],
];
