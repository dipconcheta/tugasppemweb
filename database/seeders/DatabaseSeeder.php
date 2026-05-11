<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\LayananSeeder;
use Database\Seeders\BarberSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@barberdip.com'],
            [
                'Nama'          => 'Admin',
                'email'         => 'admin@barberdip.com',
                'password'      => Hash::make('admin123'),
                'Jenis_Kelamin' => 'Laki-laki',
                'No_Hp'         => '081273507034',
                'role'          => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@barberdip.com'],
            [
                'Nama'          => 'Dean Rodrygo',
                'email'         => 'Deanr@gmail.com',
                'password'      => Hash::make('customer123'),
                'Jenis_Kelamin' => 'Laki-laki',
                'No_Hp'         => '081273507035',
                'role'          => 'customer',
            ]
        );

        $this->call([
            LayananSeeder::class,
            BarberSeeder::class,
        ]);
    }
}
