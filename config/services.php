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

    'mailgun'  => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    'ses'      => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'google'   => [
        'client_id'     => env('google_client_id'),
        'client_secret' => env('google_client_secret'),
        'redirect'      => 'https://reehana.com/login/google/callback',
    ],
    'facebook' => [
        'client_id'     => env('facebook_client_id'),
        'client_secret' => env('facebook_client_secret'),
        'redirect'      => 'https://reehana.com/login/facebook/callback',
    ],

    'fedex' => [
        'enabled' => env('FEDEX_SHIPPING_ENABLED', false),
        'key' => env('FEDEX_CLIENT_ID'),
        'secret' => env('FEDEX_CLIENT_SECRET'),
        'account_number' => env('FEDEX_ACCOUNT_NUMBER'),
        'base_url' => env('FEDEX_BASE_URL', 'https://apis-sandbox.fedex.com'),
        'document_upload_base_url' => env('FEDEX_DOCUMENT_UPLOAD_BASE_URL', 'https://documentapitest.prod.fedex.com/sandbox'),
        'basic_integrated_visibility_client_id' => env('FEDEX_BASIC_INTEGRATED_VISIBILITY_CLIENT_CLIENT_ID'),
        'basic_integrated_visibility_client_secret' => env('FEDEX_BASIC_INTEGRATED_VISIBILITY_CLIENT_SECRET'),
    ],

    'upayments' => [
        'merchant'   => env('PAYMENT_MERCHANT', ''),
        'username'   => env('PAYMENT_USERNAME', ''),
        'password'   => env('PAYMENT_PASSWORD', ''),
        'base_url'   => env('PAYMENT_URL', 'https://uapi.upayments.com/api/v1/'),
        'api_key'    => env('PAYMENT_API_KEY', ''),
        'hmac_secret'=> env('PAYMENT_HMAC_SECRET_KEY', ''),
    ],
];
