<?php

namespace Tests\Feature;

use App\Models\Playstation;
use App\Models\Tv;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalCreateFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_create_tanpa_query_type_memuat_mode_playbox_berbasis_unit_dan_tidak_mereset_tv_saat_ubah_durasi(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tv = Tv::create(['nomor_tv' => 'TV-01', 'status' => 'Tersedia']);
        Playstation::create([
            'kode_ps' => 'PS4-01',
            'nama_ps' => 'PlayStation 4',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Tersedia',
            'tv_id' => $tv->id,
        ]);
        Playstation::create([
            'kode_ps' => 'PB-01',
            'nama_ps' => 'Playbox Portable',
            'tipe' => 'PLAYBOX',
            'tarif_per_jam' => 15000,
            'status' => 'Tersedia',
            'tv_id' => null,
        ]);

        $response = $this->actingAs($user)->get(route('rental.create'));

        $response->assertOk();
        $response->assertSee('PS4-01');
        $response->assertSee('PB-01');
        $response->assertSee('if (!isPlaybox)', false);
        $response->assertDontSee('if (!isPlayboxPage)', false);
        $response->assertSee('syncDefaultTvFromPlaystation', false);
    }

    public function test_halaman_create_dengan_query_type_playbox_dan_playstation_memfilter_unit_dengan_benar(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        Playstation::create([
            'kode_ps' => 'PS5-01',
            'nama_ps' => 'PlayStation 5',
            'tipe' => 'PS5',
            'tarif_per_jam' => 12000,
            'status' => 'Tersedia',
        ]);
        Playstation::create([
            'kode_ps' => 'PB-02',
            'nama_ps' => 'Playbox 2',
            'tipe' => 'PLAYBOX',
            'tarif_per_jam' => 15000,
            'status' => 'Tersedia',
        ]);

        $playboxResponse = $this->actingAs($user)->get(route('rental.create', ['type' => 'playbox']));
        $playboxResponse->assertOk();
        $playboxResponse->assertSee('PB-02');
        $playboxResponse->assertDontSee('PS5-01');

        $psResponse = $this->actingAs($user)->get(route('rental.create', ['type' => 'playstation']));
        $psResponse->assertOk();
        $psResponse->assertSee('PS5-01');
        $psResponse->assertDontSee('PB-02');
    }

    public function test_rental_index_kosong_menyediakan_tombol_konsisten_playstation_dan_playbox(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);

        $response = $this->actingAs($user)->get(route('rental.index'));

        $response->assertOk();
        $response->assertSee(route('rental.create', ['type' => 'playstation']), false);
        $response->assertSee(route('rental.create', ['type' => 'playbox']), false);
    }

    public function test_submit_playbox_membutuhkan_no_hp_dan_alamat_dan_menyimpan_rental_tanpa_tv(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $playbox = Playstation::create([
            'kode_ps' => 'PB-03',
            'nama_ps' => 'Playbox 3',
            'tipe' => 'PLAYBOX',
            'tarif_per_jam' => 15000,
            'status' => 'Tersedia',
        ]);

        $invalid = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Budi',
            'playstation_id' => $playbox->id,
            'durasi' => 2,
        ]);
        $invalid->assertSessionHasErrors(['no_hp', 'alamat']);

        $valid = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Budi',
            'no_hp' => '08123456789',
            'alamat' => 'Jl. Merdeka No. 10',
            'playstation_id' => $playbox->id,
            'durasi' => 2,
        ]);
        $valid->assertRedirect(route('rental.index'));
        $this->assertDatabaseHas('rentals', [
            'playstation_id' => $playbox->id,
            'tv_id' => null,
            'status' => 'Berjalan',
        ]);
    }
}
