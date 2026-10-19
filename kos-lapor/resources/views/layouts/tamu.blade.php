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
<body class="layout-tamu @yield('body_class')">
    @if (trim($__env->yieldContent('content_raw')))
        @yield('content_raw')
    @else
        <div class="tamu-container">
            @yield('content')
        </div>
    @endif

    <!-- Bootstrap 5 JS Bundle Lokal (SPEC.md Bagian 2.1) -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
