<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel eksplisit (Bagian 3 SPEC).
     */
    protected $table = 'users';

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'password',
        'foto',
        'role',
    ];

    /**
     * Kolom yang disembunyikan dalam serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Aturan cast atribut.
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke data penghuni jika role adalah penghuni.
     */
    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class, 'user_id');
    }

    /**
     * Relasi ke data teknisi jika role adalah teknisi.
     */
    public function teknisi(): HasOne
    {
        return $this->hasOne(Teknisi::class, 'user_id');
    }

    /**
     * Relasi ke data notifikasi pengguna.
     */
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPenghuni(): bool
    {
        return $this->role === 'penghuni';
    }

    public function isTeknisi(): bool
    {
        return $this->role === 'teknisi';
    }
}
