<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'KOS Sistem Laporan')</title>

    <!-- Bootstrap 5 CSS Lokal (SPEC.md Bagian 2.1) -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">

    <!-- Tema Kustom Cokelat-Krem (SPEC.md Bagian 10.1) -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body>
    @php
        $currentRole = $peran ?? (auth()->check() ? auth()->user()->role : 'penghuni');
        $currentName = auth()->check() ? auth()->user()->nama : ($nama ?? 'Pengguna Demo');
    @endphp

    <div class="app-wrapper">
        <!-- Backdrop Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

        <!-- Sidebar Utama -->
        <aside class="app-sidebar" id="appSidebar">
            <!-- Brand & Mobile Close -->
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ url('/') }}" class="sidebar-brand flex-grow-1">
                    <span class="badge-brand">KOS</span>
                    <span>Sistem Laporan</span>
                </a>
                <button type="button" class="btn text-white d-md-none p-2 border-0 me-2" onclick="toggleSidebar()" aria-label="Tutup Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Menu Sesuai Peran (SPEC.md Bagian 10.3) -->
            @if ($currentRole === 'admin')
                @include('partials.sidebar-admin')
            @elseif ($currentRole === 'teknisi')
                @include('partials.sidebar-teknisi')
            @else
                @include('partials.sidebar-penghuni')
            @endif

            <!-- Info Pengguna di Dasar Sidebar -->
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-details">
                        <div class="user-name" title="{{ $currentName }}">
                            @if ($currentRole === 'admin')
                                <a href="{{ url('/admin/profil') }}" class="text-white text-decoration-none">
                                    {{ $currentName }}
                                </a>
                            @elseif ($currentRole === 'teknisi')
                                <a href="{{ url('/teknisi/profil') }}" class="text-white text-decoration-none">
                                    {{ $currentName }}
                                </a>
                            @else
                                <a href="{{ url('/penghuni/profil') }}" class="text-white text-decoration-none">
                                    {{ $currentName }}
                                </a>
                            @endif
                        </div>
                        <span class="user-role-badge">{{ ucfirst($currentRole) }}</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-light p-1 border-0" data-bs-toggle="modal" data-bs-target="#modalLogout" title="Keluar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="app-main">
            <!-- Topbar -->
            <header class="app-topbar">
                <div class="d-flex align-items-center gap-3">
                    <!-- Tombol Toggle Sidebar Mobile -->
                    <button class="btn btn-outline-secondary d-md-none p-1 px-2" type="button" onclick="toggleSidebar()" aria-label="Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="h5 mb-0 text-truncate" style="color: var(--teks-judul); font-weight: 700;">
                        @yield('judul_halaman', 'KOS Sistem Laporan')
                    </h1>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @include('partials.notifikasi-bell')
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="app-content">
                @include('partials.pesan')
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Modal Konfirmasi Logout -->
    @include('partials.modal-logout')

    <!-- Bootstrap 5 JS Bundle Lokal (SPEC.md Bagian 2.1) -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Chart.js Lokal (SPEC.md Bagian 2.1) -->
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>

    <!-- Script Pembantu Sidebar Mobile -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }
    </script>

    @stack('scripts')
</body>
</html>
