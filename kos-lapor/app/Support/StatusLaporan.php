<?php

namespace App\Support;

class StatusLaporan
{
    // Enam status laporan (Bagian 5 SPEC)
    public const MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const DITOLAK             = 'Ditolak';
    public const DIVERIFIKASI        = 'Diverifikasi';
    public const TEKNISI_DITUGASKAN  = 'Teknisi Ditugaskan';
    public const SEDANG_DIPERBAIKI   = 'Sedang Diperbaiki';
    public const SELESAI             = 'Selesai';

    // Empat prioritas (Bagian 5 SPEC)
    public const DARURAT = 'Darurat';
    public const TINGGI  = 'Tinggi';
    public const SEDANG  = 'Sedang';
    public const RENDAH  = 'Rendah';

    /**
     * Daftar semua status laporan.
     */
    public static function semuaStatus(): array
    {
        return [
            self::MENUNGGU_VERIFIKASI,
            self::DIVERIFIKASI,
            self::TEKNISI_DITUGASKAN,
            self::SEDANG_DIPERBAIKI,
            self::SELESAI,
            self::DITOLAK,
        ];
    }

    /**
     * Daftar semua prioritas.
     */
    public static function semuaPrioritas(): array
    {
        return [
            self::DARURAT,
            self::TINGGI,
            self::SEDANG,
            self::RENDAH,
        ];
    }

    /**
     * Transisi status yang diizinkan sesuai Bagian 6.2 SPEC.
     */
    public static function transisiValid(string $statusSaatIni): array
    {
        return match ($statusSaatIni) {
            self::MENUNGGU_VERIFIKASI => [self::DIVERIFIKASI, self::DITOLAK],
            self::DIVERIFIKASI        => [self::TEKNISI_DITUGASKAN],
            self::TEKNISI_DITUGASKAN  => [self::SEDANG_DIPERBAIKI],
            self::SEDANG_DIPERBAIKI   => [self::SELESAI],
            default                   => [],
        };
    }

    /**
     * Periksa apakah transisi dari status lama ke status baru valid.
     */
    public static function apakahTransisiValid(string $dari, string $ke): bool
    {
        return in_array($ke, self::transisiValid($dari), true);
    }
}
