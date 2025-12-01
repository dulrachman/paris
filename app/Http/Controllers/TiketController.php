<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FlightTransaction;
use App\Models\TrainTransaction;

class TiketController extends Controller
{
    public function cetakTiketPesawat(string $transactionId)
    {
        $transaction = FlightTransaction::where('id',$transactionId)->first();
        if (!$transaction) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        $pdfcontent = base64_decode($transaction->eticketpdf); 


        return response($pdfcontent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="eticket.pdf"');
    }
    public function cetakTiketKereta(string $transactionId)
    {
        $transaction = TrainTransaction::where('id',$transactionId)->first();
        if (!$transaction) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        $pdfcontent = base64_decode($transaction->eticketpdf); 


        return response($pdfcontent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="eticket.pdf"');
    }
}
