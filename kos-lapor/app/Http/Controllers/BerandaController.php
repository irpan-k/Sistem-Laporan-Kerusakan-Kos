<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    /**
     * Menampilkan Landing Page / Beranda (SPEC.md Bagian 10.4 Halaman 1)
     */
    public function index()
    {
        // Mengambil statistik langsung dari database
        $totalLaporan = Laporan::count();
        $laporanSelesai = Laporan::where('status', 'Selesai')->count();
        $laporanDiproses = Laporan::whereIn('status', ['Teknisi Ditugaskan', 'Sedang Diperbaiki'])->count();
        $totalFasilitas = Kategori::count();

        return view('beranda', compact(
            'totalLaporan',
            'laporanSelesai',
            'laporanDiproses',
            'totalFasilitas'
        ));
    }
}
