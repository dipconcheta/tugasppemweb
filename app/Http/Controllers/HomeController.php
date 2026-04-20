<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Layanan;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $layanans = Layanan::where('is_active', true)->take(6)->get();
        $barbers  = Barber::where('is_active', true)->take(4)->get();

        $lastBooking = Booking::with(['layanan', 'barber'])
            ->where('Id_Customer', $user->Id_Customer)
            ->latest()
            ->first();

        return view('home.index', compact('user', 'layanans', 'barbers', 'lastBooking'));
    }
}
