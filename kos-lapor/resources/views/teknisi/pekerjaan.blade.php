@extends('layouts.app')

@section('title', 'Pekerjaan ' . $laporan->kode_laporan . ' | KOS Sistem Laporan')
@section('judul_halaman', 'Pekerjaan ' . $laporan->kode_laporan)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('teknisi.tugas.show', $laporan->id) }}" class="btn btn-sm btn-sekunder">
            &larr; Detail Tugas
        </a>
        <span class="fw-bold fs-5" style="color: var(--teks-judul);">{{ $laporan->kode_laporan }}</span>
        @include('partials.lencana-status', ['status' => $laporan->status])
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        {{-- Penanda Langkah Tiga Titik (SPEC.md Bagian 10.4 Poin 22) --}}
        <div class="card kos-card mb-4">
            <div class="card-body kos-card-body p-3">
                @php
                    $isDiperbaiki = $laporan->status === \App\Support\StatusLaporan::SEDANG_DIPERBAIKI;
                    $isSelesai = $laporan->status === \App\Support\StatusLaporan::SELESAI;
                @endphp
                <div class="stepper-kos">
                    {{-- Langkah 1: Teknisi Ditugaskan --}}
                    <div class="stepper-step completed">
                        <div class="stepper-circle">&#10003;</div>
                        <div class="stepper-label">Teknisi Ditugaskan</div>
                    </div>

                    {{-- Langkah 2: Sedang Diperbaiki --}}
                    <div class="stepper-step {{ $isSelesai ? 'completed' : ($isDiperbaiki ? 'active' : '') }}">
                        <div class="stepper-circle">{{ $isSelesai ? '✓' : '2' }}</div>
                        <div class="stepper-label">Sedang Diperbaiki</div>
                    </div>

                    {{-- Langkah 3: Selesai --}}
                    <div class="stepper-step {{ $isSelesai ? 'active completed' : '' }}">
                        <div class="stepper-circle">{{ $isSelesai ? '✓' : '3' }}</div>
                        <div class="stepper-label">Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Info Singkat Tugas --}}
        <div class="card kos-card mb-4">
            <div class="card-body kos-card-body p-3">
                <div class="row g-2 small">
                    <div class="col-md-4">
                        <span class="text-muted">Masalah:</span>
                        <div class="fw-bold text-truncate" title="{{ $laporan->judul }}">{{ $laporan->judul }}</div>
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted">Kamar & Pelapor:</span>
                        <div class="fw-bold">
                            Kamar {{ $laporan->kamar->nomor_kamar ?? '-' }} ({{ $laporan->penghuni->user->nama ?? '-' }})
                        </div>
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted">Jadwal:</span>
                        <div class="fw-bold">
                            {{ $laporan->penugasan?->tanggal ? date('d/m/Y', strtotime($laporan->penugasan->tanggal)) : '-' }}
                            {{ substr($laporan->penugasan?->jam ?? '', 0, 5) }} WIB
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Formulir Pekerjaan (SPEC.md Bagian 10.4 Poin 22) --}}
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Dokumentasi & Catatan Perbaikan</span>
                @if ($isSelesai)
                    <span class="badge" style="background-color: var(--status-selesai-bg); color: #fff;">
                        Selesai (Hanya-Baca)
                    </span>
                @endif
            </div>
            <div class="card-body kos-card-body p-4">
                @if ($isSelesai)
                    <div class="alert alert-info border-0 mb-4" style="background-color: #E3EDE1; color: #2D5825;">
                        <strong>Pekerjaan Telah Selesai:</strong> Laporan ini telah ditandai selesai dan kini berstatus hanya-baca.
                    </div>
                @endif

                <form id="formPekerjaan" action="{{ route('teknisi.tugas.catatan', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Catatan Perbaikan --}}
                    <div class="mb-4">
                        <label for="catatan" class="form-label">
                            Catatan Perbaikan <span class="text-danger">*</span>
                        </label>
                        <textarea name="catatan" id="catatan" rows="4" 
                                  class="form-control @error('catatan') is-invalid @enderror"
                                  placeholder="Tuliskan tindakan perbaikan yang dilakukan, suku cadang yang diganti, dsb..." 
                                  {{ $isSelesai ? 'readonly' : 'required' }}>{{ old('catatan') ?? $laporan->catatanPerbaikan?->catatan }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Dua Kotak Unggah Foto Berdampingan (Foto Sebelum & Sesudah) --}}
                    <div class="row g-3 mb-4">
                        {{-- Foto Sebelum --}}
                        <div class="col-md-6">
                            <label class="form-label">Foto Sebelum Perbaikan (Opsional, Maks 2 MB)</label>
                            @if ($isSelesai)
                                @if ($laporan->catatanPerbaikan?->foto_sebelum)
                                    <div class="text-center p-2 rounded border bg-white">
                                        <img src="{{ asset('storage/' . $laporan->catatanPerbaikan->foto_sebelum) }}" 
                                             alt="Foto Sebelum" class="img-fluid rounded" style="max-height: 200px;">
                                    </div>
                                @else
                                    <div class="p-4 rounded border text-center text-muted bg-light">
                                        Tidak ada foto sebelum.
                                    </div>
                                @endif
                            @else
                                <label for="foto_sebelum" class="upload-box w-100 d-block p-3">
                                    <input type="file" name="foto_sebelum" id="foto_sebelum" class="d-none" accept="image/jpeg,image/png,image/jpg" onchange="previewSebelum(event)">
                                    <div id="previewSebelumContainer" class="{{ $laporan->catatanPerbaikan?->foto_sebelum ? '' : 'd-none' }} mb-2">
                                        <img id="previewSebelumImg" 
                                             src="{{ $laporan->catatanPerbaikan?->foto_sebelum ? asset('storage/' . $laporan->catatanPerbaikan->foto_sebelum) : '#' }}" 
                                             alt="Pratinjau Foto Sebelum" class="img-fluid rounded border" style="max-height: 160px;">
                                    </div>
                                    <div class="small fw-semibold" style="color: var(--teks-judul);">
                                        {{ $laporan->catatanPerbaikan?->foto_sebelum ? 'Ganti Foto Sebelum' : '+ Unggah Foto Sebelum' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">Kondisi sebelum diperbaiki</div>
                                </label>
                                @error('foto_sebelum')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        {{-- Foto Sesudah --}}
                        <div class="col-md-6">
                            <label class="form-label">Foto Sesudah Perbaikan (Opsional, Maks 2 MB)</label>
                            @if ($isSelesai)
                                @if ($laporan->catatanPerbaikan?->foto_sesudah)
                                    <div class="text-center p-2 rounded border bg-white">
                                        <img src="{{ asset('storage/' . $laporan->catatanPerbaikan->foto_sesudah) }}" 
                                             alt="Foto Sesudah" class="img-fluid rounded" style="max-height: 200px;">
                                    </div>
                                @else
                                    <div class="p-4 rounded border text-center text-muted bg-light">
                                        Tidak ada foto sesudah.
                                    </div>
                                @endif
                            @else
                                <label for="foto_sesudah" class="upload-box w-100 d-block p-3">
                                    <input type="file" name="foto_sesudah" id="foto_sesudah" class="d-none" accept="image/jpeg,image/png,image/jpg" onchange="previewSesudah(event)">
                                    <div id="previewSesudahContainer" class="{{ $laporan->catatanPerbaikan?->foto_sesudah ? '' : 'd-none' }} mb-2">
                                        <img id="previewSesudahImg" 
                                             src="{{ $laporan->catatanPerbaikan?->foto_sesudah ? asset('storage/' . $laporan->catatanPerbaikan->foto_sesudah) : '#' }}" 
                                             alt="Pratinjau Foto Sesudah" class="img-fluid rounded border" style="max-height: 160px;">
                                    </div>
                                    <div class="small fw-semibold" style="color: var(--teks-judul);">
                                        {{ $laporan->catatanPerbaikan?->foto_sesudah ? 'Ganti Foto Sesudah' : '+ Unggah Foto Sesudah' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">Kondisi setelah diperbaiki</div>
                                </label>
                                @error('foto_sesudah')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                    </div>

                    @if (! $isSelesai)
                        <div class="d-flex flex-column flex-sm-row justify-content-between gap-3 pt-3 border-top" style="border-color: var(--border-kartu) !important;">
                            <button type="submit" class="btn btn-sekunder">
                                Simpan Catatan Sementara
                            </button>
                            <button type="button" class="btn btn-utama px-4" onclick="submitSelesai()">
                                Tandai Sebagai Selesai &#10003;
                            </button>
                        </div>
                    @else
                        <div class="text-end pt-3 border-top" style="border-color: var(--border-kartu) !important;">
                            <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-sekunder">
                                &larr; Kembali ke Tugas Saya
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewSebelum(event) {
    const input = event.target;
    const container = document.getElementById('previewSebelumContainer');
    const img = document.getElementById('previewSebelumImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            container.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewSesudah(event) {
    const input = event.target;
    const container = document.getElementById('previewSesudahContainer');
    const img = document.getElementById('previewSesudahImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            container.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function submitSelesai() {
    const catatan = document.getElementById('catatan').value.trim();
    if (!catatan || catatan.length < 5) {
        alert('Catatan perbaikan wajib diisi minimal 5 karakter sebelum menandai pekerjaan selesai.');
        document.getElementById('catatan').focus();
        return;
    }

    if (confirm('Apakah Anda yakin perbaikan fasilitas ini telah selesai dan siap ditandai Selesai?')) {
        const form = document.getElementById('formPekerjaan');
        form.action = "{{ route('teknisi.tugas.selesai', $laporan->id) }}";
        form.submit();
    }
}
</script>
@endpush
