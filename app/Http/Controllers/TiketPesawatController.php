<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Helpers\DanaHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\FlightTransaction;
use App\Models\TouristDestinations;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\FlightTransactionPassenger;
use Laravel\Pail\ValueObjects\Origin\Console;
use App\Http\Controllers\Auth\BossbillerController;
use App\Http\Controllers\Transaction\DanaController;

class TiketPesawatController extends Controller
{
    // https://web.klikmbc.biz/json/getcodearea-json

    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/pesawat/relay';
    }

    public function index()
    {
        $alltour = TouristDestinations::all();
        return view('tiket-pesawat.tiket-pesawat', [
            'title' => 'Cari Tiket Pesawat',
            'alltour' => $alltour
        ]);
    }

    public function cariPenerbangan(Request $request)
    {
        $request->validate([
            'asal' => 'required|string',
            'tujuan' => 'required|string',
            'tanggal' => 'required|date',
            'dewasa' => 'required|numeric|min:0',
            'anak' => 'required|numeric|min:0',
            'balita' => 'required|numeric|min:0',
        ]);

        if ($request->dewasa <= 0 && $request->anak <= 0 && $request->balita <= 0) {
            return redirect()->back()->with('notification', 'Silahkan pilih penumpang terlebih dahulu');
        }

        if ($request->tanggal < now()) {
            return redirect()->back()->with('notification', 'Tanggal Tidak boleh di isi tanggal yang telah berlalu');
        }

        $searchurl = 'https://api.tiketq.com/api/search';
        try {
            $response = Cache::remember(
                'penerbangan_tersedia_' . md5(json_encode([
                    $request->asal,
                    $request->tujuan,
                    $request->tanggal,
                    $request->dewasa,
                    $request->anak,
                    $request->balita,
                ])),
                now()->addMinutes(10), // waktu cache, contoh 10 menit
                function () use ($request, $searchurl) {
                    return Http::asForm()
                        ->timeout(60)
                        ->post($searchurl, [
                            'departure'     => $request->asal,
                            'arrival'       => $request->tujuan,
                            'departureDate' => $request->tanggal,
                            'returnDate'    => '',
                            'adult'         => $request->dewasa,
                            'child'         => $request->anak,
                            'infant'        => $request->balita,
                        ])->json();
                }
            );

            $data = $response;
            // Log::info('data penerbangan', [
            //     'body' =>  [
            //         'departure' => $request->asal,
            //         'arrival' => $request->tujuan,
            //         'departureDate' => $request->tanggal,
            //         'returnDate' => '',
            //         'adult' => $request->dewasa,
            //         'child' => $request->anak,
            //         'infant' => $request->balita,
            //     ],
            //     'response' => $data
            // ]);
            $allFlights = [];

            // gabungkan semua flight ke dalam satu array
            foreach ($data['data'] as $group) {
                foreach ($group as $flight) {
                    $allFlights[] = $flight;
                }
            }

            //urutkan berdasarkan harga termurah
            usort($allFlights, function ($a, $b) {
                return $a['classes'][0][0]['price'] - $b['classes'][0][0]['price'];
            });



            $totalpassenger = $request->dewasa + $request->anak + $request->balita;

            $allFlightsAvailable = array_filter($allFlights, function ($item) use ($totalpassenger) {

                $totalseat = $item['classes'][0][0]['availability'];

                return $totalseat !== 0 && $totalseat >= $totalpassenger;
            });



            // Bandara asal
            $bandaraasal = Cache::remember("airport_{$request->asal}", 86400, function () use ($request) {
                $response = Http::timeout(10)->get("https://api.tiketq.com/api/search-airport/{$request->asal}");
                return $response->successful() ? $response->json() : [];
            });

            // Bandara tujuan
            $bandaratujuan = Cache::remember("airport_{$request->tujuan}", 86400, function () use ($request) {
                $response = Http::timeout(10)->get("https://api.tiketq.com/api/search-airport/{$request->tujuan}");
                return $response->successful() ? $response->json() : [];
            });


            return view('tiket-pesawat.penerbangan-tersedia', [
                'title' => 'Penerbangan Tersedia',
                'datapenerbangan' => $allFlightsAvailable,
                'asal' => $bandaraasal[0],
                'tujuan' => $bandaratujuan[0],
                'dewasa' => $request->dewasa,
                'anak' => $request->anak,
                'balita' => $request->balita,
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal mengambil jadwal pesawat', [
                'message' => $e->getMessage()
            ]);
        }
    }

    public function formBookingView(Request $request)
    {
        $data = $request->validate([
            'flightCode' => 'required',
            'isInternational' => 'required',
            'searchId' => 'required',
            'dewasa' => 'required|numeric',
            'anak' => 'required|numeric',
            'balita' => 'required|numeric',
            'price' => 'required|numeric',
            'asal' => 'required',
            'tujuan' => 'required',
            'tanggal_keberangkatan' => 'required',
            'tanggal_kedatangan' => 'required',
            'jam_keberangkatan' => 'required',
            'jam_kedatangan' => 'required',
            'kode_bandara_asal' => 'required',
            'kode_bandara_tujuan' => 'required',
            'waktu_penerbangan' => 'required',
            'jenis_penerbangan' => 'required',
            'logo_maskapai' => 'required',
        ]);

        $totalHarga = [
            'ticket' => $request['price'],
            'admin' => 0,
            'total_price' => $request['price']
        ];
        $urlapinegara = 'https://restcountries.com/v3.1/all?fields=name,cca2';
        $daftarNegara = Http::get($urlapinegara)->json();
        return view('tiket-pesawat.form-booking-tiket-pesawat', [
            'title' => 'Booking Tiket Pesawat',
            'data' => $data,
            'price' => $totalHarga,
            'daftarNegara' => $daftarNegara
        ]);
    }

    public function bookingPenerbangan(Request $request)
    {

        $request->validate([
            'searchId' => 'required',
            'dewasa' => 'required|numeric',
            'anak' => 'required|numeric',
            'balita' => 'required|numeric',
        ]);

     
        $dataToBook = [
            'f' => 'book',
            'searchId' => $request['searchId'],
            'adult' => $request['dewasa'],
            'child' => $request['anak'],
            'infant' => $request['balita'],
            'passengers' => [
                'adults' => [],
                'children' => [],
                'infants' => [],
            ],
            'buyer' => [
                'telp_number' => $request['nohp_buyer'],
                'mobile_number' => $request['nohp_buyer'],
                'email' => $request['email_buyer'],

            ],
        ];

        Log::info('debugging pesawat', [
            'flight code' => $request->flightCode,
            'data booking' => $dataToBook
        ]);

        if ($request['dewasa'] > 0) {
            for ($nomor = 1; $nomor <= (int) $request['dewasa']; $nomor++) {
                $dewasa = [
                    'title' => $request['title']['dewasa'][$nomor],
                    'first_name' => $request['first_name']['dewasa'][$nomor],
                    'last_name' => $request['last_name']['dewasa'][$nomor] ?? '',
                    'date_of_birth' => Carbon::parse($request['tanggal_lahir']['dewasa'][$nomor])->format('m/d/Y'),
                    'nationality' => $request['nationality']['dewasa'][$nomor] ?? '',
                    'passport_number' => $request['passport_number']['dewasa'][$nomor] ?? '',
                    'passport_issue_date' => isset($request['passport_issue_date']['dewasa'][$nomor]) ?  Carbon::parse($request['passport_issue_date']['dewasa'][$nomor])->format('m/d/Y') : '',
                    'passport_expiry_date' => isset($request['passport_expiry_date']['dewasa'][$nomor]) ?  Carbon::parse($request['passport_expiry_date']['dewasa'][$nomor])->format('m/d/Y') : '',
                    'passport_issuing_country' => $request['passport_issuing_country']['dewasa'][$nomor] ?? '',
                ];


                array_push($dataToBook['passengers']['adults'], $dewasa);
            }
        }
        if ($request['anak'] > 0) {
            for ($nomor = 1; $nomor <= (int) $request['anak']; $nomor++) {
                $anak = [
                    'title' => $request['title']['anak'][$nomor],
                    'first_name' => $request['first_name']['anak'][$nomor],
                    'last_name' => $request['last_name']['anak'][$nomor]  ?? '',
                    'date_of_birth' => Carbon::parse($request['tanggal_lahir']['anak'][$nomor])->format('m/d/Y'),
                    'nationality' => $request['nationality']['anak'][$nomor] ?? '',
                    'passport_number' => $request['passport_number']['anak'][$nomor] ?? '',
                    'passport_issue_date' => isset($request['passport_issue_date']['anak'][$nomor]) ?  Carbon::parse($request['passport_issue_date']['anak'][$nomor])->format('m/d/Y') : '',
                    'passport_expiry_date' => isset($request['passport_expiry_date']['anak'][$nomor]) ?  Carbon::parse($request['passport_expiry_date']['anak'][$nomor])->format('m/d/Y') : '',
                    'passport_issuing_country' => $request['passport_issuing_country']['anak'][$nomor] ?? '',
                ];

                array_push($dataToBook['passengers']['children'], $anak);
            }
        }
        if ($request['balita'] > 0) {
            for ($nomor = 1; $nomor <= (int) $request['balita']; $nomor++) {
                $balita = [
                    'title' => $request['title']['balita'][$nomor],
                    'first_name' => $request['first_name']['balita'][$nomor],
                    'last_name' => $request['last_name']['balita'][$nomor]  ?? '',
                    'date_of_birth' => Carbon::parse($request['tanggal_lahir']['balita'][$nomor])->format('m/d/Y'),
                    'nationality' => $request['nationality']['balita'][$nomor] ?? '',
                    'passport_number' => $request['passport_number']['balita'][$nomor] ?? '',
                    'passport_issue_date' => isset($request['passport_issue_date']['balita'][$nomor]) ?  Carbon::parse($request['passport_issue_date']['balita'][$nomor])->format('m/d/Y') : '',
                    'passport_expiry_date' => isset($request['passport_expiry_date']['balita'][$nomor]) ?  Carbon::parse($request['passport_expiry_date']['balita'][$nomor])->format('m/d/Y') : '',
                    'passport_issuing_country' => $request['passport_issuing_country']['balita'][$nomor] ?? '',
                ];

                array_push($dataToBook['passengers']['infants'], $balita);
            }
        }


        Log::info('data body booking pesawat', [
            'body' => $dataToBook
        ]);
     
        $response = Http::post($this->URL, $dataToBook);

        // FOR UAT
        Log::info('RESPONSE POST BOOKING PENERBANGAN', [
            'RESPONSE' => $response,
            'STATUS' => $response->getStatusCode(),
            'RESPONSE POST BOOKING PENERBANGAN' => $response->json()
        ]);
        if ($response->failed()) {
            return redirect('/')->with('notification', 'Gagal melakukan booking penerbangan, silahkan coba lagi');
        }

        if ($response->json('rc') == '38') {
            return redirect('/')->with('notification', $response->json('msg'));
        }
        if ($response->json('rc') != '00') {
            return redirect('/')->with('notification', $response->json('msg'));
        }

        $databooking = $response->json('data');

        $databoking = [
            'booking_code' => $databooking['bookingCode'],
            'price' => $databooking['nominal'],
            'buyer_phone' => $request['nohp_buyer'],
            'buyer_email' => $request['email_buyer'],
            'buyer_name' => $request['nama_buyer'],
            'status' => 'belum_dibayar',
            'origin_name' => $databooking['flightdetail'][0]['originName'],
            'destination_name' => $databooking['flightdetail'][0]['destinationName'],
            'departure_date' => $databooking['flightdetail'][0]['departureDate'],
            'created_at' => now()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
        ];

        if (Auth::check()) {
            $databoking['user_id'] = Auth::user()->id;
        }

        $databookingdatabase = FlightTransaction::create($databoking);

        foreach ($dataToBook['passengers'] as $data) {

            foreach ($data as $person) {
                $dataperson = [
                    'flight_transaction_id' => $databookingdatabase->id,
                    'title' => $person['title'],
                    'first_name' => $person['first_name'],
                    'last_name' => $person['last_name'],
                    'date_of_birth' => Carbon::parse($person['date_of_birth'])->format('Y-m-d'),
                ];

                if (!empty($person['nationality'])) $dataperson['nationality'] = $person['nationality'];
                if (!empty($person['passport_number'])) $dataperson['passport_number'] = $person['passport_number'];
                if (!empty($person['passport_issue_date'])) $dataperson['passport_issue_date'] = Carbon::parse($person['passport_issue_date'])->format('Y-m-d');
                if (!empty($person['passport_expiry_date'])) $dataperson['passport_expiry_date'] = Carbon::parse($person['passport_expiry_date'])->format('Y-m-d');
                if (!empty($person['passport_issuing_country'])) $dataperson['passport_issuing_country'] = $person['passport_issuing_country'];

                FlightTransactionPassenger::create($dataperson);
            }
        }


        return view('tiket-pesawat.pembayaran-tiket-pesawat',
            [
                'title' => 'Pembayaran Tiket Pesawat',
                'databooking' => $response->json()['data'],
                'databookingdatabase' => $databookingdatabase,
                'buyer_name' => $request['nama_buyer'],
                'buyer_email' => $request['email_buyer'],
                'buyer_phone' => $request['nohp_buyer'],
            ]
        );
    }

    public function bayarTiketPesawat(string $bookingCode)
    {

        $transaction = FlightTransaction::where('booking_code', $bookingCode)->first();

        if (!$transaction) {
            return redirect('/')->with('notification', 'Booking tidak ditemukan');
        }

        $randomNumber = rand(10000000, 1000000000);

        $datareqbooking = [
            "f" => "bookInfo",
            "bookingCode" => $bookingCode,
        ];
        $response =  Http::post($this->URL, $datareqbooking);

        Log::info('RESPONSE POST BOOK INFO PENERBANGAN', [
            'RESPONSE STATUS' => $response->status(),
            'RESPONSE POST BOOK INFO PENERBANGAN' => $response->json()
        ]);

        if ($response->failed()) {
            Log::info('RESPONSE POST BOOK INFO FAILED', [
                'RESPONSE BODY' => $response->body(),
                'RESPONSE STATUS' => $response->status(),
                'RESPONSE POST BOOK INFO PENERBANGAN' => $response->json()
            ]);
            return redirect('/')->with('notification', 'Gagal melakukan booking');
        }

        $responsedata = $response->json();

        if ($responsedata['rc'] != 0) {
            return redirect('/')->with('notification', $responsedata['msg']);
        }
        $data = $responsedata['data'];

        $payload = [
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Booking Tiket Pesawat',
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
                "value" => config('app.env') == 'production' ? ($data['nominal'] . '.00') : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $transaction->id . '-TP',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/tiket-pesawat/bukti-pembayaran/$transaction->id",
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
        $privatekey  = DanaHelper::getPrivateKey();


        $signature = DanaController::getSignature($data, $privatekey);

        $response = Http::withHeaders([
            'X-PARTNER-ID' =>  config('dana.partner_id'),
            'X-TIMESTAMP' =>  $timestamp,
            'X-EXTERNAL-ID' =>  $randomNumber,
            'X-SIGNATURE' =>  $signature,
            'CHANNEL-ID' =>  config('dana.channel_id'),
            'Content-Type' => 'application/json'
        ])->post((config('app.env') != 'production' ? "https://api.sandbox.dana.id" : "https://api.saas.dana.id") . "/v1.0/payment-gateway/payment.htm", $payload);

        // FOR UAT
        Log::info('RESPONSE POST DANA WEB REDIRECT URL', [
            'RESPONSE POST DANA WEB REDIRECT URL' => $response->json()
        ]);
        if ($response->successful()) {
            return redirect()->away($response->json('webRedirectUrl'));
        } else {
            return redirect('/')->withErrors(['error' => 'Gagal melakukan checkout dengan DANA.']);
        }
    }

    public function buktiPembayaran(string $transactionId)
    {
        $datatransaksi = FlightTransaction::where('id', $transactionId)->first();

        if (!$datatransaksi) {
            return redirect('/')->with('notification', 'Data transaksi tidak ditemukan');
        }

        if ($datatransaksi->status == 'belum_dibayar') {
            return redirect('/')->with('notification', 'Data transaksi belum dibayar');
        }
        $responsebookinfo = Http::post($this->URL, [
            'f' => 'bookInfo',
            'bookingCode' => $datatransaksi->booking_code,
        ]);

        if ($responsebookinfo->failed()) {
            return redirect('/')->with('notification', 'Gagal mendapatkan info booking,silahkan coba lagi');
        }

        if ($responsebookinfo->json()['rc'] != '00') {
            return redirect('/')->with('notification', $responsebookinfo->json()['msg']);
        }

        $databooking = $responsebookinfo->json()['data'];

        if (!empty($databooking['tiket_pdf'])) {
            $datatransaksi->eticketpdf = $databooking['tiket_pdf'];
            $datatransaksi->save();
        }



        return view('tiket-pesawat.penerimaan-tiket-pesawat', [
            'title' => 'Penerimaan Tiket Pesawat',
            'data' => $databooking,
            'transaction' => $datatransaksi,
        ]);
    }

    public function cekBookingTiketPesawat(Request $request)
    {
        $request->validate([
            'booking_code' => 'required'
        ]);


        $payload = [
            'f' => 'bookInfo',
            'bookingCode' => Str::upper($request->booking_code)
        ];

        $responseCekbooking = Http::post($this->URL, $payload);

        if ($responseCekbooking->failed()) {
            return redirect()->back()->with('notification', 'Gagal melakukan check booking,silahkan coba lagi');
        }

        if ($responseCekbooking->json()['rc'] != '00') {
            return redirect()->back()->with('notification', $responseCekbooking->json()['msg']);
        }

        $databooking = $responseCekbooking->json()['data'];
        $kodebooking = $databooking['bookingCode'];

        $datatransaksi = FlightTransaction::where('booking_code', $kodebooking)->first();

        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Data transaksi tidak ditemukan');
        }

        if (!empty($databooking['tiket_pdf'])) {
            $datatransaksi->eticketpdf = $databooking['tiket_pdf'];
            $datatransaksi->save();
        }

        return redirect('/tiket-pesawat/bukti-pembayaran/' . $datatransaksi->id);
    }

    public function formCekBookingTiketPesawat()
    {
        return view('tiket-pesawat.form-cek-booking-tiket-pesawat', [
            'title' => 'Cek Booking Tiket Pesawat'
        ]);
    }
}
