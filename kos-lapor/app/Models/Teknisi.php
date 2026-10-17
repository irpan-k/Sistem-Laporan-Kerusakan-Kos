<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teknisi extends Model
{
    use HasFactory;

    protected $table = 'teknisi';

    protected $fillable = [
        'user_id',
        'keahlian',
        'status_teknisi',
    ];

    /**
     * Akun pengguna teknisi ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Penugasan kerja untuk teknisi ini.
     */
    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class, 'teknisi_id');
    }

    /**
     * Catatan perbaikan yang dikerjakan oleh teknisi ini.
     */
    public function catatanPerbaikan(): HasMany
    {
        return $this->hasMany(CatatanPerbaikan::class, 'teknisi_id');
    }

    public function isAktif(): bool
    {
        return $this->status_teknisi === 'Aktif';
    }
}
