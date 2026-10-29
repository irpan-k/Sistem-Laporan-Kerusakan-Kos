<?php

namespace App\Http\Controllers;

use App\Models\CatatanPerbaikan;
use App\Models\Laporan;
use App\Support\StatusLaporan;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerbaikanController extends Controller
{
    /**
     * Daftar tugas milik teknisi yang sedang login (Halaman 20, Bagian 10.4).
     */
    public function index(Request $request)
    {
        $teknisi = auth()->user()->teknisi;

        if (! $teknisi) {
            abort(403, 'Profil teknisi tidak ditemukan.');
        }

        // Tiga kartu angka ringkasan (SPEC Bagian 10.4 Poin 20)
        $countBaru = Laporan::whereHas('penugasan', fn ($q) => $q->where('teknisi_id', $teknisi->id))
            ->where('status', StatusLaporan::TEKNISI_DITUGASKAN)
            ->count();

        $countSedang = Laporan::whereHas('penugasan', fn ($q) => $q->where('teknisi_id', $teknisi->id))
            ->where('status', StatusLaporan::SEDANG_DIPERBAIKI)
            ->count();

        $countSelesai = Laporan::whereHas('penugasan', fn ($q) => $q->where('teknisi_id', $teknisi->id))
            ->where('status', StatusLaporan::SELESAI)
            ->count();

        // Query tugas teknisi (Bagian 6.6: Filter ada di query)
        $query = Laporan::whereHas('penugasan', fn ($q) => $q->where('teknisi_id', $teknisi->id))
            ->with(['penghuni.user', 'kamar', 'kategori', 'penugasan']);

        // Filter pil status: Semua, Tugas Baru, Sedang Dikerjakan, Selesai
        $filter = $request->get('filter', 'semua');
        if ($filter === 'baru') {
            $query->where('status', StatusLaporan::TEKNISI_DITUGASKAN);
        } elseif ($filter === 'sedang') {
            $query->where('status', StatusLaporan::SEDANG_DIPERBAIKI);
        } elseif ($filter === 'selesai') {
            $query->where('status', StatusLaporan::SELESAI);
        }

        // Pencarian kode atau masalah
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_laporan', 'like', "%{$q}%")
                    ->orWhere('judul', 'like', "%{$q}%");
            });
        }

        // Urutkan prioritas: Darurat > Tinggi > Sedang > Rendah > Tanpa Prioritas (Bagian 6.10)
        if ($request->get('urut_prioritas') === '1') {
            $query->orderByRaw("CASE 
                WHEN prioritas = 'Darurat' THEN 1 
                WHEN prioritas = 'Tinggi' THEN 2 
                WHEN prioritas = 'Sedang' THEN 3 
                WHEN prioritas = 'Rendah' THEN 4 
                ELSE 5 END ASC")->latest('id');
        } else {
            $query->latest('id');
        }

        $laporan = $query->paginate(10)->withQueryString();

        return view('teknisi.tugas', compact('laporan', 'countBaru', 'countSedang', 'countSelesai', 'filter'));
    }

    /**
     * Detail tugas perbaikan untuk teknisi (Halaman 21, Bagian 10.4).
     */
    public function show(Laporan $laporan)
    {
        $teknisi = auth()->user()->teknisi;

        // Validasi hak akses (Bagian 6.6)
        if (! $teknisi || ! $laporan->penugasan || $laporan->penugasan->teknisi_id !== $teknisi->id) {
            abort(403, 'Anda tidak ditugaskan pada laporan ini.');
        }

        $laporan->load([
            'penghuni.user',
            'kamar',
            'kategori',
            'penugasan',
            'catatanPerbaikan',
            'riwayatStatus',
        ]);

        return view('teknisi.detail-tugas', compact('laporan'));
    }

    /**
     * Teknisi menekan tombol Mulai (Status -> Sedang Diperbaiki) (Bagian 6.2, 9).
     */
    public function mulai(Laporan $laporan)
    {
        $teknisi = auth()->user()->teknisi;

        if (! $teknisi || ! $laporan->penugasan || $laporan->penugasan->teknisi_id !== $teknisi->id) {
            abort(403, 'Anda tidak ditugaskan pada laporan ini.');
        }

        if ($laporan->status !== StatusLaporan::TEKNISI_DITUGASKAN) {
            return back()->with('gagal', 'Perbaikan hanya dapat dimulai jika status Teknisi Ditugaskan.');
        }

        try {
            $laporan->ubahStatus(StatusLaporan::SEDANG_DIPERBAIKI, 'Teknisi memulai perbaikan');

            return redirect()->route('teknisi.tugas.pekerjaan', $laporan->id)
                ->with('sukses', 'Perbaikan dimulai. Silakan catat perkembangan pekerjaan.');
        } catch (DomainException $e) {
            return back()->with('gagal', $e->getMessage());
        }
    }

    /**
     * Halaman Pekerjaan teknisi (Halaman 22, Bagian 10.4).
     * Akses hanya bila status Sedang Diperbaiki atau Selesai (hanya-baca).
     */
    public function pekerjaan(Laporan $laporan)
    {
        $teknisi = auth()->user()->teknisi;

        if (! $teknisi || ! $laporan->penugasan || $laporan->penugasan->teknisi_id !== $teknisi->id) {
            abort(403, 'Anda tidak ditugaskan pada laporan ini.');
        }

        if (! in_array($laporan->status, [StatusLaporan::SEDANG_DIPERBAIKI, StatusLaporan::SELESAI], true)) {
            return redirect()->route('teknisi.tugas.show', $laporan->id)
                ->with('gagal', 'Halaman pekerjaan hanya dapat dibuka saat status Sedang Diperbaiki atau Selesai.');
        }

        $laporan->load([
            'penghuni.user',
            'kamar',
            'kategori',
            'penugasan',
            'catatanPerbaikan',
        ]);

        return view('teknisi.pekerjaan', compact('laporan'));
    }

    /**
     * Simpan catatan sementara dan foto perbaikan oleh teknisi (Bagian 6.9, 11).
     */
    public function simpanCatatan(Request $request, Laporan $laporan)
    {
        $teknisi = auth()->user()->teknisi;

        if (! $teknisi || ! $laporan->penugasan || $laporan->penugasan->teknisi_id !== $teknisi->id) {
            abort(403, 'Anda tidak ditugaskan pada laporan ini.');
        }

        if ($laporan->status === StatusLaporan::SELESAI) {
            return back()->with('gagal', 'Laporan yang telah selesai bersifat hanya-baca dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'catatan'      => 'nullable|string',
            'foto_sebelum' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_sesudah' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'foto_sebelum.image' => 'File foto sebelum harus berupa gambar.',
            'foto_sebelum.mimes' => 'Format foto sebelum harus JPG, JPEG, atau PNG.',
            'foto_sebelum.max'   => 'Ukuran foto sebelum maksimal 2 MB.',
            'foto_sesudah.image' => 'File foto sesudah harus berupa gambar.',
            'foto_sesudah.mimes' => 'Format foto sesudah harus JPG, JPEG, atau PNG.',
            'foto_sesudah.max'   => 'Ukuran foto sesudah maksimal 2 MB.',
        ]);

        $catatan = $laporan->catatanPerbaikan ?? new CatatanPerbaikan([
            'laporan_id' => $laporan->id,
            'teknisi_id' => $teknisi->id,
        ]);

        if ($request->hasFile('foto_sebelum')) {
            $catatan->foto_sebelum = $request->file('foto_sebelum')->store('perbaikan', 'public');
        }

        if ($request->hasFile('foto_sesudah')) {
            $catatan->foto_sesudah = $request->file('foto_sesudah')->store('perbaikan', 'public');
        }

        $catatan->catatan = $validated['catatan'] ?? $catatan->catatan;
        $catatan->tanggal = now();
        $catatan->save();

        return back()->with('sukses', 'Catatan dan foto perbaikan berhasil disimpan.');
    }

    /**
     * Tandai pekerjaan selesai oleh teknisi (Bagian 6.2, 9, Bagian 11).
     */
    public function selesai(Request $request, Laporan $laporan)
    {
        $teknisi = auth()->user()->teknisi;

        if (! $teknisi || ! $laporan->penugasan || $laporan->penugasan->teknisi_id !== $teknisi->id) {
            abort(403, 'Anda tidak ditugaskan pada laporan ini.');
        }

        if ($laporan->status !== StatusLaporan::SEDANG_DIPERBAIKI) {
            return back()->with('gagal', 'Hanya laporan yang sedang diperbaiki yang dapat ditandai selesai.');
        }

        // Catatan perbaikan wajib terisi saat menandai selesai (Bagian 6.2 & Bagian 11)
        $validated = $request->validate([
            'catatan'      => 'required|string|min:5',
            'foto_sebelum' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_sesudah' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'catatan.required'   => 'Catatan perbaikan wajib diisi sebelum menandai selesai.',
            'catatan.min'        => 'Catatan perbaikan minimal 5 karakter.',
            'foto_sebelum.image' => 'File foto sebelum harus berupa gambar.',
            'foto_sebelum.mimes' => 'Format foto sebelum harus JPG, JPEG, atau PNG.',
            'foto_sebelum.max'   => 'Ukuran foto sebelum maksimal 2 MB.',
            'foto_sesudah.image' => 'File foto sesudah harus berupa gambar.',
            'foto_sesudah.mimes' => 'Format foto sesudah harus JPG, JPEG, atau PNG.',
            'foto_sesudah.max'   => 'Ukuran foto sesudah maksimal 2 MB.',
        ]);

        DB::transaction(function () use ($request, $validated, $laporan, $teknisi) {
            $catatan = $laporan->catatanPerbaikan ?? new CatatanPerbaikan([
                'laporan_id' => $laporan->id,
                'teknisi_id' => $teknisi->id,
            ]);

            if ($request->hasFile('foto_sebelum')) {
                $catatan->foto_sebelum = $request->file('foto_sebelum')->store('perbaikan', 'public');
            }

            if ($request->hasFile('foto_sesudah')) {
                $catatan->foto_sesudah = $request->file('foto_sesudah')->store('perbaikan', 'public');
            }

            $catatan->catatan = $validated['catatan'];
            $catatan->tanggal = now();
            $catatan->save();

            // Ubah status ke Selesai (akan menulis riwayat dan membuat notifikasi untuk penghuni pelapor)
            $laporan->ubahStatus(
                StatusLaporan::SELESAI,
                'Perbaikan selesai: ' . $validated['catatan']
            );
        });

        return redirect()->route('teknisi.tugas.show', $laporan->id)
            ->with('sukses', "Laporan {$laporan->kode_laporan} telah berhasil diselesaikan.");
    }

    /**
     * Riwayat tugas yang sudah selesai milik teknisi (Halaman 23, Bagian 10.4).
     */
    public function riwayat(Request $request)
    {
        $teknisi = auth()->user()->teknisi;

        if (! $teknisi) {
            abort(403, 'Profil teknisi tidak ditemukan.');
        }

        $query = Laporan::whereHas('penugasan', fn ($q) => $q->where('teknisi_id', $teknisi->id))
            ->where('status', StatusLaporan::SELESAI)
            ->with(['penghuni.user', 'kamar', 'kategori', 'penugasan']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_laporan', 'like', "%{$q}%")
                    ->orWhere('judul', 'like', "%{$q}%");
            });
        }

        $laporan = $query->latest('id')->paginate(10)->withQueryString();

        return view('teknisi.riwayat', compact('laporan'));
    }
}
