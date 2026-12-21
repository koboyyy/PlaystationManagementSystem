<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tv;
use App\Models\Playstation;
use App\Models\Rental;

/**
 * Class TvController
 * 
 * Controller untuk mengelola data unit TV pendukung PlayStation.
 * Mengatur daftar nomor TV, penambahan unit TV baru, pengeditan status TV (Tersedia, Digunakan, Maintenance), dan hapus data TV.
 */
class TvController extends Controller
{
    /**
     * Tampilkan daftar seluruh unit TV beserta status ketersediaannya.
     */
    public function index()
    {
        $tvs = Tv::all();
        return view('admin.tv.index', compact('tvs'));
    }

    /**
     * Tampilkan formulir pembuatan/penambahan data TV baru.
     */
    public function create()
    {
        return view('admin.tv.create');
    }

    /**
     * Simpan data TV baru ke database (default status: Tersedia).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_tv' => 'required|string|unique:tvs,nomor_tv'
        ]);

        Tv::create([
            'nomor_tv' => $request->nomor_tv,
            'status' => 'Tersedia'
        ]);

        return redirect()->route('tv.index')->with('success', 'Nomor TV berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir edit data unit TV berdasarkan ID.
     */
    public function edit($id)
    {
        $tv = Tv::findOrFail($id);
        return view('admin.tv.edit', compact('tv'));
    }

    /**
     * Perbarui nomor TV dan status ketersediaan unit TV di database.
     */
    public function update(Request $request, $id)
    {
        $tv = Tv::findOrFail($id);

        $request->validate([
            'nomor_tv' => 'required|string|unique:tvs,nomor_tv,' . $tv->id,
            'status' => 'required|in:Tersedia,Digunakan,Maintenance'
        ]);

        $tv->update([
            'nomor_tv' => $request->nomor_tv,
            'status' => $request->status
        ]);

        return redirect()->route('tv.index')->with('success', 'Data TV berhasil diperbarui.');
    }

    /**
     * Hapus data unit TV dari database.
     */
    public function destroy($id)
    {
        $tv = Tv::findOrFail($id);

        if ($tv->status === 'Digunakan') {
            return redirect()->route('tv.index')
                ->with('error', 'TV tidak dapat dihapus karena sedang digunakan.');
        }

        if (Playstation::where('tv_id', $tv->id)->exists()) {
            return redirect()->route('tv.index')
                ->with('error', 'TV tidak dapat dihapus karena masih terpasang pada unit PlayStation.');
        }

        if (Rental::where('tv_id', $tv->id)->exists()) {
            return redirect()->route('tv.index')
                ->with('error', 'TV tidak dapat dihapus karena memiliki riwayat transaksi rental.');
        }

        $tv->delete();
        return redirect()->route('tv.index')->with('success', 'Data TV berhasil dihapus.');
    }
}
