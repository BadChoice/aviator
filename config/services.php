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

    'app_store_connect' => [
        'issuer_id' => env('ASC_ISSUER_ID'),
        'key_id' => env('ASC_KEY_ID'),
        'private_key' => resource_path('appstore/'.env('ASC_PRIVATE_KEY')), // PEM contents or path managed by secrets
        'vendor_id' => env('ASC_VENDOR_ID'),
        'base_url' => env('ASC_BASE_URL', 'https://api.appstoreconnect.apple.com'),
    ],

    'steamworks' => [
        // Financial API Group key, created in Steamworks under Manage Groups.
        'financial_api_key' => env('STEAMWORKS_FINANCIAL_API_KEY'),
        'base_url' => env('STEAMWORKS_FINANCIAL_BASE_URL', 'https://partner.steam-api.com'),
        // Optional publisher key associated with the app; it raises the reviews API rate limit.
        'web_api_key' => env('STEAMWORKS_WEB_API_KEY'),
        'app_id' => env('STEAMWORKS_APP_ID'),
        'reviews_base_url' => env('STEAMWORKS_REVIEWS_BASE_URL', 'https://api.steampowered.com'),
    ],

    'daily_stats' => [
        'recipients' => env('DAILY_STATS_RECIPIENTS', ''),
    ],

    'apple_ads' => [
        'client_id' => env('APPLE_ADS_CLIENT_ID'),
        'team_id' => env('APPLE_ADS_TEAM_ID'),
        'key_id' => env('APPLE_ADS_KEY_ID'),
        // Keep this outside the repository. It can be an absolute path or a
        // path relative to the application root.
        'private_key' => env('APPLE_ADS_PRIVATE_KEY'),
        'org_id' => env('APPLE_ADS_ORG_ID'), // Legacy v5 only.
        // JSON maps keyed by a stable local alias, e.g. {"tmr":"19821691"}.
        'organizations' => json_decode((string) env('APPLE_ADS_ORGANIZATIONS', '{}'), true) ?: [],
        'ad_account_id' => env('APPLE_ADS_AD_ACCOUNT_ID'),
        // JSON maps keyed by the same alias, e.g. {"tmr":"123456789"}.
        'ad_accounts' => json_decode((string) env('APPLE_ADS_AD_ACCOUNTS', '{}'), true) ?: [],
        'api_version' => env('APPLE_ADS_API_VERSION', 'platform'),
        'currency' => env('APPLE_ADS_CURRENCY', 'USD'),
        'base_url' => env('APPLE_ADS_BASE_URL', 'https://api.ads.apple.com/v1'),
        'token_url' => env('APPLE_ADS_TOKEN_URL', 'https://appleid.apple.com/auth/oauth2/token'),
        'access_token' => env('APPLE_ADS_ACCESS_TOKEN'),
    ],

    'fixer' => [
        'key' => env('FIXER_API_KEY'),
        'base_url' => env('FIXER_BASE_URL', 'https://data.fixer.io/api'),
        // Note: Free plans may use EUR as base. We'll compute cross rates accordingly.
    ],

];
