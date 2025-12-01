<?php

namespace App\Http\Controllers\Relay;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\BossbillerController;

class TopUpRelayController extends Controller
{
    private $URL;
    private $AUTHBASICTOKEN;
    private $rcmessage = [
        '00' => 'Transaksi Sukses',
        '99' => 'Transaksi Gagal',
        '98' => 'Kode produk tidak tersedia',
        '97' => 'Kode produk tidak aktif',
        '96' => 'Host atau biller sedang offline',
        '94' => 'ID Pelanggan tidak valid',
        '93' => 'Nominal pembayaran tidak valid',
        '92' => 'Pembayaran gagal',
        '91' => 'Pembayaran sudah dilakukan untuk hari ini',
        '90' => 'Pembayaran sedang dalam proses',
        '89' => 'Pembayaran sedang dalam proses',
        '88' => 'Data pelanggan tidak valid',
        '87' => 'Ref ID tidak ditemukan',
        '86' => 'Tagihan sudah dibayar',
        '85' => 'Transaksi tidak dapat dilakukan',
        '84' => 'Transaksi tidak dapat dilakukan, cut off time',
        '83' => 'Inquiry produk tidak tersedia',
        '82' => 'Kode produk tidak diperbolehkan',
        '68' => 'Transaksi Suspect',
        '9983' => 'Pembayaran terjadi Gangguan, Lakukan Advice Manual, transaksi tetap dilakukan pendebetan',
        '22' => 'quota/deposit tidak mencukupi',
    ];

    public function __construct()
    {
        $this->URL = config('bossbiller.host_api') . 'pp/json.api.php';
        $this->AUTHBASICTOKEN = BossbillerController::getBasicAuthToken();
    }

    public function relay(Request $request)
    {
        $response = Http::timeout(30)->withHeaders([
            'Authorization' => $this->AUTHBASICTOKEN,
        ])->asForm()->post($this->URL, $request->all());
        return $response;
    }
}
