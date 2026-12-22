<?php

namespace App\Services;

use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Class ReportService
 *
 * Service untuk mengelola pengambilan data laporan pendapatan harian/bulanan
 * serta pembentukan format ekspor CSV agar terpisah dari ReportController.
 */
class ReportService
{
    /**
     * Ambil daftar pembayaran lunas untuk tanggal tertentu menggunakan rentang waktu ramah-indeks.
     */
    public function getDailyPayments(string $dateStr): Collection
    {
        $start = Carbon::parse($dateStr)->startOfDay();

        return $this->getPaidPaymentsInRange($start, $start->copy()->addDay());
    }

    /**
     * Ambil daftar pembayaran lunas untuk bulan tertentu (format YYYY-MM) menggunakan rentang waktu ramah-indeks.
     */
    public function getMonthlyPayments(string $monthStr): Collection
    {
        $start = Carbon::parse($monthStr . '-01')->startOfMonth();

        return $this->getPaidPaymentsInRange($start, $start->copy()->addMonth());
    }

    /**
     * Ambil daftar pembayaran lunas berdasarkan tipe laporan ('daily' atau 'monthly').
     */
    public function getPaymentsByType(string $type, string $dateStr, string $monthStr): Collection
    {
        return $type === 'daily'
            ? $this->getDailyPayments($dateStr)
            : $this->getMonthlyPayments($monthStr);
    }

    /**
     * Buat judul laporan cetak/PDF sesuai tipe laporan dan periode.
     */
    public function buildPrintTitle(string $type, string $dateStr, string $monthStr): string
    {
        if ($type === 'daily') {
            return 'Laporan Pendapatan Harian - ' . Carbon::parse($dateStr)->translatedFormat('d F Y');
        }

        return 'Laporan Pendapatan Bulanan - ' . Carbon::parse($monthStr . '-01')->translatedFormat('F Y');
    }

    /**
     * Tulis isi laporan pendapatan ke stream CSV dengan BOM UTF-8.
     *
     * @param  resource  $stream
     */
    public function writeCsvToStream($stream, string $type, string $dateStr, string $monthStr): void
    {
        // CSV BOM agar karakter dan angka terbaca rapi saat dibuka di Microsoft Excel
        fputs($stream, "\xEF\xBB\xBF");

        $reportTitle = $type === 'daily' ? 'Laporan Pendapatan Harian' : 'Laporan Pendapatan Bulanan';
        $periodLabel = $type === 'daily' ? $dateStr : $monthStr;

        fputcsv($stream, [$reportTitle, $periodLabel]);
        fputcsv($stream, []);
        fputcsv($stream, [
            'No',
            'Nomor Transaksi',
            'Pelanggan',
            'PlayStation',
            'Durasi (Jam)',
            'Total Bayar (Rp)',
            'Metode Pembayaran',
            'Status',
        ]);

        $payments = $this->getPaymentsByType($type, $dateStr, $monthStr);
        $total = 0;

        foreach ($payments as $index => $payment) {
            fputcsv($stream, [
                $index + 1,
                'TRX-' . str_pad($payment->rental->id, 5, '0', STR_PAD_LEFT),
                $payment->rental->customer->nama,
                $payment->rental->playstation->kode_ps,
                $payment->rental->formatted_durasi,
                $payment->jumlah,
                $payment->metode,
                $payment->status,
            ]);
            $total += $payment->jumlah;
        }

        fputcsv($stream, []);
        fputcsv($stream, ['', '', '', '', 'TOTAL PENDAPATAN', $total, '', '']);
    }

    /**
     * Query pembayaran berstatus 'Lunas' pada rentang waktu [start, end).
     */
    private function getPaidPaymentsInRange(Carbon $start, Carbon $end): Collection
    {
        return Payment::with(['rental.customer', 'rental.playstation'])
            ->where('status', 'Lunas')
            ->where('paid_at', '>=', $start)
            ->where('paid_at', '<', $end)
            ->get();
    }
}
