<?php

namespace App\Http\Controllers\Travel;

use Carbon\Carbon;
use App\Models\Tourist;
use Midtrans\Transaction;
use App\Helpers\DanaHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TouristDestinations;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\TouristDestinationTransactions;
use App\Http\Controllers\Transaction\DanaController;

class TravelController extends Controller
{

    public function index()
    {

        $destinasi = TouristDestinations::all();
        return view('travel.index', [
            'title' => 'Seluruh Destinasi Wisata',
            'data' => $destinasi
        ]);
    }

    public function detailDestinasi(int $id)
    {
        $tour = TouristDestinations::with(['images', 'category'])->where('id', $id)->first();

        if (!$tour) {
            return redirect()->back()->with('notification', 'Tour tidak lagi tersedia');
        }

        return view('travel.travel-detail-destinasi', [
            'title' => 'Detail Destinasi',
            'tour' => $tour
        ]);
    }
    public function viewFormDestinasi()
    {
        return view('travel.travel-form-destinasi', [
            'title' => 'Form Destinasi'
        ]);
    }

    public function getTourDestination(Request $request)
    {
        $tourdestination = TouristDestinations::with(['images', 'category'])->where('id', $request->id)->first();
        if (!$tourdestination) {
            return response()->json(['data' => $tourdestination, 'status' => 'Gagal,data tidak ditemukan'], 500);
        }
        return response()->json(['data' => $tourdestination, 'status' => 'berhasil'], 200);
    }

    public function createTourReservationView(Request $request)
    {
        $request->validate([
            'id-destinasi' => 'required',
            'jumlah-turis-dewasa' => 'required|min:0',
            'jumlah-turis-anak' => 'required|min:0',
            'jumlah-turis-balita' => 'required|min:0',
            'tanggal-jam-reservasi' => 'required|min:0',
        ]);
        $destinasi = TouristDestinations::find($request['id-destinasi']);
        if (!$destinasi) {
            return redirect()->back()->with('notification', 'Destinasi Tidak Lagi Tersedia');
        }

        if ($request['jumlah-turis-dewasa'] == 0 && $request['jumlah-turis-anak'] ==  0 && $request['jumlah-turis-balita'] == 0) {
            return redirect()->back()->with('notification', 'Silahkan isi jumlah pengunjung terlebih dahulu');
        }

        $totalturis = $request['jumlah-turis-dewasa'] + $request['jumlah-turis-anak'] + $request['jumlah-turis-balita'];
        if ($totalturis < $destinasi->minimum_total_tourist) {
            return redirect()->back()->with('notification', "Kamu memesan untuk $totalturis orang,terdapat minimal " . $destinasi->minimum_total_tourist . " orang untuk booking destinasi ini");
        }


        $tanggaljamreservasi = $request['tanggal-jam-reservasi'];

        $dataturis = [
            'dewasa' => [
                'harga' => $request['jumlah-turis-dewasa'] * $destinasi->price_adult,
                'jumlah_turis' => $request['jumlah-turis-dewasa']
            ],
            'anak' => [
                'harga' => $request['jumlah-turis-anak']  * $destinasi->price_child,
                'jumlah_turis' => $request['jumlah-turis-anak']
            ],
            'balita' => [
                'harga' => $request['jumlah-turis-balita'] * $destinasi->price_infant,
                'jumlah_turis' => $request['jumlah-turis-balita']
            ],
        ];


        $total = $dataturis['dewasa']['harga'] + $dataturis['anak']['harga'] + $dataturis['balita']['harga'];



        return view('travel.travel-form-destinasi', [
            'title' => 'Form Reservasi Destinasi',
            'dataturis' => $dataturis,
            'destinasi' => $destinasi,
            'total' => $total,
            'tanggal' => $tanggaljamreservasi
        ]);
    }


    public function tourCreateAndPayDana(Request $request)
    {

        $request->validate([
            'destination-id' => 'required',
            'contact-name' => 'required',
            'nohp-booking-tour' => 'required',
            'email' => 'required|email',
            'tanggal' => 'required|date',
            'jumlah-turis-dewasa' => 'required|min:0|integer',
            'jumlah-turis-anak' => 'required|min:0|integer',
            'jumlah-turis-balita' => 'required|min:0|integer'
        ]);



        try {
            $redirectUrl =  DB::transaction(function () use ($request) {
                $expiredTransaction = TouristDestinationTransactions::where('status_transaction', 'hold')->where('payment_expired_time', '<=', now())->get();
                if ($expiredTransaction) {
                    foreach ($expiredTransaction as $et) {

                        $tour = TouristDestinations::find($et->tourist_destination_id);
                        if ($tour) {
                            $tour->total_adult_ticket += $et->adult_tourist;
                            $tour->total_child_ticket += $et->child_tourist;
                            $tour->total_infant_ticket += $et->infant_tourist;
                            $tour->save();
                        }

                        $et->status_transaction = 'expired';
                        $et->save();
                    }
                }
                $failTransaction = TouristDestinationTransactions::where('status_transaction', 'fail')->get();
                if ($failTransaction) {
                    foreach ($failTransaction as $ft) {

                        $tour = TouristDestinations::find($ft->tourist_destination_id);
                        if ($tour) {
                            $tour->total_adult_ticket += $ft->adult_tourist;
                            $tour->total_child_ticket += $ft->child_tourist;
                            $tour->total_infant_ticket += $ft->infant_tourist;
                            $tour->save();
                        }
                    }
                }

                $destinasi = TouristDestinations::where('id', $request['destination-id'])->lockForUpdate()->first();
                if (!$destinasi) {
                    return redirect('/')->with('notification', 'Destinasi tidak lagi tersedia');
                }

                if ($destinasi->total_adult_ticket < $request['jumlah_turis_dewasa'] || $destinasi->total_child_ticket < $request['jumlah_turis_anak'] || $destinasi->total_infant_ticket < $request['jumlah_turis_balita']) {
                    return redirect('/detail-destinasi/' . $request['destination-id'])->with('notification', 'Jumlah Tiket tidak memadai');
                }

                $destinasi->total_adult_ticket -= $request['jumlah-turis-dewasa'];
                $destinasi->total_child_ticket -= $request['jumlah-turis-anak'];
                $destinasi->total_infant_ticket -= $request['jumlah-turis-balita'];
                $destinasi->save();

                $validated = [];
                if (Auth::user()) {
                    $validated['user_id'] = Auth::user()->id;
                    $validated['name'] = Auth::user()->name;
                }

                $validated['email'] = $request['email'];
                $validated['contact'] = $request['nohp-booking-tour'];
                $validated['contact_person_name'] = $request['contact-name'];
                $validated['tourist_destination_id'] = $destinasi->id;
                $validated['tourist_destination_name'] = $destinasi->destination_name;
                $validated['adult_tourist'] = $request['jumlah-turis-dewasa'];
                $validated['child_tourist'] = $request['jumlah-turis-anak'];
                $validated['infant_tourist'] = $request['jumlah-turis-balita'];
                $validated['activity_date'] = $request['tanggal'];
                $validated['string_date'] = Carbon::parse($request['tanggal'])->locale('id')->isoFormat('LL hh:mm');

                $validated['total_price'] =
                    ($validated['adult_tourist'] * $destinasi->price_adult) +
                    ($validated['child_tourist'] * $destinasi->price_child) +
                    ($validated['infant_tourist'] * $destinasi->price_infant);
                $validated['payment_expired_time'] = now()->addMinutes(5);
                $transaction = TouristDestinationTransactions::create($validated);

                foreach (['pengunjung_dewasa', 'pengunjung_anak', 'pengunjung_balita'] as $kategori) {
                    $dataPengunjung = $request->input($kategori, []); // default ke array kosong
                    foreach ($dataPengunjung as $pengunjung) {
                        Tourist::create([
                            'tourist_destination_transactions_id' => $transaction->id,
                            'name' => $pengunjung['name'],
                            'category' => $pengunjung['category'],
                            'age' => $pengunjung['age'],
                        ]);
                    }
                }




                $randomNumber = rand(10000000, 1000000000);


                $payload = [
                    "additionalInfo" => [
                        "order" => [
                            "orderTitle" => $destinasi->destination_name,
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
                        "value" => config('app.env') == 'production' ? ($validated['total_price']  . '.00') : '100.00'
                    ],
                    "merchantId" => config('dana.merchant_id'),
                    "partnerReferenceNo" => $transaction->id . '-TD',
                    "urlParams" => [
                        [

                            "url" => config('dana.return_url') . "/travel/bukti-pembayaran/$transaction->id",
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


                $privatekey = DanaHelper::getPrivateKey();
                $body = json_encode($payload, JSON_UNESCAPED_SLASHES);
                $timestamp = now()->setTimezone('Asia/Jakarta')->toIso8601String();
                $hash = hash('sha256', $body);
                $path = "/v1.0/payment-gateway/payment.htm";
                $data = 'POST:' . $path . ':' . $hash . ':' . $timestamp;

                $signature = DanaController::getSignature($data, $privatekey);



                $response = Http::withHeaders([
                    'X-PARTNER-ID' =>  config('dana.partner_id'),
                    'X-TIMESTAMP' =>  $timestamp,
                    'X-EXTERNAL-ID' =>  (string) $randomNumber,
                    'X-SIGNATURE' =>  trim($signature),
                    'CHANNEL-ID' =>  config('dana.channel_id'),
                    'Content-Type' => 'application/json'
                ])->post((config('app.env') != 'production' ? "https://api.sandbox.dana.id" : "https://api.saas.dana.id") . "/v1.0/payment-gateway/payment.htm", $payload);

                Log::info("REQUEST HEADER", [
                    'RESULT' => $response->transferStats->getRequest()->getHeaders()
                ]);

                Log::info('REQUEST TO DANA', [
                    'X-PARTNER-ID' =>  config('dana.partner_id'),
                    'X-TIMESTAMP' =>  $timestamp,
                    'X-EXTERNAL-ID' =>  $randomNumber,
                    'X-SIGNATURE' =>  $signature,
                    'CHANNEL-ID' =>  config('dana.channel_id'),
                    'Content-Type' => 'application/json',
                    'PAYLOAD' =>  $payload
                ]);

                if ($response->successful()) {
                    return $response->json('webRedirectUrl');
                } else {
                    return back()->withErrors(['error' => 'Gagal melakukan checkout dengan DANA.']);
                }
            });

            return redirect()->away($redirectUrl);
        } catch (\Exception $e) {
            Log::error('Tour Reservation Error: ' . $e->getMessage());
            return redirect('/')->with('notification', 'Terjadi kesalahan saat melakukan pemesanan.');
        }
    }



    public function handleAfterPayment(string $id)
    {
        $transaction = TouristDestinationTransactions::find($id);
        if (!$transaction) {
            return redirect('/')->with('Data transaksi tidak ditemukan');
        }
        $destinasi = TouristDestinations::find($transaction->tourist_destination_id);
        if (!$destinasi) {
            return redirect('/')->with('Data Destinasi tidak ditemukan');
        }
        return view('travel.travel-bukti-pembayaran', [
            'title' => 'Bukti Pembayaran',
            'data' => $transaction->load(['destination']),
            'destinasi' => $destinasi
        ]);
    }
}
