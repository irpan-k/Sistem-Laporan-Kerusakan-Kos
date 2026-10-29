@extends('layouts.app')

@section('title', 'Detail Tugas ' . $laporan->kode_laporan . ' | KOS Sistem Laporan')
@section('judul_halaman', 'Detail Tugas ' . $laporan->kode_laporan)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-sm btn-sekunder">
            &larr; Kembali ke Tugas Saya
        </a>
        <span class="fw-bold fs-5" style="color: var(--teks-judul);">{{ $laporan->kode_laporan }}</span>
        @include('partials.lencana-status', ['status' => $laporan->status])
        @if ($laporan->prioritas)
            @include('partials.lencana-prioritas', ['prioritas' => $laporan->prioritas])
        @endif
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        {{-- Kartu Info Detail Tugas (SPEC.md Bagian 10.4 Poin 21) --}}
        <div class="card kos-card mb-4">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Rincian Tugas Perbaikan</span>
                @if ($laporan->status === \App\Support\StatusLaporan::TEKNISI_DITUGASKAN)
                    <form action="{{ route('teknisi.tugas.mulai', $laporan->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-utama" onclick="return confirm('Mulai perbaikan sekarang?')">
                            Mulai Pekerjaan
                        </button>
                    </form>
                @elseif (in_array($laporan->status, [\App\Support\StatusLaporan::SEDANG_DIPERBAIKI, \App\Support\StatusLaporan::SELESAI], true))
                    <a href="{{ route('teknisi.tugas.pekerjaan', $laporan->id) }}" class="btn btn-sm btn-utama">
                        Halaman Pekerjaan &rarr;
                    </a>
                @endif
            </div>
            <div class="card-body kos-card-body p-4">
                <h3 class="h5 fw-bold mb-3" style="color: var(--teks-judul);">
                    {{ $laporan->judul }}
                </h3>

                <div class="table-responsive mb-4">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted" style="width: 170px;">Nama Pelapor</td>
                                <td class="fw-semibold">
                                    : {{ $laporan->penghuni->user->nama ?? '-' }}
                                    <span class="text-muted fw-normal">({{ $laporan->penghuni->user->no_hp ?? '-' }})</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Lokasi Kerusakan</td>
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
                                <td class="text-muted">Jenis Kerusakan</td>
                                <td class="fw-semibold">: {{ $laporan->kategori->nama_kategori ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tingkat Prioritas</td>
                                <td>: @include('partials.lencana-prioritas', ['prioritas' => $laporan->prioritas])</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jadwal Perbaikan</td>
                                <td class="fw-semibold">
                                    : {{ $laporan->penugasan?->tanggal ? date('d/m/Y', strtotime($laporan->penugasan->tanggal)) : '-' }}
                                    pukul {{ substr($laporan->penugasan?->jam ?? '', 0, 5) }} WIB
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if ($laporan->penugasan?->catatan)
                    <div class="mb-4">
                        <div class="fw-semibold small text-muted mb-1">Catatan Admin untuk Anda:</div>
                        <div class="p-3 rounded border" style="background-color: #FFF9E6; border-color: #E3C79A !important;">
                            {{ $laporan->penugasan->catatan }}
                        </div>
                    </div>
                @endif

                <div class="mb-4">
                    <div class="fw-semibold small text-muted mb-1">Deskripsi Masalah dari Penghuni:</div>
                    <div class="p-3 rounded border" style="background-color: rgba(253, 246, 238, 0.5); white-space: pre-wrap;">{{ $laporan->deskripsi }}</div>
                </div>

                {{-- Foto Kerusakan dari Pelapor --}}
                <div>
                    <div class="fw-semibold small text-muted mb-2">Foto Kerusakan dari Penghuni:</div>
                    @if ($laporan->foto)
                        <div class="text-center p-2 rounded border" style="background-color: #FFFFFF;">
                            <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Kerusakan" 
                                 class="img-fluid rounded" style="max-height: 350px; object-fit: contain;">
                        </div>
                    @else
                        <div class="p-3 rounded border text-center text-muted" style="background-color: rgba(253, 246, 238, 0.5);">
                            Penghuni tidak menyertakan foto kerusakan.
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-footer kos-card-footer d-flex justify-content-between align-items-center p-3">
                <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-sekunder">
                    &larr; Kembali
                </a>
                @if ($laporan->status === \App\Support\StatusLaporan::TEKNISI_DITUGASKAN)
                    <form action="{{ route('teknisi.tugas.mulai', $laporan->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-utama" onclick="return confirm('Mulai perbaikan sekarang?')">
                            Mulai Perbaikan &rarr;
                        </button>
                    </form>
                @elseif (in_array($laporan->status, [\App\Support\StatusLaporan::SEDANG_DIPERBAIKI, \App\Support\StatusLaporan::SELESAI], true))
                    <a href="{{ route('teknisi.tugas.pekerjaan', $laporan->id) }}" class="btn btn-utama">
                        Buka Halaman Pekerjaan &rarr;
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
