@extends('layouts.app')

@section('title', 'Kamar Penghuni ' . ($penghuni->user->nama ?? '') . ' | KOS Sistem Laporan')
@section('judul_halaman', 'Informasi Kamar Penghuni')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Rincian Kamar: {{ $penghuni->kamar->nomor_kamar ?? '-' }}</span>
                <a href="{{ route('admin.penghuni.index') }}" class="btn btn-sm btn-sekunder">
                    &larr; Kembali ke Data Penghuni
                </a>
            </div>
            <div class="card-body kos-card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--border-kartu) !important;">
                    <div style="width: 54px; height: 54px; border-radius: 50%; background-color: var(--btn-utama); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700;">
                        {{ strtoupper(substr($penghuni->user->nama ?? 'P', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="h5 fw-bold mb-0" style="color: var(--teks-judul);">{{ $penghuni->user->nama ?? '-' }}</h3>
                        <div class="small text-muted">{{ $penghuni->user->email ?? '-' }} • {{ $penghuni->user->no_hp ?? '-' }}</div>
                    </div>
                </div>

                <h4 class="h6 fw-bold mb-3" style="color: var(--teks-judul);">Spesifikasi Kamar Dihuni:</h4>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm">
                        <tbody>
                            <tr>
                                <th class="bg-light text-muted" style="width: 180px;">Nomor Kamar</th>
                                <td class="fw-bold" style="color: var(--teks-judul);">
                                    {{ $penghuni->kamar->nomor_kamar ?? '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Gedung</th>
                                <td>Gedung {{ $penghuni->kamar->gedung ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Lantai</th>
                                <td>Lantai {{ $penghuni->kamar->lantai ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Tipe Kamar</th>
                                <td>{{ $penghuni->kamar->tipe_kamar ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Status Kamar</th>
                                <td>
                                    <span class="badge-status badge-kamar-huni">
                                        {{ $penghuni->kamar->status_kamar ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.penghuni.edit', $penghuni->id) }}" class="btn btn-utama">
                        Ubah Data / Pindah Kamar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
