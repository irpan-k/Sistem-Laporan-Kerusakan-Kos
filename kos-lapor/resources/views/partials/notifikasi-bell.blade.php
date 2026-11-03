{{-- Partial Lonceng Notifikasi (SPEC.md Bagian 6.3) --}}
@php
    $userLogin = auth()->user();
    $notifBelumDibaca = $userLogin ? \App\Models\Notifikasi::where('user_id', $userLogin->id)->where('status_baca', false)->count() : 0;
    $daftarNotif = $userLogin ? \App\Models\Notifikasi::where('user_id', $userLogin->id)->latest('tanggal')->take(5)->get() : collect();
@endphp

<div class="dropdown">
    <button class="notif-bell" type="button" id="dropdownNotifikasi" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
        </svg>
        @if ($notifBelumDibaca > 0)
            <span class="notif-badge-count">{{ $notifBelumDibaca }}</span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-0" aria-labelledby="dropdownNotifikasi" style="width: 320px; max-width: 90vw; background-color: var(--bg-kartu); border: 1px solid var(--border-kartu) !important; border-radius: 10px; overflow: hidden;">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--border-kartu) !important; background-color: rgba(111, 79, 56, 0.04);">
            <strong style="color: var(--teks-judul); font-size: 0.95rem;">Notifikasi</strong>
            @if ($notifBelumDibaca > 0)
                <span class="badge" style="background-color: var(--btn-utama); font-size: 0.7rem;">{{ $notifBelumDibaca }} baru</span>
            @endif
        </div>
        <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
            @forelse ($daftarNotif as $notif)
                <div class="list-group-item list-group-item-action p-2 px-3 {{ !$notif->status_baca ? 'bg-white' : '' }}" style="background-color: {{ !$notif->status_baca ? '#FFFFFF' : 'var(--bg-kartu)' }}; border-color: var(--border-kartu);">
                    <form action="{{ url('/notifikasi/' . $notif->id . '/baca') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-link text-start p-0 text-decoration-none w-100" style="color: inherit;">
                            <div class="small fw-semibold" style="color: var(--teks-judul);">{{ $notif->pesan }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                {{ \Carbon\Carbon::parse($notif->tanggal)->diffForHumans() }}
                            </div>
                        </button>
                    </form>
                </div>
            @empty
                <div class="p-3 text-center text-muted small">Tidak ada notifikasi baru</div>
            @endforelse
        </div>
    </div>
</div>
