<?php

namespace App\Http\Controllers\CekTransaksi;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\BpjskesTransaction;
use Illuminate\Support\Facades\Http;

class CekTransaksiBpjs extends Controller
{
    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }

    public function index()
    {
        return view('cek-booking.form', [
            'title' => 'Form Cek Transaksi BPJS',
            'kategori' => 'Transaksi BPJS',
            'referensi' => 'ref id',
            'url' => '/cek-transaksi/bpjs'
        ]);
    }

    public function cekTransaksi(Request $request)
    {
        $refId = $request->id_transaksi;

        $datatransaksi = BpjskesTransaction::where('ref_id', $refId)->first();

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

            Log::info('Data getpayment data BPJS', [
                'data' => $data,
                'payload' => $payload
            ]);

            if ($data['data']['responseCode'] == '89') {
                return view('ppob.pembayaran-diproses', [
                    'title' => 'Pembayaran Sedang di proses'
                ]);
            }
       

            if ($data['data']['responseCode'] == '00') {
                $datatransaksi->transaction_status = 'paid';
                $datatransaksi->save();
                return view('ppob.bpjskes.bukti-pembayaran', [
                    'title' => 'Proses pembayaran sukses',
                    'totalPrice' => $data['data']['total']
                ]);
            }

            return redirect()->back()->with('notification', $data['data']['message']);
        } catch (\Exception $e) {
            Log::info("Failed to get get payment data BPJS", [
                'message' => $e->getMessage()
            ]);

            return redirect()->back()->with('notification', 'Gagal melakukan pengecekan,silahkan coba lagi atau hubungi admin');
        }
    }
}
