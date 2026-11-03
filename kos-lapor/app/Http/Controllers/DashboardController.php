<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Laporan;
use App\Models\Penghuni;
use App\Models\Penugasan;
use App\Support\StatusLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Mengarahkan /dashboard ke dashboard sesuai peran pengguna (SPEC.md Bagian 8.1)
     */
    public function index()
    {
        $role = Auth::user()->role;

        return match ($role) {
            'admin'    => redirect('/admin/dashboard'),
            'penghuni' => redirect('/penghuni/dashboard'),
            'teknisi'  => redirect('/teknisi/dashboard'),
            default    => redirect('/login'),
        };
    }

    /**
     * Dashboard Penghuni (SPEC.md Bagian 8.2 & 10.4 Halaman 4)
     * Empat kartu angka:
     * 1. Semua laporan
     * 2. Menunggu verifikasi
     * 3. Sedang diproses / Perbaikan (Diverifikasi, Teknisi Ditugaskan, Sedang Diperbaiki)
     * 4. Selesai
     * Laporan terbaru: 5 baris terbaru, tautan ke detail
     */
    public function penghuni()
    {
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (! $penghuni) {
            abort(403, 'Profil data penghuni Anda belum terdaftar.');
        }

        $totalLaporan = Laporan::where('penghuni_id', $penghuni->id)->count();

        $menungguVerifikasi = Laporan::where('penghuni_id', $penghuni->id)
            ->where('status', StatusLaporan::MENUNGGU_VERIFIKASI)
            ->count();

        $sedangDiproses = Laporan::where('penghuni_id', $penghuni->id)
            ->whereIn('status', [
                StatusLaporan::DIVERIFIKASI,
                StatusLaporan::TEKNISI_DITUGASKAN,
                StatusLaporan::SEDANG_DIPERBAIKI,
            ])
            ->count();

        $selesai = Laporan::where('penghuni_id', $penghuni->id)
            ->where('status', StatusLaporan::SELESAI)
            ->count();

        $laporanTerbaru = Laporan::where('penghuni_id', $penghuni->id)
            ->with(['kategori', 'kamar'])
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('penghuni.dashboard', compact(
            'penghuni',
            'totalLaporan',
            'menungguVerifikasi',
            'sedangDiproses',
            'selesai',
            'laporanTerbaru'
        ));
    }

    /**
     * Dashboard Admin (SPEC.md Bagian 8.3 & 10.4 Halaman 11)
     * Enam kartu angka (dua baris tiga):
     * - Total Penghuni, Total Kamar, Laporan Masuk (total),
     * - Sedang Diperbaiki, Selesai, Menunggu (Menunggu Verifikasi)
     * Kartu "Ringkasan Status Laporan": kotak sebaris Menunggu, Diverifikasi, Ditugaskan, Diperbaiki, Selesai, Ditolak.
     */
    public function admin()
    {
        $totalPenghuni = Penghuni::count();
        $totalKamar    = Kamar::count();
        $totalLaporan  = Laporan::count();

        $sedangDiperbaiki   = Laporan::where('status', StatusLaporan::SEDANG_DIPERBAIKI)->count();
        $selesai            = Laporan::where('status', StatusLaporan::SELESAI)->count();
        $menungguVerifikasi = Laporan::where('status', StatusLaporan::MENUNGGU_VERIFIKASI)->count();

        $statusSummary = [
            'Menunggu'     => $menungguVerifikasi,
            'Diverifikasi' => Laporan::where('status', StatusLaporan::DIVERIFIKASI)->count(),
            'Ditugaskan'   => Laporan::where('status', StatusLaporan::TEKNISI_DITUGASKAN)->count(),
            'Diperbaiki'   => $sedangDiperbaiki,
            'Selesai'      => $selesai,
            'Ditolak'      => Laporan::where('status', StatusLaporan::DITOLAK)->count(),
        ];

        $laporanTerbaru = Laporan::with(['penghuni.user', 'kategori', 'kamar'])
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPenghuni',
            'totalKamar',
            'totalLaporan',
            'sedangDiperbaiki',
            'selesai',
            'menungguVerifikasi',
            'statusSummary',
            'laporanTerbaru'
        ));
    }

    /**
     * Dashboard Teknisi (SPEC.md Bagian 8.4 & 10.4 Halaman 19)
     * Tiga kartu:
     * - Tugas Baru (status Teknisi Ditugaskan)
     * - Sedang Dikerjakan (Sedang Diperbaiki)
     * - Selesai
     * Tugas terbaru: tabel Kode, Masalah, Prioritas (lencana), Jadwal (tanggal dan jam)
     */
    public function teknisi()
    {
        $user = Auth::user();
        $teknisi = $user->teknisi;

        if (! $teknisi) {
            abort(403, 'Profil teknisi Anda belum terdaftar.');
        }

        $tugasBaru = Penugasan::where('teknisi_id', $teknisi->id)
            ->whereHas('laporan', fn ($q) => $q->where('status', StatusLaporan::TEKNISI_DITUGASKAN))
            ->count();

        $sedangDikerjakan = Penugasan::where('teknisi_id', $teknisi->id)
            ->whereHas('laporan', fn ($q) => $q->where('status', StatusLaporan::SEDANG_DIPERBAIKI))
            ->count();

        $selesai = Penugasan::where('teknisi_id', $teknisi->id)
            ->whereHas('laporan', fn ($q) => $q->where('status', StatusLaporan::SELESAI))
            ->count();

        $tugasTerbaru = Penugasan::where('teknisi_id', $teknisi->id)
            ->whereHas('laporan')
            ->with(['laporan.kategori', 'laporan.kamar'])
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('teknisi.dashboard', compact(
            'teknisi',
            'tugasBaru',
            'sedangDikerjakan',
            'selesai',
            'tugasTerbaru'
        ));
    }
}
