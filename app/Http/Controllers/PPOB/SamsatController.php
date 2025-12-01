<?php

namespace App\Http\Controllers\PPOB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SamsatController extends Controller
{
    public function index()
    {
        return view('ppob.samsat.index', [
            'title' => 'Layanan samsat'
        ]);
    }
}
