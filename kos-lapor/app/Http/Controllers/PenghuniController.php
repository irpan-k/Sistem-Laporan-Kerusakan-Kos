<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenghuniController extends Controller
{
    /**
     * Tampilkan data penghuni (Halaman 12, Bagian 10.4).
     */
    public function index(Request $request)
    {
        $query = Penghuni::with(['user', 'kamar'])->withCount('laporan');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('user', function ($u) use ($q) {
                    $u->where('nama', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('no_hp', 'like', "%{$q}%");
                })->orWhereHas('kamar', function ($k) use ($q) {
                    $k->where('nomor_kamar', 'like', "%{$q}%")
                        ->orWhere('gedung', 'like', "%{$q}%");
                });
            });
        }

        $penghuni = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.penghuni.index', compact('penghuni'));
    }

    /**
     * Formulir tambah penghuni baru.
     */
    public function create()
    {
        $kamarTersedia = Kamar::where('status_kamar', 'Kosong')
            ->orderBy('gedung', 'asc')
            ->orderBy('nomor_kamar', 'asc')
            ->get();

        return view('admin.penghuni.create', compact('kamarTersedia'));
    }

    /**
     * Simpan data penghuni baru dan ubah status kamar jadi Huni dalam satu transaksi (Bagian 6.4, 6.8 & 11).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email',
            'no_hp'    => 'required|numeric|digits_between:9,15',
            'kamar_id' => 'required|exists:kamar,id',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama.required'        => 'Nama lengkap penghuni wajib diisi.',
            'email.required'       => 'Alamat email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'email.unique'         => 'Alamat email sudah terdaftar.',
            'no_hp.required'       => 'Nomor HP wajib diisi.',
            'no_hp.numeric'        => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.digits_between' => 'Nomor HP harus antara 9 sampai 15 digit.',
            'kamar_id.required'    => 'Nomor kamar wajib dipilih.',
            'kamar_id.exists'      => 'Kamar yang dipilih tidak valid.',
            'password.required'    => 'Password akun penghuni wajib diisi.',
            'password.min'         => 'Password minimal 8 karakter.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
        ]);

        $kamar = Kamar::findOrFail($validated['kamar_id']);

        if ($kamar->status_kamar !== 'Kosong') {
            return back()->withErrors(['kamar_id' => 'Nomor kamar tidak tersedia atau sudah dihuni.'])->withInput();
        }

        DB::transaction(function () use ($validated, $kamar) {
            // 1. Buat akun users dengan role penghuni
            $user = User::create([
                'nama'     => trim($validated['nama']),
                'email'    => strtolower(trim($validated['email'])),
                'no_hp'    => $validated['no_hp'],
                'password' => Hash::make($validated['password']),
                'role'     => 'penghuni',
            ]);

            // 2. Buat data penghuni
            Penghuni::create([
                'user_id'  => $user->id,
                'kamar_id' => $kamar->id,
            ]);

            // 3. Ubah status kamar menjadi Huni (Bagian 6.4)
            $kamar->update(['status_kamar' => 'Huni']);
        });

        return redirect()->route('admin.penghuni.index')
            ->with('sukses', "Penghuni '{$validated['nama']}' berhasil didaftarkan di kamar {$kamar->nomor_kamar}.");
    }

    /**
     * Formulir edit data penghuni.
     */
    public function edit(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kamar']);

        // Pilihan kamar: kamar Kosong ditambah kamar penghuni saat ini
        $kamarPilihan = Kamar::where('status_kamar', 'Kosong')
            ->orWhere('id', $penghuni->kamar_id)
            ->orderBy('gedung', 'asc')
            ->orderBy('nomor_kamar', 'asc')
            ->get();

        return view('admin.penghuni.edit', compact('penghuni', 'kamarPilihan'));
    }

    /**
     * Perbarui data penghuni dan perpindahan kamar jika ada.
     */
    public function update(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email,' . $penghuni->user_id,
            'no_hp'    => 'required|numeric|digits_between:9,15',
            'kamar_id' => 'required|exists:kamar,id',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'nama.required'        => 'Nama lengkap penghuni wajib diisi.',
            'email.required'       => 'Alamat email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'email.unique'         => 'Alamat email sudah terdaftar.',
            'no_hp.required'       => 'Nomor HP wajib diisi.',
            'no_hp.numeric'        => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.digits_between' => 'Nomor HP harus antara 9 sampai 15 digit.',
            'kamar_id.required'    => 'Nomor kamar wajib dipilih.',
            'password.min'         => 'Password baru minimal 8 karakter.',
            'password.confirmed'   => 'Konfirmasi password baru tidak cocok.',
        ]);

        $kamarBaru = Kamar::findOrFail($validated['kamar_id']);

        // Jika pindah kamar, pastikan kamar baru berstatus Kosong
        if ($penghuni->kamar_id != $kamarBaru->id && $kamarBaru->status_kamar !== 'Kosong') {
            return back()->withErrors(['kamar_id' => 'Kamar tujuan sudah dihuni atau tidak tersedia.'])->withInput();
        }

        DB::transaction(function () use ($validated, $penghuni, $kamarBaru) {
            $userData = [
                'nama'  => trim($validated['nama']),
                'email' => strtolower(trim($validated['email'])),
                'no_hp' => $validated['no_hp'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $penghuni->user->update($userData);

            // Jika berganti kamar
            if ($penghuni->kamar_id != $kamarBaru->id) {
                // Kamar lama menjadi Kosong
                if ($penghuni->kamar) {
                    $penghuni->kamar->update(['status_kamar' => 'Kosong']);
                }
                // Kamar baru menjadi Huni
                $kamarBaru->update(['status_kamar' => 'Huni']);
                $penghuni->update(['kamar_id' => $kamarBaru->id]);
            }
        });

        return redirect()->route('admin.penghuni.index')
            ->with('sukses', "Data penghuni '{$validated['nama']}' berhasil diperbarui.");
    }

    /**
     * Hapus penghuni (Aturan hapus Bagian 6.8).
     */
    public function destroy(Penghuni $penghuni)
    {
        // Aturan Bagian 6.8: Ditolak bila penghuni punya laporan (pesan "Penghuni masih memiliki laporan.")
        if ($penghuni->laporan()->exists()) {
            return back()->with('gagal', 'Penghuni masih memiliki laporan.');
        }

        DB::transaction(function () use ($penghuni) {
            $kamar = $penghuni->kamar;
            $user = $penghuni->user;

            $penghuni->delete();

            if ($user) {
                $user->delete();
            }

            // Ubah kamar menjadi Kosong (Bagian 6.8)
            if ($kamar) {
                $kamar->update(['status_kamar' => 'Kosong']);
            }
        });

        return redirect()->route('admin.penghuni.index')
            ->with('sukses', 'Penghuni berhasil dihapus.');
    }

    /**
     * Lihat informasi kamar penghuni (Halaman 12, Bagian 10.4).
     */
    public function kamar(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kamar']);
        return view('admin.penghuni.kamar', compact('penghuni'));
    }
}
