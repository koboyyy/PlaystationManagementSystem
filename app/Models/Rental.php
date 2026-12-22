<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Rental
 * 
 * Model untuk merepresentasikan transaksi persewaan (Rental) PlayStation.
 */
class Rental extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'rentals';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'customer_id',    // ID Pelanggan terkait (foreign key ke tabel customers)
        'playstation_id', // ID PlayStation terkait (foreign key ke tabel playstations)
        'tv_id',          // ID TV terkait (foreign key ke tabel tvs, null jika sewa Playbox)
        'jam_mulai',      // Waktu mulai rental
        'jam_selesai',    // Waktu selesai rental (null jika jenis sewa Bebas/Open Play)
        'durasi',         // Durasi rental dalam jam (0 jika jenis sewa Bebas/Open Play)
        'tarif_per_jam',  // Snapshot tarif per jam saat sesi dimulai
        'total_bayar',    // Total biaya sewa (Rp)
        'status'          // Status sewa (Berjalan / Selesai)
    ];

    protected $casts = [
        'jam_mulai' => 'datetime',
        'jam_selesai' => 'datetime',
    ];

    /**
     * Relasi BelongsTo ke model Customer.
     * Dapatkan data pelanggan yang melakukan persewaan ini.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relasi BelongsTo ke model Playstation.
     * Dapatkan data unit PlayStation yang disewa.
     */
    public function playstation()
    {
        return $this->belongsTo(Playstation::class, 'playstation_id');
    }

    /**
     * Relasi BelongsTo ke model Tv.
     * Dapatkan data unit TV yang digunakan untuk sewa ini.
     *
     */
    public function tv()
    {
        return $this->belongsTo(Tv::class, 'tv_id');
    }

    /**
     * Relasi One-to-One ke model Payment.
     * Dapatkan rincian transaksi pembayaran sewa ini.
     */
    public function payment()
    {
        return $this->hasOne(Payment::class, 'rental_id');
    }

    /**
     * Accessor untuk mendapatkan durasi sewa yang terformat dengan satuan jam dan menit.
     * Jika durasi bernilai 0, maka dianggap 'Bebas' (Open Play).
     */
    public function getFormattedDurasiAttribute()
    {
        $durasi = (float) $this->durasi;
        if ($durasi == 0) {
            return 'Bebas';
        }

        $hours = floor($durasi);
        $minutes = round(($durasi - $hours) * 60);

        if ($hours == 0) {
            return $minutes . ' Menit';
        }

        return $hours . ' Jam' . ($minutes > 0 ? ' ' . $minutes . ' Menit' : '');
    }

    /**
     * Tarif rental ini: snapshot saat sesi dimulai.
     * Fallback ke tarif master supaya data lama tetap terbaca.
     */
    public function getTarifEfektifAttribute()
    {
        return $this->tarif_per_jam ?? $this->playstation->tarif_per_jam;
    }
}