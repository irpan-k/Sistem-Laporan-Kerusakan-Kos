@extends('layouts.app')

@section('title', 'Profil Pengguna | KOS Sistem Laporan')
@section('judul_halaman', 'Profil Pengguna')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Profil Penghuni</span>
                <span class="badge" style="background-color: var(--btn-aksen); color: var(--teks-judul);">Penghuni Kos</span>
            </div>
            <div class="card-body kos-card-body p-4">
                <form action="{{ route('penghuni.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Lingkaran Foto Profil & Ubah Foto --}}
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--border-kartu) !important;">
                        <div class="position-relative">
                            @if ($user->foto)
                                <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" 
                                     class="rounded-circle object-fit-cover border" 
                                     style="width: 80px; height: 80px; border-color: var(--border-kartu) !important;" id="fotoPreview">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold fs-3" 
                                     style="width: 80px; height: 80px; background-color: var(--sidebar-bg);" id="fotoPlaceholder">
                                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                                </div>
                                <img src="" alt="Pratinjau Foto" class="rounded-circle object-fit-cover border d-none" 
                                     style="width: 80px; height: 80px; border-color: var(--border-kartu) !important;" id="fotoPreview">
                            @endif
                        </div>
                        <div>
                            <label for="foto" class="btn btn-sm btn-sekunder mb-1 cursor-pointer">
                                Ubah Foto Profil
                            </label>
                            <input type="file" name="foto" id="foto" class="d-none @error('foto') is-invalid @enderror" 
                                   accept="image/png, image/jpeg, image/jpg" onchange="previewAvatar(this)">
                            <div class="small text-muted">Format: JPG, JPEG, atau PNG (Maksimal 2 MB).</div>
                            @error('foto')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Data Diri & Kamar --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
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
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" class="form-control bg-light" 
                                   value="{{ $user->email }}" readonly title="Email tidak dapat diubah">
                            <div class="form-text small text-muted">Email digunakan untuk login (hanya-baca).</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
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
                        <div class="col-md-6">
                            <label class="form-label">Nomor Kamar & Lokasi</label>
                            <input type="text" class="form-control bg-light" readonly 
                                   value="Kamar {{ $user->penghuni->kamar->nomor_kamar ?? '-' }} (Gedung {{ $user->penghuni->kamar->gedung ?? '-' }}, Lantai {{ $user->penghuni->kamar->lantai ?? '-' }})">
                            <div class="form-text small text-muted">Hubungi admin jika Anda pindah kamar.</div>
                        </div>
                    </div>

                    {{-- Penggantian Password (Opsional) --}}
                    <div class="p-3 rounded border mb-4" style="background-color: var(--bg-halaman);">
                        <h6 class="fw-bold mb-2" style="color: var(--teks-judul);">Ganti Password (Opsional)</h6>
                        <p class="small text-muted mb-3">Kosongkan bagian ini jika Anda tidak ingin mengubah password.</p>

                        <div class="mb-3">
                            <label for="password_lama" class="form-label">Password Saat Ini (Lama)</label>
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

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2">
                            <a href="{{ route('penghuni.dashboard') }}" class="btn btn-sekunder">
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

