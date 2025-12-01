<?php

return [
  'api_key' => env('APP_ENV') == 'local' ? env('BOSSBILLER_API_KEY') : env('BOSSBILLER_API_KEY_PROD'),
  'secret_key' => env('APP_ENV') == 'local' ? env('BOSSBILLER_SECRET_KEY') : env('BOSSBILLER_SECRET_KEY_PROD'),
  'jwt_key' => env('BOSSBILLER_JWT_SECRET_KEY'),
  'host_api' => env('BOSSBILLER_HOST_API'),
  'bpjstk' => env('BOSSBILLER_API_BPJSTK'),
];
