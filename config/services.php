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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'lirascope' => [
        'endpoint' => env('LIRASCOPE_API_ENDPOINT', 'https://lirascope.syria-cloud.sy/api/v1/rates/latest'),
        'api_key' => env('LIRASCOPE_API_KEY'),
        'api_secret' => env('LIRASCOPE_API_SECRET'),
        'user_agent' => env('LIRASCOPE_USER_AGENT', 'PhotographyPortfolio/1.0 (Laravel)'),
        'connect_timeout' => (int) env('LIRASCOPE_CONNECT_TIMEOUT', 5),
        'timeout' => (int) env('LIRASCOPE_TIMEOUT', 10),
        'retries' => (int) env('LIRASCOPE_RETRIES', 2),
        'retry_sleep_ms' => (int) env('LIRASCOPE_RETRY_SLEEP_MS', 400),
        'verify_ssl' => filter_var(env('LIRASCOPE_VERIFY_SSL', true), FILTER_VALIDATE_BOOL),
        // Guardrail bounds for NEW SYP per 1 USD (prevents zero/negative and accidental Old-SYP values)
        'min_rate' => (float) env('LIRASCOPE_MIN_RATE', 1),
        'max_rate' => (float) env('LIRASCOPE_MAX_RATE', 10000),
        'refresh_cooldown_seconds' => (int) env('EXCHANGE_RATE_REFRESH_COOLDOWN', 15),
    ],

];
