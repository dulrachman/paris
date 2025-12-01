<?php

namespace App\Services\CredentialServices;

use Carbon\Carbon;
use App\Models\ApiToken;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class SindoCredentialService
{

  private $agentCode;
  private $username;
  private $password;
  private $urlLogin;

  public function __construct()
  {
    $this->agentCode = env('SINDO_AGENTCODE');
    $this->username  = env('SINDO_USERNAME');
    $this->password  = env('SINDO_PASSWORD');
    $this->urlLogin  = 'https://api.test.sindoferry.com.sg/agent/Agent/Login';
  }

  public function getBearerToken()
  {
    $token =  ApiToken::where('api_name', 'sindo')->first();
    if (!$token) {
      $token = $this->generateToken();
      return 'Bearer ' . $token->token;
    }
    if (Carbon::parse($token->expires_in) < now()) {
      $token->delete();
      $token =  $this->generateToken();
    }
    return 'Bearer ' . $token->token;
  }


  public function generateToken()
  {
    $payload = [
      'agentCode' => $this->agentCode,
      'username' => $this->username,
      'password' => $this->password,
    ];
    try {
      $responseToken = Http::post($this->urlLogin, $payload);

      if ($responseToken->failed()) {
        Log::info("failed get sindo bearer token", [
          'message' => $responseToken
        ]);
      }

      $bearerTokenData = $responseToken->json('data');

      $token = $bearerTokenData['access_token'];
      $expiredInSeconds = $bearerTokenData['expires_in'];
      $expiredDateTime  = Carbon::now()->addSeconds($expiredInSeconds)->toDateTimeString();

      $dataToDb = [
        'api_name' => 'sindo',
        'token' => $token,
        'expires_in' => $expiredDateTime,
        'created_at' => now()
      ];

      $datatoken  =  ApiToken::create($dataToDb);

      return $datatoken;
    } catch (\Exception $e) {
      Log::info("failed get sindo bearer token", [
        'message' => $e->getMessage()
      ]);
    }
  }
}
