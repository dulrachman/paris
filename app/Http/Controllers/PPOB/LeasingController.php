<?php

namespace App\Http\Controllers\PPOB;

use Carbon\Carbon;
use App\Helpers\DanaHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\MegaFinanceTransaction;
use function PHPUnit\Framework\isEmpty;

use App\Models\MegaAutoFinanceTransaction;
use App\Http\Controllers\Transaction\DanaController;
use App\Models\MegaCentralFinanceTransaction;

class LeasingController extends Controller
{

    private $URL = 'https://untuq.com/api/ppob/relay';
    public function index()
    {
        return view('ppob.mega-leasing.index', [
            'title' => 'Pelayanan Mega Leasing'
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
            if (app()->environment('production')) {
                $responseInquiry = Http::asForm()->post($this->URL, $payload)->throw()->json();
            } else {
                $responseInquiry = Http::asForm()->post($this->URL, $payload)->throw()->json();
            }


            if ($request->jenisProduk == 'FNMAF') {
                $datatodb = [
                    'provider' => $responseInquiry['data']['provider'],
                    'cabang' => !isEmpty($responseInquiry['data']['cabang'])  ? $responseInquiry['data']['cabang'] : null,
                    'contract_no' => $responseInquiry['data']['contractNumber'],
                    'customer_name' => $responseInquiry['data']['customerName'],
                    'customer_address' => $responseInquiry['data']['customerAddress'],
                    'item_name' => !isEmpty($responseInquiry['data']['itemName'])  ? $responseInquiry['data']['itemName'] : null,
                    'no_rangka' =>  !isEmpty($responseInquiry['data']['noRangka'])  ? $responseInquiry['data']['noRangka'] : null,
                    'no_pol' =>  !isEmpty($responseInquiry['data']['noPol'])  ? $responseInquiry['data']['noPol'] : null,
                    'last_paid_period' => $responseInquiry['data']['lastPaidPeriod'],
                    'last_paid_due_date' => Carbon::createFromFormat('Ymd',  $responseInquiry['data']['lastPaidDueDate'])->toDateString(),
                    'tenor' =>  !isEmpty($responseInquiry['data']['tenor'])  ? $responseInquiry['data']['tenor'] : null,
                    'bill_amount' => $responseInquiry['data']['billAmount'],
                    'penalty_bill' => !isEmpty($responseInquiry['data']['penaltyBill'])  ? $responseInquiry['data']['penaltyBill']  : null,
                    'min_payment' => $responseInquiry['data']['minPayment'],
                    'max_payment' => $responseInquiry['data']['maxPayment'],
                    'admin' => $responseInquiry['data']['admin'],
                    'fee' => $responseInquiry['data']['fee'],
                    'reff' => $responseInquiry['data']['reff'],
                    'ref_id' => $responseInquiry['data']['refID'],
                    'product_code' => $request->jenisProduk,
                ];

                if (Auth::check()) {
                    $datatodb['user_id'] = Auth::user()->id;
                }

                $transaction = MegaAutoFinanceTransaction::create($datatodb);

                return redirect('/ppob/leasing/mega-auto-finance/validasi-data/' . $transaction->id);
            }
            if ($request->jenisProduk == 'FNMEGA') {
                $datatodb = [
                    'provider' => $responseInquiry['data']['provider'],
                    'cabang' => !isEmpty($responseInquiry['data']['cabang'])  ? $responseInquiry['data']['cabang'] : null,
                    'contract_no' => $responseInquiry['data']['contractNumber'],
                    'customer_name' => $responseInquiry['data']['customerName'],
                    'customer_address' => $responseInquiry['data']['customerAddress'],
                    'item_name' => !isEmpty($responseInquiry['data']['itemName'])  ? $responseInquiry['data']['itemName'] : null,
                    'no_rangka' =>  !isEmpty($responseInquiry['data']['noRangka'])  ? $responseInquiry['data']['noRangka'] : null,
                    'no_pol' =>  !isEmpty($responseInquiry['data']['noPol'])  ? $responseInquiry['data']['noPol'] : null,
                    'last_paid_period' => $responseInquiry['data']['lastPaidPeriod'],
                    'last_paid_due_date' => Carbon::createFromFormat('Ymd',  $responseInquiry['data']['lastPaidDueDate'])->toDateString(),
                    'tenor' =>  !isEmpty($responseInquiry['data']['tenor'])  ? $responseInquiry['data']['tenor'] : null,
                    'bill_amount' => $responseInquiry['data']['billAmount'],
                    'penalty_bill' => !isEmpty($responseInquiry['data']['penaltyBill'])  ? $responseInquiry['data']['penaltyBill']  : null,
                    'min_payment' => $responseInquiry['data']['minPayment'],
                    'max_payment' => $responseInquiry['data']['maxPayment'],
                    'admin' => $responseInquiry['data']['admin'],
                    'fee' => $responseInquiry['data']['fee'],
                    'reff' => $responseInquiry['data']['reff'],
                    'ref_id' => $responseInquiry['data']['refID'],
                    'product_code' => $request->jenisProduk,
                ];

                if (Auth::check()) {
                    $datatodb['user_id'] = Auth::user()->id;
                }

                $transaction = MegaCentralFinanceTransaction::create($datatodb);

                return redirect('/ppob/leasing/mega-central-finance/validasi-data/' . $transaction->id);
            }

            if ($request->jenisProduk == 'MEGAFIND') {
                $datatodb = [
                    'nomor_kontrak' => $responseInquiry['data']['nomorKontrak'],
                    'nama' => $responseInquiry['data']['nama'],
                    'angsuran_ke' => $responseInquiry['data']['angsuranKe'],
                    'tagihan' => $responseInquiry['data']['tagihan'],
                    'product_code' => $request->jenisProduk,
                    'ref_id' => $responseInquiry['data']['refID'],
                    'denda' => $responseInquiry['data']['denda'],
                    'admin' => $responseInquiry['data']['admin'],
                    'fee' => $responseInquiry['data']['fee'],
                    'total_bayar' => $responseInquiry['data']['totalBayar'],
                    'user_id' => Auth::check() ? Auth::user()->id : null,
                    'product_code' => $request->jenisProduk,
                ];

                $transaction = MegaFinanceTransaction::create($datatodb);
                return redirect('/ppob/leasing/mega-finance/validasi-data/' . $transaction->id);
            }
        } catch (\Exception $e) {
            Log::error('Error Mega Leasing Inquiry: ' . $e->getMessage());
            return redirect()->back()->with('notification', 'Terjadi kesalahan pada server kami. Silahkan coba lagi nanti.');
        }
    }

    public function validasiDataMaf(string $id)
    {
        $transaction = MegaAutoFinanceTransaction::find($id);
        if (!$transaction) {
            return redirect('/ppob/leasing')->with('notification', 'Data transaksi tidak ditemukan.');
        }
        return view('ppob.mega-leasing.mega-auto-finance.validasi-data', [
            'title' => 'Validasi Data Mega Auto Finance',
            'data' => $transaction
        ]);
    }
    public function validasiDataMcf(string $id)
    {
        $transaction = MegaCentralFinanceTransaction::find($id);
        if (!$transaction) {
            return redirect('/ppob/leasing')->with('notification', 'Data transaksi tidak ditemukan.');
        }
        return view('ppob.mega-leasing.mega-central-finance.validasi-data', [
            'title' => 'Validasi Data Mega Central Finance',
            'data' => $transaction
        ]);
    }
    public function validasiDataMf(string $id)
    {
        $transaction = MegaFinanceTransaction::find($id);
        if (!$transaction) {
            return redirect('/ppob/leasing')->with('notification', 'Data transaksi tidak ditemukan.');
        }
        return view('ppob.mega-leasing.mega-finance.validasi-data', [
            'title' => 'Validasi Data Mega Finance',
            'data' => $transaction
        ]);
    }

    public function bayarTagihan(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required',
            'productCode' => 'required'
        ]);

        if ($request->productCode == 'FNMAF') {
            $dataTransaksi = MegaAutoFinanceTransaction::find($request->transaction_id);
            if (!$dataTransaksi) {
                return redirect('/ppob/leasing')->with('notification', 'Data transaksi tidak ditemukan.');
            }
        }

        if ($request->productCode == 'MEGAFIND') {
            $dataTransaksi = MegaFinanceTransaction::find($request->transaction_id);
            if (!$dataTransaksi) {
                return redirect('/ppob/leasing')->with('notification', 'Data transaksi tidak ditemukan.');
            }
        }
        if ($request->productCode == 'FNMEGA') {
            $dataTransaksi = MegaCentralFinanceTransaction::find($request->transaction_id);
            if (!$dataTransaksi) {
                return redirect('/ppob/leasing')->with('notification', 'Data transaksi tidak ditemukan.');
            }
        }

        if (!in_array($request->productCode, ['FNMAF', 'MEGAFIND', 'FNMEGA'])) {
            return redirect('/ppob')->with('notification', 'Kategori produk tidak tersedia');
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
            "partnerReferenceNo" => $dataTransaksi->id . '-' . $dataTransaksi->product_code,
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/leasing/" . $dataTransaksi->product_code . "/bukti-pembayaran/$dataTransaksi->id",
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

    public function buktiPembayaranMf(string $jenisTransaksi, string $id)
    {

        if ($jenisTransaksi == 'MEGAFIND') {
            $transaction = MegaFinanceTransaction::find($id);
            if (!$transaction) {
                return redirect('/ppob')->with('notification', 'Data transaksi tidak ditemukan.');
            }

            if ($transaction->transaction_status == 'pending') {
                return redirect('/ppob');
            }

            if ($transaction->transaction_status == 'paid_but_failed') {
                return view('help.paid-but-failed', [
                    'title' => 'Pembayaran berhasil namun gagal',
                    'data' => $transaction->ref_id,
                ]);
            }

            return view('ppob.mega-leasing.mega-finance.bukti-pembayaran', [
                'title' => 'Bukti Pembayaran Mega Auto Finance',
                'totalPrice' => $transaction->total_bayar
            ]);
        }
        if ($jenisTransaksi == 'FNMAF') {
            $transaction = MegaAutoFinanceTransaction::find($id);
            if (!$transaction) {
                return redirect('/ppob')->with('notification', 'Data transaksi tidak ditemukan.');
            }

            if ($transaction->transaction_status == 'pending') {
                return redirect('/ppob');
            }

            if ($transaction->transaction_status == 'paid_but_failed') {
                return view('help.paid-but-failed', [
                    'title' => 'Pembayaran berhasil namun gagal',
                    'data' => $transaction->ref_id,
                ]);
            }

            return view('ppob.mega-leasing.mega-auto-finance.bukti-pembayaran', [
                'title' => 'Bukti Pembayaran Mega Auto Finance',
                'totalPrice' => $transaction->bill_amount
            ]);
        }
        if ($jenisTransaksi == 'FNMEGA') {
            $transaction = MegaCentralFinanceTransaction::find($id);
            if (!$transaction) {
                return redirect('/ppob')->with('notification', 'Data transaksi tidak ditemukan.');
            }

            if ($transaction->transaction_status == 'pending') {
                return redirect('/ppob');
            }

            if ($transaction->transaction_status == 'paid_but_failed') {
                return view('help.paid-but-failed', [
                    'title' => 'Pembayaran berhasil namun gagal',
                    'data' => $transaction->ref_id,
                ]);
            }

            return view('ppob.mega-leasing.mega-central-finance.bukti-pembayaran', [
                'title' => 'Bukti Pembayaran Mega Central Finance',
                'totalPrice' => $transaction->bill_amount
            ]);
        }
    }
}
