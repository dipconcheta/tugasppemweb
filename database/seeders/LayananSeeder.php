<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            [
                'Nama_Layanan' => 'Haircut Classic',
                'Harga'        => 60000,
                'deskripsi'    => 'Potong rambut klasik sesuai selera',
            ],
            [
                'Nama_Layanan' => 'Beard Trim',
                'Harga'        => 25000,
                'deskripsi'    => 'Rapikan jenggot dan kumis',
            ],
            [
                'Nama_Layanan' => 'Hair & Beard Combo',
                'Harga'        => 85000,
                'deskripsi'    => 'Paket lengkap rambut dan jenggot',
            ],
            [
                'Nama_Layanan' => 'Hair Perm',
                'Harga'        => 30000,
                'deskripsi'    => 'Perming rambut untuk tampilan bergelombang',
            ],
            [
                'Nama_Layanan' => 'Hair Coloring',
                'Harga'        => 50000,
                'deskripsi'    => 'Cat rambut sesuai pilihan warna',
            ],
        ];

        foreach ($layanans as $layanan) {
            Layanan::firstOrCreate(
                ['Nama_Layanan' => $layanan['Nama_Layanan']],
                $layanan
            );
        }
    }
}
