@extends('layouts.tamu')

@section('title', 'Demo Layout Tamu | KOS Sistem Laporan')

@section('content')
<div class="card kos-card shadow-sm" style="max-width: 520px; width: 100%;">
    <div class="card-header text-center py-3">
        <span class="badge" style="background-color: var(--btn-utama); font-size: 0.8rem; letter-spacing: 0.5px;">KOS SISTEM LAPORAN</span>
        <h2 class="h4 mt-2 mb-1" style="color: var(--teks-judul); font-weight: 700;">Contoh Layout Tamu</h2>
        <p class="text-muted small mb-0">Halaman tanpa sidebar (digunakan untuk Landing, Login, dan Registrasi)</p>
    </div>
    <div class="card-body p-4">
        <div class="alert-kos-sukses mb-3">
            Contoh pesan sukses menggunakan token desain SPEC.md
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="nama@email.com" value="penghuni@kos.test" readonly>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" value="password" readonly>
        </div>

        <div class="d-grid gap-2">
            <button class="btn btn-primary" type="button">Tombol Utama (Oranye)</button>
            <a href="{{ url('/demo/penghuni') }}" class="btn btn-secondary text-center">Kembali ke Demo Bersidebar</a>
        </div>
    </div>
</div>
@endsection
