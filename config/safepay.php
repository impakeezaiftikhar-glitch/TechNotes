<?php

return [

    'environment' => env('SAFEPAY_ENV', 'sandbox'),

    'base_url' => env(
        'SAFEPAY_BASE_URL',
        'https://sandbox.api.getsafepay.com'
    ),
    

    'public_key' => env('SAFEPAY_PUBLIC_KEY'),

    'secret_key' => env('SAFEPAY_SECRET_KEY'),

    'webhook_secret' => env('SAFEPAY_WEBHOOK_SECRET'),

];
