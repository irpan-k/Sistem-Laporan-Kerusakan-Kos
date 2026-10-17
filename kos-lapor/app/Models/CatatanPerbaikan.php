<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanPerbaikan extends Model
{
    use HasFactory;

    protected $table = 'catatan_perbaikan';

    protected $fillable = [
        'laporan_id',
        'teknisi_id',
        'catatan',
        'foto_sebelum',
        'foto_sesudah',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
        ];
    }

    /**
     * Laporan yang diperbaiki.
     */
    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    /**
     * Teknisi yang memperbaiki.
     */
    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'teknisi_id');
    }
}
