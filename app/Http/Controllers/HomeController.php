<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Playstation;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\Payment;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\DB;

/**
 * Class HomeController
 * 
 * Controller untuk halaman dashboard utama aplikasi.
 * Menampilkan statistik ringkas, data grafik pendapatan, dan riwayat transaksi sewa/pembayaran terbaru.
 */
class HomeController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama beserta statistik dan grafik.
     */
    public function index()
    {
        // 1. Statistics
        $totalPs = Playstation::count();
        $psTersedia = Playstation::where('status', 'Tersedia')->count();
        $psDigunakan = Playstation::where('status', 'Digunakan')->count();
        $psMaintenance = Playstation::where('status', 'Maintenance')->count();
        
        $totalCustomer = Customer::count();
        
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $yearStart = $now->copy()->startOfYear();

        $dailyTotals = Payment::query()
            ->where('status', 'Lunas')
            ->where('paid_at', '>=', $today->copy()->subDays(6))
            ->where('paid_at', '<', $today->copy()->addDay())
            ->selectRaw('DATE(paid_at) as paid_date, SUM(jumlah) as total')
            ->groupByRaw('DATE(paid_at)')
            ->pluck('total', 'paid_date');

        $monthExpression = match (DB::connection()->getDriverName()) {
            'sqlite' => "CAST(strftime('%m', paid_at) AS INTEGER)",
            'pgsql' => 'EXTRACT(MONTH FROM paid_at)',
            default => 'MONTH(paid_at)',
        };

        $monthlyTotals = Payment::query()
            ->where('status', 'Lunas')
            ->where('paid_at', '>=', $yearStart)
            ->where('paid_at', '<', $yearStart->copy()->addYear())
            ->selectRaw("$monthExpression as paid_month, SUM(jumlah) as total")
            ->groupByRaw($monthExpression)
            ->pluck('total', 'paid_month');

        $pendapatanHariIni = (int) ($dailyTotals[$today->toDateString()] ?? 0);
        $pendapatanBulanIni = (int) ($monthlyTotals[$now->month] ?? 0);

        // 2. Charts
        $dailyRevenue = [
            'labels' => [],
            'data' => [],
        ];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $dailyRevenue['labels'][] = $date->format('d M');
            $dailyRevenue['data'][] = (int) ($dailyTotals[$date->toDateString()] ?? 0);
        }

        $monthlyRevenue = [
            'labels' => [],
            'data' => [],
        ];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyRevenue['labels'][] = DateTime::createFromFormat('!m', $i)->format('M');
            $monthlyRevenue['data'][] = (int) ($monthlyTotals[$i] ?? 0);
        }

        // 3. Recent Activity
        $recentRentals = Rental::with(['customer', 'playstation'])
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = Payment::with(['rental.customer'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalPs',
            'psTersedia',
            'psDigunakan',
            'psMaintenance',
            'totalCustomer',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'dailyRevenue',
            'monthlyRevenue',
            'recentRentals',
            'recentPayments'
        ));
    }
}