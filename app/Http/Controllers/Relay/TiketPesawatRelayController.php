<?php

namespace App\Http\Controllers\Relay;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\BossbillerController;

class TiketPesawatRelayController extends Controller
{
    private $URL;
    private $AUTHBASICTOKEN;
    private $LOKALAUTHBASICTOKEN;

    public function __construct()
    {
        $this->URL = config('bossbiller.host_api') . 'api.pesawat.php';
        $this->AUTHBASICTOKEN =  BossbillerController::getBasicAuthToken();
       
    }

    public function getDataPesawat(Request $request)
    {
        $response = Http::timeout(30)->withHeaders([
            'Authorization' => $this->AUTHBASICTOKEN,
        ])->post($this->URL, $request->all());
        return $response;
    }

    public function getDataPesawatLokal(Request $request)
    {
        $response = Http::timeout(30)->withHeaders([
            'Authorization' => $this->LOKALAUTHBASICTOKEN,
        ])->post($this->URL, $request->all());
        return $response;
    }
}
