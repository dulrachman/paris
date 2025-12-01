<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Midtrans\Transaction;
use Illuminate\Http\Request;
use App\Models\TrainTransaction;
use App\Models\TouristDestinations;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\BossbillerController;
use App\Http\Controllers\Transaction\DanaController;

class KeretaApiController extends Controller
{
    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/kereta-api/relay';
    }

    public function index()
    {
        $alltour = TouristDestinations::all();
        return view('kereta-api.kereta-api', [
            'title' => 'Kereta Api',
            'alltour' => $alltour
        ]);
    }

    public function keretaTersedia(Request $request)
    {
        $request->validate([
            'dewasa' => 'required',
            'anak' => 'required',
            'balita' => 'required',
            'stasiun_asal' => 'required',
            'stasiun_tujuan' => 'required',
            'tanggal' => 'required',
        ]);


        try {

            $body = [
                'func' => 'get_schedule',
                "org" => $request['stasiun_asal'],
                "des" => $request['stasiun_tujuan'],
                "date" => Carbon::parse($request['tanggal'])->format('Y-m-d')
            ];


            $response = Http::timeout(30)->post($this->URL, $body);
            // LOG UAT
            Log::info("RESPONSE KERETA TERSEDIA", [
                'RESPONSE' => $response->json()
            ]);

            if ($response->json('code') == null) {
                return redirect('/kereta-api')->with('notification', $response->json('message'));
            }



            $dataresponse = $response->json();


            if (!$response->successful()) {
                dd([
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
            $alltour = TouristDestinations::all();

            $jumlahpenumpang = [
                'dewasa' => (int) $request->dewasa,
                'anak' => (int) $request->anak,
                'balita' => (int) $request->balita,
            ];

            $data = array_values(array_filter($dataresponse['payload'], function ($data) use ($jumlahpenumpang) {

                return ($data['availability'] != '0' &&  $data['availability'] > ($jumlahpenumpang['dewasa'] +  $jumlahpenumpang['anak'] + $jumlahpenumpang['balita'])) || $data['availability'] == 'tersedia';
            }));



            return view('kereta-api.kereta-api-list-keberangkatan', [
                'body' => $body,
                'title' => 'Kereta Api Tersedia',
                'alltrain' => $data,
                'alltour' => $alltour,
                'jumlahpenumpang' => $jumlahpenumpang
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function formBooking(Request $request)
    {

        $data =  $request->validate([
            'fareid' => 'required',
            'dewasa' => 'required',
            'anak' => 'required',
            'balita' => 'required',
            'departdatetime' => 'required',
            'arrivaldatetime' => 'required',
            'stasiunorgcode' => 'required',
            'stasiundestcode' => 'required',
            'noka' => 'required',
            'subclass' => 'required',
            'amount' => 'required',
            'trainname' => 'required',
        ]);


        return view('kereta-api.kereta-api-form-booking', [
            'title' => 'Form Booking',
            'id_keberangkatan' => $request->id_keberangkatan,
            'data' => $data
        ]);
    }
    public function validasiData()
    {
        return view('kereta-api.kereta-api-validasi-data', [
            'title' => 'Validasi Data'
        ]);
    }


    public function getDataStasiun(Request $request)
    {
        try {
            $body = [
                'func' => 'get_station_list'
            ];

            $response = Http::timeout(30)->post($this->URL, $body);

            $stations = $response->json()['payload'] ?? [];
            $keyword = strtolower($request->input('keyword'));
            $dataTerfilter = array_filter($stations, function ($item) use ($keyword) {
                return strpos(strtolower($item['stationname']), $keyword) !== false
                    || strpos(strtolower($item['cityname']), $keyword) !== false
                    || strpos(strtolower($item['stationcode']), $keyword) !== false;
            });

            $data = array_values($dataTerfilter);
            // LOG UAT
            // Log::info("RESPONSE GET STASIUN", [
            //     'STASIUN' => $response->json()
            // ]);

            return  response()->json(['message' => 'success', 'data' => $data], 200);
        } catch (\Exception $e) {
            Log::error("Erorr", [
                'message' => $e->getMessage(),
                'sc' => $e->getCode()
            ]);
        }
    }

    public function createBooking(Request $request)
    {

        $request->validate([
            'dewasa' => 'required',
            'anak' => 'required',
            'balita' => 'required',
            'customername' => 'required',
            'customerphone' => 'required',
            'customeremail' => 'required',
            'fareid' => 'required',
        ]);
        $datatobook = [
            'func' => 'booking',
            'fareid' => $request->fareid,
            'customername' => $request->customername,
            'customerphone' => $request->customerphone,
            'customeremail' => $request->customeremail,
            'paxes' => []
        ];
        $dewasa = $request->dewasa;
        $anak = $request->anak;
        $balita = $request->balita;

        if ($dewasa > 0) {
            for ($i = 0; $i < $dewasa; $i++) {
                $ktp = array_values($request['ktp']['dewasa']);
                $nama = array_values($request['nama']['dewasa']);
                $tanggallahir = array_values($request['tanggal_lahir']['dewasa']);
                $passengerType = array_values($request['passengerType']['dewasa']);
                $data = [
                    'idnumber' => $ktp[$i],
                    'name' => $nama[$i],
                    'passengertype' => $passengerType[$i],
                    'birthdate' => Carbon::parse($tanggallahir[$i])->format('Y-m-d'),
                ];
                array_push($datatobook['paxes'], $data);
            }
        }
        if ($anak > 0) {
            for ($i = 0; $i < $anak; $i++) {
                $ktp = array_values($request['ktp']['anak']);
                $nama = array_values($request['nama']['anak']);
                $tanggallahir = array_values($request['tanggal_lahir']['anak']);
                $passengerType = array_values($request['passengerType']['anak']);
                $data = [
                    'idnumber' => $ktp[$i],
                    'name' => $nama[$i],
                    'passengertype' => $passengerType[$i],
                    'birthdate' => Carbon::parse($tanggallahir[$i])->format('Y-m-d'),
                ];
                array_push($datatobook['paxes'], $data);
            }
        }
        if ($balita > 0) {
            for ($i = 0; $i < $balita; $i++) {
                $ktp = array_values($request['ktp']['balita']);
                $nama = array_values($request['nama']['balita']);
                $tanggallahir = array_values($request['tanggal_lahir']['balita']);
                $passengerType = array_values($request['passengerType']['balita']);
                $data = [
                    'idnumber' => $ktp[$i],
                    'name' => $nama[$i],
                    'passengertype' => $passengerType[$i],
                    'birthdate' =>  Carbon::parse($tanggallahir[$i])->format('Y-m-d'),
                ];
                array_push($datatobook['paxes'], $data);
            }
        }

        try {
            $response = Http::timeout(30)->post($this->URL, $datatobook);
            // LOG UAT
            Log::info("RESPONSE POST BOOKING", [
                'BOOKING' => $response->json()
            ]);

            if ($response->failed()) {
                return redirect()->back()->with('notification', 'Gagal melakukan booking, silahkan coba lagi');
            }

            if ($response->json('code') != '00') {
                return redirect()->back()->with('notification', $response->json('message'));
            }



            $traintransaction = $response->json('payload');
            $traintransactiondata = [
                'bookingcode' => $traintransaction['bookingcode'],
                'stationorigincode' => $traintransaction['stasiunorigincode'],
                'stationdestinationcode' => $traintransaction['stasiundestcode'],
                'stasiun_origin_name' => $traintransaction['stasiunoriginname'],
                'stasiun_dest_name' => $traintransaction['stasiundestname'],
                'departdate' => $traintransaction['departdate'],
                'customername' => $traintransaction['customerdetail']['customername'],
                'customerphone' => $traintransaction['customerdetail']['phone'],
                'customeremail' => $traintransaction['customerdetail']['email'],
                'totalamount' => $traintransaction['totalamount'],
                'created_at' => now()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ];
            if (Auth::check()) {
                $traintransactiondata['user_id'] = Auth::user()->id;
            }
            TrainTransaction::create($traintransactiondata);

            return redirect('/kereta-api/verifikasi-data-booking/' . $traintransactiondata['bookingcode']);
            // return view('kereta-api.kereta-api-validasi-data', [
            //     'title' => 'Verifikasi Data',
            //     'data' => $response->json('payload')
            // ]);
        } catch (\Exception $e) {
            Log::error('Gagal Melakukkan Book', [
                'Message' => $e->getMessage()
            ]);
        }
    }

    public function bayarBooking(string $bookingcode)
    {

        $response = Http::post($this->URL, [
            'func' => 'get_information_book',
            'bookingcode' => $bookingcode
        ]);

        // LOG UAT
        Log::info("RESPONSE INFO BOOKING", [
            'INFO BOOKING' => $response->json()
        ]);

        $privateKeylocal = <<<EOD
                -----BEGIN RSA PRIVATE KEY-----
                MIIEogIBAAKCAQEAhPaNeWB6pirUdnfj07piV6jWEYXyLnWfDwXHzbYGjS1Amv7A
                f/AAryFVAtcppToXWfKls0iuyRwXq4tuImvTmwbwz0tUqogqWab6FxlWVh/H/G+P
                /ASG2XNNK4Kn2eEwdVG0aMzjVJQqMpnq/HvkbNwKGs+WpCEf/C5oAiUihrxLyfk4
                4f+GZqOt716BkC1+zVYlE/gvl+wuKiuiWnNru2wZ6u8dVWET7p/UyQ/CiJwbMl/f
                d9ZbZhY1sBMTAbaldCIeYQqkGe1u9xNhCdgeatY850oIdg3vZAcJdgAcgov90mrM
                vduCMyNGXtR1i3ytVazHjTr45D4Zv4vtHg0eMQIDAQABAoIBAC5P3kkXpMC6DFTT
                P4Sg194mjaF+4TLzfxpxbf2l2DRWPbl+4DfvtZ1KY9zgar4FNNr8nGCNAWxFH619
                nDfbDNJjoX7igzP+x5mAgn2HMr4+xZ6UkTc7sGiPM6LjGGnYeNN0SP1z1/6+uM/1
                MpcM5CxSnCZohdTXQNfKpimRG6yH6CNOHnamjcrncLy/Wwh6NInFRmHYV6wTAOK0
                6wNB9/Z/IYdqwXhBuL9SKGLGG3G+C82j8R1qmbrpKYlRKixyzmjO523H97RTO+GJ
                3kNC3fxnuJSgk7MOHETr0ghxBVvMUaBn27Y1BWD5pWDYujfyd8KoqwIdiikFLBFa
                DZRjFgECgYEA4xiTnUsjNQsJ2G2BnmN08cAOnWLZtylTbyBYOZuzBFtbGvzJpmn7
                MZycxZMi79qrF/qYAiRCvdDQv5VkC+yzAEsKlMe6C2CzPIOd9ab3ON+eozKkzi1Y
                6WJPKVfdw4McQ3GvqamKj4pbFLFhA94tRnX4JkZlG2T2O4jSj5sFeBECgYEAleLc
                yjkVFQRhgZLdCSCeEpvsI5ZaN4+d3FLNesyI5jtTYDk/pCBOpaAc4RADeXHv1DKi
                0Ep2UiWNAbY2uJr2ws43CYSvtwipkZ9M0vytOjOCdZQzAzk4vM6zgJCUmy2lHexl
                AZGfPjPBYflft2zoOqQsNK+y4hmmCaGtnOpSZCECgYB61htadH8JvPvJVopLGy7x
                aNo+5W4wNalMrakrF/3/+E5STbPhUOgvkK/36rt2E8iCAulgFy8Gr0GKr4rbLGAy
                Y2TIzzPh3Z91txek/XgyCjsruUQNxdeW/bcl/MIWc//At2i2E9+//q1/huacCfxh
                ZYQhZ+hepgDOeRaz2L1fkQKBgEdxWRgy2S+pZOikHiNpnq70DzxvQBVXqUEJXtP3
                hhFnmbg10XXjyFj91oYYYe+TNWOJtz1dIMTLDUkRl0eq5Y+5R1aMHk06HclBixbO
                RauGPdrZhu80aSzlwX24bH0C5r86nHKA/MxjUvvmJ4+Ao7i/5CpAzR0kaJYSsHQo
                5JjBAoGAE9A2CskqZ7h2ZZ8vTzpJwMRQQigJwO34P8lNxaUrgvcDOuTPeiZpKhkP
                Er0TVt6cIYYveqni+EsBisWxoruGxU0DB0IrWX8kazZEYvlDUA1LAFcbse1abnZ/
                jIgWmwDvEmZ7DxoyYUPPuOGYdJgZmdPBCUSYX7Wt/Dj/Qsh6e3s=
                -----END RSA PRIVATE KEY-----
                EOD;


        $privatekeyProd = <<<EOD
        -----BEGIN PRIVATE KEY-----
        MIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQDDBJ26cwZGvqRk
        P0NkWGGxHtzxSq9w+GeHw8xAVK9HYNRdq0Ksk1Cz9gdNBOTCoEhZM83/NxUicvj4
        gg1OvG//4myh9P9qMqX/JsZsih6wQTK1a4dV7wThpShVjfZV8WvCkwguFaBq2dmJ
        laIl6ok4QG6v5mNJDlyTewCruEfgTovtR6YKG6DsRhbIpYsy2lldfCSYcBnRwCjR
        irjWOPNk9nu29f26RaL64Mbe9o4JCVYZx1rJjjx5kWiv1mBxJJ6iR1t6VhUizi87
        q9v6uOz6QwY/aWar2wujYfqHK9xRxmqBrkB7ZpByH+m5t4boRLCZRGJ3E/6hsNy0
        RfTX/zTNAgMBAAECggEAAlovZtzVUgwhon3q265/OyoyowxyEkxEv2v6rjn3RUaj
        OSAENV2vhwQsMV8iPUC+rqjDztTEwf4eB61V6MG4Hh+GjOuOGyNSQkIe+Zcu6JRY
        vrx1zPENn4Uk9+c29fFsCdRJMHkdTryi9Zhi9M8f6ZhJXYDLaMmuDy9YIjoeT9PN
        UGAQ6iionECIuD46MChXcJiokbhlYf+qriJXYeokBle0lq3lUAJcKxDnaUGbbycI
        c7HktFGqllGOcjId//BEAJWs+L2l+xsURH/9tjpXj17wk2p6gsTib/Meb39BsagH
        J23t4D4XfE6TjYcoCgSH/VxB0MfXlY7rqMQ3HC6NNwKBgQDup+1E9Pt6PGvtx3oi
        Oc0VxXInAn7Y5sYcawLrnaPmtwcJfdtF/IeGt+TNFw6pgLlEBT/TzNlE7TMb47SE
        eULbgDLYZN+7Qc0+QxMe+BI2E+JrxqgLv3LODU8XupSXUr7Xr7esk2iisKwxBUZW
        O1oxvVsQ784020FgTJ/LDmOlswKBgQDRMNPjrnFZZc6CyDCdJjf66SFqb+bbbSWM
        ONx7XfqYQydU8850aXyi1+4Ox2oEWOFIFq87I3LFW2vQ2EGIZedJambpm6hQPkB0
        wCnqHazGNrDvND6LlQC0fcRj+d33yYXvSrsNndd6qU4zaJgxGta9Eo+32fbQSMgm
        M4zxeMF7fwKBgQDLpHsv5iNX8IrgAODUp6G6PBrl8pkul+zgfuelCYS7792PWddr
        Zsp2SCByaIRYWsC7rAcEwb17tTNxTuHQUHCeQEwiniDS9pkd0bpVKLTRdDI2aPMn
        4xshe/XLd6gnX7H89bGzDq2wdTTZN3kHR+n0m3FDiHzaWWT1uSx45jRdRQKBgQCF
        xXiqT2IyrdTKcyQLSmZf8Hcq7lYtmXV6Xt43kdhvR/o97A7pCI/oPrcAAmt8Ti36
        AG+cHMYHCLhAfBokFC48F2uqFZ0jezuSrVPgX4ud0VmCDeG1NtqVkRtmZ2GXU+pv
        JFXLllU2HlBgtZElTalmjRkUk7Cubux26V5HCFaKFwKBgCzt6b2WikJS6+S61L3c
        3RLhlifMHCZPxcaSga3PpGhPuf4KIL2ijMAnxrg9uVftzZdPhoyUD5zDmTFqUA0v
        B6mz1qwOqr8uNS1RxrHvJ0XUKAwRjICBB7eC2PEMScTd/3hzj7aw1zoIXil8nP0z
        XVpmqUW2tKMFc2N0QlE2Bn5A
        -----END PRIVATE KEY-----
        EOD;


        if ($response->failed()) {
            return redirect('/')->with('notification', 'Gagal mendapatkan data booking, silahkan coba lagi');
        }

        if ($response->json('code') != '00') {
            return redirect('/')->with('notification', 'Gagal mendapatkan data booking, silahkan coba lagi');
        }
        $databooking = $response->json('payload');

        $transaction = TrainTransaction::where('bookingcode', $bookingcode)->first();
        if (!$transaction) {
            return redirect('/')->with('notification', 'Booking tidak ditemukan, silahkan coba lagi');
        }
        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Booking Tiket Kereta Api',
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
                "value" => config('app.env') == 'production' ? ($databooking['totalamount'] . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $transaction->id . '-TKA',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/kereta-api/bukti-pembayaran/$transaction->id",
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

        $privateKey = config('app.env') == 'local' ? $privateKeylocal : $privatekeyProd;
        $body = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $timestamp = now()->setTimezone('Asia/Jakarta')->toIso8601String();
        $hash = hash('sha256', $body);
        $path = "/v1.0/payment-gateway/payment.htm";
        $data = 'POST:' . $path . ':' . $hash . ':' . $timestamp;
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

    public function buktiPembayaran(string $transactionId)
    {

        $transaction = TrainTransaction::find($transactionId);
        if (!$transaction) {
            return redirect('/')->with('notification', 'Transaksi tidak ditemukan');
        }

        $response = Http::post($this->URL, [
            'func' => 'get_information_book',
            'bookingcode' => $transaction->bookingcode
        ]);

        // LOG UAT
        Log::info("RESPONSE INFO BOOKING", [
            'INFO BOOKING' => $response->json()
        ]);

        if ($response->failed()) {
            return redirect('/')->with('notification', 'Gagal mendapatkan data booking, silahkan coba lagi');
        }

        if ($response->json('code') != '00' && !$response->successful()) {
            return redirect('/')->with('notification', 'Gagal mendapatkan data booking, silahkan coba lagi');
        }

        $contentType = $response->header('Content-Type');
        Log::info('Content Type', [
            'contentType' => $contentType,
            'request headers' => $response->headers()
        ]);


        $databooking = $response->json('payload');

        return view('kereta-api.kereta-api-bukti-pembayaran', [
            'title' => 'Bukti Pembayaran',
            'transaction' => $transaction,
            'databooking' => $databooking
        ]);
    }

    public function verifikasiDataBooking(string $bookingcode)
    {
        $response = Http::post($this->URL, [
            'func' => 'get_information_book',
            'bookingcode' => $bookingcode
        ]);

        if ($response->failed()) {
            return redirect('/')->with('notification', 'Gagal menemukan data booking');
        }

        return view('kereta-api.kereta-api-verifikasi-data', [
            'title' => 'Verifikasi Data Penumpang',
            'data' => $response->json('payload')
        ]);
    }
    public function mapKursiPenumpang(string $bookingcode)
    {
        $responseBookInfo = Http::post($this->URL, [
            'func' => 'get_information_book',
            'bookingcode' => $bookingcode
        ]);
        $responseSeatMap = Http::post($this->URL, [
            'func' => 'get_seatmap',
            'bookingcode' => $bookingcode
        ]);

        $bookinfo = $responseBookInfo->json('payload');

        if (count($bookinfo['paxes']) > 1) {
            return redirect('/kereta-api/verifikasi-data-booking/' . $bookingcode)->with('notification', 'Tidak dapat mengubah kursi jika penumpang lebih dari 1');
        }


        if ($responseBookInfo->failed()) {
            return redirect('/kereta-api/verifikasi-data-booking/' . $bookingcode)->with('notification', 'Gagal menemukan data booking');
        }
        if ($responseSeatMap->failed()) {
            return redirect('/kereta-api/verifikasi-data-booking/' . $bookingcode)->with('notification', 'Gagal menemukan data booking');
        }


        $seatLayout = [];

        $dataseatmap = $responseSeatMap->json('payload');

        // bentuk data 2D
        foreach ($dataseatmap as $key => $wagon) {
            if (!is_int($key)) continue;
            $seatLayout[$key]['wagonCode'] = $wagon['wagonCode'];
            $seatLayout[$key]['wagonNumber'] = $wagon['wagonNumber'];
            foreach ($wagon['layout'] as $seat) {

                $row = $seat['row'];       // contoh: "1"
                $col = $seat['column'];    // contoh: "A"

                // Masukkan ke array 2D
                $seatLayout[$key]['layout'][$row][$col] = [
                    'isFilled' => $seat['isFilled'],
                    'groupColumn' => $seat['groupColumn'],
                    'class' => $seat['class']
                    // kamu bisa tambah properti lain juga di sini
                ];
            }
        }



        //susun data
        $allColumns = [];


        foreach ($seatLayout as $wagon) {
            foreach ($wagon['layout'] as $seat) {
                foreach ($seat as $key => $col) {
                    $allColumns[$key] = true;
                }
            }
        }
        $allColumns = array_keys($allColumns);

        $newSeatLayouts = [];
        // buat data kosong jadi null
        foreach ($seatLayout as $index => $wagon) {
            foreach ($wagon['layout'] as $wagonindex => $seat) {
                $newSeatLayouts[$wagonindex] = [];
                foreach ($allColumns as $key => $ac) {
                    $newSeatLayouts[$wagonindex][$ac] =  $seat[$ac] ?? null;
                }
                $seatLayout[$index]['layout'] = $newSeatLayouts;
            }
        }


        return view('kereta-api.kereta-api-change-seat', [
            'title' => 'Ubah Kursi Penumpang',
            'data' => $responseBookInfo->json('payload'),
            'seatmap' => $seatLayout,
            'allcolumns' => $allColumns
        ]);
    }

    public function cancelBook(string $bookingcode)
    {
        try {
            $body = [
                'func' => 'cancel_book',
                'bookingcode' => $bookingcode
            ];

            TrainTransaction::where('bookingcode', $bookingcode)->delete();

            $response = Http::post($this->URL, $body);

            if ($response->failed()) {
                return redirect('/')->with('notification', 'Gagal membatalkan booking');
                Log::error('Failed Cancel Book', [
                    $response->status()
                ]);
            }

            return redirect('/')->with('notification', 'Berhasil membatalkan booking');
        } catch (\Exception $e) {
            Log::error('Failed Cancel Book', [
                $e->getMessage()
            ]);
        }
    }

    public function changeUserSeat(Request $request)
    {;

        $request->validate([

            'bookingcode' => 'required',
            'wagonCode' => 'required',
            'wagonNumber' => 'required',
            'seats' => 'required',
        ]);

        try {
            $body = [
                "func" => "change_seat",
                'bookingcode' => $request->bookingcode,
                'wagonCode' => $request->wagonCode,
                'wagonNumber' => $request->wagonNumber,
                'seats' => $request->seats,
            ];

            $responsechangeseat = Http::post($this->URL, $body);

            if ($responsechangeseat->failed()) {
                Log::error('cannot change seat', [
                    'message' => 'Gagal change seat',
                    'status' => $responsechangeseat->status()
                ]);
            }

            if ($responsechangeseat->json('code') == 00) {
                $data = $responsechangeseat->json('payload');
                $seat = $data['paxes'][0]['row'] . $data['paxes'][0]['column'];

                $passengerwagonnumber = $data['paxes'][0]['wagonNumber'];
                return redirect('/kereta-api/verifikasi-data-booking/' . $request->bookingcode)->with('notification', "Berhasil merubah kursi menjadi $seat pada gerbong $passengerwagonnumber");
            }
        } catch (\Exception $e) {
            Log::error('Failed Change Seat', [
                'message' => $e->getMessage()
            ]);
        }
    }

    public function maintenance()
    {
        return view('kereta-api.kereta-api-change-seat', [
            'title' => 'maintenance'
        ]);
    }
}
