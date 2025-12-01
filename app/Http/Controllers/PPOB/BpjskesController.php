<?php

namespace App\Http\Controllers\PPOB;

use App\Helpers\DanaHelper;
use Illuminate\Http\Request;
use App\Models\BpjskesTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Http;
use App\Models\BpjskesTransactionDetail;
use function PHPUnit\Framework\returnSelf;
use App\Http\Controllers\Transaction\DanaController;

class BpjskesController extends Controller
{

    private $URL = 'https://untuq.com/api/ppob/relay';

    public function index()
    {
        return view('ppob.bpjskes.index', [
            'title' => 'Layanan BPJS Kesehatan'
        ]);
    }

    public function inquiryBpjs(Request $request)
    {
        $request->validate([
            'idpel' => 'required',
            'nohp' => 'required'
        ]);


        $payload = [
            'func' => 'ppInquiry',
            'productCode' => 'BPJSKES',
            'idPel' => $request->idpel,
            'idPel2' => '1',
            'miscData' => $request->nohp
        ];

        try {

            $responseinquiry = Http::post($this->URL, $payload)->throw()->json();

      
            if ($responseinquiry['data']['responseCode'] != '00') {
                return redirect()->back()->with('notification', $responseinquiry['data']['message']);
            }

            $datatransactiontodb = [
                'no_va' => $responseinquiry['data']['noVA'],
                'nama' => $responseinquiry['data']['nama'],
                'nama_cabang' =>  $responseinquiry['data']['namaCabang'],
                'jumlah_periode' => $responseinquiry['data']['jumlahPeriode'],
                'jumlah_peserta' => $responseinquiry['data']['jumlahPeserta'],
                'tagihan' => $responseinquiry['data']['tagihan'],
                'admin' => $responseinquiry['data']['admin'],
                'total' => $responseinquiry['data']['total'],
                'customer_data' => $responseinquiry['data']['customerData'],
                'product_code' => $responseinquiry['data']['productCode'],
                'ref_id' => $responseinquiry['data']['refID'],
            ];

            if (Auth::check()) {
                $datatransactiontodb['user_id'] = Auth::user()->id;
            }

            $datatransaksi = BpjskesTransaction::create($datatransactiontodb);


            foreach ($responseinquiry['data']['detailPeserta'] as $data) {
                $datadetailtransaction = [
                    'bpjskes_transaction_id' => $datatransaksi->id,
                    'no_peserta' => $data['noPeserta'],
                    'nama' => $data['nama'],
                    'premi' => $data['premi'],
                    'saldo' => $data['saldo'],
                ];
                BpjskesTransactionDetail::create($datadetailtransaction);
            }

            return redirect('/ppob/bpjskes/validasi-data/' . $datatransaksi->id);
        } catch (\Exception $e) {
            Log::error("Failed to inquiry data", [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Gagal melakukan inquiry request,silahkan cek kembali data anda');
        }
    }

    public function validasiData(string $id)
    {
        $datatransaksi = BpjskesTransaction::where('id', $id)->first();
        if (!$datatransaksi) return redirect('/ppob/bpjskes')->with('notification', 'data transaksi bpjs tidak ditemukan silahkan coba lagi.');

        return view('ppob.bpjskes.validasi-data', [
            'title' => 'Validasi data pembayaran',
            'data' => $datatransaksi
        ]);
    }

    public function bayarTagihan(Request $request)
    {

        $request->validate([
            'transaction_id' => 'required',
            'productCode' => 'required'
        ]);
        $dataTransaksi = BpjskesTransaction::where('id', $request->transaction_id)->first();
        if (!$dataTransaksi) return redirect()->back()->with('notification', 'Gagal melakukan pembayaran,data transaksi tidak tersedia.');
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
                "value" => config('app.env') == 'production' ? ($dataTransaksi['total'] . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $dataTransaksi->id . '-' . $dataTransaksi->product_code,
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/bpjskes/bukti-pembayaran/$dataTransaksi->id",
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
        $datatransaksi = BpjskesTransaction::where('id', $id)->first();
        if (!$datatransaksi) {
            Log::info('Terjadi Kesalahan BPJS KES', [
                'message' => 'Transaksi Tidak ditemukan',
                'id transaksi' => $id
            ]);
        }

        if ($datatransaksi->transaction_status == 'pending') {
            return redirect('/');
        }

        if ($datatransaksi->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => "Transaksi BPJSKES gagal",
                'data' => $datatransaksi->ref_id
            ]);
        }

        return view('ppob.bpjskes.bukti-pembayaran', [
            'title' => "Transaksi BPJSKES berhasil",
            'totalPrice' => $datatransaksi->total
        ]);
    }
}
