<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardRevenueAggregationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_aggregates_revenue_in_two_queries_and_keeps_totals_accurate(): void
    {
        Carbon::setTestNow('2026-06-15 12:00:00');

        $user = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::create([
            'nama' => 'Andi',
            'no_hp' => '-',
            'alamat' => '-',
        ]);
        $playstation = Playstation::create([
            'kode_ps' => 'PS4-DASHBOARD',
            'nama_ps' => 'PlayStation 4',
            'tipe' => 'PS4',
            'tarif_per_jam' => 10000,
            'status' => 'Tersedia',
        ]);
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $playstation->id,
            'jam_mulai' => Carbon::now(),
            'durasi' => 1,
            'total_bayar' => 10000,
            'status' => 'Selesai',
        ]);

        foreach ([
            ['jumlah' => 4000, 'paid_at' => '2026-06-15 10:00:00', 'status' => 'Lunas'],
            ['jumlah' => 1500, 'paid_at' => '2026-06-10 10:00:00', 'status' => 'Lunas'],
            ['jumlah' => 2000, 'paid_at' => '2026-06-09 10:00:00', 'status' => 'Lunas'],
            ['jumlah' => 8000, 'paid_at' => '2026-01-05 10:00:00', 'status' => 'Lunas'],
            ['jumlah' => 9000, 'paid_at' => '2025-12-31 10:00:00', 'status' => 'Lunas'],
            ['jumlah' => 5000, 'paid_at' => null, 'status' => 'Belum Lunas'],
        ] as $payment) {
            Payment::create([
                'rental_id' => $rental->id,
                'metode' => 'Tunai',
                ...$payment,
            ]);
        }

        $revenueAggregateQueries = 0;
        DB::listen(function (QueryExecuted $query) use (&$revenueAggregateQueries): void {
            $sql = strtolower($query->sql);
            if (str_contains($sql, 'sum(') && str_contains($sql, 'payments')) {
                $revenueAggregateQueries++;
            }
        });

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('pendapatanHariIni', 4000)
            ->assertViewHas('pendapatanBulanIni', 7500)
            ->assertViewHas('dailyRevenue', function (array $revenue): bool {
                $this->assertSame(7, count($revenue['labels']));
                $this->assertSame([2000, 1500, 0, 0, 0, 0, 4000], $revenue['data']);

                return true;
            })
            ->assertViewHas('monthlyRevenue', function (array $revenue): bool {
                $this->assertSame(12, count($revenue['labels']));
                $this->assertSame(8000, $revenue['data'][0]);
                $this->assertSame(7500, $revenue['data'][5]);
                $this->assertSame(0, $revenue['data'][11]);

                return true;
            });

        $this->assertSame(2, $revenueAggregateQueries);

        Carbon::setTestNow();
    }
}
