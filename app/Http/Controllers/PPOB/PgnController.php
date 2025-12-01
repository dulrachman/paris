<?php

namespace App\Http\Controllers\PPOB;

use App\Helpers\DanaHelper;
use Illuminate\Http\Request;
use App\Models\PgnTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Transaction\DanaController;

class PgnController extends Controller
{
    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }

    public function index()
    {
        return view('ppob.pgn.index', [
            'title' => 'Pelayanan PGN'
        ]);
    }

    public function inquiryRequest(Request $request)
    {


        $body = [
            'func' => 'ppInquiry',
            'productCode' => 'PGN',
            'idPel' => $request->idPel,
        ];

        $response = Http::asForm()->post($this->URL, $body);

        Log::info('RESPONSE INQUIRY PGN', [
            'RESPONSE' => $response->json()
        ]);

        if ($response->failed()) {
            return redirect()->back()->with('notification', 'transaksi gagal silahkan coba lagi');
        }

        $InquiryRequest = $response->json();
        if ($InquiryRequest['data']['responseCode'] != '00') {
            return redirect()->back()->with('notification', $InquiryRequest['data']['message']);
        }

        $datatodb = [
            'idPel' => $InquiryRequest['data']['idPel'],
            'refID' => $InquiryRequest['data']['refID'],
            'nama' => $InquiryRequest['data']['nama'],
            'alamat' => $InquiryRequest['data']['alamat'],
            'periode' => $InquiryRequest['data']['periode'],
            'standAwal' => $InquiryRequest['data']['standAwal'],
            'standAkhir' => $InquiryRequest['data']['standAkhir'],
            'pemakaian' => $InquiryRequest['data']['pemakaian'],
            'ref' => $InquiryRequest['data']['ref'],
            'tagihan' => $InquiryRequest['data']['tagihan'],
            'admin' => $InquiryRequest['data']['admin'],
            'totalTagihan' => $InquiryRequest['data']['totalTagihan'],
        ];

        if (Auth::check()) {
            $datatodb['user_id'] = Auth::user()->id;
        }

        $datatransaksi = PgnTransaction::create($datatodb);

        return view('ppob.pgn.detail-tagihan', [
            'title' => 'Detail Tagihan PGN',
            'data' => $datatransaksi
        ]);
    }

    public function payment(Request $request)
    {

        $datatransaksi = PgnTransaction::find($request->id);
        if (!$datatransaksi) return redirect('/ppob/pgn')->with('notification', 'data transaksi tidak ditemukan silahkan coba lagi');

        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Pembayaran PGN',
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
                "value" => config('app.env') == 'production' ? ($datatransaksi->totalTagihan . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $datatransaksi->id . '-PGN',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/pgn/bukti-pembayaran/$datatransaksi->id",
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

        $datatransaksi = PgnTransaction::where('id', $id)->first();
        if (!$datatransaksi) {
            return redirect('/')->with('notification', 'Transaksi tidak ditemukan');
        }
        if ($datatransaksi->transaction_status == 'pending') {
            return redirect('/');
        }
        if ($datatransaksi->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Transaction Gagal',
                'data' => $datatransaksi->refID
            ]);
        }

        return view('ppob.pgn.bukti-pembayaran', [
            'title' => 'Bukti Pembayaran PGN',
            'data' => $datatransaksi
        ]);
    }
}
