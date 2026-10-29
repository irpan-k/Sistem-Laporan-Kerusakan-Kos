<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeknisiController extends Controller
{
    /**
     * Tampilkan data teknisi (Halaman 17, Bagian 10.4).
     */
    public function index(Request $request)
    {
        $query = Teknisi::with('user')->withCount('penugasan');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('keahlian', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('nama', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('no_hp', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('status_teknisi')) {
            $query->where('status_teknisi', $request->status_teknisi);
        }

        $teknisi = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.teknisi.index', compact('teknisi'));
    }

    /**
     * Formulir tambah teknisi baru.
     */
    public function create()
    {
        return view('admin.teknisi.create');
    }

    /**
     * Simpan data teknisi baru beserta akun user dalam satu transaksi (Bagian 4.2 & Bagian 11).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:100',
            'email'          => 'required|email|max:150|unique:users,email',
            'no_hp'          => 'required|numeric|digits_between:9,15',
            'keahlian'       => 'required|string|max:100',
            'status_teknisi' => 'required|in:Aktif,Nonaktif',
            'password'       => 'required|string|min:8|confirmed',
        ], [
            'nama.required'          => 'Nama lengkap teknisi wajib diisi.',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Alamat email sudah terdaftar.',
            'no_hp.required'         => 'Nomor HP wajib diisi.',
            'no_hp.numeric'          => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.digits_between'   => 'Nomor HP harus antara 9 sampai 15 digit.',
            'keahlian.required'      => 'Keahlian teknisi wajib diisi.',
            'status_teknisi.required'=> 'Status teknisi wajib dipilih.',
            'password.required'      => 'Password akun teknisi wajib diisi.',
            'password.min'           => 'Password minimal 8 karakter.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok.',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Buat akun users dengan role teknisi
            $user = User::create([
                'nama'     => trim($validated['nama']),
                'email'    => strtolower(trim($validated['email'])),
                'no_hp'    => $validated['no_hp'],
                'password' => Hash::make($validated['password']),
                'role'     => 'teknisi',
            ]);

            // 2. Buat profil teknisi
            Teknisi::create([
                'user_id'        => $user->id,
                'keahlian'       => trim($validated['keahlian']),
                'status_teknisi' => $validated['status_teknisi'],
            ]);
        });

        return redirect()->route('admin.teknisi.index')
            ->with('sukses', "Teknisi '{$validated['nama']}' berhasil didaftarkan dan dapat login ke sistem.");
    }

    /**
     * Formulir edit teknisi.
     */
    public function edit(Teknisi $teknisi)
    {
        $teknisi->load('user');
        return view('admin.teknisi.edit', compact('teknisi'));
    }

    /**
     * Perbarui data teknisi dan akun usernya dalam satu transaksi.
     */
    public function update(Request $request, Teknisi $teknisi)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:100',
            'email'          => 'required|email|max:150|unique:users,email,' . $teknisi->user_id,
            'no_hp'          => 'required|numeric|digits_between:9,15',
            'keahlian'       => 'required|string|max:100',
            'status_teknisi' => 'required|in:Aktif,Nonaktif',
            'password'       => 'nullable|string|min:8|confirmed',
        ], [
            'nama.required'          => 'Nama lengkap teknisi wajib diisi.',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Alamat email sudah terdaftar.',
            'no_hp.required'         => 'Nomor HP wajib diisi.',
            'no_hp.numeric'          => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.digits_between'   => 'Nomor HP harus antara 9 sampai 15 digit.',
            'keahlian.required'      => 'Keahlian teknisi wajib diisi.',
            'status_teknisi.required'=> 'Status teknisi wajib dipilih.',
            'password.min'           => 'Password baru minimal 8 karakter.',
            'password.confirmed'     => 'Konfirmasi password baru tidak cocok.',
        ]);

        DB::transaction(function () use ($validated, $teknisi) {
            $userData = [
                'nama'  => trim($validated['nama']),
                'email' => strtolower(trim($validated['email'])),
                'no_hp' => $validated['no_hp'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $teknisi->user->update($userData);

            $teknisi->update([
                'keahlian'       => trim($validated['keahlian']),
                'status_teknisi' => $validated['status_teknisi'],
            ]);
        });

        return redirect()->route('admin.teknisi.index')
            ->with('sukses', "Data teknisi '{$validated['nama']}' berhasil diperbarui.");
    }
}
