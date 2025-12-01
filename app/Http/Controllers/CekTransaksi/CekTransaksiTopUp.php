<?php

namespace App\Http\Controllers\CekTransaksi;

use Illuminate\Http\Request;
use App\Models\TopUpTransaction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class CekTransaksiTopUp extends Controller
{
    private $URL;

    public function __construct()
    {
        $this->URL = 'https://untuq.com/api/ppob/relay';
    }

    public function index()
    {
        return view('cek-booking.form', [
            'title' => 'Form Cek Transaksi Top Up',
            'kategori' => 'TOPUP',
            'referensi' => 'trx ID',
            'url' => '/cek-transaksi/top-up'
        ]);
    }

    public function cekTransaksi(Request $request)
    {
        $trxID = $request->id_transaksi;

        $datatransaksi = TopUpTransaction::where('trxID', $trxID)->orderBy('created_at', 'desc')->first();

        if (!$datatransaksi) {
            return redirect()->back()->with('notification', 'Data pelanggan tidak ditemukan');
        }

        try {
            $payload = [
                'func' => 'ppOptions',
                'cmd' => 'getPaymentData',
                'data' => $datatransaksi->trxID
            ];
            Log::info('Payload getpayment data Top Up', [
                'payload' => $payload
            ]);


            $data = Http::post($this->URL, $payload)->throw()->json('data');

            Log::info('Data getpayment data Top Up', [
                'data' => $data,
            ]);



            if ($data['responseCode'] == '89') {
                return view('ppob.pembayaran-diproses', [
                    'title' => 'Pembayaran Sedang di proses'
                ]);
            }

            if ($data['responseCode'] == '00') {
                $datatransaksi->transaction_status = 'paid';
                $datatransaksi->save();
                return view('topup.bukti-pembayaran', [
                    'title' => 'Proses pembayaran sukses',
                    'total' => $datatransaksi
                ]);
            }

            return redirect()->back()->with('notification', $data['message']);
        } catch (\Exception $e) {
            Log::info("Failed to get get payment data top up", [
                'message' => $e->getMessage()
            ]);
            return redirect()->back()->with('notification', 'Gagal melakukan pengecekan,silahkan coba lagi atau hubungi admin');
        }
    }
}
