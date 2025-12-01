<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Http;

class BossbillerController extends Controller
{
    public static function getBasicAuthToken()
    {
        $apikey = config('bossbiller.api_key');
        $secretkey = config('bossbiller.secret_key');
        $authToken = base64_encode($apikey . ':' . $secretkey);

        Log::info('data bossbiller', [
            'status' => config('app.env'),
            'apikey' =>  $apikey,
            'secretkey' =>  $secretkey,
        ]);
        return 'Basic ' . $authToken;
    }

   
}
