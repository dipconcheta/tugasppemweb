<?php

namespace App\Http\Controllers;

use App\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::where('is_active', true)->get();
        return view('layanan.index', compact('layanans'));
    }
}
