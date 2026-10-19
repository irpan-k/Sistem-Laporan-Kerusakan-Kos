@extends('layouts.app')

@section('title', 'Dashboard Penghuni | KOS Sistem Laporan')
@section('judul_halaman', 'Dashboard Penghuni')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="kos-card p-4">
            <h2 class="h4 mb-2" style="color: var(--teks-judul); font-weight: 700;">
                Halo, {{ auth()->user()->nama }}
            </h2>
            <p class="text-muted mb-0">
                Selamat datang di portal pelaporan fasilitas kos Anda. Anda berhasil masuk sebagai <strong>Penghuni</strong>.
            </p>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Buat Laporan Baru</div>
            <p class="small text-muted mb-3">Ada fasilitas yang rusak di kamar Anda? Segera laporkan agar segera ditangani.</p>
            <a href="{{ url('/penghuni/laporan/buat') }}" class="btn btn-primary btn-sm">
                + Buat Laporan Kerusakan
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Laporan Saya</div>
            <p class="small text-muted mb-3">Lihat dan pantau status pengerjaan seluruh laporan fasilitas Anda.</p>
            <a href="{{ url('/penghuni/laporan') }}" class="btn btn-secondary btn-sm">
                Lihat Laporan
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kos-card h-100 p-3 text-center">
            <div class="h5 fw-bold" style="color: var(--teks-judul);">Profil Saya</div>
            <p class="small text-muted mb-3">Periksa atau perbarui informasi kontak dan nomor telepon Anda.</p>
            <a href="{{ url('/penghuni/profil') }}" class="btn btn-secondary btn-sm">
                Buka Profil
            </a>
        </div>
    </div>
</div>
@endsection
