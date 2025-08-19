<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    {{-- Bootstrap & Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    {{-- Theme & Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/app-DqME6eCz.css') }}">

    {{-- Font Override for Landing Page --}}
    @stack('head')

    <title>Aqua Monitor</title>

    {{-- JS Libraries --}}
    <script src="{{ asset('build/assets/app-D4nMHFhB.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
</head>
<body class="@yield('body-class')">

    {{-- Navbar atas (desktop) --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary d-none d-md-flex">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="/dashboard">AQUATOR</a>
            <div class="ms-auto d-flex align-items-center">
                <a class="mx-2 nav-link text-white" href="/dashboard">Dashboard</a>
                <a class="mx-2 nav-link text-white" href="/history">History</a>
                 <a class="mx-2 nav-link text-white" href="/tentang-tambak">About</a>
                <div class="form-check form-switch ms-3">
                    <input class="form-check-input" type="checkbox" id="themeSwitch">
                    <label class="form-check-label text-white" for="themeSwitch">Dark</label>
                </div>
            </div>
        </div>
    </nav>

    {{-- Navbar bawah (mobile) --}}
    <div class="navbar fixed-bottom bg-primary border-top d-md-none py-1 px-3 d-flex justify-content-around">
        <a href="/dashboard" class="d-flex flex-column align-items-center text-white">
            <i class="fas fa-home"></i>
            <span class="small">Home</span>
        </a>
        <a href="/history" class="d-flex flex-column align-items-center text-white">
            <i class="fas fa-clock-rotate-left"></i>
            <span class="small">History</span>
        </a>
        <a href="/tentang-tambak" class="d-flex flex-column align-items-center text-white">
            <i class="fas fa-info-circle"></i>
            <span class="small">About</span>
        </a>
        <a href="#" id="mobileThemeSwitch" class="d-flex flex-column align-items-center text-white">
            <i class="fas fa-circle-half-stroke"></i>
            <span class="small">Theme</span>
        </a>
    </div>

    <main class="py-4">
        @yield('content')
    </main>

    {{-- Optional Footer --}}
    {{-- <footer class="text-center py-3 small text-muted">&copy; 2025 Aqua Monitor | All Rights Reserved</footer> --}}

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('styles')
</body>
</html>
