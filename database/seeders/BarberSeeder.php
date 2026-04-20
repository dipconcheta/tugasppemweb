<?php

namespace Database\Seeders;

use App\Models\Barber;
use Illuminate\Database\Seeder;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        $barbers = [
            [
                'Nama'          => 'Toni Kroos',
                'Jenis_Kelamin' => 'Laki-laki',
                'No_Hp'         => '081273507030',
                'is_active'     => true,
            ],
            [
                'Nama'          => 'Kylian Silaban',
                'Jenis_Kelamin' => 'Laki-laki',
                'No_Hp'         => '081273507031',
                'is_active'     => true,
            ],
            [
                'Nama'          => 'Viktor Bakrie',
                'Jenis_Kelamin' => 'Laki-laki',
                'No_Hp'         => '081273507032',
                'is_active'     => true,
            ],
            [
                'Nama'          => 'Fajar Nugroho',
                'Jenis_Kelamin' => 'Laki-laki',
                'No_Hp'         => '081273507033',
                'is_active'     => true,
            ],
        ];

        foreach ($barbers as $barber) {
            Barber::firstOrCreate(
                ['Nama' => $barber['Nama']],
                $barber
            );
        }
    }
}
