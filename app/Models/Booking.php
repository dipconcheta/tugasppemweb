<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $primaryKey = 'Id_Booking';

    protected $fillable = [
        'Id_Customer',
        'Id_Service',
        'Id_Barber',
        'Tgl_Booking',
        'Jam_Booking',
        'Status',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'Id_Customer', 'Id_Customer');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'Id_Service', 'Id_Layanan');
    }

    public function barber()
    {
        return $this->belongsTo(Barber::class, 'Id_Barber', 'Id_Barber');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'Id_Booking', 'Id_Booking');
    }
}
