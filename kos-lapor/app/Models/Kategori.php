<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi ke laporan dengan kategori ini.
     */
    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'kategori_id');
    }
}
