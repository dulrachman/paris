<?php

namespace App\Http\Controllers\Ferry;

use App\Helpers\DanaHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\FerryPassenger;

use App\Models\FerryTransaction;
use App\Models\TouristDestinations;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use App\Http\Controllers\Transaction\DanaController;
use phpDocumentor\Reflection\PseudoTypes\LowercaseString;

class FerryController extends Controller
{

    private $URLGET;
    private $URLPOST;

    public function __construct()
    {
        $this->URLGET = 'https://untuq.com/api/batam-fast/relay-get';
        $this->URLPOST = 'https://untuq.com/api/batam-fast/relay-post';
    }

    public function index()
    {
        $alltour = TouristDestinations::all();
        $body = [
            'path' => 'sectors'
        ];
        $sectorresponse = http::get($this->URLGET, $body);
        $sector = $sectorresponse->json();

        return view('ferry.ferry', [
            'title' => 'Kapal Feri BatamFast',
            'alltour' => $alltour
        ]);
    }




    public function getSectors(Request $request)
    {
        $responseAllSectors = Http::get($this->URLGET, [
            'path' => 'sectors',
            'body' => null
        ]);


        $sectors = $responseAllSectors->json('data');
        $keyword = $request->keyword;

        $filteredSectors = array_filter($sectors, function ($sector) use ($keyword) {
            return strpos(strtolower($sector['name']), strtolower($keyword)) !== false || strpos(strtolower($sector['portDestination']['countryName']), strtolower($keyword)) !== false;
        });

        return response()->json(['message' => 'success', 'data' => array_values($filteredSectors)], 200);
    }

    public function pelayaranTersedia(Request $request)
    {

        $validated = $request->validate([
            'sector-id-pergi' => 'required',
            'tanggal-berangkat' => 'required|date',
            'dewasa' => 'required',
            'anak' => 'required',
            'balita' => 'required',
        ]);

        if ($request['tipe-rute'] == 'pp') {

            if (!$request['tanggal-pulang']) {
                return redirect()->back()->with('notification', 'Harap pilih tanggal pulang terlebih dahulu,anda memilih rute two-way');
            }

            if (!$request['sector-id-pulang']) {
                return redirect()->back()->with('notification', 'Harap pilih rute pulang terlebih dahulu,anda memilih rute two-way');
            }
        }


        $responseAllSectors = Http::get($this->URLGET, [
            'path' => 'sectors',
            'body' => null
        ]);

        $sectors = $responseAllSectors->json('data');

        $idSectorPergi = $request['sector-id-pergi'];
        $sectorPergi = array_values(array_filter($sectors, function ($sector) use ($idSectorPergi) {
            return strpos(strtolower($sector['id']), strtolower($idSectorPergi)) !== false;
        }))[0];

        if ($request['sector-id-pulang'] != null) {
            $idSectorPulang = $request['sector-id-pulang'];
            $sectorPulang = array_values(array_filter($sectors, function ($sector) use ($idSectorPulang) {
                return strpos(strtolower($sector['id']), strtolower($idSectorPulang)) !== false;
            }))[0];
        }


        $body = [
            'departDate' => $request['tanggal-berangkat'],
            'departPortOriginId' => $sectorPergi['portOrigin']['id'],
            'departPortDestinationId' => $sectorPergi['portDestination']['id'],
            'isRoundTrip' => $request['sector-id-pulang'] != null ? 1 : 0,
            'isReturnOpen' => 0,
            'adultQty' => $request->dewasa,
            'childQty' => $request->anak,
            'infantQty' => $request->balita,
        ];

        if ($request['sector-id-pulang']) {
            $body['returnDate'] = $request['tanggal-pulang'];
            $body['returnPortOriginId'] = $sectorPulang['portOrigin']['id'];
            $body['returnPortDestinationId'] = $sectorPulang['portDestination']['id'];
        }


        $responseAvailableTrips =  Http::post($this->URLPOST,  [
            'path' => 'trips/search',
            'body' => $body
        ]);

        $price = $request['tipe-rute'] == 'p' ? 390000 : 740000;

        if ($responseAvailableTrips->failed()) {
            return redirect()->back()->with('notification', 'gagal mencari rute pelayaran,silahkan coba lagi');
        }

        $data = $responseAvailableTrips->json('data');

        if (count($data) == 1) {
            return redirect()->back()->with('notification', $data['message']);
        }



        return view('ferry.available-trips', [
            'title' => 'Pelayaran Tersedia',
            'data' => $data,
            'price' => $price,
            'tanggal' => $request->tanggal,
            'datapencarian' => $validated
        ]);
    }

    public function bookingForm(Request $request)
    {
        $request->validate([
            'depart-trip-id' => 'required'
        ]);



        $isRoundTrip = (bool) $request['isRoundTrip'];

        if ($isRoundTrip) {
            if (!$request['return-trip-id']) return redirect()->back()->with('notification', 'Silahkan pilih kapal rute kembali terlebih dahulu');
        }

        $price =  $request['return-trip-id'] != null ?  740000 : 390000;
        $diskon_persen = 0;

        $potongan = $price * ($diskon_persen / 100);
        $harga_setelah_diskon = $price - $potongan;


        $totalprice = ($request->adultQty *  $harga_setelah_diskon) +  ($request->childQty *  $harga_setelah_diskon) + ($request->infantQty *  $harga_setelah_diskon);






        $dataToDb = [
            'is_round_trip' => $isRoundTrip == true ? 1 : 0,
            'is_return_open' => 0,
            'depart_trip_id' => $request['depart-trip-id'],
            'cabin_class' => 'ECONOMY',
            'adult_qty' => $request->adultQty,
            'child_qty' => $request->childQty,
            'infant_qty' => $request->infantQty,
            'normal_price' => $harga_setelah_diskon,
            'diskon' => $diskon_persen,
            'depart_date' => $request->departDate,
            'depart_port_origin_id' => $request->depart_port_origin_id,
            'depart_port_origin_name' => $request->departPortOriginName,
            'depart_port_destination_id' => $request->depart_port_destination_id,
            'depart_port_destination_name' => $request->departPortDestinationName,
            'total_price' => $totalprice
        ];

        if (Auth::check()) {
            $dataToDb['user_id'] = Auth::id();
        }

        if ($isRoundTrip) {
            $dataToDb['return_trip_id'] = $request['return-trip-id'];
            $dataToDb['return_date'] = $request['returnDate'];
            $dataToDb['return_port_origin_id'] = $request['return_port_origin_id'];
            $dataToDb['return_port_origin_name'] = $request['returnPortOriginName'];
            $dataToDb['return_port_destination_name'] = $request['returnPortDestinationName'];
            $dataToDb['return_port_destination_id'] = $request['return_port_destination_id'];
        }


        $datatransaksi = FerryTransaction::create($dataToDb);


        return redirect('/kapal-feri/form-booking-kapal/' . $datatransaksi->id);
    }

    public function bookingFormView(FerryTransaction $data)
    {

        if (!$data) return redirect('/kapal-feri')->with('notification', 'Data booking kapal tidak ditemukan');
        $urlapinegara = 'https://restcountries.com/v3.1/all?fields=name,cca2';
        $daftarNegara = Http::get($urlapinegara)->json();
        return view('ferry.booking-form', [
            'title' => 'Form Booking Pelayaran',
            'data' => $data,
            'daftarnegara' => $daftarNegara,
        ]);
    }

    public function reserveBooking(Request $request)
    {
        $request->validate([
            'contactname' => 'required|string',
            'contactemail' => 'required|email',
            'trxId' => 'required',
            'contactphone' => 'required|string|max:20',
            'paxs' => 'required',
        ]);

        $datatransaksi = FerryTransaction::where('id', $request->trxId)->first();

        $databooking = [
            'adultQty' => $datatransaksi->adult_qty,
            'childQty' => $datatransaksi->child_qty,
            'infantQty' => $datatransaksi->infant_qty,
            'departTripId' => $datatransaksi->depart_trip_id,
            'cabinClass' => $datatransaksi->cabin_class,
            'departPortOriginId' => $datatransaksi->depart_port_origin_id,
            'departPortDestinationId' => $datatransaksi->depart_port_destination_id,
            'isRoundTrip' => (int) $datatransaksi->is_round_trip ?? 0,
            'isReturnOpen' => (int) $datatransaksi->is_return_open ?? 0,
            'returnTripId' => $datatransaksi->return_trip_id ?? '',
            'returnPortOriginId' => $datatransaksi->return_port_origin_id ?? '',
            'returnPortDestinationId' => $datatransaksi->return_port_destination_id ?? '',
            'paxs' => $request->paxs
        ];


        $datatransaksi['contact_name'] = $request->contactemail;
        $datatransaksi['contact_email'] = $request->contactphone;
        $datatransaksi['contact_phone'] = $request->contactname;
        $datatransaksi->save();

        $reserveBooking =  Http::post($this->URLPOST, [
            'path' => 'booking/reserve',
            'body' => $databooking
        ]);

        Log::info("RESERVE BOOKING FERRY", [
            'REQUEST' => $databooking,
            'RESPONSE' => $reserveBooking->json(),
        ]);


        if ($reserveBooking->failed()) {
            Log::error('Gagal melakukan reservasi', [
                'status' => $reserveBooking->status(),
                'body' => $reserveBooking->body(),
                'headers' => $reserveBooking->headers()
            ]);
            return redirect()->back()->with('notification', 'Gagal melakukan reservasi, silahkan coba lagi');
        }

        if (isset($reserveBooking->json()['data']['message'])) {
            Log::error('Gagal melakukan reservasi', [
                'message' => $reserveBooking->json()['data']['message'],
                'status' => $reserveBooking->status(),
                'body' => $reserveBooking->body(),
                'headers' => $reserveBooking->headers()
            ]);
            return redirect()->back()->with('notification', $reserveBooking->json()['data']['message']);
        }

        if (!isset($reserveBooking->json()['data']['id'])) {
            return redirect()->back()->with('notification', 'Gagal melakukan reservasi, silahkan coba lagi');
        }


        $idReserveBooking = $reserveBooking->json()['data']['id'];

        $datatransaksi->reserve_booking_id = $idReserveBooking;
        $datatransaksi->save();

        FerryPassenger::where('ferry_transaction_id', $datatransaksi->id)->delete();

        $datapenumpang = [];



        foreach ($request->paxs as $pax) {
            $passenger = [
                'id' =>  (string) Str::ulid(),
                'ferry_transaction_id' => $datatransaksi->id,
                'name' => $pax['name'],
                'birth_date' => $pax['birthDate'],
                'nationality_id' => $pax['nationalityId'],
                'nationality_name' => $this->getCountryNameById($pax['nationalityId']),
                'country_residence_id' => $pax['countryResidenceId'],
                'country_residence_name' => $this->getCountryNameById($pax['countryResidenceId']),
                'gender' => $pax['gender'],
                'passport_no' => $pax['passportNo'],
                'passport_place_issue' => $pax['passportPlaceIssue'],
                'passport_country_issue_id' => $pax['passportCountryIssueId'],
                'passport_country_issue_name' => $this->getCountryNameById($pax['passportCountryIssueId']),
                'passport_issue_date' => $pax['passportIssueDate'],
                'passport_expiry_date' => $pax['passportExpiryDate'],
            ];

            array_push($datapenumpang, $passenger);
        }

        FerryPassenger::insert($datapenumpang);

        return redirect('/kapal-feri/validasi-data-booking/' . $datatransaksi->id);
    }

    public function validasiDataBooking(string $id)
    {


        $databooking = FerryTransaction::with('passengers')->where('id', $id)->first();

        return view('ferry.validasi-data', [
            'title' => 'validasi data booking',
            'databooking' => $databooking
        ]);
    }

    public function confirmBooking(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:ferry_transactions,id',
        ]);


        $transaction = FerryTransaction::findOrFail($request->id);


        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Booking Tiket Kapal Feri',
                    "scenario" => "REDIRECT"
                ],
                "envInfo" => [
                    "sourcePlatform" => "IPG",
                    "terminalType" => "SYSTEM"
                ],
                "mcc" => "7372",
            ],
            "amount" => [
                "currency" => "IDR",
                "value" => config('app.env') == 'production' ? ($transaction->total_price . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $transaction->id . '-TKF',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/kapal-feri/bukti-pembayaran/$transaction->id",
                    "type" => "PAY_RETURN",
                    "isDeeplink" => "Y"
                ],
                [
                    "url" => config('dana.notify_url') . "/api/dana-notify-callback",
                    "type" => "NOTIFICATION",
                    "isDeeplink" => "Y"
                ]
            ]
        ];

        $body = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $timestamp = now()->setTimezone('Asia/Jakarta')->toIso8601String();
        $hash = hash('sha256', $body);
        $path = "/v1.0/payment-gateway/payment.htm";
        $data = 'POST:' . $path . ':' . $hash . ':' . $timestamp;
        $privateKey = DanaHelper::getPrivateKey();
        $signature = DanaController::getSignature($data, $privateKey);
        Log::info('HEADER PAYMENT REQUEST (DANA PG)', [
            'header' => [
                'X-PARTNER-ID' =>  config('dana.partner_id'),
                'X-TIMESTAMP' =>  $timestamp,
                'X-EXTERNAL-ID' =>  $randomNumber,
                'X-SIGNATURE' =>  $signature,
                'CHANNEL-ID' =>  config('dana.channel_id'),
                'Content-Type' => 'application/json'
            ]
        ]);
        Log::info('BODY PAYMENT REQUEST (DANA PG)', [
            'body' => $payload
        ]);


        $response = Http::withHeaders([
            'X-PARTNER-ID' =>  config('dana.partner_id'),
            'X-TIMESTAMP' =>  $timestamp,
            'X-EXTERNAL-ID' =>  $randomNumber,
            'X-SIGNATURE' =>  $signature,
            'CHANNEL-ID' =>  config('dana.channel_id'),
            'Content-Type' => 'application/json'
        ])->post((config('app.env') != 'production' ? "https://api.sandbox.dana.id" : "https://api.saas.dana.id") . "/v1.0/payment-gateway/payment.htm", $payload);

        // LOG UAT
        Log::info("RESPONSE REDIRECT URL DANA ", [
            'REDIRECT URL DANA ' => $response->json(),
            'Header' => $response->headers(),
            'body' => $response->body(),
        ]);

        if ($response->successful()) {
            return redirect()->away($response->json('webRedirectUrl'));
        } else {
            Log::error('Gagal melakukan pembayaran', [
                'status' => $response->status(),
                'body' => $response->body(),
                'headers' => $response->headers()
            ]);
            return redirect('/')->with('notification', 'Gagal melakukan pembayaran dengan dana, silahkan coba lagi');
        }
    }

    public function buktiPemabayaran(string $id)
    {
        $datatransaksi = FerryTransaction::with('passengers')->where('id', $id)->first();

        if (!$datatransaksi) {
            return redirect('/')->with('notification', 'Data transaksi tidak ditemukan');
        }

        if ($datatransaksi->status_transaction == 'pending') {
            return redirect('/');
        }

        if ($datatransaksi->status_transaction == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => "Transaksi Kapal Feri gagal",
                'data' => $datatransaksi->reserve_booking_id
            ]);
        }


        if ($datatransaksi->status_transaction == 'paid') {
            try {
                $detailbooking = Http::get($this->URLGET, [
                    'path' => 'booking/' . $datatransaksi->reserve_booking_id,
                    'body' => null
                ])->throw()->json();


                return view('ferry.bukti-pembayaran', [
                    'title' => 'Bukti Pembayaran',
                    'datatransaksi' => $datatransaksi,
                    'databooking' => $detailbooking,
                ]);
            } catch (\Exception $e) {
                Log::info('Error get bukti pebayaran data kapal feri', [
                    'message' => $e->getMessage()
                ]);

                return redirect('/')->with('notification', 'Gagal menampilkan tiket feri,silahkan hubungi admin');
            }
        }
    }
    public function maintenanceView()
    {
        return view('ppob.ppob-pascabayar-detail', [
            'title' => 'Maintenance view',
        ]);
    }


    private function kurs()
    {
        return  [
            'S$' => 11500,
            'MYR' => 4000,
            'IDR' => 1,
        ];
    }

    private function getCountryNameById($id)
    {
        $urlnamanegara = "https://restcountries.com/v3.1/alpha/$id?fields=name";

        $contryResponse = Http::get($urlnamanegara);

        $countryData = $contryResponse->json();

        return $countryData['name']['common'] ?? 'Unknown Country';
    }
}
