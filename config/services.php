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

    'google_maps' => [
        'key' => env('GOOGLE_MAPS_API_KEY'),
    ],

    // Flight tracking for airport pickups (https://aerodatabox.com).
    // provider: rapidapi | apimarket | direct (a key from aerodatabox.com
    // itself: gateway https://api.aerodatabox.com, header X-Api-Key).
    // base_url / auth_header only override the direct gateway if it moves.
    'aerodatabox' => [
        'key' => env('AERODATABOX_API_KEY'),
        'provider' => env('AERODATABOX_PROVIDER', 'rapidapi'),
        'base_url' => env('AERODATABOX_BASE_URL'),
        'auth_header' => env('AERODATABOX_AUTH_HEADER'),
    ],

];
