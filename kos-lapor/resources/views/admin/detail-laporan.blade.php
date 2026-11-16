@extends('layouts.app')

@section('title', $laporan->kode_laporan . ' - ' . $laporan->judul . ' | KOS Sistem Laporan')
@section('judul_halaman', $laporan->kode_laporan . ' - ' . $laporan->judul)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-sekunder">
            &larr; Kembali ke Daftar
        </a>
        <span class="fw-bold fs-5" style="color: var(--teks-judul);">{{ $laporan->kode_laporan }}</span>
        @include('partials.lencana-status', ['status' => $laporan->status])
        @if ($laporan->prioritas)
            @include('partials.lencana-prioritas', ['prioritas' => $laporan->prioritas])
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Informasi Laporan, Foto & Riwayat --}}
    <div class="col-lg-7">
        {{-- Kartu Info Laporan --}}
        <div class="card kos-card mb-4">
            <div class="card-header kos-card-header">
                Informasi Laporan & Pelapor
            </div>
            <div class="card-body kos-card-body">
                <h3 class="h5 fw-bold mb-3" style="color: var(--teks-judul);">
                    {{ $laporan->judul }}
                </h3>

                <div class="table-responsive mb-3">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted" style="width: 150px;">Nama Pelapor</td>
                                <td class="fw-semibold">
                                    : {{ $laporan->penghuni->user->nama ?? '-' }}
                                    <span class="text-muted fw-normal">({{ $laporan->penghuni->user->no_hp ?? '-' }})</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kamar / Lokasi</td>
                                <td class="fw-semibold">
                                    : Kamar {{ $laporan->kamar->nomor_kamar ?? '-' }}
                                    (Gedung {{ $laporan->kamar->gedung ?? '-' }}, Lantai {{ $laporan->kamar->lantai ?? '-' }})
                                </td>
                            </tr>
                            @if ($laporan->area_fasilitas)
                                <tr>
                                    <td class="text-muted">Area Fasilitas</td>
                                    <td class="fw-semibold">: {{ $laporan->area_fasilitas }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="text-muted">Kategori Kerusakan</td>
                                <td class="fw-semibold">: {{ $laporan->kategori->nama_kategori ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal Masuk</td>
                                <td class="fw-semibold">: {{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('d/m/Y') : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mb-4">
                    <div class="fw-semibold mb-1" style="color: var(--teks-judul);">Deskripsi Kerusakan:</div>
                    <div class="p-3 rounded border" style="background-color: rgba(253, 246, 238, 0.5); white-space: pre-wrap;">{{ $laporan->deskripsi }}</div>
                </div>

                <div>
                    <div class="fw-semibold mb-2" style="color: var(--teks-judul);">Foto Kerusakan:</div>
                    @if ($laporan->foto)
                        <div class="text-center p-2 rounded border" style="background-color: #FFFFFF;">
                            <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Kerusakan" 
                                 class="img-fluid rounded" style="max-height: 350px; object-fit: contain;">
                        </div>
                    @else
                        <div class="p-3 rounded border text-center text-muted" style="background-color: rgba(253, 246, 238, 0.5);">
                            Tidak ada foto kerusakan yang diunggah pelapor.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kartu Riwayat Status --}}
        <div class="card kos-card mb-4">
            <div class="card-header kos-card-header">
                Riwayat Perubahan Status (Log)
            </div>
            <div class="card-body kos-card-body p-3">
                <div class="table-responsive">
                    <table class="table-kos table-sm">
                        <thead>
                            <tr>
                                <th style="width: 150px;">Waktu</th>
                                <th style="width: 170px;">Status</th>
                                <th>Keterangan / Alasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laporan->riwayatStatus as $riwayat)
                                <tr>
                                    <td class="small">
                                        {{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        @include('partials.lencana-status', ['status' => $riwayat->status])
                                    </td>
                                    <td class="small">
                                        {{ $riwayat->keterangan ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-2 text-muted small">Belum ada riwayat status.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Hasil Perbaikan Teknisi bila ada --}}
        @if ($laporan->catatanPerbaikan)
            <div class="card kos-card mb-4">
                <div class="card-header kos-card-header">
                    Dokumentasi Perbaikan oleh Teknisi
                </div>
                <div class="card-body kos-card-body">
                    <div class="mb-3">
                        <div class="small text-muted">Teknisi:</div>
                        <div class="fw-bold">{{ $laporan->catatanPerbaikan->teknisi->user->nama ?? '-' }}</div>
                        @if ($laporan->catatanPerbaikan->catatan)
                            <div class="mt-2 p-2 rounded bg-light border small">
                                <strong>Catatan:</strong> {{ $laporan->catatanPerbaikan->catatan }}
                            </div>
                        @endif
                    </div>

                    <div class="row g-2">
                        @if ($laporan->catatanPerbaikan->foto_sebelum)
                            <div class="col-6">
                                <div class="small fw-semibold text-center mb-1">Foto Sebelum:</div>
                                <img src="{{ asset('storage/' . $laporan->catatanPerbaikan->foto_sebelum) }}" 
                                     alt="Foto Sebelum" class="img-fluid rounded border">
                            </div>
                        @endif
                        @if ($laporan->catatanPerbaikan->foto_sesudah)
                            <div class="col-6">
                                <div class="small fw-semibold text-center mb-1">Foto Sesudah:</div>
                                <img src="{{ asset('storage/' . $laporan->catatanPerbaikan->foto_sesudah) }}" 
                                     alt="Foto Sesudah" class="img-fluid rounded border">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Ulasan Kepuasan / Feedback Penghuni bila ada (SPEC.md Bagian 10.4 Halaman 16) --}}
        @if ($laporan->feedback)
            <div class="card kos-card mb-4">
                <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                    <span>Feedback & Kepuasan Penghuni</span>
                    <span class="badge" style="background-color: var(--btn-utama); color: #fff;">{{ $laporan->feedback->rating }} / 5 Bintang</span>
                </div>
                <div class="card-body kos-card-body">
                    <div class="d-flex align-items-center gap-1 mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <span style="color: {{ $i <= $laporan->feedback->rating ? '#D98A3A' : '#D9C3A5' }}; font-size: 1.35rem;">
                                &#9733;
                            </span>
                        @endfor
                        <span class="ms-2 fw-bold text-dark fs-6">{{ $laporan->feedback->rating }} dari 5</span>
                    </div>
                    <div class="p-3 bg-light rounded border">
                        <div class="small text-muted mb-1">Komentar Penghuni:</div>
                        @if ($laporan->feedback->komentar)
                            <div class="fw-semibold text-dark">"{{ $laporan->feedback->komentar }}"</div>
                        @else
                            <div class="small text-muted fst-italic">Penghuni tidak meninggalkan komentar tertulis.</div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Kolom Kanan: Keputusan Admin & Penugasan Teknisi (SPEC.md Bagian 10.4 Poin 16) --}}
    <div class="col-lg-5">
        {{-- Kartu Keputusan Admin --}}
        <div class="card kos-card mb-4">
            <div class="card-header kos-card-header">
                Keputusan Admin
            </div>
            <div class="card-body kos-card-body p-4">
                {{-- Form Atur Prioritas --}}
                <form action="{{ route('admin.laporan.prioritas', $laporan->id) }}" method="POST" class="mb-4">
                    @csrf
                    <label class="form-label">Tingkat Prioritas</label>
                    <div class="input-group">
                        <select name="prioritas" class="form-select" required>
                            <option value="">-- Pilih Prioritas --</option>
                            @foreach (\App\Support\StatusLaporan::semuaPrioritas() as $prio)
                                <option value="{{ $prio }}" {{ (old('prioritas') ?? $laporan->prioritas) === $prio ? 'selected' : '' }}>
                                    {{ $prio }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-utama">
                            Simpan Prioritas
                        </button>
                    </div>
                </form>

                <hr style="border-color: var(--border-kartu);">

                {{-- Aksi Verifikasi / Tolak (Aktif saat Menunggu Verifikasi) --}}
                @if ($laporan->status === \App\Support\StatusLaporan::MENUNGGU_VERIFIKASI)
                    <div class="mb-3">
                        <div class="fw-semibold mb-2" style="color: var(--teks-judul);">Tindakan Verifikasi:</div>
                        <div class="d-flex gap-2">
                            <form action="{{ route('admin.laporan.verifikasi', $laporan->id) }}" method="POST" class="flex-grow-1 m-0">
                                @csrf
                                <button type="submit" class="btn btn-utama w-100 py-2" onclick="return confirm('Verifikasi laporan ini?')">
                                    Verifikasi Laporan
                                </button>
                            </form>
                            <button type="button" class="btn btn-outline-danger flex-grow-1 py-2" data-bs-toggle="collapse" data-bs-target="#formTolak">
                                Tolak Laporan
                            </button>
                        </div>

                        {{-- Area Input Alasan Penolakan (Collapse) --}}
                        <div class="collapse mt-3 @error('alasan') show @enderror" id="formTolak">
                            <div class="p-3 rounded border border-danger bg-light">
                                <form action="{{ route('admin.laporan.tolak', $laporan->id) }}" method="POST">
                                    @csrf
                                    <label for="alasan" class="form-label text-danger fw-semibold">
                                        Alasan Penolakan <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="alasan" id="alasan" rows="3" 
                                              class="form-control mb-2 @error('alasan') is-invalid @enderror" 
                                              placeholder="Tuliskan alasan penolakan secara jelas (min. 5 karakter)..." required>{{ old('alasan') }}</textarea>
                                    @error('alasan')
                                        <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                                    @enderror
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-sm btn-sekunder" data-bs-toggle="collapse" data-bs-target="#formTolak">
                                            Batal
                                        </button>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Kirim Penolakan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="small text-muted mb-2">
                        Status saat ini: <strong>{{ $laporan->status }}</strong>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kartu Penugasan Teknisi (SPEC.md Bagian 10.4 Poin 16) --}}
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Penugasan Teknisi</span>
                @if ($laporan->penugasan)
                    <span class="badge" style="background-color: var(--btn-utama); color: #fff;">Sudah Ditugaskan</span>
                @endif
            </div>
            <div class="card-body kos-card-body p-4">
                @if (in_array($laporan->status, [\App\Support\StatusLaporan::DIVERIFIKASI, \App\Support\StatusLaporan::TEKNISI_DITUGASKAN], true))
                    <form action="{{ route('admin.laporan.tugaskan', $laporan->id) }}" method="POST">
                        @csrf

                        {{-- Pilihan Teknisi --}}
                        <div class="mb-3">
                            <label for="teknisi_id" class="form-label">
                                Pilih Teknisi (Aktif) <span class="text-danger">*</span>
                            </label>
                            <select name="teknisi_id" id="teknisi_id" class="form-select @error('teknisi_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Teknisi --</option>
                                @foreach ($teknisiAktif as $tek)
                                    <option value="{{ $tek->id }}" 
                                        {{ (old('teknisi_id') ?? $laporan->penugasan?->teknisi_id) == $tek->id ? 'selected' : '' }}>
                                        {{ $tek->user->nama ?? 'Teknisi' }} - Keahlian: {{ $tek->keahlian }}
                                    </option>
                                @endforeach
                            </select>
                            @error('teknisi_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal & Jam Perbaikan --}}
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label for="tanggal" class="form-label">
                                    Tanggal Jadwal <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal" id="tanggal" 
                                       class="form-control @error('tanggal') is-invalid @enderror"
                                       value="{{ old('tanggal') ?? ($laporan->penugasan?->tanggal ? $laporan->penugasan->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}" required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                                <label for="jam" class="form-label">
                                    Jam Perbaikan <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="jam" id="jam" 
                                       class="form-control @error('jam') is-invalid @enderror"
                                       value="{{ old('jam') ?? ($laporan->penugasan?->jam ? substr($laporan->penugasan->jam, 0, 5) : '09:00') }}"
                                       required>
                                @error('jam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Catatan untuk Teknisi --}}
                        <div class="mb-4">
                            <label for="catatan" class="form-label">
                                Catatan Admin untuk Teknisi <span class="text-muted fw-normal">(Opsional)</span>
                            </label>
                            <textarea name="catatan" id="catatan" rows="3" 
                                      class="form-control @error('catatan') is-invalid @enderror"
                                      placeholder="Contoh: Periksa pipa saluran air di bawah wastafel...">{{ old('catatan') ?? $laporan->penugasan?->catatan }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-utama w-100 py-2">
                            {{ $laporan->penugasan ? 'Simpan / Perbarui Penugasan' : 'Tugaskan Teknisi' }}
                        </button>
                    </form>
                @else
                    {{-- Status belum diverifikasi atau sudah lewat tahap penugasan --}}
                    @if ($laporan->penugasan)
                        <div class="p-3 rounded border bg-light">
                            <div class="mb-2">
                                <span class="text-muted small">Teknisi:</span>
                                <div class="fw-bold">{{ $laporan->penugasan->teknisi->user->nama ?? '-' }}</div>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted small">Jadwal:</span>
                                <div>{{ $laporan->penugasan->tanggal ? date('d/m/Y', strtotime($laporan->penugasan->tanggal)) : '-' }} {{ substr($laporan->penugasan->jam, 0, 5) }} WIB</div>
                            </div>
                            @if ($laporan->penugasan->catatan)
                                <div>
                                    <span class="text-muted small">Catatan:</span>
                                    <div>{{ $laporan->penugasan->catatan }}</div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-muted small text-center p-3">
                            @if ($laporan->status === \App\Support\StatusLaporan::MENUNGGU_VERIFIKASI)
                                Laporan harus <strong>Diverifikasi</strong> terlebih dahulu sebelum menugaskan teknisi.
                            @elseif ($laporan->status === \App\Support\StatusLaporan::DITOLAK)
                                Laporan ini telah ditolak.
                            @else
                                Belum ada teknisi yang ditugaskan.
                            @endif
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
