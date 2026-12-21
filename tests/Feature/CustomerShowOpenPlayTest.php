<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerShowOpenPlayTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_pelanggan_terbuka_saat_ada_sesi_open_play_aktif(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-01', 'nama_ps' => 'PlayStation 4', 'tipe' => 'PS4',
            'tarif_per_jam' => 5000, 'status' => 'Digunakan',
        ]);
        $customer = Customer::create([
            'nama' => 'Andi', 'no_hp' => '08123456789', 'alamat' => 'Jl. Test',
        ]);
        Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'jam_mulai' => Carbon::now()->subMinutes(30),
            'jam_selesai' => null,      // Open Play, belum selesai
            'durasi' => 0,
            'total_bayar' => 0,
            'status' => 'Berjalan',
        ]);

        $this->actingAs($user)
            ->get(route('customer.show', $customer->id))
            ->assertOk()
            ->assertSee('Berjalan');
    }

    public function test_detail_pelanggan_terbuka_dengan_rental_selesai(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-02', 'nama_ps' => 'PlayStation 4', 'tipe' => 'PS4',
            'tarif_per_jam' => 5000, 'status' => 'Tersedia',
        ]);
        $customer = Customer::create([
            'nama' => 'Budi', 'no_hp' => '08123456789', 'alamat' => 'Jl. Test',
        ]);
        Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'jam_mulai' => Carbon::now()->subHour(),
            'jam_selesai' => Carbon::now(),
            'durasi' => 1,
            'total_bayar' => 5000,
            'status' => 'Selesai',
        ]);

        $this->actingAs($user)
            ->get(route('customer.show', $customer->id))
            ->assertOk();
    }
}