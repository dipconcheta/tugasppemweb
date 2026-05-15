<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Pembayaran;
use Maatwebsite\Excel\Facades\Excel; 
use Barryvdh\DomPDF\Facade\Pdf;     

class BookingController extends Controller
{
    private function getFilteredQuery(Request $request)
    {
        $query = Booking::with(['customer', 'layanan', 'barber']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->whereHas('customer', fn($inner) => $inner->where('Nama', 'like', "%$s%"))
                  ->orWhereHas('barber', fn($inner) => $inner->where('Nama', 'like', "%$s%"));
            });
        }
        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('Tgl_Booking', $request->tanggal);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $bookings = $this->getFilteredQuery($request)->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function exportExcel(Request $request) 
    {
        $bookings = $this->getFilteredQuery($request)->latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Laporan_Booking_'.now()->format('Ymd').'.csv"',
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Customer', 'No. HP', 'Layanan', 'Barber', 'Tanggal', 'Jam', 'Status']);

            foreach ($bookings as $b) {
                fputcsv($file, [
                    $b->Id_Booking,
                    $b->customer->Nama ?? '-',
                    $b->customer->No_Hp ?? '-',
                    $b->layanan->Nama_Layanan ?? '-',
                    $b->barber->Nama ?? '-',
                    $b->Tgl_Booking,
                    $b->Jam_Booking,
                    $b->Status
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $bookings = $this->getFilteredQuery($request)->latest()->get();
        
        $pdf = Pdf::loadView('admin.bookings.pdf', compact('bookings'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download('Laporan_Booking_'.now()->format('d-m-Y').'.pdf');

        
    }

    public function show(int $id)
    {
        $booking = Booking::with(['customer', 'layanan', 'barber', 'pembayaran'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate(['status' => 'required|in:confirmed,completed,cancelled']);
        
        $booking = Booking::with('layanan')->findOrFail($id);
        $oldStatus = $booking->Status;
        $newStatus = $request->status;

        $booking->update(['Status' => $newStatus]);

        if ($newStatus === 'confirmed' && $oldStatus === 'pending') {
            
            $pembayaranExists = Pembayaran::where('Id_Booking', $id)->exists();

            if (!$pembayaranExists) {
                Pembayaran::create([
                    'Id_Booking'        => $id,
                    'Id_Customer'       => $booking->Id_Customer,
                    'Total_Pembayaran'  => $booking->layanan->Harga, 
                    'Metode_Pembayaran' => 'cash', 
                    'Status_Pembayaran' => 'success',
                    'Tgl_Pembayaran'    => now(),
                ]);
            }
        }

        return back()->with('success', 'Status booking diperbarui dan pembayaran telah dicatat.');
    }
}
