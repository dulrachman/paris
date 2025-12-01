<?php

namespace App\Http\Controllers\PPOB;

use App\Helpers\DanaHelper;
use Illuminate\Http\Request;
use App\Models\PbbTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Transaction\DanaController;

class PbbController extends Controller
{
    private  $URL;
    private $daerahpbb = [
        ['id' => 'PBB102061', 'kota' => 'PBB Pemprov DKI'],
        ['id' => 'PBB102085', 'kota' => 'PBB Kota Batam'],
        ['id' => 'PBB102062', 'kota' => 'PBB PEMKAB BANDUNG'],
        ['id' => 'PBB102063', 'kota' => 'PBB PEMKAB BANDUNG BARAT'],
        ['id' => 'PBB102064', 'kota' => 'PBB PEMKAB BOGOR-CIBINONG'],
        ['id' => 'PBB102065', 'kota' => 'PBB PEMKAB CIANJUR'],
        ['id' => 'PBB102066', 'kota' => 'PBB PEMKAB CIREBON'],
        ['id' => 'PBB102067', 'kota' => 'PBB PEMKAB GARUT'],
        ['id' => 'PBB102068', 'kota' => 'PBB PEMKAB INDRAMAYU'],
        ['id' => 'PBB102069', 'kota' => 'PBB PEMKAB KARAWANG'],
        ['id' => 'PBB102070', 'kota' => 'PBB PEMKAB KUNINGAN'],
        ['id' => 'PBB102071', 'kota' => 'PBB PEMKAB LEBAK'],
        ['id' => 'PBB102072', 'kota' => 'PBB PEMKAB MAJALENGKA'],
        ['id' => 'PBB102073', 'kota' => 'PBB PEMKAB PANDEGLANG'],
        ['id' => 'PBB102074', 'kota' => 'BB PEMKAB PANGANDARAN'],
        ['id' => 'PBB102075', 'kota' => 'PBB PEMKAB PURWAKARTA'],
        ['id' => 'PBB102077', 'kota' => 'PBB PEMKAB SERANG'],
        ['id' => 'PBB102078', 'kota' => 'PBB PEMKAB SUBANG'],
        ['id' => 'PBB102079', 'kota' => 'PBB PEMKAB SUKABUMI'],
        ['id' => 'PBB102080', 'kota' => 'PBB PEMKAB SUMEDANG'],
        ['id' => 'PBB102081', 'kota' => 'PBB PEMKAB TANGERANG'],
        ['id' => 'PBB102082', 'kota' => 'PBB PEMKAB TASIKMALAYA'],
        ['id' => 'PBB102083', 'kota' => 'PBB PEMKOT BANDUNG'],
        ['id' => 'PBB102084', 'kota' => 'PBB PEMKOT BANJAR'],
        ['id' => 'PBB102086', 'kota' => 'PBB PEMKOT BEKASI'],
        ['id' => 'PBB102087', 'kota' => 'PBB PEMKOT BOGOR'],
        ['id' => 'PBB102088', 'kota' => 'PBB PEMKOT CILEGON'],
        ['id' => 'PBB102089', 'kota' => 'PBB PEMKOT CIMAHI'],
        ['id' => 'PBB102090', 'kota' => 'PBB PEMKOT CIREBON'],
        ['id' => 'PBB102091', 'kota' => 'PBB PEMKOT DEPOK'],
        ['id' => 'PBB102092', 'kota' => 'PBB PEMKOT PEKANBARU'],
        ['id' => 'PBB102093', 'kota' => 'PBB PEMKOT SERANG'],
        ['id' => 'PBB102094', 'kota' => 'PBB PEMKOT SUKABUMI'],
        ['id' => 'PBB102095', 'kota' => 'PBB PEMKOT TANGERANG'],
        ['id' => 'PBB102096', 'kota' => 'PBB PEMKOT TANGERANG SELATAN'],
        ['id' => 'PBB102097', 'kota' => 'PBB PEMKOT TASIKMALAYA'],
        ['id' => 'PBB102098', 'kota' => 'PBB PEMKAB BEKASI-CIKARANG'],
        ['id' => 'PBB102060', 'kota' => 'PBB CIAMIS'],
    ];


    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }
    public function index()
    {
        return view('ppob.pbb.index', [
            'title' => 'Pembayaran PBB'
        ]);
    }


    public function inquiryRequest(Request $request)
    {


        $request->validate([
            'idpbb' => 'required',
            'idPel' => 'required|numeric',
        ]);

        $payload = [
            'func' => 'ppInquiry',
            'productCode' => $request->idpbb,
            'idPel' => $request->idPel,
            'func' => 'ppInquiry',
        ];



        try {
            $responseinquiry = Http::post($this->URL, $payload)->throw()->json();

            $pbbtransactiondata = [
                'ref_id' => $responseinquiry['data']['refID'],
                'id_pel' => $responseinquiry['data']['idpel'],
                'nop' => $responseinquiry['data']['nop'],
                'tahun_pajak' => $responseinquiry['data']['tahunPajak'],
                'nama' => $responseinquiry['data']['nama'],
                'lokasi_op' => $responseinquiry['data']['lokasiOP'],
                'jumlah_tagihan' => $responseinquiry['data']['jumlahTagihan'],
                'product_code' => $responseinquiry['data']['productCode'],
                'total_price' => $responseinquiry['data']['totalTagihan'],
            ];

            if (Auth::check()) {
                $pbbtransactiondata['user_id'] = Auth::user()->id;
            }


            $pbbtransaction = PbbTransaction::create($pbbtransactiondata);

            foreach ($responseinquiry['data']['tagihan'] as $detail) {
                $pbbtransaction->details()->create([
                    'periode' => $detail['periode'],
                    'jatuhTempo' => $detail['jatuhTempo'],
                    'nilai_tagihan' => $detail['nilaiTagihan'],
                    'denda' => $detail['denda'],
                    'admin' => $detail['admin'],
                    'total' => $detail['total'],
                    'fee' => $detail['fee'],
                    'referensi' => $detail['referensi'] ?? null,
                    'referensi_pemda' => $detail['referensiPemda'] ?? null,
                ]);
            }


            return redirect('ppob/pbb/list-tagihan/' . $pbbtransaction->id);
        } catch (\Throwable $th) {
            Log::error("Inquiry Error", ['error' => $th->getMessage()]);
            return back()->with('notification', 'Terjadi kesalahan pada server kami. Silahkan coba lagi.');
        }
    }

    public function listTagihanPbb(string $id)
    {
        $transaction = PbbTransaction::with('details')->find($id);

        if (!$transaction) {
            return redirect('/ppob/pbb')->with('notification', 'Data transaksi tidak ditemukan.');
        }
        return view('ppob.pbb.list-tagihan', [
            'title' => 'Detail Tagihan PBB',
            'data' => $transaction
        ]);
    }

    public function cariDaerahPbb(Request $request)
    {
        $data = $this->daerahpbb;
        $keyword = $request->keyword;

        $filtereddata = array_values(array_filter($data, function ($item) use ($keyword) {
            return stripos($item['kota'], $keyword) !== false;
        }));

        return response()->json(['status' => 'success', 'data' => $filtereddata], 200);
    }

    public function bayarTagihanPbb(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:pbb_transactions,id',
        ]);

        $transaction = PbbTransaction::with('details')->find($request->transaction_id);
        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Pembayaran PBB',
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
            "partnerReferenceNo" => $transaction->id . '-PBB',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/pbb/bukti-pembayaran/$transaction->id",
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
        $privateKey = DanaHelper::getPrivateKey();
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

    public function buktiPembayaranPbb(string $id)
    {
        $transaction = PbbTransaction::with('details')->find($id);

        if (!$transaction) {
            return redirect('/ppob/pbb')->with('notification', 'Data transaksi tidak ditemukan.');
        }

        if ($transaction->transaction_status ==  'pending') {
            return redirect('/');
        }
        if ($transaction->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Bukti Pembayaran PBB',
                'data' => $transaction->ref_id
            ]);
        }

        return view('ppob.pbb.bukti-pembayaran', [
            'title' => 'Bukti Pembayaran PBB',
            'data' => $transaction
        ]);
    }
}
