<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    protected $fillable = [
        'nomor_kamar',
        'gedung',
        'lantai',
        'tipe_kamar',
        'status_kamar',
    ];

    /**
     * Relasi ke data penghuni kamar.
     */
    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class, 'kamar_id');
    }

    /**
     * Relasi ke laporan kerusakan pada kamar ini.
     */
    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'kamar_id');
    }
}
