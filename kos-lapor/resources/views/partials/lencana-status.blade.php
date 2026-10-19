{{-- Partial Lencana Status Laporan --}}
@php
    $statusNama = $status ?? 'Menunggu Verifikasi';
    $kelas = match ($statusNama) {
        'Menunggu Verifikasi' => 'badge-status-menunggu-verifikasi',
        'Diverifikasi'        => 'badge-status-diverifikasi',
        'Teknisi Ditugaskan'  => 'badge-status-teknisi-ditugaskan',
        'Sedang Diperbaiki'   => 'badge-status-sedang-diperbaiki',
        'Selesai'             => 'badge-status-selesai',
        'Ditolak'             => 'badge-status-ditolak',
        default               => 'badge-status-menunggu-verifikasi',
    };
@endphp

<span class="badge-status {{ $kelas }}">
    {{ $statusNama }}
</span>
