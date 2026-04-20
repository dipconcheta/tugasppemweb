<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $primaryKey = 'Id_Layanan';

    protected $fillable = [
        'Nama_Layanan',
        'Harga',
        'deskripsi',
        'gambar',
        'is_active',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'Id_Service', 'Id_Layanan');
    }
}
