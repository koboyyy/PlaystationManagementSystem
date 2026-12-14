<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

/**
 * Class CustomerController
 * 
 * Controller untuk mengelola data Pelanggan (Customer).
 * Menyediakan operasi CRUD: index, create, store, show, edit, update, destroy.
 */
class CustomerController extends Controller
{


    /**
     * Tampilkan daftar semua pelanggan.
     */
    public function index()
    {
        // Ambil semua data pelanggan
        $customers = Customer::all();
        return view('admin.customer.index', compact('customers'));
    }

    /**
     * Tampilkan form pembuatan pelanggan baru.
     */
    public function create()
    {
        return view('admin.customer.create');
    }

    /**
     * Simpan pelanggan baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dasar
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'alamat' => 'nullable'
        ]);

        // Simpan pelanggan
        Customer::create($request->all());

        return redirect()->route('customer.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail pelanggan beserta relasi terkait (rentals, playstation, payment).
     */
    public function show($id)
    {
        // Muat pelanggan beserta relasi dan urutkan rentals terbaru terlebih dahulu
        $customer = Customer::with(['rentals' => function($q) {
            $q->latest();
        }, 'rentals.playstation', 'rentals.payment'])->findOrFail($id);

        return view('admin.customer.show', compact('customer'));
    }

    /**
     * Tampilkan form edit untuk pelanggan tertentu.
     */
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customer.edit', compact('customer'));
    }

    /**
     * Perbarui data pelanggan yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        // Validasi input sebelum update
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'alamat' => 'nullable'
        ]);

        $customer->update($request->all());

        return redirect()->route('customer.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus pelanggan dari database.
     */
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('customer.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
