<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['customer', 'layanan', 'barber']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('customer', fn($q) => $q->where('Nama', 'like', "%$s%"))
                  ->orWhereHas('barber', fn($q) => $q->where('Nama', 'like', "%$s%"));
        }
        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('Tgl_Booking', $request->tanggal);
        }

        $bookings = $query->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(int $id)
    {
        $booking = Booking::with(['customer', 'layanan', 'barber', 'pembayaran'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled']);
        $booking = Booking::findOrFail($id);
        $booking->update(['Status' => $request->status]);

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }
}
