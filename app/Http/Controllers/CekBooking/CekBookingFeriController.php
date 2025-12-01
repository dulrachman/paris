<?php

namespace App\Http\Controllers\CekBooking;

use Illuminate\Http\Request;
use App\Models\FerryTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class CekBookingFeriController extends Controller
{

    private $URLGET;
    private $URLPOST;

    public function __construct()
    {
        $this->URLGET = 'https://untuq.com/api/batam-fast/relay-get';
        $this->URLPOST = 'https://untuq.com/api/batam-fast/relay-post';
    }

    public function index()
    {
        return view('cek-booking.form', [
            'title' => 'Form Cek Booking Feri',
            'kategori' => 'Kapal Feri',
            'referensi' => 'booking Code',
            'url' => '/cek-booking/kapal-feri'
        ]);
    }

    public function cekTransaksi(Request $request)
    {

        $reserveBookingId = $request->id_transaksi;

        $datatransaksi = FerryTransaction::with('passengers')->where('reserve_booking_id', $reserveBookingId)->first();

        if (!$datatransaksi) {
            return redirect('/')->with('notification', 'Data transaksi tidak ditemukan');
        }

        if ($datatransaksi->status_transaction == 'pending') {
            return redirect('/cek-booking/kapal-feri')->with('notification', 'transaksi belum dibayar');
        }
        if ($datatransaksi->status_transaction == 'paid_but_failed') {
            return view('help.paid-but-failed', [
                'title' => "Transaksi Kapal Feri Gagal",
                'data' => $datatransaksi->reserve_booking_id
            ]);
        }


        if ($datatransaksi->status_transaction == 'paid') {
            try {
                $detailbooking = Http::get($this->URLGET, [
                    'path' => 'booking/' . $datatransaksi->reserve_booking_id,
                    'body' => null
                ])->throw()->json();


                return view('ferry.bukti-pembayaran', [
                    'title' => 'Bukti Pembayaran',
                    'datatransaksi' => $datatransaksi,
                    'databooking' => $detailbooking,
                ]);
            } catch (\Exception $e) {
                Log::info('Error get bukti pebayaran data kapal feri', [
                    'message' => $e->getMessage()
                ]);

                return redirect('/')->with('notification', 'Gagal menampilkan tiket feri,silahkan hubungi admin');
            }
        }

        return redirect('/cek-booking/kapal-feri')->with('notification', 'terjadi kesalahan silahkan hubungi admin');
    }
}
