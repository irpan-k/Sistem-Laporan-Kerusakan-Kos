<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Teknisi;
use App\Support\StatusLaporan;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // =========================================================================
    // Bagian Penghuni
    // =========================================================================

    /**
     * Tampilkan formulir buat laporan (Halaman 5, Bagian 10.4).
     */
    public function buat()
    {
        $penghuni = auth()->user()->penghuni;

        if (! $penghuni || ! $penghuni->kamar) {
            return redirect()->route('penghuni.dashboard')
                ->with('gagal', 'Data kamar Anda belum terdaftar. Silakan hubungi admin.');
        }

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('penghuni.buat-laporan', compact('penghuni', 'kategori'));
    }

    /**
     * Simpan laporan baru dari penghuni (Bagian 6.1, 6.9, Bagian 11).
     */
    public function simpan(Request $request)
    {
        $penghuni = auth()->user()->penghuni;

        if (! $penghuni || ! $penghuni->kamar_id) {
            return redirect()->route('penghuni.dashboard')
                ->with('gagal', 'Data kamar Anda belum terdaftar. Silakan hubungi admin.');
        }

        $validated = $request->validate([
            'kategori_id'    => 'required|exists:kategori,id',
            'judul'          => 'required|string|max:150',
            'deskripsi'      => 'required|string|min:10',
            'area_fasilitas' => 'nullable|string|max:100',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'kategori_id.required' => 'Kategori kerusakan wajib dipilih.',
            'kategori_id.exists'   => 'Kategori kerusakan tidak valid.',
            'judul.required'       => 'Judul laporan wajib diisi.',
            'judul.max'            => 'Judul laporan maksimal 150 karakter.',
            'deskripsi.required'   => 'Deskripsi laporan wajib diisi.',
            'deskripsi.min'        => 'Deskripsi laporan minimal 10 karakter.',
            'area_fasilitas.max'   => 'Area fasilitas maksimal 100 karakter.',
            'foto.image'           => 'File foto harus berupa gambar.',
            'foto.mimes'           => 'Format foto harus berupa JPG, JPEG, atau PNG.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan', 'public');
        }

        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id'    => $penghuni->id,
            'kategori_id'    => $validated['kategori_id'],
            'kamar_id'       => $penghuni->kamar_id,
            'judul'          => $validated['judul'],
            'deskripsi'      => $validated['deskripsi'],
            'area_fasilitas' => $validated['area_fasilitas'] ?? null,
            'foto'           => $fotoPath,
        ], 'Laporan dikirim');

        return redirect()->route('penghuni.laporan.show', $laporan->id)
            ->with('sukses', "Laporan berhasil dikirim. Kode laporan: {$laporan->kode_laporan}.");
    }

    /**
     * Daftar laporan milik penghuni yang sedang login (Halaman 6, Bagian 6.6, 6.10).
     */
    public function indexPenghuni(Request $request)
    {
        $penghuni = auth()->user()->penghuni;

        if (! $penghuni) {
            abort(403, 'Profil penghuni tidak ditemukan.');
        }

        $query = Laporan::where('penghuni_id', $penghuni->id)
            ->with(['kategori', 'kamar']);

        // Filter pencarian: kode laporan atau masalah (judul)
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_laporan', 'like', "%{$q}%")
                    ->orWhere('judul', 'like', "%{$q}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $laporan = $query->latest('id')->paginate(10)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('penghuni.laporan', compact('laporan', 'kategoriList'));
    }

    /**
     * Detail laporan untuk penghuni (Halaman 7, Bagian 10.4).
     */
    public function showPenghuni(Laporan $laporan)
    {
        $penghuni = auth()->user()->penghuni;

        // Hak akses: hanya laporan milik penghuni sendiri (Bagian 6.6)
        if (! $penghuni || $laporan->penghuni_id !== $penghuni->id) {
            abort(403, 'Anda tidak berhak mengakses laporan ini.');
        }

        $laporan->load([
            'penghuni.user',
            'kamar',
            'kategori',
            'riwayatStatus',
            'penugasan.teknisi.user',
            'catatanPerbaikan',
            'feedback',
        ]);

        return view('penghuni.detail-laporan', compact('laporan'));
    }

    /**
     * Riwayat laporan milik penghuni (Halaman 9, Bagian 10.4).
     */
    public function riwayatPenghuni(Request $request)
    {
        $penghuni = auth()->user()->penghuni;

        if (! $penghuni) {
            abort(403, 'Profil penghuni tidak ditemukan.');
        }

        $query = Laporan::where('penghuni_id', $penghuni->id)
            ->with(['kategori', 'kamar']);

        // Filter pencarian kode atau judul (masalah)
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_laporan', 'like', "%{$q}%")
                    ->orWhere('judul', 'like', "%{$q}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal laporan
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_laporan', $request->tanggal);
        }

        $laporan = $query->latest('id')->paginate(10)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('penghuni.riwayat', compact('laporan', 'kategoriList'));
    }

    // =========================================================================
    // Bagian Admin
    // =========================================================================

    /**
     * Daftar laporan masuk untuk admin (Halaman 15, Bagian 10.4).
     */
    public function indexAdmin(Request $request)
    {
        $query = Laporan::with(['penghuni.user', 'kamar', 'kategori', 'penugasan.teknisi.user']);

        // Filter pencarian kode laporan atau judul
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_laporan', 'like', "%{$q}%")
                    ->orWhere('judul', 'like', "%{$q}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter prioritas
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        // Filter teknisi yang ditugaskan
        if ($request->filled('teknisi_id')) {
            $query->whereHas('penugasan', function ($q) use ($request) {
                $q->where('teknisi_id', $request->teknisi_id);
            });
        }

        // Filter tanggal laporan
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_laporan', $request->tanggal);
        }

        // Filter lokasi (nomor kamar atau gedung)
        if ($request->filled('lokasi')) {
            $lokasi = trim($request->lokasi);
            $query->whereHas('kamar', function ($q) use ($lokasi) {
                $q->where('nomor_kamar', 'like', "%{$lokasi}%")
                    ->orWhere('gedung', 'like', "%{$lokasi}%");
            });
        }

        $laporan = $query->latest('id')->paginate(10)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $teknisiList = Teknisi::with('user')->get();

        return view('admin.laporan', compact('laporan', 'kategoriList', 'teknisiList'));
    }

    /**
     * Detail laporan untuk admin (Halaman 16, Bagian 10.4).
     */
    public function showAdmin(Laporan $laporan)
    {
        $laporan->load([
            'penghuni.user',
            'kamar',
            'kategori',
            'riwayatStatus',
            'penugasan.teknisi.user',
            'catatanPerbaikan.teknisi.user',
            'feedback',
        ]);

        $teknisiAktif = Teknisi::where('status_teknisi', 'Aktif')
            ->with('user')
            ->get();

        $transisiValid = StatusLaporan::transisiValid($laporan->status);

        return view('admin.detail-laporan', compact('laporan', 'teknisiAktif', 'transisiValid'));
    }

    /**
     * Verifikasi laporan oleh admin (Bagian 6.2).
     */
    public function verifikasi(Laporan $laporan)
    {
        if ($laporan->status !== StatusLaporan::MENUNGGU_VERIFIKASI) {
            return back()->with('gagal', 'Laporan hanya bisa diverifikasi saat berstatus Menunggu Verifikasi.');
        }

        try {
            $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI, 'Laporan diverifikasi oleh admin');
            return back()->with('sukses', "Laporan {$laporan->kode_laporan} berhasil diverifikasi.");
        } catch (DomainException $e) {
            return back()->with('gagal', $e->getMessage());
        }
    }

    /**
     * Tolak laporan oleh admin disertai alasan wajib (Bagian 6.2, Bagian 11).
     */
    public function tolak(Request $request, Laporan $laporan)
    {
        if ($laporan->status !== StatusLaporan::MENUNGGU_VERIFIKASI) {
            return back()->with('gagal', 'Laporan hanya bisa ditolak saat berstatus Menunggu Verifikasi.');
        }

        $validated = $request->validate([
            'alasan' => 'required|string|min:5',
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        try {
            $laporan->ubahStatus(StatusLaporan::DITOLAK, $validated['alasan']);
            return back()->with('sukses', "Laporan {$laporan->kode_laporan} telah ditolak.");
        } catch (DomainException $e) {
            return back()->with('gagal', $e->getMessage());
        }
    }

    /**
     * Tentukan prioritas laporan oleh admin (Bagian 10.4 Poin 16).
     */
    public function prioritas(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'prioritas' => 'required|in:Darurat,Tinggi,Sedang,Rendah',
        ], [
            'prioritas.required' => 'Prioritas wajib dipilih.',
            'prioritas.in'       => 'Pilihan prioritas tidak valid.',
        ]);

        $laporan->update(['prioritas' => $validated['prioritas']]);

        return back()->with('sukses', "Prioritas laporan {$laporan->kode_laporan} berhasil diubah ke {$validated['prioritas']}.");
    }

    /**
     * Ubah status laporan umum oleh admin (Bagian 6.2).
     */
    public function ubahStatus(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'status_baru' => 'required|string',
            'keterangan'  => 'nullable|string',
        ], [
            'status_baru.required' => 'Status baru wajib dipilih.',
        ]);

        try {
            $laporan->ubahStatus($validated['status_baru'], $validated['keterangan'] ?? null);
            return back()->with('sukses', "Status laporan {$laporan->kode_laporan} berhasil diperbarui.");
        } catch (DomainException $e) {
            return back()->with('gagal', $e->getMessage());
        }
    }

    /**
     * Tugaskan teknisi dan jadwalkan perbaikan oleh admin (Bagian 6.2, 6.3, Bagian 11).
     */
    public function tugaskan(Request $request, Laporan $laporan)
    {
        // Hanya boleh bila Diverifikasi atau Teknisi Ditugaskan (penugasan ulang)
        if (! in_array($laporan->status, [StatusLaporan::DIVERIFIKASI, StatusLaporan::TEKNISI_DITUGASKAN], true)) {
            return back()->with('gagal', 'Penugasan teknisi hanya dapat dilakukan untuk laporan yang sudah diverifikasi.');
        }

        $validated = $request->validate([
            'teknisi_id' => 'required|exists:teknisi,id',
            'tanggal'    => 'required|date|after_or_equal:today',
            'jam'        => 'required',
            'catatan'    => 'nullable|string|max:500',
            'prioritas'  => 'nullable|in:Darurat,Tinggi,Sedang,Rendah',
        ], [
            'teknisi_id.required'    => 'Teknisi wajib dipilih.',
            'teknisi_id.exists'      => 'Teknisi yang dipilih tidak valid.',
            'tanggal.required'       => 'Tanggal perbaikan wajib diisi.',
            'tanggal.date'           => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal perbaikan tidak boleh sebelum hari ini.',
            'jam.required'           => 'Jam perbaikan wajib diisi.',
            'catatan.max'            => 'Catatan maksimal 500 karakter.',
        ]);

        $teknisi = Teknisi::with('user')->findOrFail($validated['teknisi_id']);

        if ($teknisi->status_teknisi !== 'Aktif') {
            return back()->withErrors(['teknisi_id' => 'Teknisi yang dipilih tidak aktif.']);
        }

        DB::transaction(function () use ($validated, $laporan, $teknisi) {
            // Perbarui prioritas bila disertakan
            if (! empty($validated['prioritas'])) {
                $laporan->update(['prioritas' => $validated['prioritas']]);
            }

            // Simpan atau perbarui penugasan (laporan_id unik di tabel penugasan)
            $laporan->penugasan()->updateOrCreate(
                ['laporan_id' => $laporan->id],
                [
                    'teknisi_id' => $teknisi->id,
                    'tanggal'    => $validated['tanggal'],
                    'jam'        => $validated['jam'],
                    'catatan'    => $validated['catatan'] ?? null,
                ]
            );

            // Transisi status ke Teknisi Ditugaskan bila saat ini Diverifikasi
            if ($laporan->status === StatusLaporan::DIVERIFIKASI) {
                $tglFormatted = date('d/m/Y', strtotime($validated['tanggal']));
                $jamFormatted = substr($validated['jam'], 0, 5);
                $laporan->ubahStatus(
                    StatusLaporan::TEKNISI_DITUGASKAN,
                    "Ditugaskan ke {$teknisi->user->nama} (Jadwal: {$tglFormatted} {$jamFormatted})"
                );
            }

            // Notifikasi website untuk teknisi (Bagian 6.3)
            $tglNotif = date('d/m/Y', strtotime($validated['tanggal']));
            $jamNotif = substr($validated['jam'], 0, 5);
            Notifikasi::create([
                'user_id'     => $teknisi->user_id,
                'laporan_id'  => $laporan->id,
                'pesan'       => "Tugas baru {$laporan->kode_laporan}, jadwal {$tglNotif} {$jamNotif}",
                'tanggal'     => now(),
                'status_baca' => false,
            ]);

            // Notifikasi website untuk penghuni pelapor (Bagian 6.3)
            if ($laporan->penghuni?->user_id) {
                Notifikasi::create([
                    'user_id'     => $laporan->penghuni->user_id,
                    'laporan_id'  => $laporan->id,
                    'pesan'       => "Laporan {$laporan->kode_laporan} ditugaskan ke {$teknisi->user->nama}",
                    'tanggal'     => now(),
                    'status_baca' => false,
                ]);
            }
        });

        return back()->with('sukses', "Teknisi {$teknisi->user->nama} berhasil ditugaskan untuk laporan {$laporan->kode_laporan}.");
    }
}
