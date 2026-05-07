<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Layanan;

class BarberController extends Controller
{
    public function index()
    {
        $layananId = request('layanan_id');
        $layanan   = $layananId ? Layanan::find($layananId) : null;
        $barbers   = Barber::where('is_active', true)->get();

        return view('barber.index', compact('barbers', 'layanan'));
    }
}
