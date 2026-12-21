<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\Tv;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TvDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_tv_sedang_digunakan_tidak_dapat_dihapus(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tv = Tv::create([
            'nomor_tv' => 'TV-01',
            'status' => 'Digunakan',
        ]);

        $response = $this->actingAs($user)->delete(route('tv.destroy', $tv->id));

        $response->assertRedirect(route('tv.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('tvs', ['id' => $tv->id]);
    }

    public function test_tv_yang_terpasang_pada_playstation_tidak_dapat_dihapus(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tv = Tv::create([
            'nomor_tv' => 'TV-02',
            'status' => 'Tersedia',
        ]);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-01',
            'nama_ps' => 'PlayStation 4 Pro',
            'tipe' => 'PS4',
            'tarif_per_jam' => 10000,
            'status' => 'Tersedia',
            'tv_id' => $tv->id,
        ]);

        $response = $this->actingAs($user)->delete(route('tv.destroy', $tv->id));

        $response->assertRedirect(route('tv.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('tvs', ['id' => $tv->id]);
        $this->assertEquals($tv->id, $ps->fresh()->tv_id);
    }

    public function test_tv_dengan_riwayat_rental_tidak_dapat_dihapus(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tv = Tv::create([
            'nomor_tv' => 'TV-03',
            'status' => 'Tersedia',
        ]);
        $ps = Playstation::create([
            'kode_ps' => 'PS5-01',
            'nama_ps' => 'PlayStation 5',
            'tipe' => 'PS5',
            'tarif_per_jam' => 15000,
            'status' => 'Tersedia',
            'tv_id' => null,
        ]);
        $customer = Customer::create([
            'nama' => 'Andi',
            'no_hp' => '-',
            'alamat' => '-',
        ]);
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'tv_id' => $tv->id,
            'jam_mulai' => Carbon::now()->subHours(2),
            'jam_selesai' => Carbon::now(),
            'durasi' => 2,
            'total_bayar' => 30000,
            'status' => 'Selesai',
        ]);

        $response = $this->actingAs($user)->delete(route('tv.destroy', $tv->id));

        $response->assertRedirect(route('tv.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('tvs', ['id' => $tv->id]);
        $this->assertEquals($tv->id, $rental->fresh()->tv_id);
    }

    public function test_tv_tersedia_tanpa_relasi_dapat_dihapus(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tv = Tv::create([
            'nomor_tv' => 'TV-04',
            'status' => 'Tersedia',
        ]);

        $response = $this->actingAs($user)->delete(route('tv.destroy', $tv->id));

        $response->assertRedirect(route('tv.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('tvs', ['id' => $tv->id]);
    }
}
