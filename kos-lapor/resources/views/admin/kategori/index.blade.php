@extends('layouts.app')

@section('title', 'Kategori Kerusakan | KOS Sistem Laporan')
@section('judul_halaman', 'Kategori Kerusakan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <p class="text-muted mb-0">Kelola daftar klasifikasi fasilitas atau jenis kerusakan kos.</p>
    </div>
    <button type="button" class="btn btn-utama" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
        + Tambah Kategori
    </button>
</div>

<div class="card kos-card">
    <div class="table-responsive">
        <table class="table-kos">
            <thead>
                <tr>
                    <th style="width: 70px; text-align: center;">No</th>
                    <th>Nama Kategori</th>
                    <th style="width: 170px; text-align: center;">Jumlah Laporan</th>
                    <th style="width: 180px; text-align: center; white-space: nowrap;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $index => $kat)
                    <tr>
                        <td class="text-center text-muted">{{ $index + 1 }}</td>
                        <td class="fw-bold" style="color: var(--teks-judul);">
                            {{ $kat->nama_kategori }}
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-light text-dark border px-3">
                                {{ $kat->laporan_count }} laporan
                            </span>
                        </td>
                        <td class="text-center td-aksi">
                            <div class="btn-group-aksi">
                                <button type="button" class="btn btn-sm btn-outline-utama" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditKategori{{ $kat->id }}">
                                    Edit
                                </button>
                                <form action="{{ route('admin.kategori.destroy', $kat->id) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $kat->nama_kategori }}?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Edit Kategori --}}
                    <div class="modal fade" id="modalEditKategori{{ $kat->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="background-color: var(--bg-kartu); border: 1px solid var(--border-kartu); border-radius: 12px;">
                                <div class="modal-header border-bottom" style="border-color: var(--border-kartu) !important;">
                                    <h5 class="modal-title fw-bold" style="color: var(--teks-judul);">Edit Kategori</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <form action="{{ route('admin.kategori.update', $kat->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4 text-start">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_kategori" class="form-control" value="{{ $kat->nama_kategori }}" required maxlength="60">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top d-flex justify-content-end gap-2" style="border-color: var(--border-kartu) !important;">
                                        <button type="button" class="btn btn-sekunder" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-utama px-4">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            Belum ada kategori yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Kategori --}}
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--bg-kartu); border: 1px solid var(--border-kartu); border-radius: 12px;">
            <div class="modal-header border-bottom" style="border-color: var(--border-kartu) !important;">
                <h5 class="modal-title fw-bold" style="color: var(--teks-judul);">Tambah Kategori Kerusakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Lampu, Pintu, dsb." required maxlength="60">
                    </div>
                </div>
                <div class="modal-footer border-top d-flex justify-content-end gap-2" style="border-color: var(--border-kartu) !important;">
                    <button type="button" class="btn btn-sekunder" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-utama px-4">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
