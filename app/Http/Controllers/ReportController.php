<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Rental;
use Carbon\Carbon;

/**
 * Class ReportController
 * 
 * Controller untuk mengelola Laporan Pendapatan bulanan dan harian.
 * Menyediakan tampilan rekapitulasi data pembayaran lunas, ekspor laporan ke format CSV (Excel) dengan BOM UTF-8,
 * serta ekspor laporan ke format tampilan PDF/cetak.
 */
class ReportController extends Controller
{
    /**
     * filter tanggal dan bulan pada laporan
     * Tampilkan halaman laporan pendapatan harian dan bulanan berdasarkan tanggal dan bulan yang dipilih.
     */
    public function index(Request $request)
    {
        $dateStr = $request->get('date', Carbon::today()->format('Y-m-d'));
        $monthStr = $request->get('month', Carbon::today()->format('Y-m'));

        // 1. Daily report data
        $dailyPayments = Payment::with(['rental.customer', 'rental.playstation'])
            ->where('status', 'Lunas')
            ->whereDate('created_at', $dateStr)
            ->get();
        $dailyIncome = $dailyPayments->sum('jumlah');
        $dailyCount = $dailyPayments->count();

        // 2. Monthly report data
        $carbonMonth = Carbon::parse($monthStr . '-01');
        $monthlyPayments = Payment::with(['rental.customer', 'rental.playstation'])
            ->where('status', 'Lunas')
            ->whereMonth('created_at', $carbonMonth->month)
            ->whereYear('created_at', $carbonMonth->year)
            ->get();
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
        $type = $request->get('type', 'daily');
        $dateStr = $request->get('date', date('Y-m-d'));
        $monthStr = $request->get('month', date('Y-m'));

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=laporan-" . $type . "-" . ($type == 'daily' ? $dateStr : $monthStr) . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($type, $dateStr, $monthStr) {
            $file = fopen('php://output', 'w');
            
            // CSV BOM for Excel compatibility with Indonesian formatting
            fputs($file, "\xEF\xBB\xBF");

            if ($type == 'daily') {
                fputcsv($file, ['Laporan Pendapatan Harian', $dateStr]);
                fputcsv($file, []);
                fputcsv($file, ['No', 'Nomor Transaksi', 'Pelanggan', 'PlayStation', 'Durasi (Jam)', 'Total Bayar (Rp)', 'Metode Pembayaran', 'Status']);

                $payments = Payment::with(['rental.customer', 'rental.playstation'])
                    ->where('status', 'Lunas')
                    ->whereDate('created_at', $dateStr)
                    ->get();
            } else {
                fputcsv($file, ['Laporan Pendapatan Bulanan', $monthStr]);
                fputcsv($file, []);
                fputcsv($file, ['No', 'Nomor Transaksi', 'Pelanggan', 'PlayStation', 'Durasi (Jam)', 'Total Bayar (Rp)', 'Metode Pembayaran', 'Status']);

                $carbonMonth = Carbon::parse($monthStr . '-01');
                $payments = Payment::with(['rental.customer', 'rental.playstation'])
                    ->where('status', 'Lunas')
                    ->whereMonth('created_at', $carbonMonth->month)
                    ->whereYear('created_at', $carbonMonth->year)
                    ->get();
            }

            $total = 0;
            foreach ($payments as $index => $payment) {
                fputcsv($file, [
                    $index + 1,
                    'TRX-' . str_pad($payment->rental->id, 5, '0', STR_PAD_LEFT),
                    $payment->rental->customer->nama,
                    $payment->rental->playstation->kode_ps,
                    $payment->rental->formatted_durasi,
                    $payment->jumlah,
                    $payment->metode,
                    $payment->status
                ]);
                $total += $payment->jumlah;
            }

            fputcsv($file, []);
            fputcsv($file, ['', '', '', '', 'TOTAL PENDAPATAN', $total, '', '']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Tampilkan halaman cetak/PDF laporan pendapatan harian atau bulanan.
     */
    public function exportPdf(Request $request)
    {
        $type = $request->get('type', 'daily');
        $dateStr = $request->get('date', date('Y-m-d'));
        $monthStr = $request->get('month', date('Y-m'));

        if ($type == 'daily') {
            $title = "Laporan Pendapatan Harian - " . Carbon::parse($dateStr)->translatedFormat('d F Y');
            $payments = Payment::with(['rental.customer', 'rental.playstation'])
                ->where('status', 'Lunas')
                ->whereDate('created_at', $dateStr)
                ->get();
        } else {
            $title = "Laporan Pendapatan Bulanan - " . Carbon::parse($monthStr . '-01')->translatedFormat('F Y');
            $carbonMonth = Carbon::parse($monthStr . '-01');
            $payments = Payment::with(['rental.customer', 'rental.playstation'])
                ->where('status', 'Lunas')
                ->whereMonth('created_at', $carbonMonth->month)
                ->whereYear('created_at', $carbonMonth->year)
                ->get();
        }

        $totalPendapatan = $payments->sum('jumlah');

        return view('admin.report.print', compact('payments', 'title', 'totalPendapatan', 'type'));
    }
}
