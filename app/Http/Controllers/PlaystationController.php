<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Playstation;
use App\Models\Tariff;
use App\Models\Tv;

/**
 * Class PlaystationController
 * 
 * Controller untuk mengelola data unit PlayStation (PS).
 * Mengatur daftar unit PS, penambahan unit baru (termasuk mapping dengan TV yang tersedia),
 * pengeditan data unit, penyelarasan tarif tipe PS, dan penghapusan unit.
 */
class PlaystationController extends Controller
{
    /**
     * Tampilkan daftar seluruh unit PlayStation beserta TV yang terhubung.
     */
    public function index()
    {
        $playstations = Playstation::with('tv')->get();
        return view('admin.playstation.index', compact('playstations'));
    }

    /**
     * Tampilkan formulir untuk menambahkan unit PlayStation baru.
     * Mengambil daftar tarif dan TV yang belum terhubung ke PS mana pun.
     */
    public function create()
    {
        $tariffs = Tariff::all();
        // Get TVs that are not currently paired to any PlayStation
        $tvs = Tv::whereNotIn('id', Playstation::whereNotNull('tv_id')->pluck('tv_id'))->get();
        return view('admin.playstation.create', compact('tariffs', 'tvs'));
    }

    /**
     * Simpan data unit PlayStation baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_ps' => 'required|unique:playstations,kode_ps',
            'nama_ps' => 'required',
            'tipe' => 'required',
            'status' => 'required',
            'tv_id' => 'nullable|exists:tvs,id|unique:playstations,tv_id'
        ]);

        // Get tariff from Tariffs table
        $tariff = Tariff::where('tipe_ps', $request->tipe)->first();
        $tarif_per_jam = $tariff ? $tariff->tarif : 0;

        Playstation::create([
            'kode_ps' => $request->kode_ps,
            'nama_ps' => $request->nama_ps,
            'tipe' => $request->tipe,
            'tarif_per_jam' => $tarif_per_jam,
            'status' => $request->status,
            'tv_id' => $request->tv_id,
        ]);

        return redirect()->route('playstation.index')->with('success', 'PlayStation berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir edit unit PlayStation.
     * Mengambil data unit PS terkait beserta daftar TV yang tersedia untuk dihubungkan.
     */
    public function edit($id)
    {
        $playstation = Playstation::findOrFail($id);
        $tariffs = Tariff::all();
        // Get TVs that are not paired to other PlayStations, plus the currently connected TV (if any)
        $tvs = Tv::where(function($query) use ($playstation) {
            $query->whereNotIn('id', Playstation::whereNotNull('tv_id')->where('id', '!=', $playstation->id)->pluck('tv_id'))
                  ->orWhere('id', $playstation->tv_id);
        })->get();
        return view('admin.playstation.edit', compact('playstation', 'tariffs', 'tvs'));
    }

    /**
     * Perbarui data unit PlayStation yang ada di database.
     */
    public function update(Request $request, $id)
    {
        $playstation = Playstation::findOrFail($id);

        $request->validate([
            'kode_ps' => 'required|unique:playstations,kode_ps,' . $id,
            'nama_ps' => 'required',
            'tipe' => 'required',
            'status' => 'required',
            'tv_id' => 'nullable|exists:tvs,id|unique:playstations,tv_id,' . $id
        ]);

        $tariff = Tariff::where('tipe_ps', $request->tipe)->first();
        $tarif_per_jam = $tariff ? $tariff->tarif : $playstation->tarif_per_jam;

        $playstation->update([
            'kode_ps' => $request->kode_ps,
            'nama_ps' => $request->nama_ps,
            'tipe' => $request->tipe,
            'tarif_per_jam' => $tarif_per_jam,
            'status' => $request->status,
            'tv_id' => $request->tv_id,
        ]);

        return redirect()->route('playstation.index')->with('success', 'PlayStation berhasil diperbarui.');
    }

    /**
     * Hapus data unit PlayStation dari database.
     */
        public function destroy($id)
    {
        $playstation = Playstation::findOrFail($id);

        if ($playstation->status === 'Digunakan') {
            return redirect()->route('playstation.index')
                ->with('error', 'PlayStation tidak dapat dihapus karena sedang digunakan.');
        }

        if ($playstation->rentals()->exists()) {
            return redirect()->route('playstation.index')
                ->with('error', 'PlayStation tidak dapat dihapus karena memiliki riwayat transaksi rental.');
        }

        $playstation->delete();
        return redirect()->route('playstation.index')->with('success', 'PlayStation berhasil dihapus.');
    }
}
