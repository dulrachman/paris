<?php

namespace App\Http\Controllers\CekTransaksi;

use Illuminate\Http\Request;
use App\Models\PdamTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class CekTransaksiPdam extends Controller
{
    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }

    public function index()
    {
        return view('cek-booking.form', [
            'title' => 'Form Cek Transaksi Pembayaran PDAM',
            'kategori' => 'PDAM',
            'referensi' => 'ref id',
            'url' => '/cek-transaksi/pdam'
        ]);
    }

    public function cekTransaksi(Request $request)
    {
        $refId = $request->id_transaksi;

        $datatransaksi = PdamTransaction::where('ref_id', $refId)->orderBy('created_at', 'desc')->first();

        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Data pelanggan tidak ditemukan');
        }

        try {
            $payload = [
                'func' => 'ppOptions',
                'cmd' => 'getPaymentData',
                'data' => $datatransaksi->ref_id
            ];

            $data = Http::post($this->URL, $payload)->throw()->json();

            Log::info('Data getpayment data pdam', [
                'data' => $data,
                'payload' => $payload
            ]);



            if ($data['data']['responseCode'] == '89') {
                return view('ppob.pln.pembayaran-diperoses', [
                    'title' => 'Pembayaran Sedang di proses'
                ]);
            }

            if ($data['data']['responseCode'] == '00') {
                $datatransaksi->transaction_status = 'paid';
                $datatransaksi->save();
                return view('ppob.bukti-pembayaran-pln-pascabayar', [
                    'title' => 'Proses pembayaran sukses',
                    'total' => $data['data']['totalTagihan']
                ]);
            }

            return redirect()->back()->with('notification', $data['data']['message']);
        } catch (\Exception $e) {
            Log::info("Failed to get get payment data pdam", [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Gagal melakukan pengecekan,silahkan coba lagi atau hubungi admin');
        }
    }
}
