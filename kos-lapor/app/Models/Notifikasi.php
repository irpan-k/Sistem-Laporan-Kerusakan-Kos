<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'laporan_id',
        'pesan',
        'tanggal',
        'status_baca',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'     => 'datetime',
            'status_baca' => 'boolean',
        ];
    }

    /**
     * Pengguna penerima notifikasi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Laporan yang berkaitan dengan notifikasi.
     */
    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }
}
