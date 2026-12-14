<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tv;

class TvSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Tv::firstOrCreate([
                'nomor_tv' => 'TV ' . str_pad($i, 2, '0', STR_PAD_LEFT),
            ], [
                'status' => 'Tersedia',
            ]);
        }
    }
}
