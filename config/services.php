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

    'selective_pay' => [
        'require_hmac' => env('SELECTIVE_PAY_REQUIRE_HMAC', true),
        'admin_key'    => env('SELECTIVE_PAY_ADMIN_KEY'),
        'admin_ips'    => array_filter(explode(',', (string) env('SELECTIVE_PAY_ADMIN_IPS', ''))),
    ],
    'valor' => [
        'mock'           => env('VALOR_MOCK', true),
        'base_url'       => env('VALOR_BASE_URL'),
        'app_id'         => env('VALOR_APP_ID'),
        'app_key'        => env('VALOR_APP_KEY'),
        'epi'            => env('VALOR_EPI'),
        'webhook_secret' => env('VALOR_WEBHOOK_SECRET'),
    ],

];
