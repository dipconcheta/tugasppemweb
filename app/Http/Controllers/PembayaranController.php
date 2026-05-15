<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function store(Request $request, int $bookingId)
    {
        $request->validate([
            'Metode_Pembayaran' => 'required|in:transfer,qris', 
            'Total_Pembayaran'  => 'required|numeric',
            'Bukti_Pembayaran'  => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $booking = Booking::where('Id_Customer', Auth::id())->findOrFail($bookingId);

        if ($booking->Status === 'cancelled') {
            return redirect()->route('booking.index')
                ->with('error', 'Waktu pembayaran Anda telah habis. Silahkan booking ulang.');
        }

        if ($booking->pembayaran) {
            return redirect()->route('booking.riwayat')->with('error', 'Booking ini sudah dalam proses verifikasi.');
        }

        $path = null;
        if ($request->hasFile('Bukti_Pembayaran')) {
            $path = $request->file('Bukti_Pembayaran')->store('pembayaran', 'public');
        }

        Pembayaran::create([
            'Id_Booking'        => $booking->Id_Booking,
            'Total_Pembayaran'  => $request->Total_Pembayaran,
            'Metode_Pembayaran' => $request->Metode_Pembayaran,
            'Bukti_Pembayaran'  => $path, 
            'Status_Pembayaran' => 'pending', 
        ]);

        return redirect()->route('booking.riwayat')
            ->with('success', 'Bukti pembayaran berhasil dikirim! Mohon tunggu verifikasi dari Admin.');
    }
}