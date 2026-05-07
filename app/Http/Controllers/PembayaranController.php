<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function store(Request $request, $bookingId)
    {
        $request->validate([
            'Metode_Pembayaran' => 'required|in:transfer,qris,cash',
            'Total_Pembayaran'  => 'required|numeric',
        ]);

        $booking = Booking::where('Id_Customer', Auth::id())->findOrFail($bookingId);

        // Cegah double payment
        if ($booking->pembayaran) {
            return redirect()->route('booking.riwayat')->with('error', 'Booking ini sudah dibayar.');
        }

        Pembayaran::create([
            'Id_Booking'        => $booking->Id_Booking,
            'Total_Pembayaran'  => $request->Total_Pembayaran,
            'Metode_Pembayaran' => $request->Metode_Pembayaran,
            'Status_Pembayaran' => $request->Metode_Pembayaran === 'cash' ? 'pending' : 'paid',
        ]);

        // Update status booking
        $booking->update(['Status' => 'confirmed']);

        return redirect()->route('booking.riwayat')
            ->with('success', 'Pembayaran berhasil! Booking Anda telah dikonfirmasi.');
    }
}
