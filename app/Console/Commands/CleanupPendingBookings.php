<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class CleanupPendingBookings extends Command
{
    protected $signature = 'bookings:cleanup';
    protected $description = 'Membatalkan booking pending yang sudah lebih dari 15 menit';

    public function handle()
    {
        $expiredCount = Booking::where('Status', 'pending')
            ->where('created_at', '<', Carbon::now()->subMinutes(15))
            ->update(['Status' => 'cancelled']);

        $this->info("Berhasil membatalkan {$expiredCount} booking yang kadaluarsa.");
    }
}