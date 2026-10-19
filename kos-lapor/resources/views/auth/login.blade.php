@extends('layouts.tamu')

@section('title', 'Masuk ke Sistem | KOS Sistem Laporan')

@section('content')
<div class="card kos-card shadow-sm" style="max-width: 440px; width: 100%;">
    <div class="card-header text-center py-3 border-0">
        <a href="{{ url('/') }}" class="text-decoration-none">
            <span class="badge" style="background-color: var(--btn-utama); color: #fff; font-size: 0.75rem; letter-spacing: 0.5px;">
                KOS SISTEM LAPORAN
            </span>
        </a>
        <h1 class="h4 mt-2 mb-1" style="color: var(--teks-judul); font-weight: 700;">Masuk ke Sistem</h1>
        <p class="text-muted small mb-0">Silakan masukkan email dan password akun Anda.</p>
    </div>

    <div class="card-body px-4 py-3">
        <!-- Bar Pesan Kesalahan / Sukses (SPEC.md Bagian 6.5 & 10.4 Halaman 2) -->
        @if (session('error'))
            <div class="alert-kos-gagal mb-3" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                    </svg>
                    <div>{{ session('error') }}</div>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-kos-gagal mb-3" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                    </svg>
                    <div>
                        @if ($errors->has('email') || $errors->has('password'))
                            Email atau password salah.
                        @else
                            {{ $errors->first() }}
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if (session('sukses'))
            <div class="alert-kos-sukses mb-3" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                    </svg>
                    <div>{{ session('sukses') }}</div>
                </div>
            </div>
        @endif

        <!-- Formulir Login -->
        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="nama@email.com" 
                       required 
                       autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Masukkan password" 
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                Login
            </button>
        </form>
    </div>

    <!-- Tautan Bawah (SPEC.md Bagian 6.5 & 10.4 Halaman 2) -->
    <div class="card-footer px-4 py-3 d-flex justify-content-between align-items-center" style="background-color: rgba(253, 246, 238, 0.4);">
        <span class="text-muted small">Lupa password? Hubungi admin.</span>
        <a href="{{ url('/registrasi') }}" class="small fw-semibold text-decoration-none" style="color: var(--btn-utama);">
            Daftar penghuni &rarr;
        </a>
    </div>
</div>
@endsection
