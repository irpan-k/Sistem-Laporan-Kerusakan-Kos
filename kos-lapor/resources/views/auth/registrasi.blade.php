@extends('layouts.tamu')

@section('title', 'Buat Akun Penghuni | KOS Sistem Laporan')

@section('content')
<div class="card kos-card shadow-sm my-4" style="max-width: 540px; width: 100%;">
    <div class="card-header text-center py-3 border-0">
        <span class="badge mb-2" style="background-color: var(--btn-aksen); color: var(--teks-judul); font-size: 0.75rem; letter-spacing: 0.5px;">
            REGISTRASI
        </span>
        <h1 class="h4 mb-1" style="color: var(--teks-judul); font-weight: 700;">Buat Akun Penghuni</h1>
        <p class="text-muted small mb-0">Isi data dengan benar untuk membuat akun.</p>
    </div>

    <div class="card-body px-4 py-3">
        <!-- Notifikasi Galat Global (bila ada) -->
        @if (session('error'))
            <div class="alert-kos-gagal mb-3" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ url('/registrasi') }}" method="POST">
            @csrf

            <!-- 1. Nama -->
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" 
                       class="form-control @error('nama') is-invalid @enderror" 
                       id="nama" 
                       name="nama" 
                       value="{{ old('nama') }}" 
                       placeholder="Contoh: Budi Santoso" 
                       maxlength="100" 
                       required 
                       autofocus>
                @error('nama')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- 2. Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="nama@email.com" 
                       maxlength="150" 
                       required>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- 3. Nomor HP dan Nomor Kamar/Unit (Dua Kolom Sebaris) -->
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label for="no_hp" class="form-label">Nomor HP</label>
                    <input type="tel" 
                           class="form-control @error('no_hp') is-invalid @enderror" 
                           id="no_hp" 
                           name="no_hp" 
                           value="{{ old('no_hp') }}" 
                           placeholder="08123456789" 
                           required>
                    @error('no_hp')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="nomor_kamar" class="form-label">Nomor Kamar/Unit</label>
                    <select class="form-select @error('nomor_kamar') is-invalid @enderror" 
                            id="nomor_kamar" 
                            name="nomor_kamar" 
                            required>
                        <option value="">Pilih Kamar...</option>
                        @if (isset($kamarKosong) && $kamarKosong->count() > 0)
                            @foreach ($kamarKosong as $kamar)
                                <option value="{{ $kamar->nomor_kamar }}" {{ old('nomor_kamar') == $kamar->nomor_kamar ? 'selected' : '' }}>
                                    {{ $kamar->nomor_kamar }} (Gedung {{ $kamar->gedung }}, Lt. {{ $kamar->lantai }} - {{ $kamar->tipe_kamar }})
                                </option>
                            @endforeach
                        @else
                            <option value="" disabled>Tidak ada kamar kosong</option>
                        @endif
                    </select>
                    @error('nomor_kamar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- 4. Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Minimal 8 karakter" 
                       required>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- 5. Konfirmasi Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" 
                       class="form-control" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       placeholder="Ulangi password" 
                       required>
            </div>

            <!-- Tombol Daftar -->
            <button type="submit" class="btn btn-primary w-100 py-2 mb-2">
                Daftar
            </button>
        </form>
    </div>

    <!-- Tautan Bawah (SPEC.md Bagian 10.4 Halaman 3) -->
    <div class="card-footer px-4 py-3 text-center border-0" style="background-color: rgba(253, 246, 238, 0.4);">
        <span class="text-muted small">Sudah punya akun? </span>
        <a href="{{ url('/login') }}" class="small fw-semibold text-decoration-none" style="color: var(--btn-utama);">
            Login
        </a>
    </div>
</div>
@endsection
