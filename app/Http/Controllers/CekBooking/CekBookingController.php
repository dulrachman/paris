<?php

namespace App\Http\Controllers\CekBooking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CekBookingController extends Controller
{
    public function index()
    {
        return view('cek-booking.index', [
            'title' => 'Halaman Cek Booking'
        ]);
    }
}
