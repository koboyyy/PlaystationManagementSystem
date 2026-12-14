<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tv
 * 
 * Model untuk merepresentasikan data unit TV pendukung PlayStation.
 */
class Tv extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'tvs';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'nomor_tv', // Nomor/nama identitas unit TV (contoh: TV 01)
        'status'    // Status ketersediaan TV (Tersedia, Digunakan, Maintenance)
    ];

    /**
     * Relasi One-to-Many ke model Rental.
     * Dapatkan semua transaksi rental yang menggunakan TV ini.
     *
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'tv_id');
    }

    /**
     * Relasi One-to-Many ke model Playstation.
     * Dapatkan unit PlayStation yang terhubung ke TV ini.
     */
    public function playstations()
    {
        return $this->hasMany(Playstation::class, 'tv_id');
    }

    /**
     * Boot method Eloquent untuk mengikat event hook model.
     * Mengatur penyelarasan status unit PlayStation secara otomatis ketika status TV berubah,
     * serta mengosongkan referensi tv_id pada PlayStation jika data TV dihapus.
     */
    protected static function booted()
    {
        static::saved(function ($tv) {
            if ($tv->isDirty('status')) {
                foreach ($tv->playstations as $ps) {
                    if ($ps->status !== $tv->status) {
                        $ps->updateQuietly(['status' => $tv->status]);
                    }
                }
            }
        });

        static::deleted(function ($tv) {
            foreach ($tv->playstations as $ps) {
                $ps->updateQuietly(['tv_id' => null]);
            }
        });
    }
}
