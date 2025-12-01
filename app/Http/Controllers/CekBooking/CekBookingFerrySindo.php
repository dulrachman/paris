<?php

namespace App\Http\Controllers\CekBooking;

use Illuminate\Http\Request;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Models\SindoFerryTransaction;
use App\Services\CredentialServices\SindoCredentialService;

class CekBookingFerrySindo extends Controller
{
    private $sindoCredential;

    public function __construct(SindoCredentialService $credential)
    {
        $this->sindoCredential = $credential;
    }

    public function index()
    {
        return view('cek-booking.form', [
            'title' => 'Form Cek Booking Sindo',
            'kategori' => 'Kapal Feri Sindo',
            'referensi' => 'booking code',
            'url' => '/cek-booking/feri-sindo'
        ]);
    }


    public function cekBooking(Request $request)
    {

        $bookingCode = $request->id_transaksi;
        $sindoFerryTransaction = SindoFerryTransaction::where('booking_code', $bookingCode)->first();
        if (!$sindoFerryTransaction) {
            return redirect('/cek-booking/feri-sindo')->with('notification', 'Gagal melakukan pengecekan,kode booking salah atau transaksi tidak ditemukan');
        }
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

                return redirect('/cek-booking/feri-sindo')->with('notification', 'Gagal melakukan pengecekan booking,coba lagi atau silahkan hubungi admin.');
            }
        }

        if ($status == 'pending') {
            return redirect('/cek-booking/feri-sindo')->with('notification', 'transaksi belum dibayar');
        }

        if ($status == 'paid_but_failed') {

            return view('help.paid-but-failed', [
                'title' => 'Please Contact Out Admin',
                'data' => $sindoFerryTransaction->booking_code
            ]);
        }
    }
}
