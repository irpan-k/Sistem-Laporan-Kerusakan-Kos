@extends('layouts.app')

@section('title', 'Riwayat Tugas | KOS Sistem Laporan')
@section('judul_halaman', 'Riwayat Tugas')

@section('content')
<div class="mb-3">
    <p class="text-muted mb-0">Daftar seluruh tugas perbaikan yang telah Anda selesaikan.</p>
</div>

<div class="card kos-card mb-4">
    <div class="card-body kos-card-body p-3">
        <form action="{{ route('teknisi.riwayat') }}" method="GET" class="d-flex align-items-center gap-2">
            <input type="text" name="q" class="form-control" 
                   placeholder="Cari kode laporan atau masalah..." 
                   value="{{ request('q') }}">
            <button type="submit" class="btn btn-utama" title="Cari">
                Cari
            </button>
            @if (request('q'))
                <a href="{{ route('teknisi.riwayat') }}" class="btn btn-sekunder">
                    Reset
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card kos-card">
    <div class="table-responsive">
        <table class="table-kos">
            <thead>
                <tr>
                    <th style="width: 120px;">Kode</th>
                    <th>Masalah</th>
                    <th style="width: 150px;">Kategori</th>
                    <th style="width: 160px;">Pelapor / Kamar</th>
                    <th style="width: 130px;">Tanggal Selesai</th>
                    <th style="width: 120px;">Status</th>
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
                            <div class="fw-semibold text-truncate" style="max-width: 280px;" title="{{ $item->judul }}">
                                {{ $item->judul }}
                            </div>
                        </td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>
                            <div class="fw-semibold text-truncate" style="max-width: 150px;">
                                {{ $item->penghuni->user->nama ?? '-' }}
                            </div>
                            <div class="small text-muted">Kamar {{ $item->kamar->nomor_kamar ?? '-' }}</div>
                        </td>
                        <td>
                            {{ $item->catatanPerbaikan?->tanggal ? \Carbon\Carbon::parse($item->catatanPerbaikan->tanggal)->format('d/m/Y') : ($item->updated_at ? $item->updated_at->format('d/m/Y') : '-') }}
                        </td>
                        <td>
                            @include('partials.lencana-status', ['status' => $item->status])
                        </td>
                        <td class="text-center">
                            <a href="{{ route('teknisi.tugas.show', $item->id) }}" class="btn btn-sm btn-outline-utama">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada riwayat tugas selesai.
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
