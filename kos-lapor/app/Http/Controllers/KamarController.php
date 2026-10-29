<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    /**
     * Tampilkan daftar kamar / unit (Halaman 13, Bagian 10.4).
     */
    public function index(Request $request)
    {
        $query = Kamar::with('penghuni.user')->withCount('laporan');

        // Pencarian nomor kamar atau gedung
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nomor_kamar', 'like', "%{$q}%")
                    ->orWhere('gedung', 'like', "%{$q}%");
            });
        }

        // Filter status kamar
        if ($request->filled('status_kamar')) {
            $query->where('status_kamar', $request->status_kamar);
        }

        $kamar = $query->orderBy('gedung', 'asc')
            ->orderBy('lantai', 'asc')
            ->orderBy('nomor_kamar', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kamar.index', compact('kamar'));
    }

    /**
     * Formulir tambah kamar baru.
     */
    public function create()
    {
        return view('admin.kamar.create');
    }

    /**
     * Simpan data kamar baru (Bagian 11).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar'  => 'required|string|max:20|unique:kamar,nomor_kamar',
            'gedung'       => 'required|string|max:10',
            'lantai'       => 'required|integer|min:1|max:50',
            'tipe_kamar'   => 'required|string|max:30',
            'status_kamar' => 'required|in:Kosong,Huni,Maintenance',
        ], [
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'nomor_kamar.unique'   => 'Nomor kamar sudah terdaftar.',
            'gedung.required'      => 'Nama gedung wajib diisi.',
            'lantai.required'      => 'Nomor lantai wajib diisi.',
            'lantai.integer'       => 'Nomor lantai harus berupa angka.',
            'tipe_kamar.required'  => 'Tipe kamar wajib diisi.',
            'status_kamar.required'=> 'Status kamar wajib dipilih.',
            'status_kamar.in'      => 'Status kamar harus Kosong, Huni, atau Maintenance.',
        ]);

        $kamar = Kamar::create($validated);

        return redirect()->route('admin.kamar.index')
            ->with('sukses', "Kamar {$kamar->nomor_kamar} berhasil ditambahkan.");
    }

    /**
     * Formulir edit kamar.
     */
    public function edit(Kamar $kamar)
    {
        $kamar->load('penghuni.user');
        return view('admin.kamar.edit', compact('kamar'));
    }

    /**
     * Perbarui data kamar.
     */
    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nomor_kamar'  => 'required|string|max:20|unique:kamar,nomor_kamar,' . $kamar->id,
            'gedung'       => 'required|string|max:10',
            'lantai'       => 'required|integer|min:1|max:50',
            'tipe_kamar'   => 'required|string|max:30',
            'status_kamar' => 'required|in:Kosong,Huni,Maintenance',
        ], [
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'nomor_kamar.unique'   => 'Nomor kamar sudah terdaftar.',
            'gedung.required'      => 'Nama gedung wajib diisi.',
            'lantai.required'      => 'Nomor lantai wajib diisi.',
            'lantai.integer'       => 'Nomor lantai harus berupa angka.',
            'tipe_kamar.required'  => 'Tipe kamar wajib diisi.',
            'status_kamar.required'=> 'Status kamar wajib dipilih.',
            'status_kamar.in'      => 'Status kamar harus Kosong, Huni, atau Maintenance.',
        ]);

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')
            ->with('sukses', "Data kamar {$kamar->nomor_kamar} berhasil diperbarui.");
    }

    /**
     * Hapus kamar (Aturan hapus Bagian 6.8).
     */
    public function destroy(Kamar $kamar)
    {
        // Hapus kamar: ditolak bila masih dipakai penghuni atau laporan (Bagian 6.8)
        if ($kamar->penghuni()->exists() && $kamar->laporan()->exists()) {
            return back()->with('gagal', "Kamar {$kamar->nomor_kamar} tidak dapat dihapus karena masih berpenghuni dan memiliki riwayat laporan kerusakan.");
        }

        if ($kamar->penghuni()->exists()) {
            return back()->with('gagal', "Kamar {$kamar->nomor_kamar} tidak dapat dihapus karena masih berpenghuni.");
        }

        if ($kamar->laporan()->exists()) {
            return back()->with('gagal', "Kamar {$kamar->nomor_kamar} tidak dapat dihapus karena masih memiliki riwayat laporan kerusakan.");
        }

        $nomor = $kamar->nomor_kamar;
        $kamar->delete();

        return redirect()->route('admin.kamar.index')
            ->with('sukses', "Kamar {$nomor} berhasil dihapus.");
    }
}
