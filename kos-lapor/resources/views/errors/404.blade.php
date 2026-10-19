@extends('layouts.tamu')

@section('title', '404 - Halaman Tidak Ditemukan | KOS Sistem Laporan')

@section('content')
<div class="error-page-wrapper">
    <div class="error-card">
        <div class="error-code">404</div>
        <h1 class="error-title">Halaman Tidak Ditemukan</h1>
        <p class="error-desc">Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan.</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ url('/') }}" class="btn btn-secondary">Ke Beranda</a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
                @elseif (auth()->user()->role === 'teknisi')
                    <a href="{{ url('/teknisi/dashboard') }}" class="btn btn-primary">Dashboard Teknisi</a>
                @else
                    <a href="{{ url('/penghuni/dashboard') }}" class="btn btn-primary">Dashboard Penghuni</a>
                @endif
            @else
                <a href="{{ url('/login') }}" class="btn btn-primary">Halaman Login</a>
            @endauth
        </div>
    </div>
</div>
@endsection
