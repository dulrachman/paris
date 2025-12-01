<?php

namespace App\Http\Controllers\PPOB;

use App\Helpers\DanaHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PdamTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Transaction\DanaController;
use App\Models\PdamTransactionDetail;

class PdamController extends Controller
{

    private $URL;


    private $listpdam =  [
        'PDAM KAB Banyumas' => 'PDAM400011',
        'PDAM Kabupaten Kebumen' => 'PDAM400021',
        'PDAM Kabupaten Cilacap' => 'PDAM400051',
        'PDAM Kabupaten Sleman' => 'PDAM400071',
        'PDAM Kabupaten Boyolali' => 'PDAM400081',
        'PDAM Kabupaten Pekalongan' => 'PDAM400101',
        'PDAM Kabupaten Karanganyar' => 'PDAM400121',
        'PDAM Kabupaten Wonogiri' => 'PDAM400141',
        'PDAM Kabupaten Situbondo' => 'PDAM400161',
        'PDAM Kabupaten Bondowoso' => 'PDAM400191',
        'PDAM Kabupaten Semarang' => 'PDAM400201',
        'PDAM Purworejo' => 'PDAM400211',
        'PDAM Kabupaten Bandung' => 'PDAM400221',
        'PDAM Kota Banjarmasin' => 'PDAM400231',
        'PDAM Kota Surakarta' => 'PDAM400251',
        'PDAM Kota Madiun' => 'PDAM400261',
        'PDAM Kab Purbalingga' => 'PDAM400271',
        'PDAM Kabupaten Malang' => 'PDAM400281',
        'PDAM Kabupaten Rembang' => 'PDAM400301',
        'PDAM Kabupaten Lombok Tengah' => 'PDAM400311',
        'PDAM Kota Salatiga' => 'PDAM400321',
        'PDAM Kabupaten Wonosobo' => 'PDAM400331',
        'PERUMDA Air Minum Tirta Baribis' => 'PDAM400341',
        'PDAM Kabupaten Jember' => 'PDAM400351',
        'PDAM Kabupaten Buleleng' => 'PDAM400371',
        'PDAM Mataram' => 'PDAM400381',
        'PDAM Intan Banjar' => 'PDAM400401',
        'PDAM Kabupaten Temanggung' => 'PDAM400411',
        'PDAM Kabupaten Sukoharjo' => 'PDAM400511',
        'PDAM Kota Banjar' => 'PDAM400111',
        'PDAM Kab Probolinggo' => 'PDAM400171',
        'PDAM Kab Blora' => 'PDAM400421',
        'PDAM Kota Denpasar' => 'PDAM400541',
        'PDAM Kab Pati' => 'PDAM400591',
        'PDAM kab Jepara' => 'PDAM400091',
        'PDAM Kab Klungkung' => 'PDAM400601',
        'PDAM LAMPUNG' => 'PDAM400501',
        'PDAM Kota Bogor' => 'PDAM400701',
        'PDAM Kab. Bogor' => 'PDAM400711',
        'PDAM Kota Depok' => 'PDAM400691',
        'PDAM Kab. Badung' => 'PDAM400551',
        'PDAM Kota Malang' => 'PDAM400471',
        'PDAM Kota Samarinda' => 'PDAM400571',
        'PDAM Kab. Barabai' => 'PDAM400361',
        'PDAM Kab. Lumajang' => 'PDAM400731',
        'PDAM Kab. Bojonegoro' => 'PDAM400741',
        'PDAM Kab. Kulonprogo' => 'PDAM400751',
        'PDAM Kota Pontianak' => 'PDAM400761',
        'PDAM Pangkalan Bun' => 'PDAM400771',
        'PDAM Kab. Polewali Mandar' => 'PDAM400791',
        'PDAM Kabupaten Balangan' => 'PDAM400811',
        'PDAM Kabupaten Pasaman' => 'PDAM400821',
        'PDAM Kabupaten Mamuju' => 'PDAM400851',
        'PDAM ATB Batam' => 'PDAM400581',
        'PDAM Kota Tegal' => 'PDAM400871',
        'PDAM Kota Palembang' => 'PDAM400481',
        'PDAM Palyja Jakarta' => 'PDAM400441',
        'PDAM Aetra Jakarta' => 'PDAM400451',
        'PDAM Kabupaten Sumedang' => 'PDAM400631',
        'PDAM Kabupaten Banyuwangi' => 'PDAM400611',
        'PDAM Kabupaten Ciamis' => 'PDAM400621',
        'PDAM Kabupaten Jombang' => 'PDAM400651',
        'PDAM Kabupaten Ponorogo' => 'PDAM400681',
        'PDAM Kabupaten Garut' => 'PDAM400661',
        'PDAM Klaten' => 'PDAM400721',
        'PDAM Kota Manado' => 'PDAM400941',
        'PDAM Kabupaten Takalar' => 'PDAM400981',
        'PDAM Kota Balikpapan' => 'PDAM400991',
        'PDAM Kabupaten Berau' => 'PDAM401011',
        'PDAM Kabupaten Subang' => 'PDAM401051',
        'PDAM Kabupaten Tasikmalaya' => 'PDAM401061',
        'PDAM Kabupaten Cianjur' => 'PDAM401071',
        'PDAM Kota Cirebon' => 'PDAM401081',
        'PDAM Kabupaten Karawang' => 'PDAM401091',
        'PDAM Kabupaten Kuningan' => 'PDAM401121',
        'PDAM Kota Medan' => 'PDAM401131',
        'PDAM Kabupaten Cirebon' => 'PDAM401161',
        'PDAM Kabupaten Batang' => 'PDAM401151',
        'PDAM ATS Palembang' => 'PDAM400641',
        'PDAM Kota Bandung' => 'PDAM400461',
        'PDAM Kabupaten Sidoarjo' => 'PDAM400561',
        'PDAM II Tirtanadi MEDAN' => 'PDAM1002',
        'PDAM II TB Kota Tangerang' => 'PDAM1001',
        'PDAM II Batang' => 'PDAM1156',
        'PDAM Tirta Intan Kab Garut' => 'PDAM1135',
        'PDAM II Kota Bekasi' => 'PDAM1142',
        'PDAM Padang Pariaman' => 'PDAM4201970',
        'PDAM Kab Mojokerto' => 'PDAM4200941',
        'PDAM Kab Tapin' => 'PDAM4200954',
        'PDAM Tirta Khayangan' => 'PDAM4200985',
        'PDAM Kab Sinjai' => 'PDAM4201977',
        'PDAM Kab Bangkalan' => 'PDAM4200915',
        'PDAM Kota Pasuruan' => 'PDAM4200973',
        'PDAM Kab Belu' => 'PDAM4201936',
        'PDAM Tomohon' => 'PDAM4201937',
        'PDAM Wajo' => 'PDAM4201938',
        'PDAM Pacitan' => 'PDAM4201969',
        'PDAM Pasaman' => 'PDAM4201971',
        'PDAM Tirta Muaro Jambi' => 'PDAM4201974',
        'PDAM Tirta Merangin Jambi' => 'PDAM4201976',
        'PDAM Tebo' => 'PDAM4201978',
        'PDAM Tirta Batuah Sarolangun' => 'PDAM4201979',
        'PDAM Enrekang' => 'PDAM4201980',
        'PDAM Bukit Tinggi' => 'PDAM4201981',
        'PDAM Lima Puluh Kota' => 'PDAM4201983',
        'PDAM Kab Sidrap' => 'PDAM4201984',
        'PDAM Wae Mebliling Kab Manggarai Barat' => 'PDAM4201986',
        'PDAM Majene' => 'PDAM4201987',
        'PDAM Maluku Tenggara' => 'PDAM4201988',
        'PDAM Tirta Kencana Kabupaten Timor Tengah Utara' => 'PDAM4201989',
        'PDAM Kepulauan Sula' => 'PDAM4201992',
        'PDAM Sampit' => 'PDAM4201000',
        'PDAM Bandung Barat' => 'PDAM4200914',
        'PDAM Kota Cilegon' => 'PDAM4201329',
        'PDAM Kab Nias' => 'PDAM4201942',
        'PDAM Kota Semarang' => 'PDAM4200978',
        'PT Air Manado Sulawesi Utara' => 'PDAM4201002',
        'PDAM Kab Gresik' => 'PDAM4200995',
        'PDAM Kota Kediri' => 'PDAM4200996',
        'PDAM Kab Kisaran' => 'PDAM4201003',
        'PDAM Kab Brebes' => 'PDAM4200923',
        'PDAM Kab Indramayu' => 'PDAM4201311',
        'PDAM Kota Padang' => 'PDAM4201422',
        'PDAM Kabupaten Pasuruan' => 'PDAM4200943',
        'PDAM Kabupaten Pandeglang' => 'PDAM4201332',
        'PDAM Tirta Kepri' => 'PDAM4201935',
    ];

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }
    public function index()
    {
        return view('ppob.pdam', [
            'title' => 'Pelayanan PDAM',
            'pdamlist' => $this->listpdam
        ]);
    }
    public function cariPdam(Request $request)
    {
        $pdam = $this->listpdam[$request->pdam] ?? null;
        $keyword = $request->keyword;

        $filteredPdam = array_filter($this->listpdam, function ($key) use ($keyword) {
            return strpos(Str::lower($key), Str::lower($keyword)) !== false;
        }, ARRAY_FILTER_USE_KEY);

        $newarray = collect($filteredPdam)->map(function ($value, $key) {
            return [
                'nama' => $key,
                'kode' => $value
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'data' => $newarray,
        ]);
    }

    public function inquiryRequest(Request $request)
    {


        if (!isset($request->pdamid) || !isset($request->idpel)) {
            return redirect()->back()->with('notification', 'ID Pelanggan dan PDAM ID tidak boleh kosong.');
        }

        $request->validate([
            'idpel' => 'required',
            'pdamid' => 'required',
        ]);



        try {
            $body = [
                'func' => 'ppInquiry',
                'productCode' => $request->pdamid,
                'idPel' => $request->idpel,
            ];

            $data = Http::post($this->URL, $body)->throw()->json('data');

            Log::info('PDAM INQUIRY DATA', [
                'RESPONSE DATA' => $data
            ]);


            if ($data['responseCode'] != '00') {
                return redirect()->back()->with('notification', $data['message']);
            }

            $datatransaksi = [
                'id_pel' => $data['idpel'],
                'nama' => $data['nama'],
                'jumlah_tagihan' => $data['jumlahTagihan'],
                'reff' => !empty($data['reff']) ? $data['reff'] : null,
                'product_code' => $data['productCode'],
                'ref_id' =>  $data['refID'],
                'total_tagihan' => $data['totalTagihan'],
            ];

            if (Auth::check()) {
                $datatransaksi['user_id'] = Auth::user()->id;
            }

            $datatransaksipdam = PdamTransaction::create($datatransaksi);


            $datatagihan = [];
            foreach ($data['tagihan'] as $key => $tagihan) {
                $pertagihan = [
                    'id' => Str::ulid(),
                    'pdam_transaction_id' => $datatransaksipdam->id,
                    'periode' => $tagihan['periode'],
                    'pemakaian' => $tagihan['pemakaian'],
                    'meter_awal' => $tagihan['meterAwal'],
                    'meter_akhir' =>  $tagihan['meterAkhir'],
                    'nilai_tagihan' =>  $tagihan['nilaiTagihan'],
                    'penalty' => $tagihan['penalty'],
                    'tagihan_lain' => $tagihan['tagihanLain'],
                    'admin' => $tagihan['admin'],
                    'total' => $tagihan['total'],
                    'tarif' => !empty($tagihan['tarif']) ? $tagihan['tarif']  : null,
                    'alamat' => !empty($tagihan['alamat']) ?  $tagihan['alamat']  : null,
                    'fee' =>  $tagihan['fee'],
                    'created_at' => now('Asia/Jakarta'),
                ];

                array_push($datatagihan, $pertagihan);
            }


            PdamTransactionDetail::insert($datatagihan);

            return redirect('/ppob/pdam/validasi-data/' . $datatransaksipdam->ref_id);
        } catch (\Exception $e) {
            Log::error("Gagal melakukan inquiry request PDAM", [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Gagal melakukan inquiry request pada transaksi anda');
        }
    }

    public function pdamPayment(Request $request)
    {
        $request->validate([
            'ref_id' => 'required',
        ]);

        $refid = $request->ref_id;

        $tagihan = PdamTransaction::where('ref_id', $refid)->value('total_tagihan');

        $randomNumber = rand(10000000, 1000000000);

        /** 
         * bisa pake format ini kalo misalkan iso8601 salah
         * format('Y-m-d\TH:i:sP')
         */

        $payload = [
            'validUpTo' => now()->addMinutes(5)->setTimezone('Asia/Jakarta')->toIso8601String(),
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Pembayaran PDAM',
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
                "value" => config('app.env') == 'production' ? ($tagihan . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $refid . '-PDAM',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/ppob/pdam/bukti-pembayaran/$refid",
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

    public function buktiPembayaranPdam(string $refid)
    {
        $datatransaksi = PdamTransaction::where('ref_id', $refid)->first();

        if ($datatransaksi->transaction_status == 'pending') {
            return redirect('/');
        }

        if ($datatransaksi->transaction_status == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => 'Transaksi Gagal',
                'data' => $datatransaksi->ref_id
            ]);
        }


        return view('ppob.bukti-pembayaran-pdam', [
            'title' => 'Bukti Pembayaran PDAM',
            'totaltagihan' => $datatransaksi->total_tagihan
        ]);
    }

    public function validasiData(string $refId)
    {
        $data = PdamTransaction::where('ref_id', $refId)->first();
        if (!$data) return redirect('/ppob/pdam')->with('notification', 'Gagal mengambil data untuk divalidasi');
        return view('ppob.pdam-detail-tagihan', [
            'title' => 'Detail Tagihan PDAM',
            'data' => $data,
        ]);
    }
}
