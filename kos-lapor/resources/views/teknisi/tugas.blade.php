@extends('layouts.app')

@section('title', 'Tugas Saya | KOS Sistem Laporan')
@section('judul_halaman', 'Tugas Saya')

@section('content')
{{-- Tiga Kartu Angka Ringkasan (SPEC.md Bagian 10.4 Poin 20) --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-label">Tugas Baru</div>
            <div class="metric-value">{{ $countBaru }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-label">Sedang Dikerjakan</div>
            <div class="metric-value">{{ $countSedang }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card highlight-tan">
            <div class="metric-label">Selesai</div>
            <div class="metric-value">{{ $countSelesai }}</div>
        </div>
    </div>
</div>

{{-- Baris Filter Pil & Pencarian --}}
<div class="card kos-card mb-4">
    <div class="card-body kos-card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            {{-- Pil Filter Status --}}
            <div class="filter-pills mb-0">
                <a href="{{ route('teknisi.tugas.index', array_merge(request()->query(), ['filter' => 'semua'])) }}" 
                   class="filter-pill {{ $filter === 'semua' ? 'active' : '' }}">
                    Semua
                </a>
                <a href="{{ route('teknisi.tugas.index', array_merge(request()->query(), ['filter' => 'baru'])) }}" 
                   class="filter-pill {{ $filter === 'baru' ? 'active' : '' }}">
                    Tugas Baru ({{ $countBaru }})
                </a>
                <a href="{{ route('teknisi.tugas.index', array_merge(request()->query(), ['filter' => 'sedang'])) }}" 
                   class="filter-pill {{ $filter === 'sedang' ? 'active' : '' }}">
                    Sedang Dikerjakan ({{ $countSedang }})
                </a>
                <a href="{{ route('teknisi.tugas.index', array_merge(request()->query(), ['filter' => 'selesai'])) }}" 
                   class="filter-pill {{ $filter === 'selesai' ? 'active' : '' }}">
                    Selesai ({{ $countSelesai }})
                </a>
            </div>

            {{-- Kolom Pencarian & Tombol Urutkan Prioritas --}}
            <form action="{{ route('teknisi.tugas.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="text" name="q" class="form-control form-control-sm" 
                       placeholder="Cari kode laporan atau masalah..." 
                       value="{{ request('q') }}" style="min-width: 220px;">
                <button type="submit" class="btn btn-sm btn-utama px-2" title="Cari">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
                @if (request('urut_prioritas') === '1')
                    <a href="{{ route('teknisi.tugas.index', array_merge(request()->except('urut_prioritas'), ['filter' => $filter])) }}" 
                       class="btn btn-sm btn-aksen text-nowrap" title="Batal urutkan prioritas">
                        Urutan: Prioritas &times;
                    </a>
                @else
                    <a href="{{ route('teknisi.tugas.index', array_merge(request()->query(), ['urut_prioritas' => '1'])) }}" 
                       class="btn btn-sm btn-sekunder text-nowrap">
                        Urutkan Prioritas
                    </a>
                @endif
            </form>
        </div>
    </div>
</div>

{{-- Daftar Kartu Tugas (SPEC.md Bagian 10.4 Poin 20) --}}
<div class="row">
    @forelse ($laporan as $tugas)
        <div class="col-12">
            <div class="task-card">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="fs-5 fw-bold" style="color: var(--teks-judul);">{{ $tugas->kode_laporan }}</span>
                        @include('partials.lencana-status', ['status' => $tugas->status])
                        @if ($tugas->prioritas)
                            @include('partials.lencana-prioritas', ['prioritas' => $tugas->prioritas])
                        @endif
                    </div>
                    <div class="small text-muted">
                        Jadwal: <strong>{{ $tugas->penugasan?->tanggal ? date('d/m/Y', strtotime($tugas->penugasan->tanggal)) : '-' }}</strong>
                        pukul <strong>{{ substr($tugas->penugasan?->jam ?? '', 0, 5) }} WIB</strong>
                    </div>
                </div>

                <h3 class="h6 fw-bold mb-2" style="color: var(--teks-judul);">
                    {{ $tugas->judul }}
                </h3>

                <div class="row g-2 small text-muted mb-3">
                    <div class="col-sm-6 col-md-4">
                        <span>Lokasi:</span>
                        <strong class="text-dark">
                            Kamar {{ $tugas->kamar->nomor_kamar ?? '-' }} (Gedung {{ $tugas->kamar->gedung ?? '-' }}, Lt. {{ $tugas->kamar->lantai ?? '-' }})
                        </strong>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <span>Kategori:</span>
                        <strong class="text-dark">{{ $tugas->kategori->nama_kategori ?? '-' }}</strong>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <span>Pelapor:</span>
                        <strong class="text-dark">{{ $tugas->penghuni->user->nama ?? '-' }}</strong>
                    </div>
                </div>

                @if ($tugas->penugasan?->catatan)
                    <div class="p-2 mb-3 rounded bg-light border small text-muted">
                        <strong>Catatan Admin:</strong> {{ $tugas->penugasan->catatan }}
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: var(--border-kartu) !important;">
                    @if ($tugas->status === \App\Support\StatusLaporan::TEKNISI_DITUGASKAN)
                        <form action="{{ route('teknisi.tugas.mulai', $tugas->id) }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-utama" onclick="return confirm('Mulai perbaikan sekarang?')">
                                Mulai Perbaikan
                            </button>
                        </form>
                    @elseif ($tugas->status === \App\Support\StatusLaporan::SEDANG_DIPERBAIKI)
                        <a href="{{ route('teknisi.tugas.pekerjaan', $tugas->id) }}" class="btn btn-sm btn-utama">
                            Halaman Pekerjaan &rarr;
                        </a>
                    @endif
                    <a href="{{ route('teknisi.tugas.show', $tugas->id) }}" class="btn btn-sm btn-outline-utama">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card kos-card text-center py-5 text-muted">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="mx-auto mb-2 text-muted">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <div class="fw-semibold">Tidak ada tugas perbaikan yang ditemukan.</div>
            </div>
        </div>
    @endforelse
</div>

@if ($laporan->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $laporan->links() }}
    </div>
@endif
@endsection
