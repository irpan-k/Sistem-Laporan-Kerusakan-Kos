<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Penugasan;
use App\Models\RiwayatStatusLaporan;
use App\Support\StatusLaporan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalitikController extends Controller
{
    /**
     * Halaman Analitik dan Statistik Admin (SPEC.md Bagian 8.3 & 10.4 Halaman 18)
     */
    public function index()
    {
        $sekarang = Carbon::now();

        // 1. Laporan / bulan: Jumlah laporan yang dibuat pada bulan ini
        $laporanBulanIni = Laporan::whereYear('tanggal_laporan', $sekarang->year)
            ->whereMonth('tanggal_laporan', $sekarang->month)
            ->count();

        // 2. Rata-rata selesai: Rata-rata selisih hari antara laporan.tanggal_laporan
        // dan waktu baris riwayat berstatus Selesai, hanya untuk laporan Selesai.
        $laporanSelesai = Laporan::where('status', StatusLaporan::SELESAI)
            ->with(['riwayatStatus' => function ($q) {
                $q->where('status', StatusLaporan::SELESAI)->orderBy('tanggal', 'asc');
            }])
            ->get();

        $totalSelisihHari = 0;
        $jumlahSelesaiHitung = 0;

        foreach ($laporanSelesai as $lap) {
            $riwayatSelesai = $lap->riwayatStatus->first();
            if ($riwayatSelesai && $lap->tanggal_laporan) {
                $tglAwal = Carbon::parse($lap->tanggal_laporan)->startOfDay();
                $tglAkhir = Carbon::parse($riwayatSelesai->tanggal)->startOfDay();
                $selisihHari = $tglAwal->diffInDays($tglAkhir);

                $totalSelisihHari += $selisihHari;
                $jumlahSelesaiHitung++;
            }
        }

        $rataRataSelesai = $jumlahSelesaiHitung > 0
            ? (round($totalSelisihHari / $jumlahSelesaiHitung, 1) . ' hari')
            : '0 hari';

        // 3. Teknisi terbanyak: Teknisi dengan penugasan terbanyak
        $teknisiTerbanyakObj = Penugasan::select('teknisi_id', DB::raw('count(*) as total'))
            ->groupBy('teknisi_id')
            ->orderByDesc('total')
            ->with('teknisi.user')
            ->first();

        $teknisiTerbanyak = ($teknisiTerbanyakObj && $teknisiTerbanyakObj->teknisi && $teknisiTerbanyakObj->teknisi->user)
            ? $teknisiTerbanyakObj->teknisi->user->nama
            : '-';

        // 4. Kategori terbanyak: Kategori dengan laporan terbanyak
        $kategoriTerbanyakObj = Laporan::select('kategori_id', DB::raw('count(*) as total'))
            ->groupBy('kategori_id')
            ->orderByDesc('total')
            ->with('kategori')
            ->first();

        $kategoriTerbanyak = ($kategoriTerbanyakObj && $kategoriTerbanyakObj->kategori)
            ? $kategoriTerbanyakObj->kategori->nama_kategori
            : '-';

        // 5. Grafik jumlah laporan per bulan: 6 bulan terakhir
        $bulanGrafik = [];
        $dataGrafik = [];

        for ($i = 5; $i >= 0; $i--) {
            $targetBulan = Carbon::now()->subMonths($i);
            $namaBulan = $targetBulan->translatedFormat('M Y');

            $jumlah = Laporan::whereYear('tanggal_laporan', $targetBulan->year)
                ->whereMonth('tanggal_laporan', $targetBulan->month)
                ->count();

            $bulanGrafik[] = $namaBulan;
            $dataGrafik[]  = $jumlah;
        }

        // 6. Ringkasan Laporan per Status
        $laporanPerStatus = [];
        foreach (StatusLaporan::semuaStatus() as $st) {
            $laporanPerStatus[$st] = Laporan::where('status', $st)->count();
        }

        // 7. Ringkasan Laporan per Prioritas
        $laporanPerPrioritas = [];
        foreach (StatusLaporan::semuaPrioritas() as $prio) {
            $laporanPerPrioritas[$prio] = Laporan::where('prioritas', $prio)->count();
        }
        $laporanPerPrioritas['Belum Ditentukan'] = Laporan::whereNull('prioritas')
            ->orWhere('prioritas', '')
            ->count();

        // 8. Ringkasan Laporan per Kategori
        $kategoriList = Kategori::withCount('laporan')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.analitik', compact(
            'laporanBulanIni',
            'rataRataSelesai',
            'teknisiTerbanyak',
            'kategoriTerbanyak',
            'bulanGrafik',
            'dataGrafik',
            'laporanPerStatus',
            'laporanPerPrioritas',
            'kategoriList'
        ));
    }
}

