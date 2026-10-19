<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan Formulir Login (SPEC.md Bagian 8.1 & 10.4 Halaman 2)
     */
    public function formLogin()
    {
        // Jika sudah login, langsung alihkan ke dashboard masing-masing
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    /**
     * Memproses Login Pengguna (SPEC.md Bagian 6.5)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = $request->only('email', 'password');

        // Mencoba login (Auth::attempt)
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $user = Auth::user();

        // Aturan 6.5: Teknisi berstatus Nonaktif TIDAK BOLEH login
        if ($user->role === 'teknisi') {
            $teknisi = $user->teknisi;
            if (! $teknisi || $teknisi->status_teknisi === 'Nonaktif') {
                Auth::logout();

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun tidak aktif. Hubungi admin.']);
            }
        }

        // Regenerasi sesi untuk keamanan (SPEC.md Bagian 12)
        $request->session()->regenerate();

        // Alihkan ke dashboard sesuai peran
        return redirect()->intended('/dashboard');
    }

    /**
     * Menampilkan Formulir Registrasi Penghuni (SPEC.md Bagian 8.1 & 10.4 Halaman 3)
     */
    public function formRegistrasi()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        // Mengambil kamar yang berstatus Kosong
        $kamarKosong = Kamar::where('status_kamar', 'Kosong')->orderBy('nomor_kamar')->get();

        return view('auth.registrasi', compact('kamarKosong'));
    }

    /**
     * Memproses Registrasi Penghuni (SPEC.md Bagian 6.4 & 11)
     */
    public function registrasi(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama'         => 'required|string|max:100',
            'email'        => 'required|email|max:150|unique:users,email',
            'no_hp'        => 'required|regex:/^[0-9]+$/|min:9|max:15',
            'nomor_kamar'  => 'required|string',
            'password'     => 'required|string|min:8|confirmed',
        ], [
            'nama.required'         => 'Nama wajib diisi.',
            'nama.max'              => 'Nama maksimal 100 karakter.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah terdaftar.',
            'no_hp.required'        => 'Nomor HP wajib diisi.',
            'no_hp.regex'           => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.min'             => 'Nomor HP minimal 9 digit.',
            'no_hp.max'             => 'Nomor HP maksimal 15 digit.',
            'nomor_kamar.required'  => 'Nomor kamar wajib dipilih.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        // 2. Validasi Ketersediaan Kamar (wajib ada & berstatus Kosong)
        $kamar = Kamar::where('nomor_kamar', $request->nomor_kamar)->first();

        if (! $kamar || $kamar->status_kamar !== 'Kosong') {
            return back()
                ->withInput()
                ->withErrors(['nomor_kamar' => 'Nomor kamar tidak tersedia.']);
        }

        // 3. Simpan dalam Satu Transaksi Database
        DB::transaction(function () use ($request, $kamar) {
            // Buat akun pengguna
            $user = User::create([
                'nama'     => $request->nama,
                'email'    => $request->email,
                'no_hp'    => $request->no_hp,
                'password' => Hash::make($request->password),
                'role'     => 'penghuni',
            ]);

            // Buat data penghuni
            Penghuni::create([
                'user_id'  => $user->id,
                'kamar_id' => $kamar->id,
            ]);

            // Ubah status kamar menjadi Huni
            $kamar->update([
                'status_kamar' => 'Huni',
            ]);
        });

        // 4. Arahkan ke Login dengan pesan berhasil
        return redirect()->route('login')->with('sukses', 'Registrasi berhasil. Silakan login.');
    }

    /**
     * Memproses Logout Pengguna (SPEC.md Bagian 8.1 & 12)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
