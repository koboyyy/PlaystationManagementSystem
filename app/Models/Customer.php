<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Customer
 * 
 * Model untuk merepresentasikan data Pelanggan (Customer).
 *
 
 */
class Customer extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'customers';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'nama',   // Nama lengkap pelanggan / nomor TV (untuk PlayStation reguler)
        'no_hp',  // Nomor HP pelanggan (wajib jika rental tipe Playbox)
        'alamat'  // Alamat pelanggan (wajib jika rental tipe Playbox)
    ];

    /**
     * Relasi One-to-Many ke model Rental.
     * Dapatkan semua riwayat transaksi sewa yang terkait dengan pelanggan ini.
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'customer_id');
    }
}
