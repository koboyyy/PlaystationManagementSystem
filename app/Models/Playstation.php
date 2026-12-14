<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Playstation
 */
class Playstation extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'playstations';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'kode_ps',       // Kode unik unit PlayStation (contoh: PS5-01)
        'nama_ps',       // Nama unit PlayStation (contoh: Sony PlayStation 5)
        'tipe',          // Tipe/kategori unit (contoh: PS3, PS4, PS5, PlayBox)
        'tarif_per_jam', // Tarif sewa per jam (Rp)
        'status',        // Status ketersediaan (Tersedia, Digunakan, Maintenance)
        'tv_id'          // ID TV terhubung (foreign key ke tabel tvs, null jika tipe Playbox)
    ];

    /**
     * Boot method Eloquent untuk mengikat event hook model.
     * Mengatur status ketersediaan unit TV secara otomatis ketika TV dihubungkan/dilepas dari PlayStation.
     */
    protected static function booted()
    {
        static::saved(function ($playstation) {
            // If tv_id changed, set the old TV to 'Tersedia'
            if ($playstation->isDirty('tv_id')) {
                $oldTvId = $playstation->getOriginal('tv_id');
                if ($oldTvId) {
                    $oldTv = Tv::find($oldTvId);
                    if ($oldTv) {
                        $oldTv->update(['status' => 'Tersedia']);
                    }
                }
            }

            // Update the currently connected TV status
            if ($playstation->tv_id) {
                $tv = Tv::find($playstation->tv_id);
                if ($tv) {
                    $newStatus = $playstation->status;
                    if ($tv->status !== $newStatus) {
                        $tv->updateQuietly(['status' => $newStatus]);
                    }
                }
            }
        });

        static::deleted(function ($playstation) {
            // If deleted, set the connected TV to 'Tersedia'
            if ($playstation->tv_id) {
                $tv = Tv::find($playstation->tv_id);
                if ($tv) {
                    $tv->update(['status' => 'Tersedia']);
                }
            }
        });
    }

    /**
     * Relasi One-to-Many ke model Rental.
     * Dapatkan semua transaksi rental yang terkait dengan unit PlayStation ini.
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'playstation_id');
    }

    /**
     * Relasi BelongsTo ke model Tv.
     * Dapatkan data unit TV yang terhubung dengan PlayStation ini.
     */
    public function tv()
    {
        return $this->belongsTo(Tv::class, 'tv_id');
    }
}
