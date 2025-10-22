<?php
return [
    'settings' => [
        'social' => [
            'facebook' => [
                'value'    => '',
                'type'     => 'url',
            ],
            'twitter' => [
                'value'    => '',
                'type'     => 'url',
            ],
            'linkedin' => [
                'value'    => '',
                'type'     => 'url',
            ],
            'instagram' => [
                'value'    => '',
                'type'     => 'url',
            ],
            'snapchat' => [
                'value'    => '',
                'type'     => 'url',
            ],
            'tiktok' => [
                'value'    => '',
                'type'     => 'url',
            ],
            'youtube' => [
                'value'    => '',
                'type'     => 'url',
            ],
        ],
        'payment' => [
            'discount' => [
                'value'    => 10,
                'type'     => 'number',
            ],

            'shipping_value_egp' => [
                'value'    => 30,
                'type'     => 'number',
            ],
            'shipping_value_aed' => [
                'value'    => 30,
                'type'     => 'number',
            ]
        ],
        'general' => [
            'website_name' => [
                'value'    => env('APP_NAME', ''),
                'type'     => 'text',
            ],
            'website_about' => [
                'value'    => env('APP_ABOUT', ''),
                'type'     => 'textarea',
            ],
            'website_description' => [
                'value'    => env('APP_DESCRIPTION', ''),
                'type'     => 'textarea',
            ],
            'dashboard_logo' => [
                'value'    => env('DASHBOARD_LOGO', '/logo.png'),
                'type'     => 'file',
            ],
            'website_logo' => [
                'value'    => env('WEBSITE_LOGO', '/logo.png'),
                'type'     => 'file',
            ],
            'website_mobile_logo' => [
                'value'    => env('MOBILE_LOGO', '/logo.png'),
                'type'     => 'file',
            ],
            'favicon' => [
                'value'    => env('FAVICON', '/logo.png'),
                'type'     => 'file',
            ],

            'hosting_end_date' => [
                'value'    => \Carbon\Carbon::now()->addYear()->subMonths(3),
                'type'     => 'date',
            ],
            'standard_date_format' => [
                'value'    => 'd/m/Y',
                'type'     => 'text',
            ],
            'standard_date_time_format' => [
                'value'    => 'd/m/Y H:i',
                'type'     => 'text',
            ],
        ],
        'css' => [
            'css_style' => [
                'value' => '',
                'type' => 'textarea',
            ]
        ],
        'pagination' => [
            'pagination' => [
                'value' => env('PAGINATION', 5),
                'type' => 'number',
            ]
        ],
        'mail' => [
            'no-reply_from' => [
                'value' => env('MAIL_FROM_NAME', ''),
                'type' => 'text',
            ],
            'no-reply_email' => [
                'value' => env('MAIL_FROM_ADDRESS', ''),
                'type' => 'text',
            ],
            'no-reply_smtp_host' => [
                'value' => env('MAIL_HOST', ''),
                'type' => 'text',
            ],
            'no-reply_smtp_user' => [
                'value' => env('MAIL_USERNAME', ''),
                'type' => 'text',
            ],
            'no-reply_smtp_password' => [
                'value' => env('MAIL_PASSWORD', ''),
                'type' => 'text',
            ],
            'no-reply_smtp_port' => [
                'value' => env('MAIL_PORT', ''),
                'type' => 'text',
            ],
        ],
        'notification' => [
            'owner_email' => [
                'value' => env('OWNER_EMAIL', 'hatem_mohamed_elsheref@yahoo.com'),
                'type' => 'email',
            ],
            'sales_email' => [
                'value' => env('SALES_EMAIL', 'hatem_mohamed_elsheref@yahoo.com'),
                'type' => 'email',
            ],
        ],
        'connections' => [
            'slack_webhook_url' => [
                'type' => 'text',
                'value' => env('LOG_SLACK_WEBHOOK_URL', '')
            ],
            'telegram_bot_token' => [
                'type' => 'text',
                'value' => ''
            ],
            'developer_email' => [
                'value' => env('DEVELOPER_EMAIL', ''),
                'type' => 'email',
            ],
        ],
        'seo' => [
            'twitter' => [
                'value'    => '',
                'type'     => 'textarea',
            ],
            'facebook' => [
                'value'    => '',
                'type'     => 'textarea',
            ],
        ],
        'slider' => [
            'has_slider' => [
                'value'    => 1,
                'type'     => 'number',
            ],
        ],
        'location' => [
            'street' => [
                'value'    => '',
                'type'     => 'text',
            ],
            'phone' => [
                'value'    => '',
                'type'     => 'tel',
            ],
            'sales_1' => [
                'value'    => '01040977978',
                'type'     => 'tel',
            ],
            'sales_2' => [
                'value'    => '01007038723',
                'type'     => 'tel',
            ],
            'support' => [
                'value'    => '01029010674',
                'type'     => 'tel',
            ],
            'long' => [
                'value'    => '31.2357E',
                'type'     => 'number',
            ],
            'lat' => [
                'value'    => '30.0444N',
                'type'     => 'number',
            ],
        ]
    ],

    'hidden_categories' => [
        'slider',
        'seo',
    ],

    'hidden_keys' => [
        'tiktok',
        'snapchat',
        'linkedin',
        'website_mobile_logo',
        'developer_email',
        'telegram_bot_token'
    ],

];
