@extends('layouts.app')

@section('title', 'Dashboard Teknisi | KOS Sistem Laporan')
@section('judul_halaman', 'Dashboard Teknisi')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="kos-card p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="h4 mb-1" style="color: var(--teks-judul); font-weight: 700;">
                    Halo, {{ auth()->user()->nama }}
                </h2>
                <p class="text-muted mb-0">
                    Spesialisasi: <strong>{{ $teknisi->keahlian ?? 'Teknisi Umum' }}</strong> &bull; Status: <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">{{ $teknisi->status_teknisi ?? 'Aktif' }}</span>
                </p>
            </div>
            <div>
                <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-primary btn-utama">
                    Buka Tugas Saya &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Tiga Kartu Angka (SPEC.md Bagian 10.4 Halaman 19) --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-label">Tugas Baru</div>
            <div class="metric-value" style="color: var(--btn-utama);">{{ $tugasBaru }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-label">Sedang Dikerjakan</div>
            <div class="metric-value" style="color: var(--teks-judul);">{{ $sedangDikerjakan }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card highlight-tan">
            <div class="metric-label">Selesai</div>
            <div class="metric-value" style="color: var(--sidebar-bg);">{{ $selesai }}</div>
        </div>
    </div>
</div>

{{-- Tugas Terbaru --}}
<div class="row">
    <div class="col-12">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Tugas Terbaru</span>
                <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-sm btn-sekunder">
                    Lihat Semua Tugas &rarr;
                </a>
            </div>
            <div class="card-body kos-card-body p-0">
                <div class="table-responsive">
                    <table class="table kos-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 130px;">Kode</th>
                                <th>Masalah</th>
                                <th style="width: 140px;">Prioritas</th>
                                <th style="width: 200px;">Jadwal</th>
                                <th style="width: 100px;" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tugasTerbaru as $tugas)
                                @php
                                    $lap = $tugas->laporan;
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('teknisi.tugas.show', $lap->id) }}" class="fw-bold text-decoration-none" style="color: var(--btn-utama);">
                                            {{ $lap->kode_laporan }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 320px; color: var(--teks-judul);">
                                            {{ $lap->judul }}
                                        </div>
                                        <div class="small text-muted">
                                            Kamar {{ $lap->kamar->nomor_kamar ?? '-' }} &bull; {{ $lap->kategori->nama_kategori ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @include('partials.lencana-prioritas', ['prioritas' => $lap->prioritas])
                                    </td>
                                    <td>
                                        <div class="fw-semibold" style="color: var(--teks-judul);">
                                            {{ $tugas->tanggal ? \Carbon\Carbon::parse($tugas->tanggal)->format('d/m/Y') : '-' }}
                                        </div>
                                        <div class="small text-muted">
                                            Pukul {{ $tugas->jam ? \Carbon\Carbon::parse($tugas->jam)->format('H:i') : '-' }} WIB
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('teknisi.tugas.show', $lap->id) }}" class="btn btn-sm btn-outline-secondary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada jadwal tugas perbaikan yang diberikan kepada Anda.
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
