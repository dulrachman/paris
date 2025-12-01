<?php

namespace App\Http\Controllers\PPOB;

use App\Helpers\DanaHelper;
use Illuminate\Http\Request;
use App\Models\TelkomTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\TelkomTransactionDetail;
use App\Http\Controllers\Transaction\DanaController;

class TelkomController extends Controller
{

    protected $URL = 'https://untuq.com/api/ppob/relay';

    public function index()
    {
        return view('ppob.telkom.index', [
            'title' => 'Pelayanan Telkom'
        ]);
    }

    public function inquiry(Request $request)
    {
        $request->validate([
            'nomorPelanggan' => 'required',
            'jenisProduk' => 'required'
        ]);



        $payload =  [
            'func' => 'ppInquiry',
            'productCode' => $request->jenisProduk,
            'idPel' => $request->nomorPelanggan,
        ];

        try {
            $responseInquiry = Http::asForm()->post($this->URL, $payload)->throw()->json();

            if ($responseInquiry['data']['responseCode'] != '00') {
                return redirect()->back()->with('notification', $responseInquiry['data']['message']);
            }

            $datatodb = [
                'id_pel' => $responseInquiry['data']['idpel'],
                'ref_id' => $responseInquiry['data']['refID'],
                'nama' => $responseInquiry['data']['nama'],
                'kode_area' => $responseInquiry['data']['kodeArea'],
                'divre' => $responseInquiry['data']['divre'],
                'datel' => $responseInquiry['data']['datel'],
                'jumlah_tagihan' => (int) $responseInquiry['data']['jumlahTagihan'],
                'total_tagihan' => $responseInquiry['data']['totalTagihan'],
                'product_code' => $responseInquiry['data']['productCode'],
            ];

            if (Auth::check()) {
                $datatodb['user_id'] = Auth::id();
            }

            $transaction = TelkomTransaction::create($datatodb);

            foreach ($responseInquiry['data']['tagihan'] as $detail) {
                $detailData = [
                    'telkom_transaction_id' => $transaction->id,
                    'periode' => $detail['periode'],
                    'nilai_tagihan' => (int) $detail['nilaiTagihan'],
                    'fee' => (int) $detail['fee'],
                    'admin' => (int) $detail['admin'],
                    'total' => (int) $detail['total'],
                ];
                TelkomTransactionDetail::create($detailData);
            }

            return redirect('/ppob/telkom/validasi-data/' . $transaction->id);
        } catch (\Exception $e) {
            Log::error('ERROR INQUIRY TELKOM ', ['error' => $e->getMessage()]);
            return redirect()->back()->with('notification', 'Transaksi gagal silahkan coba lagi');
        }
        // return redirect('/ppob/telkom/pembayaran/' . $request->nomorPelanggan);
    }

    public function validasiData($id)
    {
        $data = TelkomTransaction::with('details')->find($id);

        if (!$data) return redirect('/ppob')->with('notification', 'Data transaksi tidak ditemukan');
        return view('ppob.telkom.validasi-data', [
            'title' => 'Validasi Data Telkom ' . $data->product_code,
            'data' => $data
        ]);
    }

    public function bayarTransaksi(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required',
            'productCode' => 'required'
        ]);

        $dataTransaksi = TelkomTransaction::with('details')->find($request->transaction_id);
     

        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Pembayaran '.$dataTransaksi->product_code,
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
            "partnerReferenceNo" => $dataTransaksi->id . '-TELKOMTRX',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/telkom/bukti-pembayaran/$dataTransaksi->id",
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



        $data = TelkomTransaction::with('details')->find($id);
        if ($data->transaction_status == 'pending') {
            return redirect('/ppob');
        }

        if ($data->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Pembayaran berhasil namun gagal',
                'data' => $data->ref_id,
            ]);
        }

        if ($data->transaction_status == 'paid') {
            return view('ppob.telkom.bukti-pembayaran', [
                'title' => 'Bukti Pembayaran Telkom ' . $data->product_code,
                'totaltagihan' => $data->total_tagihan,
            ]);
        }
    }
}
