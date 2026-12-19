<?php

namespace Tests\Feature;

use App\Models\Playstation;
use App\Models\Tv;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalTvLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_rental_non_playbox_menyimpan_tv_terpasang_pada_playstation(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tv = Tv::create([
            'nomor_tv' => 'TV-01',
            'status' => 'Tersedia',
        ]);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-01',
            'nama_ps' => 'PlayStation 4 Pro',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Tersedia',
            'tv_id' => $tv->id,
        ]);

        $response = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Andi',
            'playstation_id' => $ps->id,
            'durasi' => 2,
        ]);

        $response->assertRedirect(route('rental.index'));
        $this->assertDatabaseHas('rentals', [
            'playstation_id' => $ps->id,
            'tv_id' => $tv->id,
        ]);
    }

    public function test_rental_ditolak_jika_tv_terpasang_sedang_tidak_tersedia(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tv = Tv::create([
            'nomor_tv' => 'TV-02',
            'status' => 'Tersedia',
        ]);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-02',
            'nama_ps' => 'PlayStation 4 Slim',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Tersedia',
            'tv_id' => $tv->id,
        ]);

        // Simulasikan TV sedang dipakai / maintenance
        $tv->update(['status' => 'Digunakan']);

        $response = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Budi',
            'playstation_id' => $ps->id,
            'durasi' => 2,
        ]);

        $response->assertSessionHasErrors('playstation_id');
        $this->assertDatabaseCount('rentals', 0);
    }
}