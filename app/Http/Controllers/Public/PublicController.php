<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TouristDestinations;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $alltour = TouristDestinations::limit(5)->get();
        return view('home.home', [
            'title' => 'Tiketq',
            'alltour' => $alltour
        ]);
    }

    public function maintenance()
    {
        return view('info.maintenance-view', [
            'title' => 'Application Under Maintenance'
        ]);
    }
}
