<?php

namespace App\Http\Controllers\CekTransaksi;

use App\Models\PlnPrepaid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class CekTransaksiPlnPrepaid extends Controller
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
            'kategori' => ' PLN Prepaid',
            'referensi' => 'ref id',
            'url' => '/cek-transaksi/pln-prepaid'
        ]);
    }

    public function cekTransaksi(Request $request)
    {
        $refId = $request->id_transaksi;

        $datatransaksi = PlnPrepaid::where('ref_id', $refId)->orderBy('created_at', 'desc')->first();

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

            Log::info('Data getpayment data pln prepaid', [
                'data' => $data,
                'payload' => $payload
            ]);



            if ($data['data']['responseCode'] == '89') {
                return view('ppob.pln.pembayaran-diperoses', [
                    'title' => 'Pembayaran Sedang di proses'
                ]);
            }

            if ($data['data']['responseCode'] == '00') {

                $datatransaksi['token_number'] = $data['data']['data']['tokenNumber'];
                $datatransaksi->transaction_status = 'paid';
                $datatransaksi->save();

                return view('ppob.bukti-pembayaran-pln-prepaid', [
                    'title' => 'Proses pembayaran sukses',
                    'data' => $datatransaksi
                ]);
            }

            return redirect()->back()->with('notification', $data['data']['message']);
        } catch (\Exception $e) {
            Log::info("Failed to get get payment data pln prepaid", [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Gagal melakukan pengecekan,silahkan coba lagi atau hubungi admin');
        }
    }
}
