<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaystationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TariffController;
use App\Http\Controllers\TvController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Halaman Utama: Redirect otomatis ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// Kelompok Route yang Memerlukan Autentikasi Login (Middleware: auth)
Route::middleware(['auth'])->group(function () {
    
    // --- DASHBOARD UTAMA ---
    // Menampilkan statistik ringkas, chart pendapatan bulanan/mingguan, dan riwayat aktivitas terbaru
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // --- MANAJEMEN PROFIL USER ---
    // Mengedit, memperbarui, dan menghapus akun profil pengguna yang sedang login
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- CRUD DATA PLAYSTATION ---
    // Pengelolaan unit PlayStation (PS) yang disewakan (Tersedia, Digunakan, Maintenance)
    Route::resource('admin/playstation', PlaystationController::class)->names([
        'index' => 'playstation.index',
        'create' => 'playstation.create',
        'store' => 'playstation.store',
        'show' => 'playstation.show',
        'edit' => 'playstation.edit',
        'update' => 'playstation.update',
        'destroy' => 'playstation.destroy',
    ]);

    // --- CRUD DATA TV ---
    // Pengelolaan unit TV pendukung PlayStation (Tersedia, Digunakan, Maintenance)
    Route::resource('admin/tv', TvController::class)->names([
        'index' => 'tv.index',
        'create' => 'tv.create',
        'store' => 'tv.store',
        'show' => 'tv.show',
        'edit' => 'tv.edit',
        'update' => 'tv.update',
        'destroy' => 'tv.destroy',
    ]);

    // --- CRUD DATA PELANGGAN (CUSTOMER) ---
    // Pengelolaan riwayat dan identitas pelanggan yang bermain rental
    Route::resource('admin/customer', CustomerController::class)->names([
        'index' => 'customer.index',
        'create' => 'customer.create',
        'store' => 'customer.store',
        'show' => 'customer.show',
        'edit' => 'customer.edit',
        'update' => 'customer.update',
        'destroy' => 'customer.destroy',
    ]);

    // --- TRANSAKSI RENTAL ---
    // Halaman rental berjalan (aktif) dengan countdown timer real-time
    Route::get('admin/rental', [RentalController::class, 'index'])->name('rental.index');
    // Formulir untuk memulai sesi rental baru (Playbox / PlayStation)
    Route::get('admin/rental/create', [RentalController::class, 'create'])->name('rental.create');
    // Menyimpan transaksi sewa baru dan mengubah status PS/TV menjadi 'Digunakan'
    Route::post('admin/rental', [RentalController::class, 'store'])->name('rental.store');
    // Menghentikan sewa berjalan (kalkulasi menit bermain aktual & pembulatan tarif sewa)
    Route::post('admin/rental/{id}/stop', [RentalController::class, 'stop'])->name('rental.stop');
    // Menambahkan durasi waktu rental yang sedang aktif berjalan
    Route::post('admin/rental/{id}/add-time', [RentalController::class, 'addTime'])->name('rental.add-time');
    // Fallback redirect untuk metode GET /stop sewa ke halaman rental utama
    Route::get('admin/rental/{id}/stop', function() {
        return redirect()->route('rental.index');
    });

    // --- TRANSAKSI PEMBAYARAN ---
    // Menampilkan riwayat pembayaran dengan filter pencarian dan tanggal
    Route::get('admin/payment', [PaymentController::class, 'index'])->name('payment.index');
    // Formulir input metode pembayaran (Tunai, QRIS, Transfer) setelah sewa dihentikan
    Route::get('admin/payment/{rental_id}/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
    // Memproses dan menyimpan transaksi pembayaran sewa (Lunas / Belum Lunas)
    Route::post('admin/payment', [PaymentController::class, 'store'])->name('payment.store');
    // Menampilkan struk/bukti kuitansi pembayaran format kasir monospace untuk dicetak
    Route::get('admin/payment/{id}/receipt', [PaymentController::class, 'receipt'])->name('payment.receipt');

    // --- LAPORAN KEUANGAN ---
    // Menampilkan ringkasan pendapatan harian & bulanan
    Route::get('admin/report', [ReportController::class, 'index'])->name('report.index');
    // Ekspor laporan pendapatan ke format file CSV (Microsoft Excel friendly) dengan BOM UTF-8
    Route::get('admin/report/export/excel', [ReportController::class, 'exportExcel'])->name('report.export.excel');
    // Ekspor laporan pendapatan ke format cetak PDF (Print Layout)
    Route::get('admin/report/export/pdf', [ReportController::class, 'exportPdf'])->name('report.export.pdf');

    // --- MANAJEMEN AKUN PENGGUNA (USER) ---
    // Pengelolaan kredensial login dan peran (Admin, Kasir, Pemilik) - Terproteksi Akses Peran
    Route::resource('admin/user', UserController::class)->names([
        'index' => 'user.index',
        'create' => 'user.create',
        'store' => 'user.store',
        'edit' => 'user.edit',
        'update' => 'user.update',
        'destroy' => 'user.destroy',
    ]);

    // --- PENGATURAN TARIF PLAYSTATION ---
    // Halaman kelola tarif per tipe PS - Terproteksi Akses Admin
    Route::get('admin/tarif', [TariffController::class, 'index'])->name('tarif.index');
    // Menyimpan pembaruan tarif massal (otomatis disinkronkan ke seluruh PS terkait)
    Route::post('admin/tarif', [TariffController::class, 'update'])->name('tarif.update');
    // Menambahkan tipe unit PlayStation baru beserta tarif per jamnya
    Route::post('admin/tarif/store', [TariffController::class, 'store'])->name('tarif.store');
    // Menghapus tipe PlayStation dari sistem (jika sedang tidak digunakan oleh unit mana pun)
    Route::delete('admin/tarif/{id}', [TariffController::class, 'destroy'])->name('tarif.destroy');
});

// Menyertakan file routes otentikasi login bawaan Laravel Breeze (Auth)
require __DIR__.'/auth.php';