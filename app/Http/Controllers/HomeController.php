<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Playstation;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\Payment;
use Carbon\Carbon;
use DateTime;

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
        
        $pendapatanHariIni = Payment::where('status', 'Lunas')
            ->whereDate('created_at', Carbon::today())
            ->sum('jumlah');
            
        $pendapatanBulanIni = Payment::where('status', 'Lunas')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('jumlah');

        // 2. Charts
        // Daily revenue (last 7 days)
        $dailyRevenue = [
            'labels' => [],
            'data' => []
        ];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $sum = Payment::where('status', 'Lunas')
                ->whereDate('created_at', $date)
                ->sum('jumlah');
            $dailyRevenue['labels'][] = $date->format('d M');
            $dailyRevenue['data'][] = (int) $sum;
        }

        // Monthly revenue (current year)
        $monthlyRevenue = [
            'labels' => [],
            'data' => []
        ];
        for ($i = 1; $i <= 12; $i++) {
            $sum = Payment::where('status', 'Lunas')
                ->whereMonth('created_at', $i)
                ->whereYear('created_at', Carbon::now()->year)
                ->sum('jumlah');
            $monthlyRevenue['labels'][] = DateTime::createFromFormat('!m', $i)->format('M');
            $monthlyRevenue['data'][] = (int) $sum;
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