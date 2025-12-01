<?php

namespace App\Http\Controllers\Relay;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\BossbillerController;

class PulsaRelayController extends Controller
{
    private $URL;
    private $AUTHBASICTOKEN;
    public function __construct()
    {
        $this->URL = config('bossbiller.host_api') . 'pulsaPrabayar.json.php';
        $this->AUTHBASICTOKEN = BossbillerController::getBasicAuthToken();
    }

    public function relay(Request $request)
    {
        $response = Http::timeout(30)->withHeaders([
            'Authorization' => $this->AUTHBASICTOKEN,
        ])->asForm()->post($this->URL, $request->all());
        return $response;
    }
}
