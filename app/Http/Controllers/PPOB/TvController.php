<?php

namespace App\Http\Controllers\PPOB;

use App\Helpers\DanaHelper;
use Illuminate\Http\Request;
use App\Models\TvTransaction;
use App\Models\TvTransactionDetail;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use function PHPUnit\Framework\isEmpty;
use App\Http\Controllers\Transaction\DanaController;

class TvController extends Controller
{
    protected $URL = 'https://untuq.com/api/ppob/relay';
    private $product = [
        [
            'name' => '	Transvision, Telkomvision, Yes TV',
            'productCode' => 'TVTLKMV'
        ],
        [
            'name' => '	INDOVISION',
            'productCode' => 'TVINDVS'
        ],
        [
            'name' => '	Big TV',
            'productCode' => 'TVBIG'
        ],
        [
            'name' => '	Topas TV',
            'productCode' => 'TVTOPAS'
        ],
        [
            'name' => '	NEX Media',
            'productCode' => 'TVNEX'
        ],
        [
            'name' => '	INNOVATE TV',
            'productCode' => 'TVINNOV'
        ],
    ];

    public function index()
    {

        return view('ppob.tv.index', [
            'title' => 'Pembayaran Layanan TV',
            'data' => $this->product
        ]);
    }

    public function inquiry(Request $request)
    {

        $request->validate([
            'nomorPelanggan' => 'required',
            'jenisProduk' => 'required',
        ]);

        try {
            $payload = [
                'func' => 'ppInquiry',
                'productCode' => $request->jenisProduk,
                'idPel' => $request->nomorPelanggan,
            ];

            $responseInquiry = Http::post($this->URL, $payload)->throw()->json('data');


            $data = [
                'id_pel' => $responseInquiry['idpel'],
                'nama' => $responseInquiry['nama'],
                'reff' => $responseInquiry['reff'],
                'jumlah_tagihan' => $responseInquiry['jumlahTagihan'],
                'total_tagihan' => $responseInquiry['totalTagihan'],
                'product_code' => $responseInquiry['productCode'],
                'ref_id' => $responseInquiry['refID'],
            ];


            if (Auth::check()) {
                $data['user_id'] = Auth::id();
            }


            $dataTransaksi = TvTransaction::create($data);

            foreach ($responseInquiry['tagihan'] as $tagihan) {
                $dataTagihan = [
                    'tv_transaction_id' => $dataTransaksi->id,
                    'periode' => !empty($tagihan['periode']) ? $tagihan['periode'] : null,
                    'jatuh_tempo' => !empty($tagihan['jatuhTempo']) ? $tagihan['jatuhTempo'] : null,
                    'nilai_tagihan' => $tagihan['nilaiTagihan'],
                    'referensi' => !empty($tagihan['referensi']) ? $tagihan['referensi'] : null,
                    'no_ref_1' => !empty($tagihan['noref1']) ? $tagihan['noref1'] : null,
                    'no_ref_2' => !empty($tagihan['noref2']) ? $tagihan['noref2'] : null,
                    'paket' => !empty($tagihan['paket']) ? $tagihan['paket'] : null,
                    'admin' => $tagihan['admin'],
                    'total' => $tagihan['total'],
                    'fee' => $tagihan['fee'],
                ];

                TvTransactionDetail::create($dataTagihan);
            }

            return redirect('/ppob/tv/validasi-data/' . $dataTransaksi->id);
        } catch (\Exception $e) {
            Log::info("failed to inquiry tv", [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Terjadi kesalahan saat melakukan inquiry');
        }
    }

    public function validasiData(string $id)
    {
        $dataTransaksi = TvTransaction::where('id', $id)->first();

        if (!$dataTransaksi) {
            return redirect('/ppob')->with('notification', 'Data transaksi tidak ditemukan');
        }

        return view('ppob.tv.validasi-data', [
            'title' => 'Validasi data transaksi tv',
            'data' => $dataTransaksi
        ]);
    }

    public function bayarTransaksi(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required',
            'productCode' => 'required'
        ]);

        $dataTransaksi = TvTransaction::with('detail')->find($request->transaction_id);


        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Pembayaran ' . $dataTransaksi->product_code,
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
            "partnerReferenceNo" => $dataTransaksi->id . '-TVTRX',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/tv/bukti-pembayaran/$dataTransaksi->id",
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
        $data = TvTransaction::where('id', $id)->first();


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
            return view('ppob.tv.bukti-pembayaran', [
                'title' => 'Bukti Pembayaran Telkom ' . $data->product_code,
                'totaltagihan' => $data->total_tagihan,
            ]);
        }
    }
}
