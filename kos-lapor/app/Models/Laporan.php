<?php

namespace App\Models;

use App\Support\StatusLaporan;
use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'kode_laporan',
        'penghuni_id',
        'kategori_id',
        'kamar_id',
        'judul',
        'deskripsi',
        'area_fasilitas',
        'foto',
        'tanggal_laporan',
        'status',
        'prioritas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_laporan' => 'date',
        ];
    }

    /**
     * Relasi ke penghuni pelapor.
     */
    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'penghuni_id');
    }

    /**
     * Relasi ke kategori kerusakan.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi ke kamar tempat kerusakan.
     */
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    /**
     * Relasi ke riwayat status laporan.
     */
    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusLaporan::class, 'laporan_id')->orderBy('tanggal', 'asc');
    }

    /**
     * Relasi ke data penugasan teknisi (maksimal satu baris per laporan).
     */
    public function penugasan(): HasOne
    {
        return $this->hasOne(Penugasan::class, 'laporan_id');
    }

    /**
     * Relasi ke catatan perbaikan teknisi.
     */
    public function catatanPerbaikan(): HasOne
    {
        return $this->hasOne(CatatanPerbaikan::class, 'laporan_id');
    }

    /**
     * Relasi ke feedback dari penghuni.
     */
    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class, 'laporan_id');
    }

    /**
     * Relasi ke notifikasi terkait laporan ini.
     */
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'laporan_id');
    }

    /**
     * Method bersama untuk mengubah status laporan (Bagian 3 poin 8 & Bagian 6.2).
     * Dijalankan dalam satu DB::transaction, mencatat riwayat dan membuat notifikasi.
     *
     * @throws DomainException jika transisi tidak diizinkan.
     */
    public function ubahStatus(string $statusBaru, ?string $keterangan = null, bool $abaikanValidasiTransisi = false): self
    {
        if (! $abaikanValidasiTransisi && ! StatusLaporan::apakahTransisiValid($this->status, $statusBaru)) {
            throw new DomainException("Transisi status dari '{$this->status}' ke '{$statusBaru}' tidak diizinkan.");
        }

        return DB::transaction(function () use ($statusBaru, $keterangan) {
            $this->update(['status' => $statusBaru]);

            // Tulis satu baris riwayat_status_laporan
            $this->riwayatStatus()->create([
                'status'     => $statusBaru,
                'tanggal'    => now(),
                'keterangan' => $keterangan,
            ]);

            // Buat notifikasi website sesuai Bagian 6.3 bila ada penerima
            $penghuniUser = $this->penghuni?->user;
            if ($penghuniUser) {
                if ($statusBaru === StatusLaporan::DITOLAK) {
                    Notifikasi::create([
                        'user_id'     => $penghuniUser->id,
                        'laporan_id'  => $this->id,
                        'pesan'       => "Laporan {$this->kode_laporan} ditolak. Alasan: " . ($keterangan ?? '-'),
                        'tanggal'     => now(),
                        'status_baca' => false,
                    ]);
                } elseif ($statusBaru === StatusLaporan::DIVERIFIKASI) {
                    Notifikasi::create([
                        'user_id'     => $penghuniUser->id,
                        'laporan_id'  => $this->id,
                        'pesan'       => "Laporan {$this->kode_laporan} telah diverifikasi",
                        'tanggal'     => now(),
                        'status_baca' => false,
                    ]);
                } elseif ($statusBaru === StatusLaporan::SELESAI) {
                    Notifikasi::create([
                        'user_id'     => $penghuniUser->id,
                        'laporan_id'  => $this->id,
                        'pesan'       => "Laporan {$this->kode_laporan} telah selesai diperbaiki",
                        'tanggal'     => now(),
                        'status_baca' => false,
                    ]);
                }
            }

            return $this;
        });
    }

    /**
     * Helper untuk membuat laporan baru beserta kode_laporan KC-xxx dan riwayat awal.
     */
    public static function buatLaporanBaru(array $data, ?string $keterangan = 'Laporan dikirim'): self
    {
        return DB::transaction(function () use ($data, $keterangan) {
            $data['status'] = StatusLaporan::MENUNGGU_VERIFIKASI;
            $data['tanggal_laporan'] = $data['tanggal_laporan'] ?? now()->toDateString();

            $laporan = self::create($data);

            // Generate format KC-001 (Bagian 6.1)
            $kodeLaporan = sprintf('KC-%03d', $laporan->id);
            $laporan->update(['kode_laporan' => $kodeLaporan]);

            // Baris riwayat pertama
            $laporan->riwayatStatus()->create([
                'status'     => StatusLaporan::MENUNGGU_VERIFIKASI,
                'tanggal'    => now(),
                'keterangan' => $keterangan,
            ]);

            return $laporan;
        });
    }
}
