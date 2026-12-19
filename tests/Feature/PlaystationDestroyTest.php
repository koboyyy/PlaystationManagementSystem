<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaystationDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_playstation_sedang_digunakan_tidak_dapat_dihapus(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $ps = Playstation::create([
            'kode_ps' => 'PS5-99',
            'nama_ps' => 'PlayStation 5 Test',
            'tipe' => 'PS5',
            'tarif_per_jam' => 10000,
            'status' => 'Digunakan',
        ]);

        $response = $this->actingAs($user)
            ->delete(route('playstation.destroy', $ps->id));

        $response->assertRedirect(route('playstation.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('playstations', ['id' => $ps->id]);
    }

    public function test_playstation_dengan_riwayat_rental_tidak_dapat_dihapus(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-99',
            'nama_ps' => 'PlayStation 4 Test',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Tersedia',
        ]);
        $customer = Customer::create([
            'nama' => 'Tester',
            'no_hp' => '08123456789',
            'alamat' => 'Jl. Test',
        ]);
        Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'jam_mulai' => Carbon::now()->subHour(),
            'jam_selesai' => Carbon::now(),
            'durasi' => 1,
            'total_bayar' => 7000,
            'status' => 'Selesai',
        ]);

        $response = $this->actingAs($user)
            ->delete(route('playstation.destroy', $ps->id));

        $response->assertRedirect(route('playstation.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('playstations', ['id' => $ps->id]);
    }

    public function test_playstation_tersedia_tanpa_rental_dapat_dihapus(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $ps = Playstation::create([
            'kode_ps' => 'PS3-99',
            'nama_ps' => 'PlayStation 3 Test',
            'tipe' => 'PS3',
            'tarif_per_jam' => 5000,
            'status' => 'Tersedia',
        ]);

        $response = $this->actingAs($user)
            ->delete(route('playstation.destroy', $ps->id));

        $response->assertRedirect(route('playstation.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('playstations', ['id' => $ps->id]);
    }
}