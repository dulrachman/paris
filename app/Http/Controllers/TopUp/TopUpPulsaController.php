<?php

namespace App\Http\Controllers\TopUp;

use App\Helpers\DanaHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\PulsaInternetTransaction;
use App\Http\Controllers\Transaction\DanaController;

class TopUpPulsaController extends Controller
{


    private $url = 'https://untuq.com/api/pulsa/relay';



    public function index()
    {
        return view('topup.pulsa.index', [
            'title' => 'TopUp Pulsa'
        ]);
    }

    public function pilihanProduk(string $provider)
    {
        return view('topup.pulsa.pilihan-product', [
            'title' => 'TopUp Pulsa atau kuota',
            'provider' => Str::upper($provider)
        ]);
    }

    public function listproduk(string $provider, string $jenis)
    {

        if (!$provider) {
            return redirect('/ppob')->with('notification', 'Tampaknya ada yang salah silahkan coba lagi');
        }

        $body = [
            'func' => 'productList'
        ];

        $responsedata = Http::post($this->url, $body);

        if ($responsedata->failed()) {
            return redirect('/top-up-pulsa')->with('notification', 'Gagal mengambil list produk,silahkan coba lagi');
        }

        $listproduct = $responsedata->json();
        $filteredProduct = array_filter($listproduct, function ($item) use ($provider) {
            return stripos($item['voucher'], $provider) !== false;
        });
        $sorted = collect($filteredProduct)->sortBy('harga')->values()->all();


        $pulsa = array_filter($sorted, function ($item) {
            return is_numeric(trim($item['nominal']));
        });

        $kuota = array_filter($sorted, function ($item) {
            return !is_numeric(trim($item['nominal']));
        });

        return view('topup.pulsa.listproduct', [
            'title' => 'Pilih Nominal Top UP',
            'productlist' => $jenis == 'pulsa' ? $pulsa : $kuota,
            'jenis' => $jenis,
            'jumlahproduct' =>  $jenis == 'pulsa' ? count($pulsa) :  count($kuota),
            'category' => Str::upper($provider)
        ]);
    }

    public function paymentPulsa(Request $request)
    {
        $request->validate([
            'productID' => 'required',
            'category' => 'required',
            'msisdn' => 'required|numeric',
        ]);

        $body = [
            'func' => 'productList',
            'product_id' => $request->productID
        ];
        $detailresponse = Http::post($this->url, $body);
        $detailproduk =  $detailresponse->json();


        $data = [
            'product_id' => $request->productID,
            'msisdn' => $request->msisdn,
            'provider' => $request->category,
            'nominal' => $detailproduk[0]['nominal'],
            'total_price' => $detailproduk[0]['harga'],
        ];

        if (Auth::check()) {
            $data['user_id'] = Auth::user()->id;
        }

        $datatransaksi =  PulsaInternetTransaction::create($data);


        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'TOP UP' . $request->category,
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
                "value" => config('app.env') == 'production' ? ($datatransaksi->total_price . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $datatransaksi->id . '-PULSAINTERNET',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/top-up-pulsa/bukti-pembayaran/$datatransaksi->id",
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

    public function buktiPembayaran(string $id)
    {
        $data = PulsaInternetTransaction::where('id', $id)->first();
        if (!$data) return redirect('/ppob')->with('notification', 'Data transaksi tidak ditemukan');
        if ($data->transaction_status != 'paid') {
            if ($data->transaction_status == 'paid_but_failed') {
                return redirect('/ppob')->with('notification', 'Pembayaran berhasil namun transaksi gagal,silahkan hubungi admin');
            } else {
                return redirect('/ppob')->with('notification', 'Pembayaran belum dilakukan silahkan lakukan pembayaran terlebih dahulu');
            }
        }

        return view('topup.pulsa.bukti-pembayaran', [
            'title' => "Bukti Pembayaran Top Up Pulsa Internet",
            'data' => $data
        ]);
    }
}
