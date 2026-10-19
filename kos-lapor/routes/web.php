<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes - KOS Sistem Laporan
|--------------------------------------------------------------------------
| Sesuai SPEC.md Bagian 8.1 (Rute Publik)
*/

// 1. Landing Page (Beranda)
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// 2. Login
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');

// 3. Registrasi Penghuni
Route::get('/registrasi', [AuthController::class, 'formRegistrasi'])->name('registrasi');

// Route Logout sementara (akan difungsikan penuh di Tahap 4)
Route::post('/logout', function () {
    return redirect('/login')->with('sukses', 'Anda telah berhasil keluar dari akun.');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Route Percobaan / Demo (Tahap 2 & Pengujian Komponen)
|--------------------------------------------------------------------------
*/
Route::prefix('demo')->group(function () {
    Route::get('/penghuni', function () {
        return view('demo.peran', [
            'peran' => 'penghuni',
            'nama'  => 'Jian (Penghuni A-101)'
        ]);
    });

    Route::get('/admin', function () {
        return view('demo.peran', [
            'peran' => 'admin',
            'nama'  => 'Admin Kos'
        ]);
    });

    Route::get('/teknisi', function () {
        return view('demo.peran', [
            'peran' => 'teknisi',
            'nama'  => 'Agus (Teknisi Listrik/AC)'
        ]);
    });

    Route::get('/tamu', function () {
        return view('demo.tamu');
    });

    Route::get('/403', function () {
        return response()->view('errors.403', [], 403);
    });

    Route::get('/404', function () {
        return response()->view('errors.404', [], 404);
    });
});
