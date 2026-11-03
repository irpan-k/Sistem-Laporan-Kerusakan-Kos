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
    Route::get('/laporan/buat', [\App\Http\Controllers\LaporanController::class, 'buat'])->name('laporan.buat');
    Route::post('/laporan', [\App\Http\Controllers\LaporanController::class, 'simpan'])->name('laporan.simpan');
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'indexPenghuni'])->name('laporan.index');
    Route::get('/laporan/{laporan}', [\App\Http\Controllers\LaporanController::class, 'showPenghuni'])->name('laporan.show');
    Route::get('/riwayat', [\App\Http\Controllers\LaporanController::class, 'riwayatPenghuni'])->name('riwayat');
    Route::post('/laporan/{laporan}/feedback', [\App\Http\Controllers\FeedbackController::class, 'simpan'])->name('laporan.feedback');

    // Profil Penghuni (SPEC.md Bagian 8.2 & 10.4 Halaman 10)
    Route::get('/profil', [\App\Http\Controllers\ProfilController::class, 'penghuni'])->name('profil');
    Route::post('/profil', [\App\Http\Controllers\ProfilController::class, 'updatePenghuni'])->name('profil.update');
});

// =========================================================================
// 8.3 Admin (Prefix /admin, Middleware: auth, role:admin)
// =========================================================================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'indexAdmin'])->name('laporan.index');
    Route::get('/laporan/{laporan}', [\App\Http\Controllers\LaporanController::class, 'showAdmin'])->name('laporan.show');
    Route::post('/laporan/{laporan}/verifikasi', [\App\Http\Controllers\LaporanController::class, 'verifikasi'])->name('laporan.verifikasi');
    Route::post('/laporan/{laporan}/tolak', [\App\Http\Controllers\LaporanController::class, 'tolak'])->name('laporan.tolak');
    Route::post('/laporan/{laporan}/prioritas', [\App\Http\Controllers\LaporanController::class, 'prioritas'])->name('laporan.prioritas');
    Route::post('/laporan/{laporan}/status', [\App\Http\Controllers\LaporanController::class, 'ubahStatus'])->name('laporan.status');
    Route::post('/laporan/{laporan}/tugaskan', [\App\Http\Controllers\LaporanController::class, 'tugaskan'])->name('laporan.tugaskan');

    // CRUD Kategori Kerusakan (tanpa show)
    Route::resource('kategori', \App\Http\Controllers\KategoriController::class)->except(['show']);

    // CRUD Kamar / Unit
    Route::resource('kamar', \App\Http\Controllers\KamarController::class)->except(['show']);

    // CRUD Teknisi (tanpa destroy dan tanpa show)
    Route::resource('teknisi', \App\Http\Controllers\TeknisiController::class)->except(['show', 'destroy']);

    // CRUD Penghuni + lihat kamar penghuni
    Route::get('/penghuni/{penghuni}/kamar', [\App\Http\Controllers\PenghuniController::class, 'kamar'])->name('penghuni.kamar');
    Route::resource('penghuni', \App\Http\Controllers\PenghuniController::class)->except(['show']);

    // 8.3 Analitik & Profil Admin (SPEC.md Bagian 8.3, 10.4 Halaman 18 & 24)
    Route::get('/analitik', [\App\Http\Controllers\AnalitikController::class, 'index'])->name('analitik');
    Route::get('/profil', [\App\Http\Controllers\ProfilController::class, 'admin'])->name('profil');
    Route::post('/profil', [\App\Http\Controllers\ProfilController::class, 'updateAdmin'])->name('profil.update');
});

// =========================================================================
// 8.4 Teknisi (Prefix /teknisi, Middleware: auth, role:teknisi)
// =========================================================================
Route::prefix('teknisi')->middleware(['auth', 'role:teknisi'])->name('teknisi.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'teknisi'])->name('dashboard');
    Route::get('/tugas', [\App\Http\Controllers\PerbaikanController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/{laporan}', [\App\Http\Controllers\PerbaikanController::class, 'show'])->name('tugas.show');
    Route::post('/tugas/{laporan}/mulai', [\App\Http\Controllers\PerbaikanController::class, 'mulai'])->name('tugas.mulai');
    Route::get('/tugas/{laporan}/pekerjaan', [\App\Http\Controllers\PerbaikanController::class, 'pekerjaan'])->name('tugas.pekerjaan');
    Route::post('/tugas/{laporan}/catatan', [\App\Http\Controllers\PerbaikanController::class, 'simpanCatatan'])->name('tugas.catatan');
    Route::post('/tugas/{laporan}/selesai', [\App\Http\Controllers\PerbaikanController::class, 'selesai'])->name('tugas.selesai');
    Route::get('/riwayat', [\App\Http\Controllers\PerbaikanController::class, 'riwayat'])->name('riwayat');

    // Profil Teknisi (SPEC.md Bagian 8.4 & 10.4 Halaman 24)
    Route::get('/profil', [\App\Http\Controllers\ProfilController::class, 'teknisi'])->name('profil');
    Route::post('/profil', [\App\Http\Controllers\ProfilController::class, 'updateTeknisi'])->name('profil.update');
});

// =========================================================================
// 8.5 Notifikasi (Semua peran yang login)
// =========================================================================
Route::post('/notifikasi/{notifikasi}/baca', [\App\Http\Controllers\NotifikasiController::class, 'baca'])
    ->name('notifikasi.baca')
    ->middleware('auth');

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
