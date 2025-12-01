<?php

namespace App\Http\Controllers\PPOB;

use App\Models\PlnPrepaid;
use App\Helpers\DanaHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PlnPascabayar;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PlnNonTagihanListrik;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Transaction\DanaController;
use App\Models\PlnNonTagListDetail;
use Symfony\Component\CssSelector\Node\FunctionNode;

class PpobController extends Controller
{

    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }

    public function index()
    {
        return view('ppob.ppob', [
            'title' => 'Layanan PPOB'
        ]);
    }

    public function pln()
    {
        return view('ppob.pln', [
            'title' => 'Pelayanan PLN'
        ]);
    }


    public function plnInquiryRequest(Request $request)
    {
        if (!isset($request->type)) {
            return redirect()->back()->with('notification', 'Silahkan pilih kategori pembayaran terlebih dahulu');
        }

        if (session()->has('id')) {
            if (session('inquiryType') == 'prepaid') {
                PlnPrepaid::destroy(session('id'));
            }
        }

        $request->validate([
            'type' => 'required',
            'idPel' => 'required'
        ]);

        try {
            $body = [
                'func' => 'ppInquiry',
                'productCode' => $request->type,
                'idPel' => $request->idPel,
            ];

            $inquiryData = Http::asForm()->post($this->URL, $body)->throw()->json();

            Log::info('PLN  INQUIRY RESPONSE', [
                'RESPONSE' => $inquiryData
            ]);

            $responseCode = $inquiryData['data']['responseCode'];
            if ($responseCode != "00") {
                Log::info("Inquiry Fail", [
                    'response' => $responseCode,
                    'data' => $inquiryData
                ]);
                return redirect()->back()->with('notification', $inquiryData['data']['message']);
            }



            if ($request->type == 'PLNPOSTPAIDB') {

                $datatagihan = [];
                foreach ($inquiryData['data']['detilTagihan'] as $index => $tagihan) {

                    $data = [
                        'id' => Str::ulid(),
                        'ref_id' => $inquiryData['data']['refID'],
                        'subscriber_id' => $inquiryData['data']['subscriberID'],
                        'nama' => $inquiryData['data']['nama'],
                        'tarif' => $inquiryData['data']['tarif'],
                        'daya' => $inquiryData['data']['daya'],
                        'lembar_tagihan_total' => $inquiryData['data']['lembarTagihanTotal'],
                        'lembar_tagihan' => $inquiryData['data']['lembarTagihan'],
                        'periode' => $tagihan['periode'],
                        'nilai_tagihan' => $tagihan['nilaiTagihan'],
                        'denda' => $tagihan['denda'],
                        'admin' => $tagihan['admin'],
                        'total' => $tagihan['total'],
                        'product_code' => $inquiryData['data']['productCode'],
                        'created_at' => now()
                    ];

                    if (Auth::check()) {
                        $data['user_id'] = Auth::user()->id;
                    }
                    array_push($datatagihan, $data);
                }
                $datapascabayar = PlnPascabayar::insert($datatagihan);

                return view('ppob.ppob-pascabayar-detail', [
                    'title' => 'Detail Tagihan ',
                    'data' => $inquiryData['data']
                ]);
            }
            if ($request->type == 'PLNPREPAIDB') {

                $data = [
                    'ref_id' => $inquiryData['data']['refID'],
                    'subscriber_id' => $inquiryData['data']['data']['subscriberID'],
                    'nama' => $inquiryData['data']['data']['nama'],
                    'tarif' => $inquiryData['data']['data']['tarif'],
                    'daya' => $inquiryData['data']['data']['daya'],
                    'admin' => $inquiryData['data']['data']['admin'],
                    'msn' => $inquiryData['data']['data']['msn'],
                    'power_purchase_unsold' => $inquiryData['data']['powerPurchaseUnsold'],
                    'product_code' => $inquiryData['data']['productCode'],
                ];

                if (Auth::check()) {
                    $data['user_id'] = Auth::user()->id;
                }

                $transaksi = PlnPrepaid::create($data);
                return view('ppob.pln-prepaid-form-pembelian-token', [
                    'title' => 'Verifikasi Pembelian',
                    'data' => $transaksi,
                    'pilihantoken' => $inquiryData['data']['powerPurchaseDenom']
                ]);
            }
            if ($request->type == 'PLNNONTAGLISB') {
          
                $datatodbtransaksiplnnontaglist = [
                    'ref_id' => $inquiryData['data']['refID'],
                    'subscriber_id' => $request->idPel,
                    'product_code' => $inquiryData['data']['productCode'],
                    'total_tagihan' =>  $inquiryData['data']['totalTagihan'],
                ];

                if (Auth::check()) {
                    $datatodbtransaksiplnnontaglist['user_id'] = Auth::user()->id;
                }

                $datatransaksinontaglist = PlnNonTagihanListrik::create($datatodbtransaksiplnnontaglist);

                $datatransaksinontaglistdetail = [
                    'pln_nontaglist_id' => $datatransaksinontaglist->id,
                    'subscriber_id' => $inquiryData['data']['data']['subscriberID'],
                    'registration_number' => $inquiryData['data']['data']['registrationNumber'],
                    'transaction_name' => $inquiryData['data']['data']['transactionName'],
                    'registration_date' => $inquiryData['data']['data']['registrationDate'],
                    'nama' => $inquiryData['data']['data']['nama'],
                    'nilai_tagihan' => $inquiryData['data']['data']['nilaiTagihan'],
                    'admin' => $inquiryData['data']['data']['admin'],
                    'total' => $inquiryData['data']['data']['total'],
                    'created_at' => now()
                ];

                PlnNonTagListDetail::create($datatransaksinontaglistdetail);


                return redirect('/ppob/pln/non-tagihan-listrik/' . $datatransaksinontaglist->id);
            }
        } catch (\Exception $e) {
            Log::info('Gagal melakukan inquiry request', [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Gagal melakukan inquiry,silahkan coba lagi atau hubungi admin');
        }
    }


    public function plnPrepaidPayment(Request $request)
    {
        if (!isset($request->powerPurchase)) {
            return redirect()->back()->with([
                'notification' => 'Silahkan pilih jumlah token listrik terlebih dahulu',
                'id' => $request->id,
                'inquiryType' => 'prepaid'
            ]);
        }

        $request->validate([
            'id' => 'required',
            'powerPurchase' => 'required',
        ]);


        $datatransaksi = PlnPrepaid::where('ref_id', $request->id)->first();
        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Transaksi tidak ditemukan');
        }

        $datatransaksi->power_purchase_denomination = $request->powerPurchase;
        $datatransaksi->total_tagihan = $request->powerPurchase + $datatransaksi->admin;
        $datatransaksi->save();


        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Pembayaran PLN Prepaid Token',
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
                "value" => config('app.env') == 'production' ? ($datatransaksi['total_tagihan'] . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $datatransaksi->id . '-PLNPREPAIDB',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/pln/bukti-pembayaran/prepaidb/$datatransaksi->id",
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

    public function plnPostpaidbPayment(Request $request)
    {
        $request->validate([
            'refid' => 'required',
        ]);

        $datatransaksi  = PlnPascabayar::where('ref_id', $request->refid)->first();
        $totaltagihan  = PlnPascabayar::where('ref_id', $request->refid)->sum('total');

        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Transaksi tidak ditemukan');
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
                    "orderTitle" => 'Pembayaran PLN Pascabayar',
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
                "value" => config('app.env') == 'production' ? ($totaltagihan . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $datatransaksi->ref_id . '-PLNPOSTPAIDB',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/pln/bukti-pembayaran/plnpostpaidb/$datatransaksi->ref_id",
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

    public function plnNonTagihanListrikPayment(Request $request)
    {
        $request->validate([
            'refid' => 'required',
        ]);

        $dataTransaksi  = PlnNonTagihanListrik::where('ref_id', $request->refid)->first();
        if (!$dataTransaksi) {
            return redirect()->back()->with('notification', 'Transaksi tidak ditemukan');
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
                    "orderTitle" => 'Pembayaran PLN Non Tagihan Listrik',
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
                "value" => config('app.env') == 'production' ? ($dataTransaksi['total_tagihan'] . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $dataTransaksi->id . '-PLNNONTAGLISB',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/pln/bukti-pembayaran/plnnontaglisb/$dataTransaksi->id",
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

    public function buktiPembayaranPlnNonTagihanListrik(string $id)
    {

        $datatransaksi = PlnNonTagihanListrik::where('id', $id)->first();
        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Transaksi tidak ditemukan');
        }
        if ($datatransaksi->transaction_status == 'pending') {
            return redirect('/');
        }

        if ($datatransaksi->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Transaksi Gagal',
                'data' => $datatransaksi->ref_id
            ]);
        }
        return view('ppob.bukti-pembayaran-pln-non-tagihan-listrik', [
            'title' => 'Bukti Pembayaran PLN Non Tagihan Listrik',
            'data' => $datatransaksi
        ]);
    }

    public function buktiPembayaranPlnPrepaid(string $id)
    {

        $datatransaksi = PlnPrepaid::where('id', $id)->first();
        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Transaksi tidak ditemukan');
        }
        if ($datatransaksi->transaction_status == 'pending') {
            return redirect('/');
        }

        if ($datatransaksi->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Transaksi Gagal',
                'data' => $datatransaksi->ref_id
            ]);
        }
        return view('ppob.bukti-pembayaran-pln-prepaid', [
            'title' => 'Bukti Pembayaran PLN Prepaid Token',
            'data' => $datatransaksi
        ]);
    }
    public function buktiPembayaranPlnPostpaidb(string $refId)
    {

        $datatransaksi = PlnPascabayar::where('ref_id', $refId)->get();
        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Transaksi tidak ditemukan');
        }
        if ($datatransaksi[0]->transaction_status == 'pending') {
            return redirect('/');
        }

        if ($datatransaksi[0]->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Transaksi Gagal',
                'data' => $datatransaksi[0]->ref_id
            ]);
        }
        return view('ppob.bukti-pembayaran-pln-pascabayar', [
            'title' => 'Bukti Pembayaran PLN Pascabayar',
            'total' => $datatransaksi->sum('total')
        ]);
    }

    public function plnNonTagList(string $id)
    {

        $dataTransaksi = PlnNonTagihanListrik::where('id', $id)->first();
        if (!$dataTransaksi) {
            return redirect('/ppob/pln')->with('notification', 'Gagal menampilkan detail pln non tagihan listrik');
        }

        return view('ppob.pln-non-tagihan-listrik', [
            'title' => 'Detail Tagihan Non Tagihan Listrik',
            'data' => $dataTransaksi
        ]);
    }



    public function plnPrepaid(string $id) {}
}
