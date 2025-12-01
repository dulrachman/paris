<?php

namespace App\Http\Controllers\TopUp;

use App\Helpers\DanaHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\TopUpTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Transaction\DanaController;

class TopUpController extends Controller
{

    private $product = [
        'DANA',
        'GRAB',
        'GOJEK',
        'ETOLL',
        'SHOPEE',
        'GAME',
    ];



    private $url = 'https://untuq.com/api/top-up/relay-top-up';

    public function listproduct(string $kategori)
    {
        if (!$kategori) {
            return redirect('/ppob')->with('notification', 'Pilih kategori terlebih dahulu');
        }
        if (!in_array($kategori, $this->product)) {
            return redirect('/ppob')->with('notification', 'Ups produk ' . $kategori . ' tidak tersedia');
        }

        $body = [
            'func' => 'ppOptions',
            'cmd' => 'ppTopupProductList',
            'data' => $kategori,
        ];

        $responseproductlist =  Http::post($this->url, $body);

        if ($responseproductlist->failed()) {
            return redirect('/ppob')->with('notification', 'Gagal mengambil list product, silahkan coba lagi');
        }

        $productlist = $responseproductlist->json();
        $sorted = collect($productlist['productList'])->sortBy('productPrice')->values()->all();
        $productlist['productList'] = $sorted;

        return view('topup.product-list', [
            'title' => 'Pilih nominal',
            'data' => $productlist
        ]);
    }

    public function topup(Request $request)
    {
        $request->validate([
            'productCode' => 'required',
            'category' => 'required',
            'idPel' => 'required',
        ]);


        if (!$request->category) {
            return redirect('/ppob')->with('notification', 'Pilih kategori terlebih dahulu');
        }
        if (!in_array($request->category, $this->product)) {
            return redirect('/ppob')->with('notification', 'Ups produk ' . $request->category . ' tidak tersedia');
        }

        $body = [
            'func' => 'ppOptions',
            'cmd' => 'ppTopupProductList',
            'data' => $request->category,
        ];

        $responseproductlist =  Http::post($this->url, $body);


        if ($responseproductlist->failed()) {
            return redirect('/ppob')->with('notification', 'Gagal mengambil list product, silahkan coba lagi');
        }

        $productlist = $responseproductlist->json();
        $productCode = $request->productCode;


        $productdibeli = array_values(array_filter($productlist['productList'], function ($item) use ($productCode) {
            return $item['productCode'] == $productCode;
        }));


        $harga = $productdibeli[0]['productPrice'];

        $datatodb = [
            'idPel' => $request->idPel,
            'category' => $request->category,
            'productCode' => $request->productCode,
            'totalPrice' => $harga,
        ];

        if (Auth::check()) {
            $datatodb['user_id'] = Auth::user()->id;
        }

        $datatransaksi =  TopUpTransaction::create($datatodb);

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
                "value" => config('app.env') == 'production' ? ($harga . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $datatransaksi->id . '-TOPUP',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/top-up/bukti-pembayaran/$datatransaksi->id",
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
        $privatekey = DanaHelper::getPrivateKey();
        $signature = DanaController::getSignature($data, $privatekey);

        Log::info('HEADER PAYMENT REQUEST (DANA PG)', [
            'header' => [
                'X-PARTNER-ID' =>  config('dana.partner_id'),
                'X-TIMESTAMP' =>  $timestamp,
                'X-EXTERNAL-ID' => (string)  $randomNumber,
                'X-SIGNATURE' =>  trim($signature),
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
        $datatransaksi = TopUpTransaction::where('id', $id)->first();
        if (!$datatransaksi) return  redirect('/ppob')->with('notification', 'data transaksi tidak ditemukan');
        if ($datatransaksi->transaction_status == 'pending') return  redirect('/ppob');
        if ($datatransaksi->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Transaksi Gagal',
                'data' => $datatransaksi->id
            ]);
        }
        return view('topup.bukti-pembayaran', [
            'title' => 'Bukti Pembayaran',
            'data' => $datatransaksi
        ]);
    }

    public function listgameproduct(string $kode)
    {

        if (!$kode) {
            return redirect('/ppob')->with('notification', 'Tampaknya ada yang salah silahkan coba lagi');
        }

        $body = [
            'func' => 'ppOptions',
            'cmd' => 'ppTopupProductList',
            'data' => 'GAME',
        ];

        $responseproductlist =  Http::post($this->url, $body);

        if ($responseproductlist->failed()) {
            return redirect('/ppob')->with('notification', 'Gagal mengambil list product, silahkan coba lagi');
        }

        $productlist = $responseproductlist->json();

        if ($kode == 'ML') {
            $filteredproduct = array_values(array_filter($productlist['productList'], function ($item) {
                return stripos($item['productDesc'], 'mobile legend') !== false;
            }));
            $productlist['dataCount'] = count($filteredproduct);
            $sorted = collect($filteredproduct)->sortBy('productPrice')->values()->all();
            $productlist['productList'] = $sorted;
            return view('topup.game.mobile-legend', [
                'title' => 'Top Up Mobile Legend',
                'data' => $productlist
            ]);
        }
        if ($kode == 'PUBG') {
            $filteredproduct = array_values(array_filter($productlist['productList'], function ($item) {
                return stripos($item['productDesc'], 'pubg') !== false;
            }));
            $productlist['dataCount'] = count($filteredproduct);
            $sorted = collect($filteredproduct)->sortBy('productPrice')->values()->all();
            $productlist['productList'] = $sorted;
            return view('topup.game.pubg', [
                'title' => 'Top Up PUBG MOBILE',
                'data' => $productlist
            ]);
        }
        if ($kode == 'STEAM') {
            $filteredproduct = array_values(array_filter($productlist['productList'], function ($item) {
                return stripos($item['productDesc'], 'steam') !== false;
            }));
            $productlist['dataCount'] = count($filteredproduct);
            $sorted = collect($filteredproduct)->sortBy('productPrice')->values()->all();
            $productlist['productList'] = $sorted;
            return view('topup.game.steam', [
                'title' => 'Top Up Steam',
                'data' => $productlist
            ]);
        }
        if ($kode == 'GOOGLEPLAY') {
            $filteredproduct = array_values(array_filter($productlist['productList'], function ($item) {
                return stripos($item['productDesc'], 'googleplay') !== false;
            }));
            $productlist['dataCount'] = count($filteredproduct);
            $sorted = collect($filteredproduct)->sortBy('productPrice')->values()->all();
            $productlist['productList'] = $sorted;
            return view('topup.game.googleplay', [
                'title' => 'Top Up Steam',
                'data' => $productlist
            ]);
        }
    }
}
