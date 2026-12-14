<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Class UserController
 * 
 * Controller untuk mengelola data akun Pengguna (User) sistem (Admin, Kasir, Pemilik).
 * Hanya pengguna dengan peran Admin atau Pemilik yang diizinkan untuk mengelola pengguna lain.
 * Mencegah pengguna menghapus akun mereka sendiri untuk menghindari kehilangan akses.
 */
class UserController extends Controller
{
    /**
     * Inisialisasi controller dan daftarkan middleware otorisasi (hanya Admin/Pemilik yang diperbolehkan).
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if ($user && ($user->isAdmin() || $user->isPemilik())) {
                return $next($request);
            }
            abort(403, 'Akses ditolak. Hanya Admin atau Pemilik yang diizinkan.');
        });
    }

    /**
     * Tampilkan daftar seluruh pengguna sistem.
     */
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Tampilkan formulir pembuatan pengguna baru.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Simpan pengguna baru beserta hashing password dan perannya (Admin, Kasir, Pemilik).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:Admin,Kasir,Pemilik'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir edit pengguna berdasarkan ID.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Perbarui data pengguna (nama, email, peran, dan password jika diisi).
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'required|in:Admin,Kasir,Pemilik'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna tertentu dengan validasi agar tidak menghapus diri sendiri.
     */
    public function destroy($id)
    {
        // Don't let users delete themselves
        if (auth()->id() == $id) {
            return redirect()->route('user.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
