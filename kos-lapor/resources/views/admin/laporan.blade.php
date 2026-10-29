@extends('layouts.app')

@section('title', 'Laporan Masuk | KOS Sistem Laporan')
@section('judul_halaman', 'Laporan Masuk')

@section('content')
<div class="mb-3">
    <p class="text-muted mb-0">Kelola seluruh laporan kerusakan fasilitas yang masuk dari penghuni kos.</p>
</div>

{{-- Kartu Filter Laporan Masuk (SPEC.md Bagian 10.4 Poin 15) --}}
<div class="card kos-card mb-4">
    <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
        <span>Filter Laporan</span>
        @if (request()->hasAny(['q', 'status', 'kategori_id', 'prioritas', 'teknisi_id', 'tanggal', 'lokasi']))
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-sekunder text-danger">
                Reset Filter
            </a>
        @endif
    </div>
    <div class="card-body kos-card-body p-3">
        <form action="{{ route('admin.laporan.index') }}" method="GET">
            <div class="row g-3">
                {{-- Baris 1: Pencarian, Status, Kategori --}}
                <div class="col-md-4">
                    <label class="form-label small">Pencarian Kata Kunci</label>
                    <input type="text" name="q" class="form-control form-control-sm" 
                           placeholder="Cari kode atau judul..." value="{{ request('q') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Status Laporan</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach (\App\Support\StatusLaporan::semuaStatus() as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Kategori Fasilitas</label>
                    <select name="kategori_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Baris 2: Prioritas, Teknisi, Tanggal, Lokasi --}}
                <div class="col-md-3">
                    <label class="form-label small">Tingkat Prioritas</label>
                    <select name="prioritas" class="form-select form-select-sm">
                        <option value="">Semua Prioritas</option>
                        @foreach (\App\Support\StatusLaporan::semuaPrioritas() as $prio)
                            <option value="{{ $prio }}" {{ request('prioritas') === $prio ? 'selected' : '' }}>
                                {{ $prio }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Teknisi Ditugaskan</label>
                    <select name="teknisi_id" class="form-select form-select-sm">
                        <option value="">Semua Teknisi</option>
                        @foreach ($teknisiList as $tek)
                            <option value="{{ $tek->id }}" {{ request('teknisi_id') == $tek->id ? 'selected' : '' }}>
                                {{ $tek->user->nama ?? 'Teknisi' }} ({{ $tek->keahlian }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Tanggal Laporan</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Lokasi (Kamar/Gedung)</label>
                    <div class="d-flex gap-2">
                        <input type="text" name="lokasi" class="form-control form-control-sm" 
                               placeholder="Contoh: A-101 / A" value="{{ request('lokasi') }}">
                        <button type="submit" class="btn btn-sm btn-utama px-3" title="Terapkan Filter">
                            Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Daftar Laporan Admin --}}
<div class="card kos-card">
    <div class="table-responsive">
        <table class="table-kos">
            <thead>
                <tr>
                    <th style="width: 110px;">Kode</th>
                    <th>Masalah & Deskripsi</th>
                    <th style="width: 170px;">Pelapor / Lokasi</th>
                    <th style="width: 130px;">Prioritas</th>
                    <th style="width: 160px;">Status</th>
                    <th style="width: 110px;">Tanggal</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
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
                            <div class="small text-muted text-truncate" style="max-width: 280px;">
                                Kategori: {{ $item->kategori->nama_kategori ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-truncate" style="max-width: 160px;">
                                {{ $item->penghuni->user->nama ?? '-' }}
                            </div>
                            <div class="small text-muted">
                                Kamar {{ $item->kamar->nomor_kamar ?? '-' }}
                            </div>
                        </td>
                        <td>
                            @include('partials.lencana-prioritas', ['prioritas' => $item->prioritas])
                        </td>
                        <td>
                            @include('partials.lencana-status', ['status' => $item->status])
                        </td>
                        <td>
                            {{ $item->tanggal_laporan ? $item->tanggal_laporan->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.laporan.show', $item->id) }}" class="btn btn-sm btn-outline-utama">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Tidak ada laporan yang sesuai dengan filter.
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
