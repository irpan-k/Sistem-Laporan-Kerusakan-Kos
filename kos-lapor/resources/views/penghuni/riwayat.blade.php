@extends('layouts.app')

@section('title', 'Riwayat Laporan | KOS Sistem Laporan')
@section('judul_halaman', 'Riwayat Laporan')

@section('content')
<div class="mb-3">
    <p class="text-muted mb-0">Arsip seluruh laporan kerusakan fasilitas yang pernah Anda ajukan.</p>
</div>

{{-- Baris Filter Riwayat (SPEC.md Bagian 10.4 Poin 9) --}}
<div class="card kos-card mb-4">
    <div class="card-body kos-card-body p-3">
        <form action="{{ route('penghuni.riwayat') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control" 
                       placeholder="Cari laporan..." 
                       value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <select name="kategori_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach (\App\Support\StatusLaporan::semuaStatus() as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}" title="Pilih Tanggal">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-utama w-100" title="Cari / Filter">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
                @if (request()->hasAny(['q', 'kategori_id', 'status', 'tanggal']))
                    <a href="{{ route('penghuni.riwayat') }}" class="btn btn-sekunder" title="Reset">
                        &times;
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Riwayat Laporan (SPEC.md Bagian 10.4 Poin 9: Kode, Masalah, Kategori, Tanggal, Status) --}}
<div class="card kos-card">
    <div class="table-responsive">
        <table class="table-kos">
            <thead>
                <tr>
                    <th style="width: 120px;">Kode</th>
                    <th>Masalah</th>
                    <th style="width: 150px;">Kategori</th>
                    <th style="width: 130px;">Tanggal</th>
                    <th style="width: 170px;">Status</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan as $item)
                    <tr>
                        <td class="fw-bold" style="color: var(--teks-judul);">
                            {{ $item->kode_laporan }}
                        </td>
                        <td>
                            <div class="fw-semibold text-truncate" style="max-width: 320px;" title="{{ $item->judul }}">
                                {{ $item->judul }}
                            </div>
                            @if ($item->area_fasilitas)
                                <div class="small text-muted text-truncate" style="max-width: 320px;">
                                    Lokasi: {{ $item->area_fasilitas }}
                                </div>
                            @endif
                        </td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->tanggal_laporan ? $item->tanggal_laporan->format('d/m/Y') : '-' }}</td>
                        <td>
                            @include('partials.lencana-status', ['status' => $item->status])
                        </td>
                        <td class="text-center">
                            <a href="{{ route('penghuni.laporan.show', $item->id) }}" class="btn btn-sm btn-outline-utama">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Tidak ada data riwayat laporan yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($laporan->hasPages())
        <div class="card-footer kos-card-footer d-flex justify-content-end p-3">
            {{ $laporan->links() }}
        </div>
    @endif
</div>
@endsection
