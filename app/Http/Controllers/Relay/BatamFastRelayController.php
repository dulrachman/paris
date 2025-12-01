<?php

namespace App\Http\Controllers\Relay;

use Illuminate\Http\Request;
use App\Helpers\BatamFastHelper;
use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BatamFastRelayController extends Controller
{

    private $URL;
    
    public function __construct()
    {
        $this->URL = config('batamfast.host');
    }

    public  function getBearerToken()
    {
        $username = config('batamfast.username');
        $password = config('batamfast.password');

        $url = $this->URL . 'oauth2/token';

        $body = [
            'username' => $username,
            'password' => $password,
            'grant_type' => 'password'
        ];

        $token = ApiToken::where('api_name', 'batam fast')->first();

        if (!$token) {
            try {
                $bearerTokenResponse = Http::asForm()->post($url, $body);

                $bearerToken = $bearerTokenResponse->json('access_token');
                $expires = $bearerTokenResponse->json('expires_in');

                $data = [
                    'api_name' => 'batam fast',
                    'token' => $bearerToken,
                    'expires_in' => now()->addSeconds($expires),
                    'created_at' => now()
                ];

                $token = ApiToken::create($data);
            } catch (\Exception $e) {
                Log::info('Relat GET TOKEN Error', [
                    'message' => $e->getMessage()
                ]);
            }
        }

        if ($token->expires_in < now()) {
            try {
                $bearerTokenResponse = Http::asForm()->post($url, $body);

                $bearerToken = $bearerTokenResponse->json('access_token');
                $expires = $bearerTokenResponse->json('expires_in');

                $data = [
                    'api_name' => 'batam fast',
                    'token' => $bearerToken,
                    'expires_in' => now()->addSeconds($expires),
                    'created_at' => now()
                ];

                $token =  ApiToken::create($data);
            } catch (\Exception $e) {
                Log::info('Relat GET TOKEN Error', [
                    'message' => $e->getMessage()
                ]);
            }
        }
        return $token;
    }

    public function relayGet(Request $request)
    {
        try {
            $tokendata = $this->getBearerToken();

            // untuk debuging
            // Log::info('route', [
            //     // 'data' => $this->URL . $request->path
            // ]);
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . $tokendata->token,
            ])->get($this->URL . $request->input('path'), $request->input('body'));
            return response()->json(['message' => 'success', 'data' => $response->json()], 200);
        } catch (\Exception $e) {
            Log::info('Relay Error', [
                'message' => $e->getMessage()
            ]);
        }
    }

    public function relayPost(Request $request)
    {
        try {
            $tokendata = $this->getBearerToken();
            Log::info('lokal to server', [
                'body' => $request->input('body'),
                'path' => $request->input('path')
            ]);

            $data = $request->body;
             Log::info('data body', [
                'body' => $data,
            ]);


            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . $tokendata->token,
            ])->post($this->URL . $request->input('path'), $data);

            Log::info('Response RelayPost', [
                'data' => $response->json()
            ]);
            return response()->json(['message' => 'success', 'data' => $response->json()], 200);
        } catch (\Exception $e) {
            Log::info('Relay Error', [
                'message' => $e->getMessage()
            ]);
        }
    }
}
