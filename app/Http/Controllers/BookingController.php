<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    /**
     * ── Halaman pilih jadwal ──
     * Mendukung alur fleksibel: Jika data belum lengkap, dilempar ke pemilihan yang kurang.
     */
    public function jadwal(Request $request)
    {
        // 1. Cek Layanan
        if (!$request->has('layanan_id')) {
            return redirect()->route('layanan.index')
                ->with('info', 'Silahkan pilih layanan terlebih dahulu.');
        }

        // 2. Cek Barber
        if (!$request->has('barber_id')) {
            return redirect()->route('barber.index', ['layanan_id' => $request->layanan_id])
                ->with('info', 'Silahkan pilih barber untuk layanan ini.');
        }

        // 3. Ambil Data (Gunakan find agar tidak langsung 404 jika ID salah)
        $barber  = Barber::find($request->barber_id);
        $layanan = Layanan::find($request->layanan_id);

        if (!$barber || !$layanan) {
            return redirect()->route('layanan.index')
                ->with('error', 'Data layanan atau barber tidak ditemukan.');
        }

        // 4. Ambil slot yang sudah terisi (booked)
        $bookedSlots = Booking::where('Id_Barber', $barber->Id_Barber)
            ->whereIn('Status', ['pending', 'confirmed'])
            ->get()
            ->map(fn($b) => $b->Tgl_Booking . ' ' . substr($b->Jam_Booking, 0, 5))
            ->toArray();

        return view('booking.jadwal', compact('barber', 'layanan', 'bookedSlots'));
    }

    /**
     * ── Simpan booking ──
     */
    public function store(Request $request)
    {
        $request->validate([
            'Id_Service'  => 'required|exists:layanans,Id_Layanan',
            'Id_Barber'   => 'required|exists:barbers,Id_Barber',
            'Tgl_Booking' => 'required|date|after_or_equal:today',
            'Jam_Booking' => 'required',
        ]);

        // Cek Double Booking (Keamanan tambahan)
        $exists = Booking::where('Id_Barber', $request->Id_Barber)
            ->where('Tgl_Booking', $request->Tgl_Booking)
            ->where('Jam_Booking', $request->Jam_Booking)
            ->whereIn('Status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Maaf, slot waktu ini baru saja dipesan orang lain.');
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
            ->with('success', 'Booking berhasil dibuat!');
    }

    /**
     * ── Detail booking ──
     */
    public function detail($id)
    {
        $booking = Booking::with(['layanan', 'barber', 'pembayaran'])
            ->where('Id_Customer', Auth::id())
            ->findOrFail($id);

        return view('booking.detail', compact('booking'));
    }

    /**
     * ── Riwayat booking ──
     */
    public function riwayat(Request $request)
    {
        $query = Booking::with(['layanan', 'barber', 'pembayaran'])
            ->where('Id_Customer', Auth::id());

        // Filter berdasarkan status jika ada
        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        $bookings = $query->latest('Id_Booking')->paginate(10);

        return view('booking.riwayat', compact('bookings'));
    }

   public function cetak(int $id)
    {
        // Pastikan hanya customer yang memiliki booking ini yang bisa cetak
        $booking = Booking::with(['layanan', 'barber', 'customer'])
            ->where('Id_Customer', Auth::id())
            ->findOrFail($id);

        // Load view khusus PDF
        $pdf = Pdf::loadView('booking.cetak', compact('booking'));

        // Set Paper Size ke A4 agar rapi
        $pdf->setPaper('a4', 'portrait');

        // Download file
        return $pdf->download('Bukti-Booking-' . $booking->Id_Booking . '.pdf');
    }
}