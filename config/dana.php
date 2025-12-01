<?php

return [
  'base_url' => env('DANA_BASE_URL'),
  'channel_id' => env('DANA_CHANNEL_ID'),
  'partner_id' =>  env('APP_ENV') == 'local' ? env('DANA_CLIENT_ID') : env('DANA_CLIENT_ID_PROD'),
  'client_id' => env('APP_ENV') == 'local' ? env('DANA_CLIENT_ID') : env('DANA_CLIENT_ID_PROD'),
  'secret_key' =>  env('APP_ENV') == 'local' ? env('DANA_SECRET_KEY') : env('DANA_SECRET_PROD'),
  'merchant_id' => env('APP_ENV') == 'local' ? env('DANA_MERCHANT_ID') : env('DANA_MERCHANT_ID_PROD'),
  'public_key' => env('APP_ENV') == 'local' ? env('DANA_PUBLIC_KEY') : env('DANA_PUBLIC_KEY_PROD'),
  'return_url' => env('DANA_RETURN_URL'),
  'notify_url' => env('DANA_NOTIFY_URL'),
  'origin' => env('DANA_ORIGIN')
];
