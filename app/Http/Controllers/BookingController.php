<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $barbers = Barber::where('is_active', true)->get();
        $layanans = Layanan::where('is_active', true)->get();
        $selectedBarberId = $request->query('barber_id');
        $selectedLayananId = $request->query('layanan_id');

        return view('booking.index', compact('barbers', 'layanans', 'selectedBarberId', 'selectedLayananId'));
    }

    public function jadwal(Request $request)
    {
        if (!$request->has('layanan_id') || !$request->has('barber_id')) {
            return redirect()->route('booking.index')
                ->with('info', 'Silahkan pilih Barber dan Layanan terlebih dahulu.');
        }

        $barber  = Barber::findOrFail($request->barber_id);
        $layanan = Layanan::findOrFail($request->layanan_id);
        $bookedSlots = Booking::where('Id_Barber', $barber->Id_Barber)
            ->whereIn('Status', ['pending', 'confirmed'])
            ->get()
            ->map(fn($b) => $b->Tgl_Booking . ' ' . substr($b->Jam_Booking, 0, 5))
            ->toArray();

        return view('booking.jadwal', compact('barber', 'layanan', 'bookedSlots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Id_Service'  => 'required|exists:layanans,Id_Layanan',
            'Id_Barber'   => 'required|exists:barbers,Id_Barber',
            'Tgl_Booking' => 'required|date|after_or_equal:today',
            'Jam_Booking' => 'required',
        ]);

        $bookingDateTime = Carbon::parse($request->Tgl_Booking . ' ' . $request->Jam_Booking);
        if ($bookingDateTime->isPast()) {
            return redirect()->back()->with('error', 'Waktu yang Anda pilih sudah terlewat.');
        }

        $exists = Booking::where('Id_Barber', $request->Id_Barber)
            ->where('Tgl_Booking', $request->Tgl_Booking)
            ->where('Jam_Booking', $request->Jam_Booking)
            ->whereIn('Status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Slot waktu ini baru saja dipesan orang lain.');
        }

        $booking = Booking::create([
            'Id_Customer' => Auth::id(),
            'Id_Service'  => $request->Id_Service,
            'Id_Barber'   => $request->Id_Barber,
            'Tgl_Booking' => $request->Tgl_Booking,
            'Jam_Booking' => $request->Jam_Booking,
            'Status'      => 'pending',
        ]);

        return redirect()->route('booking.detail', $booking->Id_Booking)
            ->with('success', 'Booking berhasil dibuat! Silahkan selesaikan pembayaran.');
    }

    public function detail(int $id)
    {
        $booking = Booking::with(['layanan', 'barber', 'pembayaran'])
            ->where('Id_Customer', Auth::id())
            ->findOrFail($id);

        return view('booking.detail', compact('booking'));
    }

    public function riwayat(Request $request)
    {
        $query = Booking::with(['layanan', 'barber', 'pembayaran'])
            ->where('Id_Customer', Auth::id());

        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        $bookings = $query->latest('Id_Booking')->paginate(10);
        return view('booking.riwayat', compact('bookings'));
    }

    public function cetak(int $id)
    {
        $booking = Booking::with(['layanan', 'barber', 'customer'])
            ->where('Id_Customer', Auth::id())
            ->findOrFail($id);

        $pdf = Pdf::loadView('booking.cetak', compact('booking'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Bukti-Booking-' . $booking->Id_Booking . '.pdf');
    }
}