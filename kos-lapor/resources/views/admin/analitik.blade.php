@extends('layouts.app')

@section('title', 'Laporan dan Analitik | KOS Sistem Laporan')
@section('judul_halaman', 'Laporan dan Analitik')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="kos-card p-4">
            <h2 class="h4 mb-1" style="color: var(--teks-judul); font-weight: 700;">
                Laporan dan Analitik
            </h2>
            <p class="text-muted mb-0">
                Statistik pemantauan kinerja penanganan kerusakan fasilitas kos dalam 6 bulan terakhir.
            </p>
        </div>
    </div>
</div>

{{-- Empat Kartu Indikator Utama (SPEC.md Bagian 10.4 Halaman 18) --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="metric-card h-100">
            <div class="metric-label">Laporan / Bulan Ini</div>
            <div class="metric-value">{{ $laporanBulanIni }}</div>
            <div class="small text-muted mt-2">Bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="metric-card h-100 highlight-tan">
            <div class="metric-label" style="color: var(--sidebar-bg);">Rata-rata Selesai</div>
            <div class="metric-value" style="color: var(--sidebar-bg);">{{ $rataRataSelesai }}</div>
            <div class="small text-muted mt-2">Sejak tanggal dilaporkan</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="metric-card h-100">
            <div class="metric-label">Teknisi Terbanyak</div>
            <div class="metric-value fs-4 text-truncate" title="{{ $teknisiTerbanyak }}">
                {{ $teknisiTerbanyak }}
            </div>
            <div class="small text-muted mt-2">Paling banyak ditugaskan</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="metric-card h-100">
            <div class="metric-label">Kategori Terbanyak</div>
            <div class="metric-value fs-4 text-truncate" title="{{ $kategoriTerbanyak }}">
                {{ $kategoriTerbanyak }}
            </div>
            <div class="small text-muted mt-2">Kerusakan paling sering</div>
        </div>
    </div>
</div>

{{-- Kartu Grafik Jumlah Laporan Per Bulan (Chart.js) --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Grafik Jumlah Laporan per Bulan (6 Bulan Terakhir)</span>
                <span class="badge" style="background-color: var(--btn-aksen); color: var(--teks-judul);">Batang Bulanan</span>
            </div>
            <div class="card-body kos-card-body p-4">
                <div style="position: relative; height: 320px; width: 100%;">
                    <canvas id="grafikLaporan"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tiga Tabel Ringkas di Bawah (Per Status, Per Prioritas, Per Kategori) --}}
<div class="row g-4">
    {{-- Tabel Ringkas Per Status --}}
    <div class="col-lg-4 col-md-6">
        <div class="card kos-card h-100 mb-0">
            <div class="card-header kos-card-header">
                <span>Ringkasan per Status</span>
            </div>
            <div class="card-body kos-card-body p-0">
                <div class="table-responsive">
                    <table class="table kos-table mb-0">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th class="text-end" style="width: 90px;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporanPerStatus as $st => $jml)
                                <tr>
                                    <td>
                                        @include('partials.lencana-status', ['status' => $st])
                                    </td>
                                    <td class="text-end fw-bold">{{ $jml }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Ringkas Per Prioritas --}}
    <div class="col-lg-4 col-md-6">
        <div class="card kos-card h-100 mb-0">
            <div class="card-header kos-card-header">
                <span>Ringkasan per Prioritas</span>
            </div>
            <div class="card-body kos-card-body p-0">
                <div class="table-responsive">
                    <table class="table kos-table mb-0">
                        <thead>
                            <tr>
                                <th>Tingkat Prioritas</th>
                                <th class="text-end" style="width: 90px;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporanPerPrioritas as $prio => $jml)
                                <tr>
                                    <td>
                                        @if ($prio === 'Belum Ditentukan')
                                            <span class="text-muted fst-italic">Belum Ditentukan</span>
                                        @else
                                            @include('partials.lencana-prioritas', ['prioritas' => $prio])
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold">{{ $jml }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Ringkas Per Kategori --}}
    <div class="col-lg-4 col-md-12">
        <div class="card kos-card h-100 mb-0">
            <div class="card-header kos-card-header">
                <span>Ringkasan per Kategori</span>
            </div>
            <div class="card-body kos-card-body p-0">
                <div class="table-responsive">
                    <table class="table kos-table mb-0">
                        <thead>
                            <tr>
                                <th>Kategori Fasilitas</th>
                                <th class="text-end" style="width: 90px;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategoriList as $kat)
                                <tr>
                                    <td class="fw-semibold" style="color: var(--teks-judul);">
                                        {{ $kat->nama_kategori }}
                                    </td>
                                    <td class="text-end fw-bold">{{ $kat->laporan_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-3 text-muted">Belum ada kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('grafikLaporan');
        if (!ctx) return;

        const labelsBulan = @json($bulanGrafik);
        const dataJumlah = @json($dataGrafik);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsBulan,
                datasets: [{
                    label: 'Jumlah Laporan Kerusakan',
                    data: dataJumlah,
                    backgroundColor: '#D98A3A',
                    borderColor: '#8B6A4E',
                    borderWidth: 1,
                    borderRadius: 6,
                    hoverBackgroundColor: '#ECB66E'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#6F4F38',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FDF6EE',
                        borderColor: '#D9C3A5',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                return context.parsed.y + ' laporan kerusakan';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#7E6B5C',
                            font: {
                                family: 'Inter, sans-serif'
                            }
                        },
                        grid: {
                            color: 'rgba(217, 195, 165, 0.4)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#4A3426',
                            font: {
                                family: 'Inter, sans-serif',
                                weight: '600'
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endpush

