@extends('layouts.app')

@section('title', 'Dashboard Teknisi | KOS Sistem Laporan')
@section('judul_halaman', 'Dashboard Teknisi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="kos-card p-4">
            <h2 class="h4 mb-2" style="color: var(--teks-judul); font-weight: 700;">
                Halo, {{ auth()->user()->nama }} (Teknisi)
            </h2>
            <p class="text-muted mb-0">
                Selamat datang di panel teknisi. Anda dapat memeriksa daftar tugas perbaikan fasilitas yang dijadwalkan untuk Anda.
            </p>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Tugas Saya</div>
            <p class="small text-muted mb-3">Lihat tugas perbaikan aktif yang memerlukan penanganan Anda.</p>
            <a href="{{ url('/teknisi/tugas') }}" class="btn btn-primary btn-sm">
                Buka Daftar Tugas
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Riwayat Tugas</div>
            <p class="small text-muted mb-3">Daftar seluruh pekerjaan perbaikan yang telah selesai Anda tangani.</p>
            <a href="{{ url('/teknisi/riwayat') }}" class="btn btn-secondary btn-sm">
                Lihat Riwayat
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Profil Teknisi</div>
            <p class="small text-muted mb-3">Periksa status keaktifan dan informasi akun teknisi Anda.</p>
            <a href="{{ url('/teknisi/profil') }}" class="btn btn-secondary btn-sm">
                Buka Profil
            </a>
        </div>
    </div>
</div>
@endsection
