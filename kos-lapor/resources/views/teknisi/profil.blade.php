@extends('layouts.app')

@section('title', 'Profil Teknisi | KOS Sistem Laporan')
@section('judul_halaman', 'Profil Teknisi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Kartu Kepala (Profil Teknisi) --}}
        <div class="card kos-card mb-4">
            <div class="card-body kos-card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative">
                        @if ($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" 
                                 class="rounded-circle object-fit-cover border" 
                                 style="width: 72px; height: 72px; border-color: var(--border-kartu) !important;" id="fotoPreview">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold fs-3" 
                                 style="width: 72px; height: 72px; background-color: var(--sidebar-bg);" id="fotoPlaceholder">
                                {{ strtoupper(substr($user->nama, 0, 1)) }}
                            </div>
                            <img src="" alt="Pratinjau Foto" class="rounded-circle object-fit-cover border d-none" 
                                 style="width: 72px; height: 72px; border-color: var(--border-kartu) !important;" id="fotoPreview">
                        @endif
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h3 class="h5 mb-0 fw-bold" style="color: var(--teks-judul);">{{ $user->nama }}</h3>
                            @if (($user->teknisi->status_teknisi ?? 'Aktif') === 'Aktif')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aktif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Nonaktif</span>
                            @endif
                        </div>
                        <div class="text-muted small mt-1">
                            Teknisi &bull; Keahlian: <strong>{{ $user->teknisi->keahlian ?? 'Teknisi Umum' }}</strong>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="foto" class="btn btn-sm btn-sekunder cursor-pointer mb-0">
                        Ubah Foto Profil
                    </label>
                </div>
            </div>
        </div>

        <form action="{{ route('teknisi.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Input File Tersembunyi --}}
            <input type="file" name="foto" id="foto" class="d-none @error('foto') is-invalid @enderror" 
                   accept="image/png, image/jpeg, image/jpg" onchange="previewAvatar(this)">
            @error('foto')
                <div class="alert alert-danger py-2 mb-3">{{ $message }}</div>
            @enderror

            {{-- Kartu Data Akun --}}
            <div class="card kos-card mb-4">
                <div class="card-header kos-card-header">
                    <span>Data Akun</span>
                </div>
                <div class="card-body kos-card-body p-4">
                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nama" id="nama" 
                               class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama', $user->nama) }}" required maxlength="100">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" class="form-control bg-light" 
                                   value="{{ $user->email }}" readonly title="Email tidak dapat diubah">
                            <div class="form-text small text-muted">Email untuk masuk ke sistem (hanya-baca).</div>
                        </div>
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">
                                Nomor HP / WhatsApp <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="no_hp" id="no_hp" 
                                   class="form-control @error('no_hp') is-invalid @enderror" 
                                   value="{{ old('no_hp', $user->no_hp) }}" required placeholder="Contoh: 08123456789">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Keahlian Teknisi</label>
                            <input type="text" class="form-control bg-light" readonly 
                                   value="{{ $user->teknisi->keahlian ?? '-' }}">
                            <div class="form-text small text-muted">Hanya dapat diubah oleh admin kos.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Teknisi</label>
                            <input type="text" class="form-control bg-light" readonly 
                                   value="{{ $user->teknisi->status_teknisi ?? 'Aktif' }}">
                            <div class="form-text small text-muted">Status penugasan perbaikan (hanya-baca).</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kartu Ubah Password --}}
            <div class="card kos-card mb-4">
                <div class="card-header kos-card-header">
                    <span>Ubah Password</span>
                </div>
                <div class="card-body kos-card-body p-4">
                    <p class="small text-muted mb-3">Kosongkan jika tidak ingin mengubah password.</p>

                    <div class="mb-3">
                        <label for="password_lama" class="form-label">Password Lama</label>
                        <input type="password" name="password_lama" id="password_lama" 
                               class="form-control @error('password_lama') is-invalid @enderror" 
                               placeholder="Masukkan password saat ini jika ingin mengganti">
                        @error('password_lama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password_baru" class="form-label">Password Baru</label>
                            <input type="password" name="password_baru" id="password_baru" 
                                   class="form-control @error('password_baru') is-invalid @enderror" 
                                   placeholder="Minimal 8 karakter">
                            @error('password_baru')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_baru_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_baru_confirmation" id="password_baru_confirmation" 
                                   class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi Bawah --}}
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2">
                    <a href="{{ route('teknisi.dashboard') }}" class="btn btn-sekunder">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-utama">
                        Simpan Perubahan
                    </button>
                </div>
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalLogout">
                    Logout
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('fotoPreview');
                const placeholder = document.getElementById('fotoPlaceholder');
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if (placeholder) {
                    placeholder.classList.add('d-none');
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush

