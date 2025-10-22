<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'gateways' => [
        'paymob' => [
            'url'    => env('PAYMENT_PAYMOB_BASE_URL'),
            'id'     => env('PAYMENT_PAYMOB_INTEGRATION_ID'),
            'iframe' => env('PAYMENT_PAYMOB_IFRAME_ID'),
            'key'    => env('PAYMENT_PAYMOB_API_KEY'),
            'webhook_secret' => env('PAYMENT_PAYMOB_WEBHOOK_SECRET'),

            'default_version' => env('PAYMENT_PAYMOB_INTEGRATION_VERSION', 'v1'),

            'versions' => [
                'v1' => [
                    'url'             => env('PAYMENT_PAYMOB_BASE_URL'),
                    'key'         => env('NEW_PAYMENT_PAYMOB_API_KEY'),
                    'secret'      => env('NEW_PAYMENT_PAYMOB_SECRET_KEY'),
                    'public_key'  => env('NEW_PAYMENT_PAYMOB_PUBLIC_KEY'),
                    'integration_id'  => env('NEW_PAYMENT_PAYMOB_INTEGRATION_ID'),
                    'webhook'         => env('NEW_PAYMENT_PAYMOB_WEBHOOK_SECRET'),
                ]
            ]
        ],
    ],

    'recaptcha' => [
        'key' => env('GOOGLE_RECAPTCHA_PUBLIC_KEY'),
        'secret' => env('GOOGLE_RECAPTCHA_SECRET_KEY'),
    ],

    'currency' => [
        'apikey' => env('CURRENCY_APIKEY'),
    ]
];
