<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Rental;
use Carbon\Carbon;

/**
 * Class PaymentController
 * 
 * Controller untuk mengelola data transaksi Pembayaran (Payment).
 * Mengatur filter riwayat pembayaran, proses checkout sewa, penyimpanan status pembayaran, dan pencetakan kuitansi.
 */
class PaymentController extends Controller
{
    /**
     * Tampilkan riwayat transaksi pembayaran dengan opsi filter tanggal, nama pelanggan, dan kode/nama PS.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['rental.customer', 'rental.playstation']);

        // Filter by Date
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        // Search by Customer Name
        if ($request->filled('customer')) {
            $customerSearch = $request->customer;
            $query->whereHas('rental.customer', function($q) use ($customerSearch) {
                $q->where('nama', 'like', '%' . $customerSearch . '%');
            });
        }

        // Search by PS Code/Name
        if ($request->filled('playstation')) {
            $psSearch = $request->playstation;
            $query->whereHas('rental.playstation', function($q) use ($psSearch) {
                $q->where('kode_ps', 'like', '%' . $psSearch . '%')
                  ->orWhere('nama_ps', 'like', '%' . $psSearch . '%');
            });
        }

        $payments = $query->latest()->get();

        return view('admin.payment.index', compact('payments'));
    }

    /**
     * Tampilkan halaman formulir checkout untuk rental tertentu.
     */
    public function checkout($rental_id)
    {
        $rental = Rental::with(['customer', 'playstation', 'payment'])->findOrFail($rental_id);
        return view('admin.payment.checkout', compact('rental'));
    }

    /**
     * Simpan pembaruan status pembayaran (checkout lunas / belum lunas).
     */
    public function store(Request $request)
    {
        $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'metode' => 'required|in:Tunai,QRIS,Transfer',
            'status' => 'required|in:Lunas,Belum Lunas'
        ]);

        $rental = Rental::findOrFail($request->rental_id);

        if ($rental->status !== 'Selesai') {
            return redirect()->back()->withErrors([
                'rental_id' => 'Rental harus diselesaikan sebelum pembayaran diproses.',
            ]);
        }

        $payment = Payment::where('rental_id', $rental->id)->firstOrFail();

        $payment->update([
            'metode' => $request->metode,
            'status' => $request->status,
            'jumlah' => $rental->total_bayar
        ]);

        return redirect()->route('payment.receipt', $payment->id)
            ->with('success', 'Pembayaran berhasil diproses.');
    }

    /**
     * Tampilkan kuitansi/bukti transaksi pembayaran.
     */
    public function receipt($id)
    {
        $payment = Payment::with(['rental.customer', 'rental.playstation'])->findOrFail($id);
        return view('admin.payment.receipt', compact('payment'));
    }
}
