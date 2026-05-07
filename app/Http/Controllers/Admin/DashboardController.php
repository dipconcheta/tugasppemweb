<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooking    = Booking::count();
        $bookingHariIni  = Booking::whereDate('Tgl_Booking', today())->count();
        $bookingPending  = Booking::where('Status', 'pending')->count();
        $totalCustomer   = User::where('role', 'customer')->count();
        $totalPendapatan = Pembayaran::where('Status_Pembayaran', 'paid')->sum('Total_Pembayaran');

        $bookingTerbaru = Booking::with(['customer', 'layanan', 'barber'])
            ->latest()->take(7)->get();

        $barbers  = Barber::where('is_active', true)->take(5)->get();
        $layanans = Layanan::where('is_active', true)->take(6)->get();

        return view('admin.dashboard', compact(
            'totalBooking', 'bookingHariIni', 'bookingPending',
            'totalCustomer', 'totalPendapatan',
            'bookingTerbaru', 'barbers', 'layanans'
        ));
    }
}
