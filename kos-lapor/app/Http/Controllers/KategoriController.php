<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Tampilkan daftar kategori kerusakan (Halaman 14, Bagian 10.4).
     */
    public function index()
    {
        $kategori = Kategori::withCount('laporan')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    /**
     * Simpan kategori kerusakan baru (Bagian 11).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:60|unique:kategori,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 60 karakter.',
            'nama_kategori.unique'   => 'Nama kategori tersebut sudah ada.',
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', "Kategori '{$kategori->nama_kategori}' berhasil ditambahkan.");
    }

    /**
     * Perbarui nama kategori kerusakan.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:60|unique:kategori,nama_kategori,' . $kategori->id,
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 60 karakter.',
            'nama_kategori.unique'   => 'Nama kategori tersebut sudah digunakan.',
        ]);

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Nama kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori kerusakan (Aturan hapus Bagian 6.8).
     */
    public function destroy(Kategori $kategori)
    {
        // Hapus kategori: ditolak bila masih dipakai laporan (Bagian 6.8)
        if ($kategori->laporan()->exists()) {
            return back()->with('gagal', 'Kategori tidak dapat dihapus karena masih digunakan oleh laporan kerusakan.');
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('sukses', "Kategori '{$nama}' berhasil dihapus.");
    }
}
