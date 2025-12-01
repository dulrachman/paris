<?php

namespace App\Http\Controllers\CekTransaksi;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PlnNonTagihanListrik;
use Illuminate\Support\Facades\Http;

class CekTransaksiPlnNonTagList extends Controller
{
    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }

    public function index()
    {
        return view('cek-booking.form', [
            'title' => 'Form Cek Transaksi Pembayaran',
            'kategori' => ' PLN Non Tagihan Listrik',
            'referensi' => 'ref id',
            'url' => '/cek-transaksi/pln-non-tagihan-listrik'
        ]);
    }

    public function cekTransaksi(Request $request)
    {
        $refId = $request->id_transaksi;

        $datatransaksi = PlnNonTagihanListrik::where('ref_id', $refId)->orderBy('created_at', 'desc')->first();

        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Data pelanggan tidak ditemukan');
        }

        try {
            $payload = [
                'func' => 'ppOptions',
                'cmd' => 'getPaymentData',
                'data' => $datatransaksi->ref_id
            ];

            $data = Http::post($this->URL, $payload)->throw()->json('data');

            Log::info('Data getpayment data pln Non Tagihan Listrik', [
                'data' => $data,
                'payload' => $payload
            ]);

            if ($data['responseCode'] == '89') {
                return view('ppob.pln.pembayaran-diperoses', [
                    'title' => 'Pembayaran Sedang di proses'
                ]);
            }

            if ($data['responseCode'] == '00') {
                $datatransaksi->transaction_status = 'paid';
                $datatransaksi->save();
                return view('ppob.bukti-pembayaran-pln-non-tagihan-listrik', [
                    'title' => 'Proses pembayaran sukses',
                    'data' => $datatransaksi
                ]);
            }

            return redirect()->back()->with('notification', $data['message']);
        } catch (\Exception $e) {
            Log::info("Failed to get get payment data pln Non Tagihan listrik", [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Gagal melakukan pengecekan,silahkan coba lagi atau hubungi admin');
        }
    }
}
