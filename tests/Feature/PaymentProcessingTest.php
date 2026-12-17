<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentProcessingTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_cannot_be_processed_while_rental_is_running(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create([
            'nama' => 'Pelanggan Test',
            'no_hp' => '-',
            'alamat' => '-',
        ]);
        $playstation = Playstation::create([
            'kode_ps' => 'PS-TEST-1',
            'nama_ps' => 'PlayStation Test',
            'tipe' => 'PS4',
            'tarif_per_jam' => 5000,
            'status' => 'Digunakan',
        ]);
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $playstation->id,
            'jam_mulai' => now(),
            'jam_selesai' => now()->addHour(),
            'durasi' => 1,
            'total_bayar' => 5000,
            'status' => 'Berjalan',
        ]);
        $payment = Payment::create([
            'rental_id' => $rental->id,
            'metode' => '-',
            'jumlah' => 5000,
            'status' => 'Belum Lunas',
        ]);

        $response = $this->actingAs($user)->post('/admin/payment', [
            'rental_id' => $rental->id,
            'metode' => 'Tunai',
            'status' => 'Lunas',
        ]);

        $response->assertSessionHasErrors([
            'rental_id' => 'Rental harus diselesaikan sebelum pembayaran diproses.',
        ]);
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'metode' => '-',
            'status' => 'Belum Lunas',
        ]);
    }

    public function test_payment_can_be_processed_after_rental_is_completed(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create([
            'nama' => 'Pelanggan Selesai',
            'no_hp' => '-',
            'alamat' => '-',
        ]);
        $playstation = Playstation::create([
            'kode_ps' => 'PS-TEST-2',
            'nama_ps' => 'PlayStation Test 2',
            'tipe' => 'PS5',
            'tarif_per_jam' => 10000,
            'status' => 'Tersedia',
        ]);
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $playstation->id,
            'jam_mulai' => now()->subHour(),
            'jam_selesai' => now(),
            'durasi' => 1,
            'total_bayar' => 10000,
            'status' => 'Selesai',
        ]);
        $payment = Payment::create([
            'rental_id' => $rental->id,
            'metode' => '-',
            'jumlah' => 10000,
            'status' => 'Belum Lunas',
        ]);

        $response = $this->actingAs($user)->post('/admin/payment', [
            'rental_id' => $rental->id,
            'metode' => 'QRIS',
            'status' => 'Lunas',
        ]);

        $response->assertRedirect(route('payment.receipt', $payment->id));
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'metode' => 'QRIS',
            'jumlah' => 10000,
            'status' => 'Lunas',
        ]);
    }
}
