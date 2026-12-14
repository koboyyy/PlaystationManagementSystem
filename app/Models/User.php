<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 * 
 * Model untuk merepresentasikan data Pengguna (User) sistem yang terautentikasi.
 *
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'name',     // Nama lengkap pengguna
        'email',    // Alamat email unik login
        'password', // Kata sandi terenkripsi (hashed)
        'role',     // Peran hak akses (Admin, Kasir, Pemilik)
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Periksa apakah pengguna memiliki peran Admin.
     */
    public function isAdmin()
    {
        return $this->role === 'Admin';
    }

    /**
     * Periksa apakah pengguna memiliki peran Kasir.
     */
    public function isKasir()
    {
        return $this->role === 'Kasir';
    }

    /**
     * Periksa apakah pengguna memiliki peran Pemilik.
     */
    public function isPemilik()
    {
        return $this->role === 'Pemilik';
    }
}
