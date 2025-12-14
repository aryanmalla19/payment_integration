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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'payment' => [
        'khalti' => [
            'url' => env('KHALTI_API_URL', 'https://dev.khalti.com/api/v2/'),
            'key' => env('KHALTI_API_KEY'),
        ],
        'esewa' => [
            'url' => env('ESEWA_API_URL', 'https://rc-epay.esewa.com.np/api/epay/'),
            'code' => env('ESEWA_PRODUCT_CODE', 'EPAYTEST'),
            'key' => env('ESEWA_API_KEY'),
        ],
        'connectips' => [
            'url' => env('CONNECTIPS_API_URL', 'https://uat.connectips.com/api/'),
            'merchantId' => env('CONNECTIPS_MERCHANT_ID'),
            'appId' => env('CONNECTIPS_APP_ID'),
            'appName' => env('CONNECTIPS_APP_NAME'),
            'privateKeyPath' => env('CONNECTIPS_PRIVATE_KEY_PATH'),
            'password' => env('CONNECTIPS_MERCHANT_PASSWORD'),
        ],
    ],

];
