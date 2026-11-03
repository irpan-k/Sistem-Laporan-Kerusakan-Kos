<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfilController extends Controller
{
    /**
     * Halaman Profil Penghuni (SPEC.md Bagian 8.2 & 10.4 Halaman 10)
     */
    public function penghuni()
    {
        $user = Auth::user()->load('penghuni.kamar');
        return view('penghuni.profil', compact('user'));
    }

    /**
     * Simpan pembaruan profil penghuni
     */
    public function updatePenghuni(Request $request)
    {
        $this->updateProfilUser($request);

        return redirect()->route('penghuni.profil')
            ->with('sukses', 'Profil berhasil diperbarui.');
    }

    /**
     * Halaman Profil Admin (SPEC.md Bagian 8.3 & 10.4 Halaman 24)
     */
    public function admin()
    {
        $user = Auth::user();
        return view('admin.profil', compact('user'));
    }

    /**
     * Simpan pembaruan profil admin
     */
    public function updateAdmin(Request $request)
    {
        $this->updateProfilUser($request);

        return redirect()->route('admin.profil')
            ->with('sukses', 'Profil berhasil diperbarui.');
    }

    /**
     * Halaman Profil Teknisi (SPEC.md Bagian 8.4 & 10.4 Halaman 24)
     */
    public function teknisi()
    {
        $user = Auth::user()->load('teknisi');
        return view('teknisi.profil', compact('user'));
    }

    /**
     * Simpan pembaruan profil teknisi
     */
    public function updateTeknisi(Request $request)
    {
        $this->updateProfilUser($request);

        return redirect()->route('teknisi.profil')
            ->with('sukses', 'Profil berhasil diperbarui.');
    }

    /**
     * Logika validasi dan penyimpanan data profil bersama (Bagian 11 & 6.9)
     */
    private function updateProfilUser(Request $request): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'nama'                  => 'required|string|max:100',
            'no_hp'                 => 'required|regex:/^[0-9]{9,15}$/',
            'password_lama'         => 'nullable|required_with:password_baru',
            'password_baru'         => 'nullable|string|min:8|confirmed',
            'foto'                  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama.required'               => 'Nama lengkap wajib diisi.',
            'nama.max'                    => 'Nama lengkap maksimal 100 karakter.',
            'no_hp.required'              => 'Nomor HP wajib diisi.',
            'no_hp.regex'                 => 'Nomor HP hanya boleh berisi angka (9 sampai 15 digit).',
            'password_lama.required_with' => 'Password lama wajib diisi jika Anda ingin mengganti password.',
            'password_baru.min'           => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed'     => 'Konfirmasi password baru tidak cocok.',
            'foto.image'                  => 'File foto profil harus berupa gambar.',
            'foto.mimes'                  => 'Format foto profil harus berupa JPG, JPEG, atau PNG.',
            'foto.max'                    => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        // Cek kecocokan password lama bila password baru diisi
        if ($request->filled('password_baru')) {
            if (! Hash::check($request->password_lama, $user->password)) {
                throw ValidationException::withMessages([
                    'password_lama' => 'Password lama yang Anda masukkan tidak sesuai.',
                ]);
            }
            $user->password = Hash::make($request->password_baru);
        }

        $user->nama  = $request->nama;
        $user->no_hp = $request->no_hp;

        // Penanganan unggahan foto profil (Bagian 6.9)
        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('profil', 'public');
        }

        $user->save();
    }
}

