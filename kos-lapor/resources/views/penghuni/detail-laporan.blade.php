@extends('layouts.app')

@section('title', 'Detail Laporan ' . $laporan->kode_laporan . ' | KOS Sistem Laporan')
@section('judul_halaman', 'Detail Laporan ' . $laporan->kode_laporan)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('penghuni.laporan.index') }}" class="btn btn-sm btn-sekunder">
            &larr; Kembali
        </a>
        <span class="fw-bold fs-5" style="color: var(--teks-judul);">{{ $laporan->kode_laporan }}</span>
        @include('partials.lencana-status', ['status' => $laporan->status])
        @if ($laporan->prioritas)
            @include('partials.lencana-prioritas', ['prioritas' => $laporan->prioritas])
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Detail Informasi & Foto --}}
    <div class="col-lg-7">
        <div class="card kos-card mb-4">
            <div class="card-header kos-card-header">
                Informasi Laporan
            </div>
            <div class="card-body kos-card-body">
                <h3 class="h5 fw-bold mb-3" style="color: var(--teks-judul);">
                    {{ $laporan->judul }}
                </h3>

                <div class="table-responsive mb-4">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted" style="width: 140px;">Kategori</td>
                                <td class="fw-semibold">: {{ $laporan->kategori->nama_kategori ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Lokasi Kamar</td>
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
                                <td class="text-muted">Tanggal Lapor</td>
                                <td class="fw-semibold">: {{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('d/m/Y') : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mb-4">
                    <div class="fw-semibold mb-1" style="color: var(--teks-judul);">Deskripsi Kerusakan:</div>
                    <div class="p-3 rounded border" style="background-color: rgba(253, 246, 238, 0.5); white-space: pre-wrap; font-size: 0.95rem;">{{ $laporan->deskripsi }}</div>
                </div>

                {{-- Foto Kerusakan --}}
                <div class="mb-2">
                    <div class="fw-semibold mb-2" style="color: var(--teks-judul);">Foto Bukti Kerusakan:</div>
                    @if ($laporan->foto)
                        <div class="text-center p-2 rounded border" style="background-color: #FFFFFF;">
                            <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Kerusakan" 
                                 class="img-fluid rounded" style="max-height: 350px; object-fit: contain;">
                        </div>
                    @else
                        <div class="p-4 rounded border text-center text-muted" style="background-color: rgba(253, 246, 238, 0.5);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="mb-1 text-muted">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <div class="small">Tidak ada foto kerusakan yang diunggah.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Info Teknisi & Jadwal (Bila sudah ditugaskan) --}}
        @if ($laporan->penugasan)
            <div class="card kos-card mb-4">
                <div class="card-header kos-card-header d-flex align-items-center justify-content-between">
                    <span>Teknisi & Jadwal Perbaikan</span>
                    <span class="badge" style="background-color: var(--btn-utama); color: #fff;">Ditugaskan</span>
                </div>
                <div class="card-body kos-card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="small text-muted">Nama Teknisi</div>
                            <div class="fw-bold fs-6" style="color: var(--teks-judul);">
                                {{ $laporan->penugasan->teknisi->user->nama ?? '-' }}
                            </div>
                            <div class="small text-muted">
                                Keahlian: {{ $laporan->penugasan->teknisi->keahlian ?? '-' }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small text-muted">Jadwal Perbaikan</div>
                            <div class="fw-bold fs-6" style="color: var(--teks-judul);">
                                {{ $laporan->penugasan->tanggal ? date('d/m/Y', strtotime($laporan->penugasan->tanggal)) : '-' }}
                                <span class="fw-normal text-muted">pukul</span>
                                {{ substr($laporan->penugasan->jam, 0, 5) }} WIB
                            </div>
                        </div>
                        @if ($laporan->penugasan->catatan)
                            <div class="col-12">
                                <div class="small text-muted">Catatan Pengelola:</div>
                                <div class="p-2 rounded bg-light border small">
                                    {{ $laporan->penugasan->catatan }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Dokumentasi Perbaikan (Bila sudah ada catatan perbaikan) --}}
        @if ($laporan->catatanPerbaikan)
            <div class="card kos-card mb-4">
                <div class="card-header kos-card-header">
                    Dokumentasi Perbaikan oleh Teknisi
                </div>
                <div class="card-body kos-card-body">
                    @if ($laporan->catatanPerbaikan->catatan)
                        <div class="mb-3">
                            <div class="fw-semibold small text-muted">Catatan Teknisi:</div>
                            <div class="p-2 rounded border bg-light">
                                {{ $laporan->catatanPerbaikan->catatan }}
                            </div>
                        </div>
                    @endif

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
    </div>

    {{-- Kolom Kanan: Timeline Riwayat Status (Bagian 10.4 Poin 7) --}}
    <div class="col-lg-5">
        <div class="card kos-card">
            <div class="card-header kos-card-header">
                Timeline Status Perbaikan
            </div>
            <div class="card-body kos-card-body p-4">
                @php
                    $semuaTahap = [
                        'Menunggu Verifikasi' => 'Laporan dikirim',
                        'Diverifikasi'        => 'Diverifikasi oleh admin',
                        'Teknisi Ditugaskan'  => 'Teknisi ditugaskan',
                        'Sedang Diperbaiki'   => 'Sedang diperbaiki',
                        'Selesai'             => 'Selesai',
                    ];

                    $riwayatMap = $laporan->riwayatStatus->keyBy('status');
                    $apakahDitolak = $laporan->status === \App\Support\StatusLaporan::DITOLAK;
                @endphp

                <div class="timeline-kos">
                    @if ($apakahDitolak)
                        {{-- Kasus Laporan Ditolak --}}
                        <div class="timeline-item completed">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="fw-bold" style="color: var(--teks-judul);">Laporan Dikirim</div>
                                <div class="small text-muted">
                                    {{ $riwayatMap['Menunggu Verifikasi'] ? \Carbon\Carbon::parse($riwayatMap['Menunggu Verifikasi']->tanggal)->format('d/m/Y H:i') : '' }}
                                </div>
                            </div>
                        </div>

                        <div class="timeline-item rejected">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content" style="border-color: #D89887; background-color: #F8E3DD;">
                                <div class="fw-bold text-danger">Laporan Ditolak</div>
                                <div class="small text-muted mb-1">
                                    {{ $riwayatMap['Ditolak'] ? \Carbon\Carbon::parse($riwayatMap['Ditolak']->tanggal)->format('d/m/Y H:i') : '' }}
                                </div>
                                <div class="small" style="color: #8C2F1A;">
                                    <strong>Alasan:</strong> {{ $riwayatMap['Ditolak']->keterangan ?? 'Tidak ada keterangan.' }}
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Kasus Normal Berjalan --}}
                        @php
                            $tahapIndex = [
                                'Menunggu Verifikasi' => 1,
                                'Diverifikasi'        => 2,
                                'Teknisi Ditugaskan'  => 3,
                                'Sedang Diperbaiki'   => 4,
                                'Selesai'             => 5,
                            ];
                            $currentIndex = $tahapIndex[$laporan->status] ?? 1;
                        @endphp

                        @foreach ($semuaTahap as $stKey => $stLabel)
                            @php
                                $stepIdx = $tahapIndex[$stKey];
                                $riwayatItem = $riwayatMap->get($stKey);
                                $isCompleted = $stepIdx <= $currentIndex;
                                $isActive = $stepIdx === $currentIndex;
                                $isFaded = $stepIdx > $currentIndex;
                            @endphp

                            <div class="timeline-item {{ $isActive ? 'active' : ($isCompleted ? 'completed' : 'faded') }}">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="fw-bold {{ $isActive ? 'text-primary' : '' }}" style="color: {{ $isActive ? 'var(--btn-utama)' : 'var(--teks-judul)' }};">
                                        {{ $stLabel }}
                                    </div>
                                    @if ($riwayatItem)
                                        <div class="small text-muted">
                                            {{ \Carbon\Carbon::parse($riwayatItem->tanggal)->format('d/m/Y H:i') }}
                                        </div>
                                        @if ($riwayatItem->keterangan && $riwayatItem->keterangan !== $stLabel)
                                            <div class="small mt-1 text-secondary">
                                                {{ $riwayatItem->keterangan }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="small text-muted fst-italic">Menunggu proses...</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                {{-- Status Selesai & Feedback (SPEC.md Bagian 6.7 & Bagian 10.4 Halaman 7 & 8) --}}
                @if ($laporan->status === \App\Support\StatusLaporan::SELESAI)
                    <div class="mt-4 p-3 rounded border" style="background-color: #F8EFE4; border-color: var(--btn-aksen) !important;">
                        <div class="fw-bold mb-1" style="color: var(--teks-judul);">Perbaikan Telah Selesai</div>
                        
                        @if ($laporan->feedback)
                            <div class="text-muted small mb-2">Ulasan kepuasan Anda telah tersimpan:</div>
                            <div class="p-3 bg-white rounded border mb-2">
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span style="color: {{ $i <= $laporan->feedback->rating ? '#D98A3A' : '#D9C3A5' }}; font-size: 1.25rem;">
                                            &#9733;
                                        </span>
                                    @endfor
                                    <span class="ms-2 fw-bold text-dark">{{ $laporan->feedback->rating }} / 5</span>
                                </div>
                                @if ($laporan->feedback->komentar)
                                    <div class="small text-muted fst-italic">
                                        "{{ $laporan->feedback->komentar }}"
                                    </div>
                                @else
                                    <div class="small text-muted fst-italic">Tidak ada komentar tertulis.</div>
                                @endif
                            </div>
                        @else
                            <div class="small text-muted mb-3">Fasilitas telah selesai diperbaiki oleh teknisi. Bagaimana penilaian Anda atas perbaikannya?</div>
                            <button type="button" class="btn btn-utama w-100 py-2" data-bs-toggle="modal" data-bs-target="#modalFeedback">
                                &#9733; Beri Feedback
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Feedback (SPEC.md Bagian 10.4 Halaman 8) --}}
@if ($laporan->status === \App\Support\StatusLaporan::SELESAI && !$laporan->feedback)
<div class="modal fade" id="modalFeedback" tabindex="-1" aria-labelledby="modalFeedbackLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--bg-kartu); border: 1px solid var(--border-kartu); border-radius: 12px;">
            <div class="modal-header border-bottom" style="border-color: var(--border-kartu) !important;">
                <h5 class="modal-title fw-bold" id="modalFeedbackLabel" style="color: var(--teks-judul);">
                    Feedback Laporan {{ $laporan->kode_laporan }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('penghuni.laporan.feedback', $laporan->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-center">
                    <p class="mb-3 fw-semibold" style="color: var(--teks-judul); font-size: 1.05rem;">
                        Seberapa puas perbaikannya?
                    </p>

                    {{-- Pilihan 5 Bintang --}}
                    <div class="d-flex justify-content-center gap-2 mb-3 star-rating-container" id="starContainer">
                        @for ($i = 1; $i <= 5; $i++)
                            <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" class="d-none" required {{ old('rating') == $i ? 'checked' : ($i === 5 ? 'checked' : '') }}>
                            <label for="star{{ $i }}" class="star-label fs-1 cursor-pointer" data-star="{{ $i }}" style="cursor: pointer; color: #D98A3A; user-select: none;">
                                &#9733;
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    {{-- Kotak Komentar --}}
                    <div class="text-start mt-3">
                        <label for="komentar" class="form-label small">Komentar <span class="text-muted fw-normal">(Opsional, Maks. 500 karakter)</span></label>
                        <textarea name="komentar" id="komentar" rows="3" class="form-control" 
                                  placeholder="Tulis komentar...">{{ old('komentar') }}</textarea>
                        @error('komentar')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer border-top d-flex justify-content-end gap-2" style="border-color: var(--border-kartu) !important;">
                    <button type="button" class="btn btn-sekunder" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-utama px-4">
                        Kirim Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const stars = document.querySelectorAll('.star-label');
    const radios = document.querySelectorAll('input[name="rating"]');

    function updateStars(val) {
        stars.forEach(star => {
            const starVal = parseInt(star.getAttribute('data-star'));
            if (starVal <= val) {
                star.style.color = '#D98A3A';
            } else {
                star.style.color = '#D9C3A5';
            }
        });
    }

    // Set initial display
    const checkedRadio = document.querySelector('input[name="rating"]:checked');
    if (checkedRadio) {
        updateStars(parseInt(checkedRadio.value));
    }

    stars.forEach(star => {
        star.addEventListener('click', function () {
            const val = parseInt(this.getAttribute('data-star'));
            const targetRadio = document.getElementById('star' + val);
            if (targetRadio) {
                targetRadio.checked = true;
                updateStars(val);
            }
        });

        star.addEventListener('mouseenter', function () {
            const val = parseInt(this.getAttribute('data-star'));
            updateStars(val);
        });
    });

    const starContainer = document.getElementById('starContainer');
    if (starContainer) {
        starContainer.addEventListener('mouseleave', function () {
            const activeRadio = document.querySelector('input[name="rating"]:checked');
            if (activeRadio) {
                updateStars(parseInt(activeRadio.value));
            }
        });
    }
});
</script>
@endpush
