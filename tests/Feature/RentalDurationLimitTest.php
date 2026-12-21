<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\Tv;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalDurationLimitTest extends TestCase
{
    use RefreshDatabase;

    private function createSetup(): array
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
            'tarif_per_jam' => 10000,
            'status' => 'Tersedia',
            'tv_id' => $tv->id,
        ]);

        return [$user, $tv, $ps];
    }

    public function test_rental_baru_ditolak_jika_durasi_lebih_dari_24_jam(): void
    {
        [$user, $tv, $ps] = $this->createSetup();

        $response = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Andi',
            'playstation_id' => $ps->id,
            'durasi' => 25,
        ]);

        $response->assertSessionHasErrors('durasi');
        $this->assertDatabaseCount('rentals', 0);
        $this->assertEquals('Tersedia', $ps->fresh()->status);
        $this->assertEquals('Tersedia', $tv->fresh()->status);
    }

    public function test_rental_baru_berhasil_dengan_durasi_24_jam(): void
    {
        [$user, , $ps] = $this->createSetup();

        $response = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Budi',
            'playstation_id' => $ps->id,
            'durasi' => 24,
        ]);

        $response->assertRedirect(route('rental.index'));
        $this->assertDatabaseHas('rentals', [
            'playstation_id' => $ps->id,
            'durasi' => 24,
            'total_bayar' => 240000,
            'status' => 'Berjalan',
        ]);
    }

    public function test_rental_baru_open_play_durasi_0_tetap_berhasil(): void
    {
        [$user, , $ps] = $this->createSetup();

        $response = $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Cici',
            'playstation_id' => $ps->id,
            'durasi' => 0,
        ]);

        $response->assertRedirect(route('rental.index'));
        $this->assertDatabaseHas('rentals', [
            'playstation_id' => $ps->id,
            'durasi' => 0,
            'jam_selesai' => null,
            'status' => 'Berjalan',
        ]);
    }

    public function test_tambah_waktu_ditolak_jika_total_durasi_melebihi_24_jam(): void
    {
        [$user, $tv, $ps] = $this->createSetup();
        $customer = Customer::create(['nama' => 'Dedi', 'no_hp' => '-', 'alamat' => '-']);
        $now = Carbon::now();

        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'tv_id' => $tv->id,
            'jam_mulai' => $now,
            'jam_selesai' => $now->copy()->addHours(20),
            'durasi' => 20,
            'total_bayar' => 200000,
            'status' => 'Berjalan',
        ]);
        Payment::create([
            'rental_id' => $rental->id,
            'metode' => '-',
            'jumlah' => 200000,
            'status' => 'Belum Lunas',
        ]);

        $response = $this->actingAs($user)->post(route('rental.add-time', $rental->id), [
            'durasi_pilihan' => 'custom',
            'custom_durasi' => 5,
            'custom_satuan' => 'jam',
        ]);

        $response->assertSessionHasErrors('durasi');
        $this->assertEquals(20, $rental->fresh()->durasi);
        $this->assertEquals(200000, $rental->fresh()->total_bayar);
    }

    public function test_tambah_waktu_custom_menit_ditolak_jika_total_durasi_melebihi_24_jam(): void
    {
        [$user, $tv, $ps] = $this->createSetup();
        $customer = Customer::create(['nama' => 'Eka', 'no_hp' => '-', 'alamat' => '-']);
        $now = Carbon::now();

        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'tv_id' => $tv->id,
            'jam_mulai' => $now,
            'jam_selesai' => $now->copy()->addHours(23),
            'durasi' => 23,
            'total_bayar' => 230000,
            'status' => 'Berjalan',
        ]);

        $response = $this->actingAs($user)->post(route('rental.add-time', $rental->id), [
            'durasi_pilihan' => 'custom',
            'custom_durasi' => 120,
            'custom_satuan' => 'menit',
        ]);

        $response->assertSessionHasErrors('durasi');
        $this->assertEquals(23, $rental->fresh()->durasi);
    }

    public function test_tambah_waktu_berhasil_jika_total_durasi_pas_24_jam(): void
    {
        [$user, $tv, $ps] = $this->createSetup();
        $customer = Customer::create(['nama' => 'Fajar', 'no_hp' => '-', 'alamat' => '-']);
        $now = Carbon::now();

        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'tv_id' => $tv->id,
            'jam_mulai' => $now,
            'jam_selesai' => $now->copy()->addHours(20),
            'durasi' => 20,
            'total_bayar' => 200000,
            'status' => 'Berjalan',
        ]);
        Payment::create([
            'rental_id' => $rental->id,
            'metode' => '-',
            'jumlah' => 200000,
            'status' => 'Belum Lunas',
        ]);

        $response = $this->actingAs($user)->post(route('rental.add-time', $rental->id), [
            'durasi_pilihan' => 'custom',
            'custom_durasi' => 4,
            'custom_satuan' => 'jam',
        ]);

        $response->assertRedirect(route('rental.index'));
        $this->assertEquals(24, $rental->fresh()->durasi);
        $this->assertEquals(240000, $rental->fresh()->total_bayar);
    }
}
