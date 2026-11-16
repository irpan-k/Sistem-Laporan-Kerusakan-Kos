@extends('layouts.app')

@section('title', 'Kamar / Unit | KOS Sistem Laporan')
@section('judul_halaman', 'Kamar / Unit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <p class="text-muted mb-0">Manajemen ruangan kos, kapasitas huni, dan status pemeliharaan.</p>
    </div>
    <a href="{{ route('admin.kamar.create') }}" class="btn btn-utama">
        + Tambah Kamar
    </a>
</div>

{{-- Baris Filter & Pencarian Kamar --}}
<div class="card kos-card mb-4">
    <div class="card-body kos-card-body p-3">
        <form action="{{ route('admin.kamar.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" 
                       placeholder="Cari nomor kamar atau gedung..." 
                       value="{{ request('q') }}">
            </div>
            <div class="col-md-4">
                <select name="status_kamar" class="form-select">
                    <option value="">Semua Status Kamar</option>
                    <option value="Kosong" {{ request('status_kamar') === 'Kosong' ? 'selected' : '' }}>Kosong</option>
                    <option value="Huni" {{ request('status_kamar') === 'Huni' ? 'selected' : '' }}>Huni</option>
                    <option value="Maintenance" {{ request('status_kamar') === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-utama w-100" title="Cari">
                    Filter
                </button>
                @if (request()->hasAny(['q', 'status_kamar']))
                    <a href="{{ route('admin.kamar.index') }}" class="btn btn-sekunder" title="Reset">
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
                    <th style="width: 130px;">Nomor Kamar</th>
                    <th style="width: 100px;">Gedung</th>
                    <th style="width: 90px; text-align: center;">Lantai</th>
                    <th>Tipe Kamar</th>
                    <th style="width: 140px;">Status</th>
                    <th>Penghuni Saat Ini</th>
                    <th style="width: 160px; text-align: center; white-space: nowrap;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kamar as $item)
                    <tr>
                        <td class="fw-bold" style="color: var(--teks-judul);">
                            {{ $item->nomor_kamar }}
                        </td>
                        <td>Gedung {{ $item->gedung }}</td>
                        <td class="text-center">Lt. {{ $item->lantai }}</td>
                        <td>{{ $item->tipe_kamar }}</td>
                        <td>
                            @php
                                $badgeClass = match ($item->status_kamar) {
                                    'Huni'        => 'badge-kamar-huni',
                                    'Kosong'      => 'badge-kamar-kosong',
                                    'Maintenance' => 'badge-kamar-maintenance',
                                    default       => 'bg-secondary text-white',
                                };
                            @endphp
                            <span class="badge-status {{ $badgeClass }}">
                                {{ $item->status_kamar }}
                            </span>
                        </td>
                        <td>
                            @if ($item->penghuni && $item->penghuni->user)
                                <a href="{{ route('admin.penghuni.kamar', $item->penghuni->id) }}" class="fw-semibold text-decoration-none" style="color: var(--teks-judul);">
                                    {{ $item->penghuni->user->nama }}
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center td-aksi">
                            <div class="btn-group-aksi">
                                <a href="{{ route('admin.kamar.edit', $item->id) }}" class="btn btn-sm btn-outline-utama">
                                    Edit
                                </a>
                                <form action="{{ route('admin.kamar.destroy', $item->id) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kamar {{ $item->nomor_kamar }}?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada data kamar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($kamar->hasPages())
        <div class="card-footer kos-card-footer d-flex justify-content-end p-3">
            {{ $kamar->links() }}
        </div>
    @endif
</div>
@endsection
