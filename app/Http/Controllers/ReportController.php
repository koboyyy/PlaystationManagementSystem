<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Class ReportController
 * 
 * Controller untuk mengelola Laporan Pendapatan bulanan dan harian.
 * Menyediakan tampilan rekapitulasi data pembayaran lunas, ekspor laporan ke format CSV (Excel) dengan BOM UTF-8,
 * serta ekspor laporan ke format tampilan PDF/cetak.
 */
class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService)
    {
    }

    /**
     * filter tanggal dan bulan pada laporan
     * Tampilkan halaman laporan pendapatan harian dan bulanan berdasarkan tanggal dan bulan yang dipilih.
     */
    public function index(Request $request)
    {
        $dateStr = $request->input('date') ?: Carbon::today()->format('Y-m-d');
        $monthStr = $request->input('month') ?: Carbon::today()->format('Y-m');

        $dailyPayments = $this->reportService->getDailyPayments($dateStr);
        $dailyIncome = $dailyPayments->sum('jumlah');
        $dailyCount = $dailyPayments->count();

        $monthlyPayments = $this->reportService->getMonthlyPayments($monthStr);
        $monthlyIncome = $monthlyPayments->sum('jumlah');
        $monthlyCount = $monthlyPayments->count();

        return view('admin.report.index', compact(
            'dailyPayments',
            'dailyIncome',
            'dailyCount',
            'monthlyPayments',
            'monthlyIncome',
            'monthlyCount',
            'dateStr',
            'monthStr'
        ));
    }

    /**
     * Ekspor data laporan pendapatan (harian atau bulanan) ke format CSV (Excel).
     * Menggunakan UTF-8 BOM agar kompatibel saat dibuka langsung di Microsoft Excel.
     */
    public function exportExcel(Request $request)
    {
        [$type, $dateStr, $monthStr] = $this->resolveFilterPeriod($request);
        $period = $type === 'daily' ? $dateStr : $monthStr;

        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan-' . $type . '-' . $period . '.csv',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($type, $dateStr, $monthStr) {
            $file = fopen('php://output', 'w');
            $this->reportService->writeCsvToStream($file, $type, $dateStr, $monthStr);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Tampilkan halaman cetak/PDF laporan pendapatan harian atau bulanan.
     */
    public function exportPdf(Request $request)
    {
        [$type, $dateStr, $monthStr] = $this->resolveFilterPeriod($request);

        $title = $this->reportService->buildPrintTitle($type, $dateStr, $monthStr);
        $payments = $this->reportService->getPaymentsByType($type, $dateStr, $monthStr);
        $totalPendapatan = $payments->sum('jumlah');

        return view('admin.report.print', compact('payments', 'title', 'totalPendapatan', 'type'));
    }

    /**
     * Ambil parameter filter tipe laporan, tanggal, dan bulan dengan nilai default hari/bulan ini.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function resolveFilterPeriod(Request $request): array
    {
        return [
            $request->input('type') ?: 'daily',
            $request->input('date') ?: Carbon::today()->format('Y-m-d'),
            $request->input('month') ?: Carbon::today()->format('Y-m'),
        ];
    }
}
