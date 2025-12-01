<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\FlightTransaction;
use App\Models\TrainTransaction;
use Illuminate\Http\Request;

class UserTicketControler extends Controller
{
    public function userFlightTicket(string $encodeuserid)
    {
        $userid = base64_decode($encodeuserid);
        
        $tiketpengguna = FlightTransaction::where('user_id', $userid)->where('status', 'lunas')->get();

        return view('pengguna.tiket-pengguna.pesawat', [
            'title' => 'Tiket Pesawat Pengguna',
            'seluruhtiket' => $tiketpengguna
        ]);
    }
    public function userTrainTicket(string $encodeuserid)
    {
        $userid = base64_decode($encodeuserid);

        $tiketpengguna = TrainTransaction::where('user_id', $userid)->where('status', 'lunas')->get();

        return view('pengguna.tiket-pengguna.kereta-api', [
            'title' => 'Tiket Kereta Pengguna',
            'seluruhtiket' => $tiketpengguna
        ]);
    }
}
