<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Menampilkan Halaman Login (SPEC.md Bagian 10.4 Halaman 2)
     */
    public function formLogin()
    {
        return view('auth.login');
    }

    /**
     * Menampilkan Halaman Registrasi Penghuni (SPEC.md Bagian 10.4 Halaman 3)
     */
    public function formRegistrasi()
    {
        // Mengambil daftar kamar yang berstatus Kosong
        $kamarKosong = Kamar::where('status_kamar', 'Kosong')->orderBy('nomor_kamar')->get();

        return view('auth.registrasi', compact('kamarKosong'));
    }
}
