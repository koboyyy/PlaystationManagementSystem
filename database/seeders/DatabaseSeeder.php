<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tariff;
use App\Models\Playstation;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@rental.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        User::create([
            'name' => 'Kasir Rental',
            'email' => 'kasir@rental.com',
            'password' => Hash::make('password'),
            'role' => 'Kasir',
        ]);

        User::create([
            'name' => 'Pemilik Rental',
            'email' => 'pemilik@rental.com',
            'password' => Hash::make('password'),
            'role' => 'Pemilik',
        ]);

        // 2. Seed Tariffs
        $tariffs = [
            ['tipe_ps' => 'PS3', 'tarif' => 5000],
            ['tipe_ps' => 'PS4', 'tarif' => 7000],
            ['tipe_ps' => 'PS5', 'tarif' => 10000],
        ];
        foreach ($tariffs as $t) {
            Tariff::create($t);
        }

        // 3. Seed Playstations
        $playstations = [
            ['kode_ps' => 'PS3-01', 'nama_ps' => 'Sony PlayStation 3 Black', 'tipe' => 'PS3', 'tarif_per_jam' => 5000, 'status' => 'Tersedia'],
            ['kode_ps' => 'PS3-02', 'nama_ps' => 'Sony PlayStation 3 Slim', 'tipe' => 'PS3', 'tarif_per_jam' => 5000, 'status' => 'Maintenance'],
            ['kode_ps' => 'PS4-01', 'nama_ps' => 'Sony PlayStation 4 Pro', 'tipe' => 'PS4', 'tarif_per_jam' => 7000, 'status' => 'Tersedia'],
            ['kode_ps' => 'PS4-02', 'nama_ps' => 'Sony PlayStation 4 Slim', 'tipe' => 'PS4', 'tarif_per_jam' => 7000, 'status' => 'Tersedia'],
            ['kode_ps' => 'PS5-01', 'nama_ps' => 'Sony PlayStation 5 Disc Edition', 'tipe' => 'PS5', 'tarif_per_jam' => 10000, 'status' => 'Tersedia'],
            ['kode_ps' => 'PS5-02', 'nama_ps' => 'Sony PlayStation 5 Digital Edition', 'tipe' => 'PS5', 'tarif_per_jam' => 10000, 'status' => 'Tersedia'],
        ];
        foreach ($playstations as $ps) {
            Playstation::create($ps);
        }

        // 4. Seed Customers
        $customers = [
            ['nama' => 'Aidil', 'no_hp' => '081234567890', 'alamat' => 'Jl. Kebagusan No. 12, Jakarta Selatan'],
            ['nama' => 'Budi', 'no_hp' => '081298765432', 'alamat' => 'Jl. Dago No. 45, Bandung'],
            ['nama' => 'Charles', 'no_hp' => '081345678901', 'alamat' => 'Jl. Dharmahusada No. 89, Surabaya'],
        ];
        foreach ($customers as $c) {
            Customer::create($c);
        }
    }
}
