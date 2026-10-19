<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - KOS Sistem Laporan
|--------------------------------------------------------------------------
*/

// Halaman Beranda / Landing (diarahkan ke demo penghuni untuk pengujian Tahap 2)
Route::get('/', function () {
    return redirect('/demo/penghuni');
});

// Route Logout sementara agar modal logout bekerja tanpa error
Route::post('/logout', function () {
    return redirect('/demo/tamu')->with('sukses', 'Anda telah berhasil keluar dari akun (simulasi logout).');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Route Percobaan / Demo Tahap 2 (Memverifikasi Tema dan Sidebar Tiap Peran)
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
