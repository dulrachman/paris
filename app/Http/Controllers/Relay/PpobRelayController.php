<?php

namespace App\Http\Controllers\Relay;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\BossbillerController;

class PpobRelayController extends Controller
{
    private $URL;
    private $AUTHBASICTOKEN;

    public function __construct()
    {
        $this->URL = config('bossbiller.host_api') . 'pp/json.api.php';
        $this->AUTHBASICTOKEN = BossbillerController::getBasicAuthToken();
    }

    public function getDataPpob(Request $request)
    {
        Log::info("data body", [
            'data' => $request->all()
        ]);

        $response = Http::asForm()->timeout(30)->withHeaders([
            'Authorization' => $this->AUTHBASICTOKEN,
        ])->post($this->URL, $request->all());
      
        return response()->json(['message' => 'success','data' => $response->json()],200);
    }
}
