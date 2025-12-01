<?php

namespace App\Http\Controllers\Ferry;

use Carbon\Carbon;
use App\Models\ApiToken;
use App\Helpers\DanaHelper;
use Illuminate\Http\Request;
use Hasan\Html2Pdf\Facades\Pdf;
use App\Models\SindoFerryPassenger;
use App\Models\TouristDestinations;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use App\Models\SindoFerryTransaction;
use Illuminate\Support\Facades\Validator;
use function PHPUnit\Framework\returnSelf;
use Illuminate\Http\Client\RequestException;
use App\Http\Controllers\Transaction\DanaController;
use App\Services\CredentialServices\SindoCredentialService;

class SindoFerryController extends Controller
{

    private $sindoCredential;


    public function __construct(SindoCredentialService $credential)
    {
        $this->sindoCredential = $credential;
    
    }

    public function index()
    {
        $alltour = TouristDestinations::take(5)->get();
        return view('sindo.index', [
            'title' => 'Pencarian Kapal Feri Sindo',
            'alltour' => $alltour
        ]);
    }

    public function cariRuteSindo(Request $request)
    {
        $filter = urlencode('{searchString:null}');
        $pagination = urlencode('{pageIndex:0,pageSize:0}');
        $url = "https://api.test.sindoferry.com.sg/Agent/Master/Routes?filter=$filter&pagination=$pagination";

        try {
            $responseRute = Http::withHeaders([
                'Authorization' => $this->sindoCredential->getBearerToken(),
            ])->get($url);

            if ($responseRute->failed()) {
                return response()->json(['message' => 'Failed to get route'], 200);
            }

            $data =  $responseRute->json();

            if ($data['status'] != 'Ok') {
                return response()->json(['message' => $data['status']], 200);
            }

            $rute = $data['data']['records'];

            if ($request->keyword) {
                $keyword = $request->keyword;
                $rute = array_values(array_filter($rute, function ($item) use ($keyword) {
                    return stripos($item['name'], $keyword) !== false;
                }));
            }
            return response()->json(['status' => 'success', 'message' => 'berhasil mengambil data', 'data' => $rute], 200);
        } catch (\Exception $e) {
            Log::info('failed to get route', [
                'message' => $e->getMessage()
            ]);
            return response()->json(['message' => $e->getMessage()], 200);
        }
    }




    public function pelayaranTersedia(Request $request)
    {

        $request->validate([
            'tipe_rute' => 'required|in:p,pp',
            'id_keberangkatan' => 'required',
            'kode_keberangkatan' => 'required',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:today',
            'dewasa' => 'required|min:1'
        ]);


        if ($request->dewasa == 0 && $request->anak == 0 &&  $request->balita == 0) {
            return redirect()->back()->with('notification', 'Silahkan tentukan jumlah penumpang terlebih dahulu');
        }

        if ($request->dewasa < 1) {
            return redirect()->back()->with('notification', 'Wajib memasukkan jumlah penumpang dewasa');
        }



        $totalpenumpang = $request->dewasa + $request->anak + $request->balita;
        $tiperute = $request->tipe_rute;
        $kodeKeberangkatan = $request->kode_keberangkatan;
        $tanggalKeberangkatan = $request->tanggal_keberangkatan;

        if ($tiperute == 'pp') {
            $id_kepulangan = $request->id_kepulangan;
            if (!$id_kepulangan) {
                return redirect()->back()->with('notification', 'silahkan pilih terlebih dahulu rute pulang anda.');
            }

            $tanggalKepulangan = $request->tanggal_kepulangan;
            $kodeKepulangan = $request->kode_kepulangan;

            if (!$tanggalKepulangan || !$kodeKepulangan) {
                return redirect()->back()->with('notification', 'silahkan pilih terlebih dahulu tanggal pulang anda.');
            }

            if ($tanggalKepulangan < $tanggalKeberangkatan) {
                return redirect()->back()->with('notification', 'Tanggal pulang tidak boleh lebih cepat dibanding tanggal keberangkatan.');
            }
        }



        $dataKeberangkatan = [
            'tipe_rute' => $tiperute,
            'id_keberangkatan' => $request->id_keberangkatan,
            'kode_keberangkatan' => $kodeKeberangkatan,
            'tanggal_keberangkatan' => $tanggalKeberangkatan,
            'id_kepulangan' => $request->id_kepulangan ?? null,
            'kode_kepulangan' => $request->kode_kepulangan ?? null,
            'tanggal_kepulangan' => $request->tanggal_kepulangan ?? null,
            'dewasa' => $request->dewasa,
            'anak' => $request->anak,
            'balita' => $request->balita,
        ];

        $urltrip = 'https://core.test.sindoferry.com.sg/api/Trips/GetTripWeb';

        $embarkationKeberangkatan = explode('-', $kodeKeberangkatan)[0];
        $destinationKeberangkatan =  explode('-', $kodeKeberangkatan)[1];

        list($embarkationKeberangkatan, $destinationKeberangkatan) = array_map('trim', explode('-', $kodeKeberangkatan));

        $databerangkat = [
            'embarkation' => $embarkationKeberangkatan,
            'destination' => $destinationKeberangkatan,
            'tripdate' => Carbon::parse($tanggalKeberangkatan)->format('Ymd'),
        ];



        $responseTripKeberangkatan =  Http::get($urltrip, $databerangkat);

        if ($responseTripKeberangkatan->failed()) {
            Log::info('GAGAL MENDAPATKAN DATA TRIP');
            return redirect()->back()->with('notification', 'Gagal mendapatkan rute,silahkan coba lagi atau hubungi admin');
        }


        $listTripKeberangkatan =  $responseTripKeberangkatan->json();

        $dataKeberangkatan['listTrip']['keberangkatan'] = array_values(array_filter($listTripKeberangkatan, function ($item) use ($totalpenumpang) {
            return $item['usedSeat'] >= $totalpenumpang;
        }));

        if ($tiperute == 'pp') {
            list($embarkationKepulangan, $destinationKepulangan) = array_map('trim', explode('-', $kodeKepulangan));
            $datakepulangan = [
                'embarkation' => $embarkationKepulangan,
                'destination' =>  $destinationKepulangan,
                'tripdate' => Carbon::parse($tanggalKepulangan)->format('Ymd'),
            ];

            $responseTripKepulangan =  Http::get($urltrip, $datakepulangan);

            if ($responseTripKepulangan->failed()) {
                Log::info('GAGAL MENDAPATKAN DATA TRIP');
                return redirect()->back()->with('notification', 'Gagal mendapatkan rute,silahkan coba lagi atau hubungi admin');
            }
            $listTripKepulangan =  $responseTripKepulangan->json();

            $dataKeberangkatan['listTrip']['kepulangan'] = array_values(array_filter($listTripKepulangan, function ($item) use ($totalpenumpang) {
                return $item['usedSeat'] >= $totalpenumpang;
            }));
        }

        return view('sindo.sindo-ferry-trip-list', [
            'title' => 'Pelayaran Tersedia',
            'data' => $dataKeberangkatan
        ]);
    }

    public function createBooking(Request $request)
    {


        $request->validate([
            'tipe_rute' => 'required',
            'tanggal_keberangkatan' => 'required|date',
            'id_keberangkatan' => 'required',
            'id_trip_keberangkatan' => 'required',
            'trip_time_keberangkatan' => 'required',
            'gate_open_keberangkatan' => 'required',
            'gate_close_keberangkatan' => 'required',
            'dewasa' => 'required',
            'anak' => 'required',
            'balita' => 'required',
        ]);



        $tipe_rute = $request->tipe_rute;
        if ($tipe_rute != 'p' && $tipe_rute != 'pp') return redirect()->back()->with('notification', 'Terjadi kesalahan silahkan coba lagi');
        if ($tipe_rute == 'p' && $request->tanggal_kepulangan) {
            return redirect()->back()->with('notification', 'Terjadi kesalahan,gausa coba-coba');
        }
        $dataKeberangkatan = [
            'date' => $request->tanggal_keberangkatan,
            'routeID' => $request->id_keberangkatan,
            'id' => $request->id_trip_keberangkatan,
            'time' => str_replace(':', '', $request->trip_time_keberangkatan),
            'gateOpen' => str_replace(':', '', $request->gate_open_keberangkatan),
            'gateClose' => str_replace(':', '', $request->gate_close_keberangkatan),
        ];

        $dataToDb = [
            'is_return_trip' =>  $tipe_rute == 'pp' ? true : false,
            'is_return_trip_open' => false,
            'departure_date' => $request->tanggal_keberangkatan,
            'route_id' => $request->id_keberangkatan,
            'trip_id' => $request->id_trip_keberangkatan,
            'departure_time' => $request->trip_time_keberangkatan,
            'departure_time_arrival' => $request->trip_time_keberangkatan_tiba,
            'gate_open' =>  $request->gate_open_keberangkatan,
            'gate_close' => $request->gate_close_keberangkatan,
            'dewasa' => $request->dewasa,
            'anak' => $request->anak,
            'balita' => $request->balita,
            'total_price' => ($tipe_rute == 'pp' ? 740000 : 390000) * ($request->dewasa + $request->anak + $request->balita),
        ];

        if (Auth::check()) {
            $dataToDb['user_id'] = Auth::user()->id;
        }

        if ($tipe_rute == 'pp') {

            if (empty($request->tanggal_kepulangan)) return redirect()->back()->with('notification', 'Silahkan pilih dahulu tanggal kembali');
            if (empty($request->id_kepulangan)) return redirect()->back()->with('notification', 'Anda belum memilih rute kembali');
            if (empty($request->id_trip_kepulangan)) return redirect()->back()->with('notification', 'Silahkan pilih terlebih dahulu trip kembali anda');
            if (empty($request->trip_time_kepulangan)) return redirect()->back()->with('notification', 'Silahkan pilih terlebih dahulu trip kembali anda');
            if (empty($request->gate_open_kepulangan)) return redirect()->back()->with('notification', 'Silahkan pilih terlebih dahulu trip kembali anda');
            if (empty($request->gate_close_kepulangan)) return redirect()->back()->with('notification', 'Silahkan pilih terlebih dahulu trip kembali anda');

            $datakepulangan = [
                'date' => $request->tanggal_kepulangan,
                'routeID' => $request->id_kepulangan,
                'id' => $request->id_trip_kepulangan,
                'time' => str_replace(':', '', $request->trip_time_kepulangan),
                'gateOpen' => str_replace(':', '', $request->gate_open_kepulangan),
                'gateClose' => str_replace(':', '', $request->gate_close_kepulangan),
            ];

            $dataToDb['return_date'] = $request->tanggal_kepulangan;
            $dataToDb['return_route_id'] = $request->id_kepulangan;
            $dataToDb['return_trip_id'] =  $request->id_trip_kepulangan;
            $dataToDb['return_time'] = $request->trip_time_kepulangan;
            $dataToDb['return_time_arrival'] = $request->trip_time_kepulangan_tiba;
            $dataToDb['return_gate_open'] = $request->gate_open_kepulangan;
            $dataToDb['return_gate_close'] = $request->gate_close_kepulangan;
            $dataToDb['departure_code'] = $request->kode_keberangkatan;
            $dataToDb['return_code'] = $request->kode_kepulangan;
        }


        $payload = [
            'isRoundTrip' => $tipe_rute == 'pp' ? true : false,
            'isReturnTripOpen' => false,
            'departureCoreApiTrip' => $dataKeberangkatan
        ];

        if ($tipe_rute == 'pp') {
            $payload['returnCoreApiTrip'] = $datakepulangan;
        }

        $responseBooking = http::withHeaders([
            'Authorization' => $this->sindoCredential->getBearerToken(),
        ])->post('https://api.test.sindoferry.com.sg/Agent/Booking/Bookings', $payload);

        if ($responseBooking->failed()) {

            return redirect()->back()->with('notification', 'Gagal memilih jadwal pelayaran silahkan coba jadwal kapal lain.');
        }

        $databooking = $responseBooking->json();

        if ($databooking['status'] != 'Ok') {
            Log::info("Gagal melakukan booking", [
                'data' => $responseBooking->json()
            ]);
            return redirect()->back()->with('notification', 'Gagal memilih jadwal pelayaran silahkan coba jadwal kapal lain.');
        }


        $dataToDb['booking_code'] = $databooking['data'];

        $sindoFerryTransaction = SindoFerryTransaction::create($dataToDb);
        return redirect('/kapal-feri-sindo/passenger-form/' . $sindoFerryTransaction->id);
    }

    private function getAllCountry()
    {
        $responseCountry = Http::withHeaders([
            'Authorization' => $this->sindoCredential->getBearerToken(),
        ])->get('https://api.test.sindoferry.com.sg/Agent/Master/Countries', [
            'filter'     => json_encode(['searchString' => null]),
            'pagination' => json_encode(['pageIndex' => 0, 'pageSize' => 0]),
            'sort'       => 0,
        ]);


        if ($responseCountry->failed()) {
            Log::info('Failed get data', [
                'data' => $responseCountry->json()
            ]);
            return 'Failed get data';
        }
        return $responseCountry->json()['data']['records'];
    }

    public function passengerForm(string $id)
    {
        $allcountry = $this->getAllCountry();

        $bookingdata = SindoFerryTransaction::where('id', $id)->first();
        return view('sindo.form-booking-sindo', [
            'title' => 'Data Penumpang',
            'data' => $bookingdata,
            'allCountry' => $allcountry
        ]);
    }

    public function tambahPenumpang(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'nama_pemesan_tiket'  => 'required|string|max:100',
            'no_pemesan_tiket'    => 'required|string|max:15',
            'email_pemesan_tiket' => 'required|email',
            'booking_code'        => 'required|uuid',

            // Dewasa (WAJIB minimal 1)
            'dewasa' => 'required|array|min:1',
            'dewasa.*.fullname'              => 'required|string|max:100',
            'dewasa.*.gender'                => 'required|in:0,1',
            'dewasa.*.birthdate'             => 'required|date|before:today',
            'dewasa.*.passport_number'       => 'required|string|max:50',
            'dewasa.*.passport_issue_date'   => 'required|date|before_or_equal:today',
            'dewasa.*.passport_expired_date' => 'required|date|after:dewasa.*.passport_issue_date',
            'dewasa.*.issuance_country_id'   => 'required|uuid',
            'dewasa.*.nationality'           => 'required|uuid',

            // Anak (OPSIONAL)
            'anak' => 'nullable|array',
            'anak.*.fullname'              => 'required_with:anak|string|max:100',
            'anak.*.gender'                => 'required_with:anak|in:0,1',
            'anak.*.birthdate'             => 'required_with:anak|date|before:today',
            'anak.*.passport_number'       => 'required_with:anak|string|max:50',
            'anak.*.passport_issue_date'   => 'required_with:anak|date|before_or_equal:today',
            'anak.*.passport_expired_date' => 'required_with:anak|date|after:anak.*.passport_issue_date',
            'anak.*.issuance_country_id'   => 'required_with:anak|uuid',
            'anak.*.nationality'           => 'required_with:anak|uuid',

            // Balita (OPSIONAL)
            'balita' => 'nullable|array',
            'balita.*.fullname'              => 'required_with:balita|string|max:100',
            'balita.*.gender'                => 'required_with:balita|in:0,1',
            'balita.*.birthdate'             => 'required_with:balita|date|before:today',
            'balita.*.passport_number'       => 'required_with:balita|string|max:50',
            'balita.*.passport_issue_date'   => 'required_with:balita|date|before_or_equal:today',
            'balita.*.passport_expired_date' => 'required_with:balita|date|after:balita.*.passport_issue_date',
            'balita.*.issuance_country_id'   => 'required_with:balita|uuid',
            'balita.*.nationality'           => 'required_with:balita|uuid',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator) // kirim semua error ke session
                ->withInput() // biar input lama tetap terisi
                ->with('notification', 'Validasi gagal, silakan periksa kembali data penumpang.');
        }

        $sindoFerryTransaction = SindoFerryTransaction::where('booking_code', $request->booking_code)->first();
        $sindoFerryTransaction->nama_pemesan_tiket = $request->nama_pemesan_tiket;
        $sindoFerryTransaction->email_pemesan_tiket = $request->email_pemesan_tiket;
        $sindoFerryTransaction->no_pemesan_tiket = $request->no_pemesan_tiket;
        $sindoFerryTransaction->save();
        $url = "https://api.test.sindoferry.com.sg/Agent/Booking/Bookings/" . $request->booking_code . "/Details";

        // cek apakah sudah ada user terdaftar
        $passengers = SindoFerryPassenger::where('sindo_ferry_transaction_id', $sindoFerryTransaction->id)->get();

        if (count($passengers) > 0) {
            foreach ($passengers as $passengerdata) {
                $PDpassengerId = $passengerdata->passenger_id;
                $urldelete = "https://api.test.sindoferry.com.sg/Agent/Booking/Bookings/" . $sindoFerryTransaction->booking_code . "/Details/{$PDpassengerId}";
                try {
                    if (app()->environment('local')) {
                        Http::withoutVerifying()->withHeaders([
                            'Authorization' => $this->sindoCredential->getBearerToken()
                        ])->delete($urldelete);
                    } else {
                        Http::withHeaders([
                            'Authorization' => $this->sindoCredential->getBearerToken()
                        ])->delete($urldelete);
                    }
                    $passengerdata->delete();
                } catch (\Exception $e) {
                    Log::error("Gagal hapus passenger", $e->getMessage());
                }
            }
        }



        // lakukan daftar ulang
        if (!isset($request->dewasa)) return redirect()->back()->with('notification', 'silahkan masukkan data penumpang dewasa terlebih dahulu');
        $payload = [];
        if (isset($request->dewasa)) {
            foreach ($request->dewasa  as $penumpang) {
                $payloadTemplate = [
                    'type' => 0,
                    'no' => $penumpang['passport_number'],
                    'fullName' =>  $penumpang['fullname'],
                    'gender' => (int) $penumpang['gender'],
                    'dateOfBirth' => Carbon::parse($penumpang['birthdate'])->format('Y-m-d'),
                    'placeOfBirth' => null,
                    'issueDate' => Carbon::parse($penumpang['passport_issue_date'])->format('Y-m-d'),
                    'expiryDate' =>  Carbon::parse($penumpang['passport_expired_date'])->format('Y-m-d'),
                    'nationalityID' => $penumpang['issuance_country_id'],
                    'issuanceCountryID' => $penumpang['nationality']
                ];
                array_push($payload, $payloadTemplate);
            }
        }
        if (isset($request->anak)) {
            foreach ($request->anak  as $penumpang) {
                $payloadTemplate = [
                    'type' => 0,
                    'no' => $penumpang['passport_number'],
                    'fullName' =>  $penumpang['fullname'],
                    'gender' => (int) $penumpang['gender'],
                    'dateOfBirth' => Carbon::parse($penumpang['birthdate'])->format('Y-m-d'),
                    'placeOfBirth' => null,
                    'issueDate' => Carbon::parse($penumpang['passport_issue_date'])->format('Y-m-d'),
                    'expiryDate' =>  Carbon::parse($penumpang['passport_expired_date'])->format('Y-m-d'),
                    'nationalityID' => $penumpang['issuance_country_id'],
                    'issuanceCountryID' => $penumpang['nationality']
                ];
                array_push($payload, $payloadTemplate);
            }
        }
        if (isset($request->balita)) {
            foreach ($request->balita  as $penumpang) {
                $payloadTemplate = [
                    'type' => 0,
                    'no' => $penumpang['passport_number'],
                    'fullName' =>  $penumpang['fullname'],
                    'gender' => (int) $penumpang['gender'],
                    'dateOfBirth' => Carbon::parse($penumpang['birthdate'])->format('Y-m-d'),
                    'placeOfBirth' => null,
                    'issueDate' => Carbon::parse($penumpang['passport_issue_date'])->format('Y-m-d'),
                    'expiryDate' =>  Carbon::parse($penumpang['passport_expired_date'])->format('Y-m-d'),
                    'nationalityID' => $penumpang['issuance_country_id'],
                    'issuanceCountryID' => $penumpang['nationality']
                ];
                array_push($payload, $payloadTemplate);
            }
        }




        try {
            foreach ($payload as $passenger) {

                $passengerPayload = [
                    'identification' => $passenger
                ];
                $responseAddPassenger = Http::withHeaders([
                    'Authorization' => $this->sindoCredential->getBearerToken(),
                    'Content-Type' => 'application/json'
                ])->post($url, $passengerPayload);

                log::info('response add passenger', [
                    'data' => $responseAddPassenger->json(),
                    'penumpang' => $passenger
                ]);
                if ($responseAddPassenger->failed()) return redirect()->back()->with('notification', 'Gagal menambahkan penumpang,silahkan coba lagi.');

                if ($responseAddPassenger->json()['status'] != 'Ok') return redirect()->back()->with('notification', $responseAddPassenger->json()['message']);
                $passengerId = $responseAddPassenger->json()['data'];

                $datatodb = [
                    'passenger_id' => $passengerId,
                    'sindo_ferry_transaction_id' => $sindoFerryTransaction->id,
                    'passport_number' => $passenger['no'],
                    'issuance_country_id' => $passenger['issuanceCountryID'],
                    'issue_date' => $passenger['issueDate'],
                    'expiry_date' => $passenger['expiryDate'],
                    'date_of_birth' => $passenger['dateOfBirth'],
                    'full_name' => $passenger['fullName'],
                    'gender' => (string) $passenger['gender'],
                    'nationality_id' => $passenger['nationalityID'],
                ];

                SindoFerryPassenger::create($datatodb);
            }
        } catch (\Exception $e) {
            $passengers = SindoFerryPassenger::where('sindo_ferry_transaction_id', $sindoFerryTransaction->id)->get();
            if (count($passengers) > 0) {
                foreach ($passengers as $passengerdata) {
                    $PDpassengerId = $passengerdata->passenger_id;
                    $urldelete = "https://api.test.sindoferry.com.sg/Agent/Booking/Bookings/" . $sindoFerryTransaction->booking_code . "/Details/{$PDpassengerId}";
                    try {
                        if (app()->environment('local')) {
                            Http::withoutVerifying()->withHeaders([
                                'Authorization' => $this->sindoCredential->getBearerToken()
                            ])->delete($urldelete);
                        } else {
                            Http::withHeaders([
                                'Authorization' => $this->sindoCredential->getBearerToken()
                            ])->delete($urldelete);
                        }
                        $passengerdata->delete();
                    } catch (\Exception $e) {
                        Log::error("Gagal hapus passenger", $e->getMessage());
                    }
                }
            }

            return redirect()->back()->with('notification', 'Gagal menginput data penumpang, silahkan coba lagi');
        }

        return redirect('/kapal-feri-sindo/verifikasi-data-booking/' . $sindoFerryTransaction->id);
    }

    public function verifikasiDataTiket(string $id)
    {
        $sindoFerryTransaction = SindoFerryTransaction::where('id', $id)->first();
        $bookingId = $sindoFerryTransaction->booking_code;
        $filter = urlencode('{searchString:null,sort:0}');
        $pagination = urlencode('{pageIndex:0,pageSize:0}');
        $urlbookingdetail = "https://api.test.sindoferry.com.sg/Agent/Booking/Bookings/$bookingId/Details/WithPricing?filter=$filter&pagination=$pagination";

        $responseDataBooking  =  Http::withHeaders([
            'Authorization' => $this->sindoCredential->getBearerToken()
        ])->get($urlbookingdetail);

        if ($responseDataBooking->failed()) {
            return redirect()->back()->with('notification', 'Gagal mengambil data booking');
        }

        if ($responseDataBooking->json()['status'] != 'Ok') {
            return redirect()->back()->with('notification', 'Gagal mengambil data booking status failed');
        }

        $data = $responseDataBooking->json();

        $hargatiket = [
            'pertiket' => $this->getTicketPrice($sindoFerryTransaction->is_return_trip),
            'seluruhtiket' => $this->getTicketPrice($sindoFerryTransaction->is_return_trip) * $data['data']['totalRecords']
        ];
        // dump($hargatiket);
        // dump($data);
        // dd($sindoFerryTransaction);
        return view('sindo.verifikasi-data-booking', [
            'title' => 'Verifikasi Data Pelayaran',
            'data' => $data,
            'dataTransaksi' => $sindoFerryTransaction,
            'hargaTiket' => $hargatiket
        ]);
    }

    public function bayarTiket(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:sindo_ferry_transactions,id'
        ]);
        $transactionId  = $request->id;

        $sindoFerryTransaction = SindoFerryTransaction::Where('id', $transactionId)->first();

        $randomNumber = rand(10000000, 1000000000);

        $hargatiket = $this->getTicketPrice($sindoFerryTransaction->is_return_trip) * $sindoFerryTransaction->penumpang->count();

        $payload = [
            "additionalInfo" => [
                "order" => [
                    "orderTitle" => 'Booking Tiket Ferry Sindo',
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
                // ($hargatiket . '.00')
                "value" => config('app.env') == 'production' ?  '10000.00' : '100.00'
            ],
            "merchantId" => config('dana.merchant_id'),
            "partnerReferenceNo" => $sindoFerryTransaction->id . '-TKFS',
            "urlParams" => [
                [
                    "url" => config('dana.return_url') . "/kapal-feri-sindo/bukti-pembayaran/$sindoFerryTransaction->id",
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
        Log::info('REQUEST & RESPONSE DANA WEB REDIRECT URL', [
            'REQUST HEADER' => [
                'X-PARTNER-ID' =>  config('dana.partner_id'),
                'X-TIMESTAMP' =>  $timestamp,
                'X-EXTERNAL-ID' =>  $randomNumber,
                'X-SIGNATURE' =>  $signature,
                'CHANNEL-ID' =>  config('dana.channel_id'),
                'Content-Type' => 'application/json'
            ],
            'REQUST BODY' => $payload,
            'RESPONSE POST DANA WEB REDIRECT URL' => $response->json()
        ]);
        if ($response->successful()) {
            return redirect()->away($response->json('webRedirectUrl'));
        } else {
            return redirect('/')->withErrors(['error' => 'Gagal melakukan checkout dengan DANA.']);
        }
    }

    public function buktiPembayaran(string $id)
    {
        $sindoFerryTransaction = SindoFerryTransaction::where('id', $id)->first();

        $status = $sindoFerryTransaction->transaction_status;
        if ($status == 'paid') {

            try {
                $urldata = "https://api.test.sindoferry.com.sg/Agent/Booking/Bookings/" . $sindoFerryTransaction->booking_code;

                $responseData = Http::withHeaders([
                    'Authorization' => $this->sindoCredential->getBearerToken()
                ])->get($urldata);

                if ($responseData->failed()) {
                    return view('help.paid-but-failed', [
                        'title' => 'Please Contact Out Admin',
                        'data' => $sindoFerryTransaction->booking_code
                    ]);
                }

                if ($responseData->json()['status'] != 'Ok') {
                    return view('help.paid-but-failed', [
                        'title' => 'Please Contact Out Admin',
                        'data' => $sindoFerryTransaction->booking_code
                    ])->with('notification', $responseData->json()['message']);
                }
                $databooking = $responseData->json()['data'];

                return view('sindo.bukti-pembayaran-ferry-sindo', [
                    'title' => 'Bukti Pembayaran',
                    'data' => $databooking,
                    'dataTransaksi' => $sindoFerryTransaction
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to get detail sindo receipt', [
                    'message' => $e->getMessage()
                ]);
            }
        }

        if ($status == 'pending') {
            return redirect('/');
        }

        if ($status == 'paid_but_failed') {

            return view('help.paid-but-failed', [
                'title' => 'Please Contact Out Admin',
                'data' => $sindoFerryTransaction->booking_code
            ]);
        }
    }


    public function downloadPdfTiket(string $id) {}



    // public function batalkanBooking(string $id)
    // {
    //     $sindoFerryTransaction = SindoFerryTransaction::where('id', $id)->first();
    //     if (!$sindoFerryTransaction) return redirect('/')->with('notification', 'Data transaksi tidak ditemukan atau sudah dihapus');

    // }

    private function getTicketPrice($isRoundTrip)
    {

        return $isRoundTrip == 1 ?  740000 : 390000;
    }
}
