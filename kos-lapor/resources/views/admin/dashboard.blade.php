@extends('layouts.app')

@section('title', 'Dashboard Admin | KOS Sistem Laporan')
@section('judul_halaman', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="kos-card p-4">
            <h2 class="h4 mb-2" style="color: var(--teks-judul); font-weight: 700;">
                Halo, {{ auth()->user()->nama }} (Admin)
            </h2>
            <p class="text-muted mb-0">
                Selamat datang di panel pengelola kos. Anda memiliki akses penuh ke manajemen laporan, penghuni, kamar, teknisi, dan analitik.
            </p>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3 col-sm-6">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Laporan Masuk</div>
            <p class="small text-muted mb-3">Verifikasi dan jadwalkan penugasan teknisi untuk laporan penghuni.</p>
            <a href="{{ url('/admin/laporan') }}" class="btn btn-primary btn-sm">
                Buka Laporan
            </a>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Data Penghuni</div>
            <p class="small text-muted mb-3">Kelola penghuni kamar dan data kontak penghuni kos.</p>
            <a href="{{ url('/admin/penghuni') }}" class="btn btn-secondary btn-sm">
                Kelola Penghuni
            </a>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Kamar / Unit</div>
            <p class="small text-muted mb-3">Pantau status keterisian kamar: Kosong, Huni, atau Maintenance.</p>
            <a href="{{ url('/admin/kamar') }}" class="btn btn-secondary btn-sm">
                Kelola Kamar
            </a>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Analitik</div>
            <p class="small text-muted mb-3">Lihat grafik statistik kerusakan dan performa penanganan.</p>
            <a href="{{ url('/admin/analitik') }}" class="btn btn-secondary btn-sm">
                Lihat Analitik
            </a>
        </div>
    </div>
</div>
@endsection
