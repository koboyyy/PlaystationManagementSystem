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

    public function test_halaman_create_menampilkan_tv_bebas_dan_terpasang_yang_tersedia(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $mappedTv = Tv::create(['nomor_tv' => 'TV-MAPPED', 'status' => 'Tersedia']);
        $freeTv = Tv::create(['nomor_tv' => 'TV-BEBAS', 'status' => 'Tersedia']);
        $busyTv = Tv::create(['nomor_tv' => 'TV-SIBUK', 'status' => 'Digunakan']);

        Playstation::create([
            'kode_ps' => 'PS4-10',
            'nama_ps' => 'PlayStation 4',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Tersedia',
            'tv_id' => $mappedTv->id,
        ]);

        $response = $this->actingAs($user)->get(route('rental.create'));

        $response->assertOk();
        $response->assertSee($mappedTv->nomor_tv);
        $response->assertSee($freeTv->nomor_tv);
        $response->assertDontSee($busyTv->nomor_tv);
    }

    public function test_pairing_silang_ps_tanpa_tv_dengan_tv_milik_ps_lain_tidak_mengunci_ps_lain(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tvMilikPsLain = Tv::create(['nomor_tv' => 'TV-03', 'status' => 'Tersedia']);
        $psLain = Playstation::create([
            'kode_ps' => 'PS4-03',
            'nama_ps' => 'PlayStation 4 Lain',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Tersedia',
            'tv_id' => $tvMilikPsLain->id,
        ]);
        $psTanpaTv = Playstation::create([
            'kode_ps' => 'PS5-01',
            'nama_ps' => 'PlayStation 5 Bebas',
            'tipe' => 'PS5',
            'tarif_per_jam' => 10000,
            'status' => 'Tersedia',
            'tv_id' => null,
        ]);

        $response = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => $tvMilikPsLain->nomor_tv,
            'tv_id' => $tvMilikPsLain->id,
            'playstation_id' => $psTanpaTv->id,
            'durasi' => 2,
        ]);

        $response->assertRedirect(route('rental.index'));
        $this->assertDatabaseHas('rentals', [
            'playstation_id' => $psTanpaTv->id,
            'tv_id' => $tvMilikPsLain->id,
            'status' => 'Berjalan',
        ]);
        $this->assertSame('Digunakan', $psTanpaTv->fresh()->status);
        $this->assertSame('Digunakan', $tvMilikPsLain->fresh()->status);
        $this->assertSame('Tersedia', $psLain->fresh()->status);
    }

    public function test_sewa_ps_dengan_tv_berbeda_dan_stop_tidak_mengubah_status_ps_atau_tv_lain(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $tvDefault = Tv::create(['nomor_tv' => 'TV-04', 'status' => 'Tersedia']);
        $tvPilihan = Tv::create(['nomor_tv' => 'TV-05', 'status' => 'Tersedia']);

        $psDisewa = Playstation::create([
            'kode_ps' => 'PS4-04',
            'nama_ps' => 'PlayStation 4 Utama',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Tersedia',
            'tv_id' => $tvDefault->id,
        ]);
        $psPemilikTvPilihan = Playstation::create([
            'kode_ps' => 'PS4-05',
            'nama_ps' => 'PlayStation 4 Maintenance',
            'tipe' => 'PS4',
            'tarif_per_jam' => 7000,
            'status' => 'Maintenance',
            'tv_id' => $tvPilihan->id,
        ]);

        $storeResponse = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => $tvPilihan->nomor_tv,
            'playstation_id' => $psDisewa->id,
            'durasi' => 1,
        ]);

        $storeResponse->assertRedirect(route('rental.index'));
        $this->assertSame('Digunakan', $psDisewa->fresh()->status);
        $this->assertSame('Digunakan', $tvPilihan->fresh()->status);
        $this->assertSame('Tersedia', $tvDefault->fresh()->status);
        $this->assertSame('Maintenance', $psPemilikTvPilihan->fresh()->status);

        $rentalId = $psDisewa->rentals()->firstOrFail()->id;
        $stopResponse = $this->actingAs($user)->post(route('rental.stop', $rentalId));

        $stopResponse->assertRedirect(route('payment.checkout', ['rental_id' => $rentalId]));
        $this->assertSame('Tersedia', $psDisewa->fresh()->status);
        $this->assertSame('Tersedia', $tvPilihan->fresh()->status);
        $this->assertSame('Maintenance', $psPemilikTvPilihan->fresh()->status);
    }
}