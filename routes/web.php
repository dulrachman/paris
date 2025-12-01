<?php


use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\PPOB\PbbController;
use App\Http\Controllers\PPOB\PgnController;
use App\Http\Controllers\KeretaApiController;
use App\Http\Controllers\PPOB\PdamController;

use App\Http\Controllers\PPOB\PpobController;
use App\Http\Controllers\Ferry\FerryController;

use App\Http\Controllers\PPOB\TelkomController;
use App\Http\Controllers\TopUp\TopUpController;
use App\Http\Controllers\TiketPesawatController;
use App\Http\Controllers\Public\PublicController;
use App\Http\Controllers\Travel\TravelController;

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CekBooking\CekBookingController;
use App\Http\Controllers\CekBooking\CekBookingFeriController;
use App\Http\Controllers\CekBooking\CekBookingFerrySindo;
use App\Http\Controllers\CekTransaksi\CekTransaksiBpjs;
use App\Http\Controllers\CekTransaksi\CekTransaksiMegaAutoFinance;
use App\Http\Controllers\CekTransaksi\CekTransaksiMegaCentralFinance;
use App\Http\Controllers\CekTransaksi\CekTransaksiMegaFinance;
use App\Http\Controllers\CekTransaksi\CekTransaksiPbb;
use App\Http\Controllers\CekTransaksi\CekTransaksiPdam;
use App\Http\Controllers\CekTransaksi\CekTransaksiPgn;
use App\Http\Controllers\CekTransaksi\CekTransaksiPlnNonTagList;
use App\Http\Controllers\CekTransaksi\CekTransaksiPlnPostPaid;
use App\Http\Controllers\CekTransaksi\CekTransaksiPlnPrepaid;
use App\Http\Controllers\CekTransaksi\CekTransaksiTelkomFlexy;
use App\Http\Controllers\CekTransaksi\CekTransaksiTelkomHallo;
use App\Http\Controllers\CekTransaksi\CekTransaksiTelkomPstn;
use App\Http\Controllers\CekTransaksi\CekTransaksiTelkomSpeedy;
use App\Http\Controllers\CekTransaksi\CekTransaksiTopUp;
use App\Http\Controllers\Ferry\SindoFerryController;
use App\Http\Controllers\PPOB\BpjskesController;
use App\Http\Controllers\PPOB\LeasingController;
use App\Http\Controllers\PPOB\SamsatController;
use App\Http\Controllers\PPOB\TvController;
use App\Http\Controllers\TopUp\TopUpPulsaController;
use App\Http\Controllers\Transaction\DanaController;
use App\Http\Controllers\UserData\UserTicketControler;


Route::get('/application-under-maintenance', [PublicController::class, 'maintenance']);

Route::middleware(['ProductionEnv'])->group(function () {
    Route::get('/', [PublicController::class, 'index']);

    Route::middleware(['guest'])->group(function () {
        Route::get('/login', [UsersController::class, 'loginView'])->name('login')->middleware('guest');
        Route::post('/login', [UsersController::class, 'login'])->middleware('guest');
        Route::get('/register', [UsersController::class, 'registerView'])->middleware('guest');
        Route::post('/register', [UsersController::class, 'register'])->middleware('guest');
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/profile', [UsersController::class, 'profileView']);
        Route::get('/reset-password', [UsersController::class, 'resetPasswordView']);
        Route::get('/transaction-history', [UsersController::class, 'transactionHistory']);
        Route::post('/reset-password', [UsersController::class, 'resetpassword']);
        Route::post('/update-profile', [UsersController::class, 'updateProfile']);
        Route::post('/logout', [UsersController::class, 'logout']);


        Route::get('/tiket-pengguna/pesawat/{encodeuserid}', [UserTicketControler::class, 'userFlightTicket']);
        Route::get('/tiket-pengguna/kereta-api/{encodeuserid}', [UserTicketControler::class, 'userTrainTicket']);
    });




    Route::get('/travel', [TravelController::class, 'index']);
    Route::get('/travel/get-tour-destination', [TravelController::class, 'getTourDestination']);
    Route::get('/travel/detail-destinasi/{id}', [TravelController::class, 'detailDestinasi']);
    Route::get('/travel/form-destinasi', [TravelController::class, 'viewFormDestinasi']);
    Route::post('/travel/buat-reservasi-tour-view', [TravelController::class, 'createTourReservationView']);
    Route::post('/travel/menu-pembayaran/tour', [TravelController::class, 'tourCreateAndPayDana']);
    Route::get('/travel/bukti-pembayaran/{id}', [TravelController::class, 'handleAfterPayment']);


    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('guest');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('guest');


    Route::post('/tiket-pesawat/form-booking-tiket-pesawat', [TiketPesawatController::class, 'formBookingView']);
    Route::post('/tiket-pesawat/booking-penerbangan', [TiketPesawatController::class, 'bookingPenerbangan']);
    Route::get('/tiket-pesawat', [TiketPesawatController::class, 'index']);
    Route::post('/cari-penerbangan-tersedia', [TiketPesawatController::class, 'cariPenerbangan']);
    Route::get('/tiket-pesawat/bukti-pembayaran/{transactionId}', [TiketPesawatController::class, 'buktiPembayaran']);
    Route::get('/tiket-pesawat/pembayaran-tiket-pesawat/{bookingCode}', [TiketPesawatController::class, 'bayarTiketPesawat']);
    Route::post('/cek-booking-tiket-pesawat', [TiketPesawatController::class, 'cekBookingTiketPesawat']);
    Route::get('/form-cek-booking-tiket-pesawat', [TiketPesawatController::class, 'formCekBookingTiketPesawat']);



    Route::get('/kapal-feri-sindo', [SindoFerryController::class, 'index']);
    Route::get('/cari-rute-sindo', [SindoFerryController::class, 'cariRuteSindo']);
    Route::get('/kapal-sindo/pelayaran-tersedia', [SindoFerryController::class, 'pelayaranTersedia']);
    Route::post('/sindo-create-booking', [SindoFerryController::class, 'createBooking']);
    Route::get('/kapal-feri-sindo/passenger-form/{id}', [SindoFerryController::class, 'passengerForm']);
    Route::get('/kapal-feri-sindo/verifikasi-data-booking/{id}', [SindoFerryController::class, 'verifikasiDataTiket']);
    Route::post('/sindo-tambah-penumpang', [SindoFerryController::class, 'tambahPenumpang']);
    Route::post('/kapal-feri-sindo/bayar-tiket', [SindoFerryController::class, 'bayarTiket']);
    Route::get('/kapal-feri-sindo/bukti-pembayaran/{id}', [SindoFerryController::class, 'buktiPembayaran']);
    Route::get('/kapal-feri-sindo/download-tiket/{id}', [SindoFerryController::class, 'downloadPdfTiket']);
    // Route::get('/kapal-feri-sindo/batal-booking/{id}', [SindoFerryController::class, 'batalkanBooking']);

    Route::post('/dana/return', [DanaController::class, 'return']);
    Route::post('/dana/notify', [DanaController::class, 'notify']);

    Route::get('/kereta-api', [KeretaApiController::class, 'index']);

    Route::get('/kereta-api/kereta-api-tersedia', [KeretaApiController::class, 'keretaTersedia']);
    Route::get('/kereta-api/change-user-seat', [KeretaApiController::class, 'changeUserSeat']);
    Route::get('/kereta-api/cancel-book/{bookingcode}', [KeretaApiController::class, 'cancelBook']);
    Route::get('/kereta-api/form-booking', [KeretaApiController::class, 'formBooking']);
    Route::post('/kereta-api/createBooking', [KeretaApiController::class, 'createBooking']);
    Route::get('/kereta-api/verifikasi-data-booking/{bookingcode}', [KeretaApiController::class, 'verifikasiDataBooking']);
    Route::get('/kereta-api/map-kursi-penumpang/{bookingcode}', [KeretaApiController::class, 'mapKursiPenumpang']);
    Route::get('/kereta-api/bukti-pembayaran/{transactionId}', [KeretaApiController::class, 'buktiPembayaran']);
    Route::get('/kereta-api/bayar/{bookingcode}', [KeretaApiController::class, 'bayarBooking']);
    Route::get('/get-data-stasiun', [KeretaApiController::class, 'getDataStasiun']);

    Route::get('/ppob', [PpobController::class, 'index']);
    Route::get('/ppob/pln', [PpobController::class, 'pln']);
    Route::get('/ppob/pln/inquiry-request', [PpobController::class, 'plnInquiryRequest']);
    Route::get('/ppob/pln/non-tagihan-listrik/{id}', [PpobController::class, 'plnNonTagList']);



    Route::get('/ppob/pbb', [PbbController::class, 'index']);
    Route::post('/ppob/pbb/inquiry-request', [PbbController::class, 'inquiryRequest']);
    Route::get('/ppob/pbb/ambil-list-daerah-pbb', [PbbController::class, 'cariDaerahPbb']);
    Route::get('/ppob/pbb/list-tagihan/{id}', [PbbController::class, 'listTagihanPbb']);
    Route::post('/ppob/pbb/bayar-tagihan', [PbbController::class, 'bayarTagihanPbb']);
    Route::get('/ppob/pbb/bukti-pembayaran/{id}', [PbbController::class, 'buktiPembayaranPbb']);

    Route::get('/ppob/pgn', [PgnController::class, 'index']);
    Route::post('/ppob/pgn/inquiry-request', [PgnController::class, 'inquiryRequest']);
    Route::post('/ppob/pgn/payment', [PgnController::class, 'payment']);
    Route::get('/ppob/pgn/bukti-pembayaran/{id}', [PgnController::class, 'buktiPembayaran']);


    Route::post('/ppob/pln/prepaid/payment', [PpobController::class, 'plnPrepaidPayment']);
    Route::get('/ppob/pln/bukti-pembayaran/prepaidb/{id}', [PpobController::class, 'buktiPembayaranPlnPrepaid']);

    Route::post('/ppob/pln/plnpostpaidb/payment', [PpobController::class, 'plnPostpaidbPayment']);
    Route::get('/ppob/pln/bukti-pembayaran/plnpostpaidb/{refId}', [PpobController::class, 'buktiPembayaranPlnPostpaidb']);

    Route::post('/ppob/pln/plnnontaglisb/payment', [PpobController::class, 'plnNonTagihanListrikPayment']);
    Route::get('/ppob/pln/bukti-pembayaran/plnnontaglisb/{id}', [PpobController::class, 'buktiPembayaranPlnNonTagihanListrik']);



    Route::get('/ppob/pdam', [PdamController::class, 'index']);
    Route::get('/ppob/pdam/ambil-list-pdam', [PdamController::class, 'cariPdam']);
    Route::post('/ppob/pdam/inquiry-request', [PdamController::class, 'inquiryRequest']);
    Route::post('/ppob/pdam/payment', [PdamController::class, 'pdamPayment']);
    Route::get('/ppob/pdam/bukti-pembayaran/{refid}', [PdamController::class, 'buktiPembayaranPdam']);
    Route::get('/ppob/pdam/validasi-data/{refid}', [PdamController::class, 'validasiData']);

    Route::get('/cetak-tiket-pesawat/{transactionId}', [TiketController::class, 'cetakTiketPesawat']);
    Route::get('/cetak-tiket-kereta/{transactionId}', [TiketController::class, 'cetakTiketKereta']);



    Route::get('/kapal-feri', [FerryController::class, 'index']);

    Route::post('/kapal-feri/form-booking', [FerryController::class, 'bookingForm']);
    Route::get('/kapal-feri/form-booking-kapal/{data}', [FerryController::class, 'bookingFormView']);
    Route::get('/kapal-feri/get-sectors', [FerryController::class, 'getSectors']);
    Route::post('/kapal-feri/reserve-booking', [FerryController::class, 'reserveBooking']);
    Route::get('/kapal-feri/validasi-data-booking/{id}', [FerryController::class, 'validasiDataBooking']);
    Route::post('/kapal-feri/confirm-booking', [FerryController::class, 'confirmBooking']);
    Route::get('/kapal-feri/pelayaran-tersedia', [FerryController::class, 'pelayaranTersedia']);
    Route::get('/kapal-feri/bukti-pembayaran/{id}', [FerryController::class, 'buktiPemabayaran']);

    Route::get('/top-up/{kategori}', [TopUpController::class, 'listproduct']);
    Route::post('/top-up/saldo-digital', [TopUpController::class, 'topup']);
    Route::get('/top-up/bukti-pembayaran/{id}', [TopUpController::class, 'buktiPembayaran']);

    Route::get('/top-up-saldo/{kode}', [TopUpController::class, 'listgameproduct']);
    Route::get('/top-up-pulsa', [TopUpPulsaController::class, 'index']);
    Route::get('/top-up-pulsa/bukti-pembayaran/{id}', [TopUpPulsaController::class, 'buktiPembayaran']);
    Route::post('/top-up-pulsa', [TopUpPulsaController::class, 'paymentPulsa']);
    Route::get('/top-up-pulsa/pilihan-produk/{provider}', [TopUpPulsaController::class, 'pilihanProduk']);
    Route::get('/top-up-pulsa/{provider}/{jenis}', [TopUpPulsaController::class, 'listproduk']);

    Route::get('/ppob/telkom', [TelkomController::class, 'index']);
    Route::post('/ppob/telkom/inquiry', [TelkomController::class, 'inquiry']);
    Route::get('/ppob/telkom/validasi-data/{id}', [TelkomController::class, 'validasiData']);
    Route::post('/ppob/telkom/bayar-tagihan', [TelkomController::class, 'bayarTransaksi']);
    Route::get('/ppob/telkom/bukti-pembayaran/{id}', [TelkomController::class, 'buktiPembayaran']);

    Route::get('/ppob/tv', [TvController::class, 'index']);
    Route::post('/ppob/tv/inquiry', [TvController::class, 'inquiry']);
    Route::get('/ppob/tv/validasi-data/{id}', [TvController::class, 'validasiData']);
    Route::post('/ppob/tv/bayar-tagihan', [TvController::class, 'bayarTransaksi']);
    Route::get('/ppob/tv/bukti-pembayaran/{id}', [TvController::class, 'buktiPembayaran']);


    Route::get('/ppob/leasing', [LeasingController::class, 'index']);
    Route::post('/ppob/leasing/inquiry', [LeasingController::class, 'inquiry']);
    Route::get('/ppob/leasing/mega-auto-finance/validasi-data/{id}', [LeasingController::class, 'validasiDataMaf']);
    Route::get('/ppob/leasing/mega-finance/validasi-data/{id}', [LeasingController::class, 'validasiDataMf']);
    Route::get('/ppob/leasing/mega-central-finance/validasi-data/{id}', [LeasingController::class, 'validasiDataMcf']);
    Route::post('/ppob/leasing/bayar-tagihan', [LeasingController::class, 'bayarTagihan']);
    Route::get('/ppob/leasing/{jenisTransaksi}/bukti-pembayaran/{id}', [LeasingController::class, 'buktiPembayaranMf']);

    Route::get('/ppob/bpjskes', [BpjskesController::class, 'index']);
    Route::post('/ppob/bpjskes/inquiry', [BpjskesController::class, 'inquiryBpjs']);
    Route::get('/ppob/bpjskes/validasi-data/{id}', [BpjskesController::class, 'validasiData']);
    Route::post('/ppob/bpjskes/bayar-tagihan', [BpjskesController::class, 'bayarTagihan']);
    Route::get('/ppob/bpjskes/bukti-pembayaran/{id}', [BpjskesController::class, 'buktiPembayaran']);

    Route::get('/ppob/samsat', [SamsatController::class, 'index']);


    Route::get('/cek-booking', [CekBookingController::class, 'index']);

    Route::get('/cek-booking/kapal-feri', [CekBookingFeriController::class, 'index']);
    Route::post('/cek-booking/kapal-feri', [CekBookingFeriController::class, 'cekTransaksi']);

    Route::get('/cek-transaksi/pln-pasca-bayar', [CekTransaksiPlnPostPaid::class, 'index']);
    Route::post('/cek-transaksi/pln-pasca-bayar', [CekTransaksiPlnPostPaid::class, 'cekTransaksi']);

    Route::get('/cek-transaksi/pln-prepaid', [CekTransaksiPlnPrepaid::class, 'index']);
    Route::post('/cek-transaksi/pln-prepaid', [CekTransaksiPlnPrepaid::class, 'cekTransaksi']);

    Route::get('/cek-transaksi/pln-non-tagihan-listrik', [CekTransaksiPlnNonTagList::class, 'index']);
    Route::post('/cek-transaksi/pln-non-tagihan-listrik', [CekTransaksiPlnNonTagList::class, 'cekTransaksi']);

    Route::get('/cek-transaksi/pgn', [CekTransaksiPgn::class, 'index']);
    Route::post('/cek-transaksi/pgn', [CekTransaksiPgn::class, 'cekTransaksi']);

    Route::get('/cek-transaksi/pdam', [CekTransaksiPdam::class, 'index']);
    Route::post('/cek-transaksi/pdam', [CekTransaksiPdam::class, 'cekTransaksi']);

    Route::get('/cek-transaksi/top-up', [CekTransaksiTopUp::class, 'index']);
    Route::post('/cek-transaksi/top-up', [CekTransaksiTopUp::class, 'cekTransaksi']);

    Route::get('/cek-booking/feri-sindo', [CekBookingFerrySindo::class, 'index']);
    Route::post('/cek-booking/feri-sindo', [CekBookingFerrySindo::class, 'cekBooking']);

    Route::get('/cek-transaksi/telkom-pstn', [CekTransaksiTelkomPstn::class, 'index']);
    Route::post('/cek-transaksi/telkom-pstn', [CekTransaksiTelkomPstn::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/telkom-speedy', [CekTransaksiTelkomSpeedy::class, 'index']);
    Route::post('/cek-transaksi/telkom-speedy', [CekTransaksiTelkomSpeedy::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/telkom-flexy', [CekTransaksiTelkomFlexy::class, 'index']);
    Route::post('/cek-transaksi/telkom-flexy', [CekTransaksiTelkomFlexy::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/telkom-hallo', [CekTransaksiTelkomHallo::class, 'index']);
    Route::post('/cek-transaksi/telkom-hallo', [CekTransaksiTelkomHallo::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/leasing-mega-finance', [CekTransaksiMegaFinance::class, 'index']);
    Route::post('/cek-transaksi/leasing-mega-finance', [CekTransaksiMegaFinance::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/leasing-mega-auto-finance', [CekTransaksiMegaAutoFinance::class, 'index']);
    Route::post('/cek-transaksi/leasing-mega-auto-finance', [CekTransaksiMegaAutoFinance::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/leasing-mega-central-finance', [CekTransaksiMegaCentralFinance::class, 'index']);
    Route::post('/cek-transaksi/leasing-mega-central-finance', [CekTransaksiMegaCentralFinance::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/bpjs', [CekTransaksiBpjs::class, 'index']);
    Route::post('/cek-transaksi/bpjs', [CekTransaksiBpjs::class, 'CekTransaksi']);

    Route::get('/cek-transaksi/pbb', [CekTransaksiPbb::class, 'index']);
    Route::post('/cek-transaksi/pbb', [CekTransaksiPbb::class, 'CekTransaksi']);



    // ambil data kota proxy
    Route::get('/ambil-data-kota-penerbangan', function () {
        $url = 'https://api.tiketq.com/api/airports';

        $airports = Cache::remember('airports_data', 86400, function () use ($url) {
            // pakai Http::get biar lebih rapi daripada file_get_contents
            $response = Http::get($url);

            if ($response->successful()) {
                return $response->json();
            }

            return []; // fallback kalau gagal
        });

        return response()->json($airports);
    });



    Route::get('/maintenance-view', function () {
        return view('info.maintenance-view', [
            'title' => 'Maintenance View'
        ]);
    });
});
