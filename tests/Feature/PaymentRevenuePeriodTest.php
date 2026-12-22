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

class PaymentRevenuePeriodTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_is_counted_in_period_when_status_changes_to_paid(): void
    {
        Carbon::setTestNow('2026-01-10 10:00:00');

        $user = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::create([
            'nama' => 'Andi',
            'no_hp' => '-',
            'alamat' => '-',
        ]);
        $playstation = Playstation::create([
            'kode_ps' => 'PS4-TEST',
            'nama_ps' => 'PlayStation 4',
            'tipe' => 'PS4',
            'tarif_per_jam' => 10000,
            'status' => 'Tersedia',
        ]);
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $playstation->id,
            'jam_mulai' => Carbon::now(),
            'jam_selesai' => Carbon::now()->addHour(),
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

        Carbon::setTestNow('2026-02-15 14:30:00');

        $this->actingAs($user)->post(route('payment.store'), [
            'rental_id' => $rental->id,
            'metode' => 'Tunai',
            'status' => 'Lunas',
        ]);

        $payment->refresh();
        $this->assertSame('2026-02-15 14:30:00', $payment->paid_at->format('Y-m-d H:i:s'));

        $this->actingAs($user)
            ->get(route('report.index', ['date' => '2026-01-10', 'month' => '2026-01']))
            ->assertOk()
            ->assertViewHas('dailyIncome', 0)
            ->assertViewHas('monthlyIncome', 0);

        $this->actingAs($user)
            ->get(route('report.index', ['date' => '2026-02-15', 'month' => '2026-02']))
            ->assertOk()
            ->assertViewHas('dailyIncome', 10000)
            ->assertViewHas('monthlyIncome', 10000);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk();

        Carbon::setTestNow();
    }

    public function test_paid_at_is_cleared_when_payment_becomes_unpaid(): void
    {
        Carbon::setTestNow('2026-03-20 09:00:00');

        $customer = Customer::create([
            'nama' => 'Budi',
            'no_hp' => '-',
            'alamat' => '-',
        ]);
        $playstation = Playstation::create([
            'kode_ps' => 'PS5-TEST',
            'nama_ps' => 'PlayStation 5',
            'tipe' => 'PS5',
            'tarif_per_jam' => 15000,
            'status' => 'Tersedia',
        ]);
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $playstation->id,
            'jam_mulai' => Carbon::now(),
            'durasi' => 1,
            'total_bayar' => 15000,
            'status' => 'Selesai',
        ]);
        $payment = Payment::create([
            'rental_id' => $rental->id,
            'metode' => 'Tunai',
            'jumlah' => 15000,
            'status' => 'Belum Lunas',
        ]);

        $payment->update(['status' => 'Lunas']);
        $this->assertNotNull($payment->paid_at);

        $payment->update(['status' => 'Belum Lunas']);
        $this->assertNull($payment->fresh()->paid_at);

        Carbon::setTestNow();
    }
}
