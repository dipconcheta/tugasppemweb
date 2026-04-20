<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    protected $primaryKey = 'Id_Barber';

    protected $fillable = [
        'Nama',
        'Jenis_Kelamin',
        'No_Hp',
        'foto',
        'is_active',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'Id_Barber', 'Id_Barber');
    }
}
