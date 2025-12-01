<?php


namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class BatamFastHelper
{

  public static function getBearerToken()
  {
    $host_url = config('batamfast.host');
    $username = config('batamfast.username');
    $password = config('batamfast.password');

    $url = $host_url . '/oauth2/token';
   
    $body = [
      'username' => $username,
      'password' => $password,
      'grant_type' => 'password'
    ];

    $bearerToken = Http::post($url, $body);

    Log::info("bearer token response",[
      'response' => $bearerToken->json()
    ]);
    return $bearerToken->json();
  }
}
