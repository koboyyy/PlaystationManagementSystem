<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalTarifSnapshotTest extends TestCase
{
    use RefreshDatabase;

    private function siapkan(array $rentalAttrs = []): array
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-01', 'nama_ps' => 'PlayStation 4', 'tipe' => 'PS4',
            'tarif_per_jam' => 5000, 'status' => 'Digunakan',
        ]);
        $customer = Customer::create([
            'nama' => 'Andi', 'no_hp' => '08123456789', 'alamat' => 'Jl. Test',
        ]);
        $rental = Rental::create(array_merge([
            'customer_id' => $customer->id,
            'playstation_id' => $ps->id,
            'jam_mulai' => Carbon::now()->subHour(),
            'jam_selesai' => null,
            'durasi' => 0,
            'tarif_per_jam' => 5000,
            'total_bayar' => 0,
            'status' => 'Berjalan',
        ], $rentalAttrs));
        Payment::create([
            'rental_id' => $rental->id, 'metode' => '-',
            'jumlah' => $rental->total_bayar, 'status' => 'Belum Lunas',
        ]);

        return [$user, $ps, $rental];
    }

    public function test_rental_baru_menyimpan_snapshot_tarif(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $ps = Playstation::create([
            'kode_ps' => 'PS4-09', 'nama_ps' => 'PlayStation 4', 'tipe' => 'PS4',
            'tarif_per_jam' => 5000, 'status' => 'Tersedia',
        ]);

        $this->actingAs($user)->post(route('rental.store'), [
            'customer_name' => 'Budi', 'playstation_id' => $ps->id, 'durasi' => 2,
        ]);

        $this->assertEquals(5000, (float) Rental::first()->tarif_per_jam);
    }

    public function test_stop_memakai_tarif_awal_walau_tarif_master_berubah(): void
    {
        [$user, $ps, $rental] = $this->siapkan();
        $ps->update(['tarif_per_jam' => 7000]); // admin ubah tarif di tengah sesi

        $this->actingAs($user)->post(route('rental.stop', $rental->id));

        $this->assertEquals(5000, (float) $rental->fresh()->total_bayar);
    }

    public function test_add_time_memakai_tarif_awal_walau_tarif_master_berubah(): void
    {
        [$user, $ps, $rental] = $this->siapkan([
            'jam_mulai' => Carbon::now(),
            'jam_selesai' => Carbon::now()->addHours(2),
            'durasi' => 2,
            'total_bayar' => 10000,
        ]);
        $ps->update(['tarif_per_jam' => 7000]);

        $this->actingAs($user)->post(route('rental.add-time', $rental->id), [
            'durasi_pilihan' => 1,
        ]);

        $this->assertEquals(15000, (float) $rental->fresh()->total_bayar);
    }
}