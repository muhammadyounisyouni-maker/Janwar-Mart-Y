<?php

return [
    // Keep empty until a merchant account and a provider adapter have passed sandbox tests.
    'provider' => env('PAYMENT_PROVIDER'),
    'merchant_id' => env('PAYMENT_MERCHANT_ID'),
    'api_key' => env('PAYMENT_API_KEY'),
    'api_secret' => env('PAYMENT_API_SECRET'),
    'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),
    'currency' => env('PAYMENT_CURRENCY', 'PKR'),
    'sandbox_verified' => filter_var(env('PAYMENT_SANDBOX_VERIFIED', false), FILTER_VALIDATE_BOOL),
];
