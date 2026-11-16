@extends('layouts.app')

@section('title', 'Data Teknisi | KOS Sistem Laporan')
@section('judul_halaman', 'Data Teknisi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <p class="text-muted mb-0">Kelola teknisi perbaikan fasilitas kos dan status keaktifan tugas.</p>
    </div>
    <a href="{{ route('admin.teknisi.create') }}" class="btn btn-utama">
        + Tambah Teknisi
    </a>
</div>

{{-- Baris Filter & Pencarian Teknisi --}}
<div class="card kos-card mb-4">
    <div class="card-body kos-card-body p-3">
        <form action="{{ route('admin.teknisi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" 
                       placeholder="Cari nama, email, atau keahlian..." 
                       value="{{ request('q') }}">
            </div>
            <div class="col-md-4">
                <select name="status_teknisi" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status_teknisi') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ request('status_teknisi') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-utama w-100" title="Cari">
                    Filter
                </button>
                @if (request()->hasAny(['q', 'status_teknisi']))
                    <a href="{{ route('admin.teknisi.index') }}" class="btn btn-sekunder" title="Reset">
                        &times;
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card kos-card">
    <div class="table-responsive">
        <table class="table-kos">
            <thead>
                <tr>
                    <th>Nama Teknisi</th>
                    <th>Keahlian</th>
                    <th style="width: 150px;">No. HP</th>
                    <th style="width: 130px; text-align: center;">Total Tugas</th>
                    <th style="width: 130px;">Status</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teknisi as $item)
                    <tr>
                        <td>
                            <div class="fw-bold" style="color: var(--teks-judul);">
                                {{ $item->user->nama ?? '-' }}
                            </div>
                            <div class="small text-muted">
                                {{ $item->user->email ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-light text-dark border px-2 py-1">
                                {{ $item->keahlian }}
                            </span>
                        </td>
                        <td>{{ $item->user->no_hp ?? '-' }}</td>
                        <td class="text-center">
                            {{ $item->penugasan_count }} tugas
                        </td>
                        <td>
                            @if ($item->status_teknisi === 'Aktif')
                                <span class="badge bg-success text-white px-2 py-1">Aktif</span>
                            @else
                                <span class="badge bg-secondary text-white px-2 py-1">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center td-aksi">
                            {{-- Sesuai Bagian 6.8 & 10.4 Poin 17: Teknisi tidak dihapus, hanya diedit statusnya --}}
                            <div class="btn-group-aksi">
                                <a href="{{ route('admin.teknisi.edit', $item->id) }}" class="btn btn-sm btn-outline-utama">
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data teknisi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($teknisi->hasPages())
        <div class="card-footer kos-card-footer d-flex justify-content-end p-3">
            {{ $teknisi->links() }}
        </div>
    @endif
</div>
@endsection
