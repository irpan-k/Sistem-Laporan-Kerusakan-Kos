@extends('layouts.app')

@section('title', 'Dashboard Admin | KOS Sistem Laporan')
@section('judul_halaman', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="kos-card p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="h4 mb-1" style="color: var(--teks-judul); font-weight: 700;">
                    Dashboard Admin
                </h2>
                <p class="text-muted mb-0">
                    Selamat datang di pusat kendali pelaporan dan pemeliharaan fasilitas kos.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-primary btn-utama">
                    Buka Laporan Masuk
                </a>
                <a href="{{ route('admin.analitik') }}" class="btn btn-secondary btn-sekunder">
                    Lihat Analitik
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Enam Kartu Angka (dua baris tiga) - SPEC.md Bagian 10.4 Halaman 11 --}}
<div class="row g-3 mb-4">
    <div class="col-md-4 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Total Penghuni</div>
            <div class="metric-value">{{ $totalPenghuni }}</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Total Kamar</div>
            <div class="metric-value">{{ $totalKamar }}</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Laporan Masuk</div>
            <div class="metric-value">{{ $totalLaporan }}</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Sedang Diperbaiki</div>
            <div class="metric-value" style="color: var(--btn-utama);">{{ $sedangDiperbaiki }}</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="metric-card highlight-tan">
            <div class="metric-label">Selesai</div>
            <div class="metric-value" style="color: var(--sidebar-bg);">{{ $selesai }}</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="metric-card">
            <div class="metric-label">Menunggu</div>
            <div class="metric-value" style="color: var(--btn-aksen-hover);">{{ $menungguVerifikasi }}</div>
        </div>
    </div>
</div>

{{-- Kartu "Ringkasan Status Laporan" (kotak sebaris) - SPEC.md Bagian 10.4 Halaman 11 --}}
<div class="card kos-card mb-4">
    <div class="card-header kos-card-header">
        <span>Ringkasan Status Laporan</span>
    </div>
    <div class="card-body kos-card-body p-3">
        <div class="row g-2 text-center">
            <div class="col-4 col-md-2">
                <div class="p-3 rounded border" style="background-color: var(--bg-halaman);">
                    <div class="small fw-semibold text-muted text-uppercase mb-1">Menunggu</div>
                    <div class="h4 mb-0 fw-bold" style="color: var(--teks-judul);">
                        {{ $statusSummary['Menunggu'] }}
                    </div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="p-3 rounded border" style="background-color: var(--bg-halaman);">
                    <div class="small fw-semibold text-muted text-uppercase mb-1">Diverifikasi</div>
                    <div class="h4 mb-0 fw-bold" style="color: var(--teks-judul);">
                        {{ $statusSummary['Diverifikasi'] }}
                    </div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="p-3 rounded border" style="background-color: var(--bg-halaman);">
                    <div class="small fw-semibold text-muted text-uppercase mb-1">Ditugaskan</div>
                    <div class="h4 mb-0 fw-bold" style="color: var(--teks-judul);">
                        {{ $statusSummary['Ditugaskan'] }}
                    </div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="p-3 rounded border" style="background-color: var(--bg-halaman);">
                    <div class="small fw-semibold text-muted text-uppercase mb-1">Diperbaiki</div>
                    <div class="h4 mb-0 fw-bold" style="color: var(--btn-utama);">
                        {{ $statusSummary['Diperbaiki'] }}
                    </div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="p-3 rounded border highlight-tan">
                    <div class="small fw-bold text-uppercase mb-1" style="color: var(--sidebar-bg);">Selesai</div>
                    <div class="h4 mb-0 fw-bold" style="color: var(--sidebar-bg);">
                        {{ $statusSummary['Selesai'] }}
                    </div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="p-3 rounded border" style="background-color: var(--bg-halaman);">
                    <div class="small fw-semibold text-muted text-uppercase mb-1">Ditolak</div>
                    <div class="h4 mb-0 fw-bold" style="color: var(--status-ditolak-bg);">
                        {{ $statusSummary['Ditolak'] }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Laporan Terbaru --}}
<div class="row">
    <div class="col-12">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Laporan Masuk Terbaru</span>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-sekunder">
                    Lihat Semua Laporan &rarr;
                </a>
            </div>
            <div class="card-body kos-card-body p-0">
                <div class="table-responsive">
                    <table class="table kos-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 130px;">Kode</th>
                                <th>Pelapor & Lokasi</th>
                                <th>Masalah</th>
                                <th style="width: 140px;">Prioritas</th>
                                <th style="width: 170px;">Status</th>
                                <th style="width: 90px;" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laporanTerbaru as $lap)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.laporan.show', $lap->id) }}" class="fw-bold text-decoration-none" style="color: var(--btn-utama);">
                                            {{ $lap->kode_laporan }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold" style="color: var(--teks-judul);">
                                            {{ $lap->penghuni->user->nama ?? '-' }}
                                        </div>
                                        <div class="small text-muted">
                                            Kamar {{ $lap->kamar->nomor_kamar ?? '-' }} (Gedung {{ $lap->kamar->gedung ?? '-' }})
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 300px; color: var(--teks-judul);">
                                            {{ $lap->judul }}
                                        </div>
                                        <div class="small text-muted">
                                            {{ $lap->kategori->nama_kategori ?? '-' }} &bull; {{ $lap->tanggal_laporan ? \Carbon\Carbon::parse($lap->tanggal_laporan)->format('d/m/Y') : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @include('partials.lencana-prioritas', ['prioritas' => $lap->prioritas])
                                    </td>
                                    <td>
                                        @include('partials.lencana-status', ['status' => $lap->status])
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.laporan.show', $lap->id) }}" class="btn btn-sm btn-outline-secondary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada data laporan masuk di sistem.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
