<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - KOS Sistem Laporan
|--------------------------------------------------------------------------
| Sesuai SPEC.md Bagian 8
*/

// =========================================================================
// 8.1 Publik
// =========================================================================
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/registrasi', [AuthController::class, 'formRegistrasi'])->name('registrasi');
    Route::post('/registrasi', [AuthController::class, 'registrasi'])->name('registrasi.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Pengalihan umum /dashboard sesuai peran yang login
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// =========================================================================
// 8.2 Penghuni (Prefix /penghuni, Middleware: auth, role:penghuni)
// =========================================================================
Route::prefix('penghuni')->middleware(['auth', 'role:penghuni'])->name('penghuni.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'penghuni'])->name('dashboard');
});

// =========================================================================
// 8.3 Admin (Prefix /admin, Middleware: auth, role:admin)
// =========================================================================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
});

// =========================================================================
// 8.4 Teknisi (Prefix /teknisi, Middleware: auth, role:teknisi)
// =========================================================================
Route::prefix('teknisi')->middleware(['auth', 'role:teknisi'])->name('teknisi.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'teknisi'])->name('dashboard');
});

// =========================================================================
// Rute Percobaan / Demo Tahap 2 & Halaman Galat
// =========================================================================
Route::prefix('demo')->group(function () {
    Route::get('/penghuni', fn () => view('demo.peran', ['peran' => 'penghuni', 'nama' => 'Jian (Penghuni A-101)']));
    Route::get('/admin', fn () => view('demo.peran', ['peran' => 'admin', 'nama' => 'Admin Kos']));
    Route::get('/teknisi', fn () => view('demo.peran', ['peran' => 'teknisi', 'nama' => 'Agus (Teknisi Listrik/AC)']));
    Route::get('/tamu', fn () => view('demo.tamu'));
    Route::get('/403', fn () => response()->view('errors.403', [], 403));
    Route::get('/404', fn () => response()->view('errors.404', [], 404));
});
