@extends('layouts.tamu')

@section('title', 'KOS Sistem Laporan - Laporkan Kerusakan Tanpa Ribet')

@section('content_raw')
<!-- Bar Atas Navigasi (SPEC.md Bagian 10.4 Halaman 1) -->
<nav class="navbar navbar-expand-lg sticky-top border-bottom" style="background-color: var(--bg-kartu); border-color: var(--border-kartu) !important;">
    <div class="container py-1">
        <!-- Merek di Kiri -->
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}" style="color: var(--teks-judul); font-size: 1.15rem;">
            <span class="badge" style="background-color: var(--btn-utama); color: #fff; font-size: 0.75rem; letter-spacing: 0.5px;">KOS</span>
            <span>Sistem Laporan</span>
        </a>

        <!-- Tombol Mobile Toggler -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navLanding" aria-controls="navLanding" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navigasi di Kanan -->
        <div class="collapse navbar-collapse justify-content-end" id="navLanding">
            <ul class="navbar-nav align-items-lg-center gap-lg-3 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="#home" style="color: var(--teks-judul);">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="#tentang" style="color: var(--teks-judul);">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="#cara-kerja" style="color: var(--teks-judul);">Cara kerja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="#kontak" style="color: var(--teks-judul);">Kontak</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a href="{{ url('/login') }}" class="btn btn-primary px-3 py-1">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section (SPEC.md Bagian 10.4 Halaman 1) -->
<section id="home" class="py-5" style="background: linear-gradient(180deg, var(--bg-halaman) 0%, rgba(253, 246, 238, 0.7) 100%);">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <!-- Kolom Teks Kiri -->
            <div class="col-lg-6 text-center text-lg-start">
                <span class="badge mb-3 px-3 py-2" style="background-color: #F8E8D2; color: var(--teks-judul); border: 1px solid var(--btn-aksen); font-size: 0.85rem; font-weight: 600;">
                    Portal Pengaduan Fasilitas Kos
                </span>
                <h1 class="display-5 fw-bold mb-3" style="color: var(--teks-judul); line-height: 1.2;">
                    Laporkan kerusakan tanpa ribet.
                </h1>
                <p class="lead mb-4" style="color: var(--teks-muted); font-size: 1.1rem;">
                    Laporkan masalah fasilitas kos dan pantau proses perbaikannya dalam satu website.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="{{ url('/registrasi') }}" class="btn btn-primary btn-lg px-4">Buat Laporan</a>
                    <a href="{{ url('/login') }}" class="btn btn-outline-primary btn-lg px-4">Login</a>
                </div>
            </div>

            <!-- Kolom Kanan: Carousel Gambar Fasilitas Berganti Otomatis -->
            <div class="col-lg-6">
                <div class="position-relative p-1">
                    <div id="carouselHeroFasilitas" class="carousel slide shadow-lg rounded-4 overflow-hidden border" data-bs-ride="carousel" data-bs-interval="4000" style="border-color: var(--border-kartu) !important; background-color: var(--bg-kartu);">

                        <!-- Item Gambar yang Berganti-ganti -->
                        <div class="carousel-inner">
                            <!-- Slide 1: AC Rusak -->
                            <div class="carousel-item active">
                                <div class="position-relative">
                                    <img src="{{ asset('images/ac-rusak.jpg') }}" class="d-block w-100" alt="Kerusakan AC Kamar" style="height: 350px; object-fit: cover;">
                                    <div class="carousel-caption d-block text-start p-3" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(45, 30, 20, 0.88) 100%); bottom: 0; left: 0; right: 0; padding-bottom: 18px !important; padding-left: 20px !important;">
                                        <span class="badge px-2 py-1 mb-1 rounded-pill" style="background-color: var(--btn-utama); font-size: 0.75rem;">❄️ AC &amp; Sirkulasi</span>
                                        <h5 class="fw-bold mb-1 text-white">Kerusakan AC &amp; Pendingin Kamar</h5>
                                        <p class="small text-white-50 mb-0 d-none d-sm-block">Laporkan AC bocor, kurang dingin, atau berisik agar segera ditangani teknisi.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 2: Atap Bocor -->
                            <div class="carousel-item">
                                <div class="position-relative">
                                    <img src="{{ asset('images/atap-bocor.jpg') }}" class="d-block w-100" alt="Kebocoran Atap & Plafon" style="height: 350px; object-fit: cover;">
                                    <div class="carousel-caption d-block text-start p-3" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(45, 30, 20, 0.88) 100%); bottom: 0; left: 0; right: 0; padding-bottom: 18px !important; padding-left: 20px !important;">
                                        <span class="badge px-2 py-1 mb-1 rounded-pill" style="background-color: var(--btn-utama); font-size: 0.75rem;">🏠 Bangunan &amp; Plafon</span>
                                        <h5 class="fw-bold mb-1 text-white">Kebocoran Atap &amp; Plafon Kos</h5>
                                        <p class="small text-white-50 mb-0 d-none d-sm-block">Penanganan cepat rembesan air hujan dan kerusakan struktur kamar.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 3: Perbaikan Kran Air -->
                            <div class="carousel-item">
                                <div class="position-relative">
                                    <img src="{{ asset('images/perbaikan-kran.webp') }}" class="d-block w-100" alt="Perbaikan Kran & Saluran Air" style="height: 350px; object-fit: cover;">
                                    <div class="carousel-caption d-block text-start p-3" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(45, 30, 20, 0.88) 100%); bottom: 0; left: 0; right: 0; padding-bottom: 18px !important; padding-left: 20px !important;">
                                        <span class="badge px-2 py-1 mb-1 rounded-pill" style="background-color: var(--btn-utama); font-size: 0.75rem;">🚰 Sanitasi &amp; Pipa</span>
                                        <h5 class="fw-bold mb-1 text-white">Perbaikan Kran &amp; Saluran Air</h5>
                                        <p class="small text-white-50 mb-0 d-none d-sm-block">Teknisi siap menangani kran macet, pipa bocor, dan saluran air tersumbat.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Navigasi Panah Kiri -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselHeroFasilitas" data-bs-slide="prev" style="width: 12%;">
                            <span class="carousel-control-prev-icon rounded-circle p-3" aria-hidden="true" style="background-color: rgba(111, 79, 56, 0.7); background-size: 50%;"></span>
                            <span class="visually-hidden">Sebelumnya</span>
                        </button>

                        <!-- Tombol Navigasi Panah Kanan -->
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselHeroFasilitas" data-bs-slide="next" style="width: 12%;">
                            <span class="carousel-control-next-icon rounded-circle p-3" aria-hidden="true" style="background-color: rgba(111, 79, 56, 0.7); background-size: 50%;"></span>
                            <span class="visually-hidden">Selanjutnya</span>
                        </button>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Baris Empat Kartu Angka dari Database (SPEC.md Bagian 10.4 Halaman 1) -->
<section class="py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="metric-card h-100 text-center">
                    <div class="metric-label">Laporan</div>
                    <div class="metric-value">{{ $totalLaporan }}</div>
                    <div class="text-muted small mt-1">Total seluruh laporan</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="metric-card h-100 text-center">
                    <div class="metric-label">Selesai</div>
                    <div class="metric-value" style="color: var(--sidebar-bg);">{{ $laporanSelesai }}</div>
                    <div class="text-muted small mt-1">Berhasil diperbaiki</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="metric-card highlight-tan h-100 text-center">
                    <div class="metric-label">Diproses</div>
                    <div class="metric-value" style="color: var(--btn-utama);">{{ $laporanDiproses }}</div>
                    <div class="text-muted small mt-1">Ditugaskan & diperbaiki</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="metric-card h-100 text-center">
                    <div class="metric-label">Fasilitas</div>
                    <div class="metric-value">{{ $totalFasilitas }}</div>
                    <div class="text-muted small mt-1">Kategori layanan</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Cara Kerja (SPEC.md Bagian 10.4 Halaman 1) -->
<section id="cara-kerja" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: var(--teks-judul);">Cara Kerja</h2>
            <p class="text-muted">Empat langkah mudah menangani kerusakan fasilitas kos.</p>
        </div>
        <div class="row g-4">
            <!-- Langkah 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="kos-card h-100 text-center p-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                         style="width: 50px; height: 50px; background-color: var(--btn-utama); color: #fff; font-weight: 700; font-size: 1.25rem;">
                        1
                    </div>
                    <h3 class="h5 fw-bold" style="color: var(--teks-judul);">Buat laporan</h3>
                    <p class="text-muted small mb-0">
                        Penghuni mengunggah foto dan deskripsi kerusakan fasilitas melalui formulir laporan online.
                    </p>
                </div>
            </div>

            <!-- Langkah 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="kos-card h-100 text-center p-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                         style="width: 50px; height: 50px; background-color: var(--btn-aksen); color: var(--teks-judul); font-weight: 700; font-size: 1.25rem;">
                        2
                    </div>
                    <h3 class="h5 fw-bold" style="color: var(--teks-judul);">Admin memverifikasi</h3>
                    <p class="text-muted small mb-0">
                        Admin memverifikasi laporan, menetapkan tingkat prioritas, dan menjadwalkan teknisi aktif.
                    </p>
                </div>
            </div>

            <!-- Langkah 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="kos-card h-100 text-center p-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                         style="width: 50px; height: 50px; background-color: var(--sidebar-bg); color: #fff; font-weight: 700; font-size: 1.25rem;">
                        3
                    </div>
                    <h3 class="h5 fw-bold" style="color: var(--teks-judul);">Teknisi memperbaiki</h3>
                    <p class="text-muted small mb-0">
                        Teknisi memulai perbaikan, mencatat pekerjaan, dan mengunggah bukti foto sebelum dan sesudah.
                    </p>
                </div>
            </div>

            <!-- Langkah 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="kos-card h-100 text-center p-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                         style="width: 50px; height: 50px; background-color: #558B5E; color: #fff; font-weight: 700; font-size: 1.25rem;">
                        4
                    </div>
                    <h3 class="h5 fw-bold" style="color: var(--teks-judul);">Laporan selesai</h3>
                    <p class="text-muted small mb-0">
                        Laporan ditandai selesai, status diperbarui di timeline, dan penghuni memberikan penilaian (rating).
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Tentang (SPEC.md Bagian 10.4 Halaman 1) -->
<section id="tentang" class="py-5" style="background-color: rgba(253, 246, 238, 0.6);">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3" style="color: var(--teks-judul);">Tentang KOS Sistem Laporan</h2>
                <p style="color: var(--teks-utama); line-height: 1.7;">
                    <strong>KOS Sistem Laporan</strong> adalah platform manajemen pelaporan kerusakan fasilitas kos yang dirancang untuk menjembatani komunikasi transparan antara penghuni kos, pengelola (admin), dan teknisi perbaikan.
                </p>
                <p style="color: var(--teks-muted); line-height: 1.7;">
                    Dengan sistem ini, setiap keluhan tercatat dengan kode unik, terpantau status pengerjaannya secara *real-time*, dan terdokumentasi rapi demi menjaga kenyamanan serta keawetan sarana kos bersama.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="kos-card p-4">
                    <h4 class="fw-bold mb-3" style="color: var(--teks-judul);">Keunggulan Sistem</h4>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2" style="color: var(--teks-utama);">
                        <li class="d-flex align-items-center gap-2">
                            <span class="text-success fw-bold">✓</span> Alur pelaporan terstruktur dengan timeline jelas.
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <span class="text-success fw-bold">✓</span> Transparansi jadwal dan status penugasan teknisi.
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <span class="text-success fw-bold">✓</span> Dokumentasi foto sebelum dan sesudah perbaikan.
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <span class="text-success fw-bold">✓</span> Umpan balik bintang dan penilaian kualitas layanan.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Kontak (SPEC.md Bagian 10.4 Halaman 1) -->
<section id="kontak" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: var(--teks-judul);">Kontak Pengelola Kos</h2>
            <p class="text-muted">Hubungi kantor pengelola bila Anda membutuhkan informasi lebih lanjut.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="kos-card text-center p-4 h-100">
                    <div class="h3 mb-2">📍</div>
                    <h4 class="h6 fw-bold" style="color: var(--teks-judul);">Lokasi Kantor</h4>
                    <p class="small text-muted mb-0">Kantor Pengelola Kos Gedung A, Lantai 1</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kos-card text-center p-4 h-100">
                    <div class="h3 mb-2">🕒</div>
                    <h4 class="h6 fw-bold" style="color: var(--teks-judul);">Jam Operasional Admin</h4>
                    <p class="small text-muted mb-0">Senin - Sabtu: 08.00 - 17.00 WIB</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kos-card text-center p-4 h-100">
                    <div class="h3 mb-2">✉️</div>
                    <h4 class="h6 fw-bold" style="color: var(--teks-judul);">Kontak Pengelola</h4>
                    <p class="small text-muted mb-0">admin@kos.test</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-4 border-top text-center" style="background-color: var(--sidebar-bg); color: var(--sidebar-text); border-color: rgba(253, 246, 238, 0.1) !important;">
    <div class="container">
        <p class="mb-1 fw-bold">KOS Sistem Laporan</p>
        <p class="small mb-0 text-white-50">Sistem Laporan Kerusakan Kos &copy; {{ date('Y') }}. Hak Cipta Dilindungi.</p>
    </div>
</footer>
@endsection
