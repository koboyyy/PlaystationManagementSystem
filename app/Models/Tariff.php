<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tariff
 * 
 * Model untuk merepresentasikan data pengaturan Tarif PlayStation berdasarkan tipe unit.
 */
class Tariff extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'tariffs';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'tipe_ps', // Nama/kode tipe unit PlayStation (contoh: PS5, Playbox)
        'tarif'    // Tarif sewa unit per jam (Rp)
    ];
}
