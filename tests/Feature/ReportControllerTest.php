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

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_menampilkan_ringkasan_pendapatan_harian_dan_bulanan_secara_akurat(): void
    {
        Carbon::setTestNow('2026-06-15 12:00:00');

        $user = User::factory()->create(['role' => 'Admin']);
        $this->seedSamplePayments();

        $response = $this->actingAs($user)->get(route('report.index', [
            'date' => '2026-06-15',
            'month' => '2026-06',
        ]));

        $response->assertOk()
            ->assertViewHas('dailyCount', 2)
            ->assertViewHas('dailyIncome', 25000)
            ->assertViewHas('monthlyCount', 3)
            ->assertViewHas('monthlyIncome', 40000);

        Carbon::setTestNow();
    }

    public function test_export_excel_menghasilkan_csv_harian_dan_bulanan_yang_valid(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $this->seedSamplePayments();

        $dailyResponse = $this->actingAs($user)->get(route('report.export.excel', [
            'type' => 'daily',
            'date' => '2026-06-15',
        ]));

        $dailyResponse->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename=laporan-daily-2026-06-15.csv');

        $dailyCsv = $dailyResponse->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $dailyCsv);
        $this->assertStringContainsString('Laporan Pendapatan Harian', $dailyCsv);
        $this->assertStringContainsString('PS4-REP', $dailyCsv);
        $this->assertStringContainsString('"TOTAL PENDAPATAN",25000', $dailyCsv);

        $monthlyResponse = $this->actingAs($user)->get(route('report.export.excel', [
            'type' => 'monthly',
            'month' => '2026-06',
        ]));

        $monthlyResponse->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename=laporan-monthly-2026-06.csv');

        $monthlyCsv = $monthlyResponse->streamedContent();
        $this->assertStringContainsString('Laporan Pendapatan Bulanan', $monthlyCsv);
        $this->assertStringContainsString('"TOTAL PENDAPATAN",40000', $monthlyCsv);
    }

    public function test_export_pdf_merender_halaman_cetak_harian_dan_bulanan_dengan_total_akurat(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);
        $this->seedSamplePayments();

        $this->actingAs($user)
            ->get(route('report.export.pdf', [
                'type' => 'daily',
                'date' => '2026-06-15',
            ]))
            ->assertOk()
            ->assertViewIs('admin.report.print')
            ->assertViewHas('type', 'daily')
            ->assertViewHas('totalPendapatan', 25000);

        $this->actingAs($user)
            ->get(route('report.export.pdf', [
                'type' => 'monthly',
                'month' => '2026-06',
            ]))
            ->assertOk()
            ->assertViewIs('admin.report.print')
            ->assertViewHas('type', 'monthly')
            ->assertViewHas('totalPendapatan', 40000);
    }

    private function seedSamplePayments(): void
    {
        $customer = Customer::create([
            'nama' => 'Suci',
            'no_hp' => '08123456789',
            'alamat' => 'Bengkalis',
        ]);

        $playstation = Playstation::create([
            'kode_ps' => 'PS4-REP',
            'nama_ps' => 'PlayStation 4 Report',
            'tipe' => 'PS4',
            'tarif_per_jam' => 10000,
            'status' => 'Tersedia',
        ]);

        $records = [
            ['jumlah' => 10000, 'status' => 'Lunas', 'paid_at' => '2026-06-15 00:00:00'],
            ['jumlah' => 15000, 'status' => 'Lunas', 'paid_at' => '2026-06-15 23:59:59'],
            ['jumlah' => 15000, 'status' => 'Lunas', 'paid_at' => '2026-06-16 00:00:00'],
            ['jumlah' => 20000, 'status' => 'Lunas', 'paid_at' => '2026-05-31 23:59:59'],
            ['jumlah' => 50000, 'status' => 'Belum Lunas', 'paid_at' => null],
        ];

        foreach ($records as $record) {
            $rental = Rental::create([
                'customer_id' => $customer->id,
                'playstation_id' => $playstation->id,
                'jam_mulai' => Carbon::parse('2026-06-15 09:00:00'),
                'jam_selesai' => Carbon::parse('2026-06-15 10:00:00'),
                'durasi' => 1,
                'total_bayar' => $record['jumlah'],
                'status' => 'Selesai',
            ]);

            Payment::create([
                'rental_id' => $rental->id,
                'metode' => 'Tunai',
                'jumlah' => $record['jumlah'],
                'status' => $record['status'],
                'paid_at' => $record['paid_at'],
            ]);
        }
    }
}
