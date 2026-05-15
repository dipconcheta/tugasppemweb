<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $primaryKey = 'Id_Pembayaran';

    protected $fillable = [
        'Id_Booking',
        'Total_Pembayaran',
        'Metode_Pembayaran',
        'Status_Pembayaran',
        'Bukti_Pembayaran',

    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'Id_Booking', 'Id_Booking');
    }
}
