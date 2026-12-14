<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Payment
 * 
 * Model untuk merepresentasikan data transaksi Pembayaran (Payment).
 *
 */
class Payment extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'payments';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'rental_id', // ID dari transaksi sewa terkait (foreign key ke tabel rentals)
        'metode',    // Metode pembayaran (Tunai, QRIS, Transfer)
        'jumlah',    // Jumlah nominal uang pembayaran (Rp)
        'status'     // Status pembayaran (Lunas / Belum Lunas)
    ];

    /**
     * Relasi BelongsTo ke model Rental.
     * Dapatkan data transaksi persewaan yang berkaitan dengan pembayaran ini.
     *
     */
    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }
}
