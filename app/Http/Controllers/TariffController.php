<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tariff;
use App\Models\Playstation;

/**
 * Class TariffController
 * 
 * Controller untuk mengelola data Tarif PlayStation berdasarkan tipe unit.
 * Hanya pengguna dengan peran (role) Admin yang diizinkan untuk menambah, mengubah, atau menghapus tipe/tarif PlayStation.
 * Perubahan tarif secara otomatis disinkronkan ke seluruh PlayStation dengan tipe terkait.
 */
class TariffController extends Controller
{
    /**
     * Inisialisasi controller dan daftarkan middleware otentikasi/otorisasi khusus Admin.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user() && auth()->user()->isAdmin()) {
                return $next($request);
            }
            abort(403, 'Akses ditolak. Hanya Admin yang dapat mengubah tarif.');
        });
    }

    /**
     * Tampilkan halaman pengaturan daftar tipe PlayStation dan tarif per jamnya.
     */
    public function index()
    {
        $tariffs = Tariff::all();
        return view('admin.tarif.index', compact('tariffs'));
    }

    /**
     * Perbarui data tarif per jam untuk beberapa tipe PlayStation sekaligus.
     * Secara otomatis menyelaraskan kolom tarif_per_jam di tabel playstations.
     */
    public function update(Request $request)
    {
        $request->validate([
            'tariffs' => 'required|array',
            'tariffs.*.id' => 'required|exists:tariffs,id',
            'tariffs.*.tarif' => 'required|numeric|min:0'
        ]);

        foreach ($request->tariffs as $tData) {
            $tariff = Tariff::findOrFail($tData['id']);
            $tariff->update([
                'tarif' => $tData['tarif']
            ]);

            // Automatically sync rate changes to matching PlayStations
            Playstation::where('tipe', $tariff->tipe_ps)
                ->update(['tarif_per_jam' => $tariff->tarif]);
        }

        return redirect()->route('tarif.index')->with('success', 'Pengaturan tarif berhasil diperbarui.');
    }

    /**
     * Tambahkan tipe PlayStation baru beserta tarif sewa per jamnya.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipe_ps' => 'required|string|unique:tariffs,tipe_ps|max:50',
            'tarif' => 'required|numeric|min:0'
        ]);

        Tariff::create([
            'tipe_ps' => strtoupper($request->tipe_ps),
            'tarif' => $request->tarif
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tipe PlayStation baru berhasil ditambahkan.');
    }

    /**
     * Hapus tipe PlayStation dari database dengan validasi bahwa tipe tersebut sedang tidak digunakan oleh unit PS mana pun.
     */
    public function destroy($id)
    {
        $tariff = Tariff::findOrFail($id);

        // Check if any PlayStation is using this type
        $count = Playstation::where('tipe', $tariff->tipe_ps)->count();
        if ($count > 0) {
            return redirect()->back()->with('error', 'Tipe PlayStation ini tidak dapat dihapus karena sedang digunakan oleh ' . $count . ' unit PlayStation.');
        }

        $tariff->delete();
        return redirect()->route('tarif.index')->with('success', 'Tipe PlayStation berhasil dihapus.');
    }
}
