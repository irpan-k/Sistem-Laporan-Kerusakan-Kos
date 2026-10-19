{{-- Partial Lencana Prioritas Laporan --}}
@php
    $prioritasNama = $prioritas ?? '-';
    $kelasPrio = match ($prioritasNama) {
        'Darurat' => 'badge-prioritas-darurat',
        'Tinggi'  => 'badge-prioritas-tinggi',
        'Sedang'  => 'badge-prioritas-sedang',
        'Rendah'  => 'badge-prioritas-rendah',
        default   => 'badge-secondary',
    };
@endphp

@if ($prioritasNama && $prioritasNama !== '-')
    <span class="badge-prioritas {{ $kelasPrio }}">
        {{ $prioritasNama }}
    </span>
@else
    <span class="text-muted" style="font-size: 0.85rem;">-</span>
@endif
