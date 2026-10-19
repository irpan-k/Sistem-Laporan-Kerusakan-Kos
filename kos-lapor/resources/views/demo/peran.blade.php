@extends('layouts.app')

@section('title', 'Demo Tampilan ' . ucfirst($peran) . ' | KOS Sistem Laporan')
@section('judul_halaman', 'Demo Tampilan: ' . ucfirst($peran))

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="kos-card">
            <div class="kos-card-body">
                <h5 class="card-title mb-2" style="color: var(--teks-judul);">Pengalih Tampilan Demo (Tahap 2)</h5>
                <p class="text-muted small mb-3">Klik tombol di bawah untuk menguji variasi sidebar dan tema per peran:</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ url('/demo/penghuni') }}" class="btn {{ $peran === 'penghuni' ? 'btn-primary' : 'btn-secondary' }}">
                        Sidebar Penghuni
                    </a>
                    <a href="{{ url('/demo/admin') }}" class="btn {{ $peran === 'admin' ? 'btn-primary' : 'btn-secondary' }}">
                        Sidebar Admin
                    </a>
                    <a href="{{ url('/demo/teknisi') }}" class="btn {{ $peran === 'teknisi' ? 'btn-primary' : 'btn-secondary' }}">
                        Sidebar Teknisi
                    </a>
                    <a href="{{ url('/demo/tamu') }}" class="btn btn-secondary">
                        Layout Tamu (Tanpa Sidebar)
                    </a>
                    <a href="{{ url('/demo/403') }}" class="btn btn-outline-danger">
                        Halaman 403
                    </a>
                    <a href="{{ url('/demo/404') }}" class="btn btn-outline-secondary">
                        Halaman 404
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Ringkasan Metrik (Token Desain SPEC 10.1 & 10.2) -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Total Laporan</div>
            <div class="metric-value">12</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Menunggu Verifikasi</div>
            <div class="metric-value">3</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="metric-card highlight-tan">
            <div class="metric-label">Sedang Diproses</div>
            <div class="metric-value">5</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Selesai</div>
            <div class="metric-value">4</div>
        </div>
    </div>
</div>

<!-- Uji Komponen: Lencana Status & Prioritas -->
<div class="row mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="kos-card h-100">
            <div class="kos-card-header">
                Lencana Status (6 Status Persis SPEC.md)
            </div>
            <div class="kos-card-body d-flex flex-wrap gap-2">
                @include('partials.lencana-status', ['status' => 'Menunggu Verifikasi'])
                @include('partials.lencana-status', ['status' => 'Diverifikasi'])
                @include('partials.lencana-status', ['status' => 'Teknisi Ditugaskan'])
                @include('partials.lencana-status', ['status' => 'Sedang Diperbaiki'])
                @include('partials.lencana-status', ['status' => 'Selesai'])
                @include('partials.lencana-status', ['status' => 'Ditolak'])
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="kos-card h-100">
            <div class="kos-card-header">
                Lencana Prioritas (4 Prioritas Persis SPEC.md)
            </div>
            <div class="kos-card-body d-flex flex-wrap gap-2">
                @include('partials.lencana-prioritas', ['prioritas' => 'Darurat'])
                @include('partials.lencana-prioritas', ['prioritas' => 'Tinggi'])
                @include('partials.lencana-prioritas', ['prioritas' => 'Sedang'])
                @include('partials.lencana-prioritas', ['prioritas' => 'Rendah'])
            </div>
        </div>
    </div>
</div>

<!-- Uji Komponen: Ragam Tombol -->
<div class="row mb-4">
    <div class="col-12">
        <div class="kos-card">
            <div class="kos-card-header">Ragam Tombol Tema Cokelat-Krem</div>
            <div class="kos-card-body d-flex flex-wrap gap-2 align-items-center">
                <button type="button" class="btn btn-primary">Tombol Utama (Oranye)</button>
                <button type="button" class="btn btn-secondary">Tombol Sekunder (Krem-Cokelat)</button>
                <button type="button" class="btn btn-outline-primary">Tombol Outline Oranye</button>
                <button type="button" class="btn btn-aksen">Tombol Aksen (Tan)</button>
                <button type="button" class="btn btn-outline-danger">Tombol Bahaya (Merah Bata)</button>
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalLogout">Uji Modal Logout</button>
            </div>
        </div>
    </div>
</div>

<!-- Uji Tabel Desain Kustom -->
<div class="row">
    <div class="col-12">
        <div class="kos-card">
            <div class="kos-card-header d-flex justify-content-between align-items-center">
                <span>Contoh Tabel Laporan</span>
                <span class="badge bg-secondary">Demo Token Tabel</span>
            </div>
            <div class="table-responsive">
                <table class="table-kos">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Masalah</th>
                            <th>Kamar</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">KC-001</td>
                            <td>AC kamar tidak dingin</td>
                            <td>A-101</td>
                            <td>@include('partials.lencana-prioritas', ['prioritas' => 'Tinggi'])</td>
                            <td>@include('partials.lencana-status', ['status' => 'Sedang Diperbaiki'])</td>
                            <td><a href="#" class="text-decoration-none fw-semibold" style="color: var(--btn-utama);">Detail</a></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">KC-002</td>
                            <td>Kran wastafel bocor</td>
                            <td>A-102</td>
                            <td>@include('partials.lencana-prioritas', ['prioritas' => 'Sedang'])</td>
                            <td>@include('partials.lencana-status', ['status' => 'Teknisi Ditugaskan'])</td>
                            <td><a href="#" class="text-decoration-none fw-semibold" style="color: var(--btn-utama);">Detail</a></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">KC-003</td>
                            <td>Lampu utama mati total</td>
                            <td>B-201</td>
                            <td>@include('partials.lencana-prioritas', ['prioritas' => 'Rendah'])</td>
                            <td>@include('partials.lencana-status', ['status' => 'Menunggu Verifikasi'])</td>
                            <td><a href="#" class="text-decoration-none fw-semibold" style="color: var(--btn-utama);">Detail</a></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">KC-004</td>
                            <td>Korsleting stopkontak</td>
                            <td>B-202</td>
                            <td>@include('partials.lencana-prioritas', ['prioritas' => 'Darurat'])</td>
                            <td>@include('partials.lencana-status', ['status' => 'Selesai'])</td>
                            <td><a href="#" class="text-decoration-none fw-semibold" style="color: var(--btn-utama);">Detail</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
