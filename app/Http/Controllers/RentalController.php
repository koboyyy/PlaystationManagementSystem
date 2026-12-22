<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Playstation;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Tv;
use Carbon\Carbon;

/**
 * Class RentalController
 * 
 * Controller untuk mengelola transaksi Persewaan (Rental) PlayStation.
 * Menangani daftar rental aktif (status berjalan), form dan aksi mulai sewa baru (dengan validasi khusus Playbox vs Reguler),
 * penghentian sewa (kalkulasi durasi bermain aktual & pembulatan tarif sewa), serta penambahan waktu durasi rental.
 */
class RentalController extends Controller
{
    /**
     * Tampilkan daftar transaksi rental yang saat ini sedang aktif (berstatus 'Berjalan').
     */
    public function index()
    {
        // Ambil data rental yang saat ini sedang aktif (berstatus Berjalan)
        $activeRentals = Rental::with(['customer', 'playstation.tv', 'tv'])
            ->where('status', 'Berjalan')
            ->get();

        return view('admin.rental.index', compact('activeRentals'));
    }

    /**
     * Tampilkan formulir untuk memulai transaksi rental baru.
     * Dapat memfilter pilihan PlayStation berdasarkan parameter tipe (Playbox vs PlayStation reguler).
     */
    public function create(Request $request)
    {
        $customers = Customer::all();
        $type = $request->query('type');
        
        $playstations = Playstation::with('tv')->where('status', 'Tersedia')->get();
        
        if ($type === 'playbox') {
            $playstations = $playstations->filter(function($ps) {
                return strpos(str_replace(' ', '', strtoupper($ps->tipe)), 'PLAYBOX') !== false;
            });
        } elseif ($type === 'playstation') {
            $playstations = $playstations->filter(function($ps) {
                return strpos(str_replace(' ', '', strtoupper($ps->tipe)), 'PLAYBOX') === false;
            });
        }
        $tvs = Tv::where('status', 'Tersedia')->get();

        return view('admin.rental.create', compact('customers', 'playstations', 'type', 'tvs'));
    }

    /**
     * Simpan transaksi rental baru dan ubah status PlayStation serta TV menjadi 'Digunakan'.
     * Membuat data Pelanggan jika belum ada, menentukan waktu selesai sewa, dan membuat tagihan pembayaran awal.
     */
    public function store(Request $request)
    {
        $ps = Playstation::with('tv')->findOrFail($request->playstation_id);
        if ($ps->status !== 'Tersedia') {
            return redirect()->back()->withErrors(['playstation_id' => 'PlayStation sedang tidak tersedia.']);
        }

        // Periksa apakah unit PS yang dipilih adalah tipe PLAYBOX (tanpa memperdulikan huruf besar/kecil dan spasi)
        $isPlaybox = (strpos(str_replace(' ', '', strtoupper($ps->tipe)), 'PLAYBOX') !== false);

        $rules = [
            'customer_name' => 'required|string|max:255',
            'playstation_id' => 'required|exists:playstations,id',
            'durasi' => 'required|numeric|min:0|max:24'
        ];

        if ($isPlaybox) {
            $rules['no_hp'] = 'required|string|min:5|max:50';
            $rules['alamat'] = 'required|string|min:5|max:1000';
        } else {
            $rules['no_hp'] = 'nullable|string|max:50';
            $rules['alamat'] = 'nullable|string|max:1000';
            $rules['tv_id'] = 'nullable|exists:tvs,id';
        }

        $request->validate($rules, [
            'durasi.max' => 'Durasi rental maksimal 24 jam.',
        ]);

        // Pemeriksaan TV yang dipilih pengguna atau terpasang pada unit PlayStation (khusus rental non-Playbox)
        $tv = null;
        if (!$isPlaybox) {
            if ($request->filled('tv_id')) {
                $tv = Tv::find($request->tv_id);
            } elseif ($request->filled('customer_name')) {
                $tv = Tv::where('nomor_tv', $request->customer_name)->first() ?? $ps->tv;
            } else {
                $tv = $ps->tv;
            }

            if ($tv && $tv->status !== 'Tersedia') {
                return redirect()->back()->withErrors([
                    'playstation_id' => 'TV ini (' . $tv->nomor_tv . ') sedang tidak tersedia.',
                ]);
            }
        }

        // Cari atau buat data pelanggan berdasarkan nama
        $customer = Customer::where('nama', $request->customer_name)->first();
        if ($customer) {
            $customer->update([
                'no_hp' => $request->no_hp ?: $customer->no_hp,
                'alamat' => $request->alamat ?: $customer->alamat,
            ]);
        } else {
            $customer = Customer::create([
                'nama' => $request->customer_name,
                'no_hp' => $request->no_hp ?: '-',
                'alamat' => $request->alamat ?: '-',
            ]);
        }

        $jam_mulai = Carbon::now();
        
        if ($request->durasi == 0) {
            // Durasi Bebas / Open Play
            $jam_selesai = null;
            $total_bayar = 0;
        } else {
            // Durasi Tetap (Fixed Duration)
            $jam_selesai = $jam_mulai->copy()->addHours($request->durasi);
            $total_bayar = $ps->tarif_per_jam * $request->durasi;
        }

        // Buat data transaksi rental baru
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'playstation_id' => $request->playstation_id,
            'tv_id' => ($isPlaybox || !$tv) ? null : $tv->id,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'durasi' => $request->durasi,
            'tarif_per_jam' => $ps->tarif_per_jam,
            'total_bayar' => $total_bayar,
            'status' => 'Berjalan'
        ]);

        // Perbarui status unit PlayStation menjadi 'Digunakan'
        $ps->update(['status' => 'Digunakan']);

        // Perbarui status unit TV menjadi 'Digunakan' jika bukan sewa tipe Playbox
        if (!$isPlaybox && $tv) {
            $tv->update(['status' => 'Digunakan']);
        }

        // Buat catatan pembayaran awal (status: Belum Lunas)
        Payment::create([
            'rental_id' => $rental->id,
            'metode' => '-',
            'jumlah' => $total_bayar,
            'status' => 'Belum Lunas'
        ]);

        return redirect()->route('rental.index')->with('success', 'Rental PS berhasil dimulai!');
    }

    /**
     * Hentikan transaksi rental yang sedang berjalan.
     * Menghitung durasi bermain aktual (dalam menit), melakukan kalkulasi tarif proporsional,
     * mengembalikan status PlayStation/TV menjadi 'Tersedia', dan mengarahkan ke halaman checkout pembayaran.
     */
    public function stop($id)
    {
        $rental = Rental::with(['playstation', 'tv'])->findOrFail($id);

        if ($rental->status === 'Berjalan') {
            // Kembalikan status PlayStation menjadi 'Tersedia'
            $rental->playstation->update(['status' => 'Tersedia']);

            // Kembalikan status TV menjadi 'Tersedia' jika ada TV yang terhubung
            if ($rental->tv_id && $rental->tv) {
                $rental->tv->update(['status' => 'Tersedia']);
            }

            $now = Carbon::now();
            
            // Hitung durasi bermain aktual dalam satuan menit
            $diffInMinutes = $rental->jam_mulai->diffInMinutes($now);
            if ($diffInMinutes < 1) {
                $diffInMinutes = 1; // minimum 1 menit
            }

            // Hitung total bayar secara proporsional: Tarif sewa per menit * menit bermain aktual
            $harga_per_menit = $rental->tarif_efektif / 60;
            $total_bayar = round($harga_per_menit * $diffInMinutes, -2);
            $total_bayar = max(500, $total_bayar);

            // Catat durasi bermain aktual dalam desimal jam
            $durasi = round($diffInMinutes / 60, 2);

            // Perbarui status sewa menjadi 'Selesai' dan simpan data akhir
            $rental->update([
                'status' => 'Selesai',
                'jam_selesai' => $now,
                'durasi' => $durasi,
                'total_bayar' => $total_bayar
            ]);

            // Sesuaikan nominal tagihan pembayaran di tabel payments
            $payment = Payment::where('rental_id', $rental->id)->first();
            if ($payment) {
                $payment->update([
                    'jumlah' => $total_bayar
                ]);
            }

            // Alihkan halaman ke formulir checkout pembayaran sewa
            return redirect()->route('payment.checkout', ['rental_id' => $rental->id])
                ->with('success', 'Rental telah diselesaikan. Silakan selesaikan pembayaran.');
        }

        return redirect()->route('rental.index')->with('error', 'Rental sudah tidak berjalan.');
    }

    /**
     * Tambahkan waktu durasi rental yang sedang berjalan (baik durasi tetap maupun Open Play).
     * Menghitung ulang target waktu selesai, durasi total, dan jumlah total tagihan pembayaran.
     */
    public function addTime(Request $request, $id)
    {
        if ($request->durasi_pilihan === 'custom') {
            $request->validate([
                'custom_durasi' => 'required|numeric|min:0.01',
                'custom_satuan' => 'required|in:menit,jam'
            ]);
            
            if ($request->custom_satuan === 'menit') {
                $durasi_tambahan = floatval($request->custom_durasi) / 60;
            } else {
                $durasi_tambahan = floatval($request->custom_durasi);
            }
        } else {
            $request->validate([
                'durasi_pilihan' => 'required|numeric|min:0.01'
            ]);
            $durasi_tambahan = floatval($request->durasi_pilihan);
        }

        $rental = Rental::with('playstation')->findOrFail($id);

        if ($rental->status !== 'Berjalan') {
            return redirect()->back()->with('error', 'Rental sudah tidak berjalan.');
        }

        $tarif_per_jam = $rental->tarif_efektif;
        if ($durasi_tambahan > 24) {
            return redirect()->back()->withErrors([
                'durasi' => 'Total durasi rental maksimal 24 jam.',
            ]);
        }

        $tarif_per_jam = $rental->playstation->tarif_per_jam;

        if ($rental->durasi == 0) {
            // Kasus sewa tipe Bebas (Open Play)
            $now = Carbon::now();
            $jam_selesai = $now->copy()->addMinutes(round($durasi_tambahan * 60));
            
            $diffInMinutes = $rental->jam_mulai->diffInMinutes($now);
            $elapsed_hours = $diffInMinutes / 60;
            
            $new_durasi = round($elapsed_hours + $durasi_tambahan, 2);
            $new_total_bayar = round($tarif_per_jam * $new_durasi, -2);
            $new_total_bayar = max(500, $new_total_bayar);
        } else {
            // Kasus sewa tipe Durasi Tetap
            $now = Carbon::now();
            $current_end = Carbon::parse($rental->jam_selesai);

            if ($current_end->isPast()) {
                // Jika waktu sewa terjadwal sudah terlewat, penambahan waktu dimulai dari waktu sekarang
                $jam_selesai = $now->copy()->addMinutes(round($durasi_tambahan * 60));
                
                // Durasi baru dihitung dari akumulasi jam berjalan ditambah durasi tambahan
                $diffInMinutes = $rental->jam_mulai->diffInMinutes($now);
                $elapsed_hours = $diffInMinutes / 60;
                
                $new_durasi = round($elapsed_hours + $durasi_tambahan, 2);
                $new_total_bayar = round($tarif_per_jam * $new_durasi, -2);
                $new_total_bayar = max(500, $new_total_bayar);
            } else {
                // Jika rental masih berjalan, durasi ditambahkan langsung dari waktu target selesai sebelumnya
                $jam_selesai = $current_end->copy()->addMinutes(round($durasi_tambahan * 60));
                
                $new_durasi = $rental->durasi + $durasi_tambahan;
                $new_total_bayar = $rental->total_bayar + ($tarif_per_jam * $durasi_tambahan);
            }
        }

        if ($new_durasi > 24) {
            return redirect()->back()->withErrors([
                'durasi' => 'Total durasi rental maksimal 24 jam.',
            ]);
        }

        // Perbarui data transaksi sewa
        $rental->update([
            'jam_selesai' => $jam_selesai,
            'durasi' => $new_durasi,
            'total_bayar' => $new_total_bayar
        ]);

        // Perbarui jumlah tagihan pembayaran sewa terkait
        $payment = Payment::where('rental_id', $rental->id)->first();
        if ($payment) {
            $payment->update([
                'jumlah' => $new_total_bayar
            ]);
        }

        return redirect()->route('rental.index')->with('success', 'Waktu rental berhasil ditambah!');
    }
}