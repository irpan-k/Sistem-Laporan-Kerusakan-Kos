@extends('layouts.app')

@section('title', 'Dashboard Penghuni | KOS Sistem Laporan')
@section('judul_halaman', 'Dashboard Penghuni')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="kos-card p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="h4 mb-1" style="color: var(--teks-judul); font-weight: 700;">
                    Halo, {{ auth()->user()->nama }}
                </h2>
                <p class="text-muted mb-0">
                    Kamar <strong>{{ $penghuni->kamar->nomor_kamar ?? '-' }}</strong> (Gedung {{ $penghuni->kamar->gedung ?? '-' }}, Lantai {{ $penghuni->kamar->lantai ?? '-' }}). Pantau progres perbaikan fasilitas kos Anda di sini.
                </p>
            </div>
            <div>
                <a href="{{ route('penghuni.laporan.buat') }}" class="btn btn-primary btn-utama">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    + Buat Laporan Kerusakan
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Empat Kartu Angka (SPEC.md Bagian 10.4 Halaman 4) --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div class="metric-label">Semua Laporan</div>
            <div class="metric-value">{{ $totalLaporan }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div class="metric-label">Menunggu Verifikasi</div>
            <div class="metric-value" style="color: var(--btn-utama);">{{ $menungguVerifikasi }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div class="metric-label">Sedang Diproses / Perbaikan</div>
            <div class="metric-value" style="color: var(--teks-judul);">{{ $sedangDiproses }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card highlight-tan">
            <div class="metric-label">Selesai</div>
            <div class="metric-value" style="color: var(--sidebar-bg);">{{ $selesai }}</div>
        </div>
    </div>
</div>

{{-- Tabel Laporan Terbaru --}}
<div class="row">
    <div class="col-12">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Laporan Terbaru</span>
                <a href="{{ route('penghuni.laporan.index') }}" class="btn btn-sm btn-sekunder">
                    Lihat Semua Laporan &rarr;
                </a>
            </div>
            <div class="card-body kos-card-body p-0">
                <div class="table-responsive">
                    <table class="table kos-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 140px;">Kode</th>
                                <th>Masalah</th>
                                <th style="width: 180px;">Status</th>
                                <th style="width: 100px;" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laporanTerbaru as $lap)
                                <tr>
                                    <td>
                                        <a href="{{ route('penghuni.laporan.show', $lap->id) }}" class="fw-bold text-decoration-none" style="color: var(--btn-utama);">
                                            {{ $lap->kode_laporan }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 400px; color: var(--teks-judul);">
                                            {{ $lap->judul }}
                                        </div>
                                        <div class="small text-muted">
                                            {{ $lap->kategori->nama_kategori ?? 'Umum' }} &bull; {{ $lap->tanggal_laporan ? \Carbon\Carbon::parse($lap->tanggal_laporan)->format('d/m/Y') : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @include('partials.lencana-status', ['status' => $lap->status])
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('penghuni.laporan.show', $lap->id) }}" class="btn btn-sm btn-outline-secondary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Belum ada laporan kerusakan yang Anda kirimkan.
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
