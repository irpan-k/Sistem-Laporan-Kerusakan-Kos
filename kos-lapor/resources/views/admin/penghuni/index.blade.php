@extends('layouts.app')

@section('title', 'Data Penghuni | KOS Sistem Laporan')
@section('judul_halaman', 'Data Penghuni')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <p class="text-muted mb-0">Kelola data seluruh penghuni kos dan unit kamar yang ditempati.</p>
    </div>
    <a href="{{ route('admin.penghuni.create') }}" class="btn btn-utama">
        + Tambah Penghuni
    </a>
</div>

{{-- Baris Pencarian Penghuni (SPEC.md Bagian 10.4 Poin 12) --}}
<div class="card kos-card mb-4">
    <div class="card-body kos-card-body p-3">
        <form action="{{ route('admin.penghuni.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <input type="text" name="q" class="form-control" 
                   placeholder="Cari penghuni (nama, email, no hp, atau nomor kamar)..." 
                   value="{{ request('q') }}">
            <button type="submit" class="btn btn-utama text-nowrap" title="Cari">
                Cari Penghuni
            </button>
            @if (request('q'))
                <a href="{{ route('admin.penghuni.index') }}" class="btn btn-sekunder" title="Reset">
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
                    <th>Nama Penghuni</th>
                    <th>Email</th>
                    <th style="width: 140px;">No. HP</th>
                    <th style="width: 160px;">Kamar Dihuni</th>
                    <th style="width: 130px; text-align: center;">Jumlah Laporan</th>
                    <th style="width: 160px; text-align: center; white-space: nowrap;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penghuni as $item)
                    <tr>
                        <td>
                            <a href="{{ route('admin.penghuni.kamar', $item->id) }}" class="fw-bold text-decoration-none" style="color: var(--teks-judul);" title="Lihat rincian kamar penghuni">
                                {{ $item->user->nama ?? '-' }}
                            </a>
                        </td>
                        <td>{{ $item->user->email ?? '-' }}</td>
                        <td>{{ $item->user->no_hp ?? '-' }}</td>
                        <td>
                            @if ($item->kamar)
                                <a href="{{ route('admin.penghuni.kamar', $item->id) }}" class="fw-semibold text-decoration-none" style="color: var(--btn-utama);" title="Lihat detail kamar">
                                    Kamar {{ $item->kamar->nomor_kamar }} (Lt. {{ $item->kamar->lantai }})
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-light text-dark border px-2 py-1">
                                {{ $item->laporan_count }} laporan
                            </span>
                        </td>
                        <td class="text-center td-aksi">
                            <div class="btn-group-aksi">
                                <a href="{{ route('admin.penghuni.edit', $item->id) }}" class="btn btn-sm btn-outline-utama">
                                    Edit
                                </a>
                                <form action="{{ route('admin.penghuni.destroy', $item->id) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus penghuni {{ $item->user->nama ?? '' }}? Tindakan ini akan mengosongkan kembali kamarnya.')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data penghuni.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($penghuni->hasPages())
        <div class="card-footer kos-card-footer d-flex justify-content-end p-3">
            {{ $penghuni->links() }}
        </div>
    @endif
</div>
@endsection
