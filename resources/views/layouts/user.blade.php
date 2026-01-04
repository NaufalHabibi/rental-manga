<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Dashboard</title>

    {{-- Sneat CSS --}}
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/theme-default.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/boxicons.css') }}">
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
<div class="layout-container">

    {{-- SIDEBAR USER --}}
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
            <a href="{{ route('dashboard') }}" class="app-brand-link">
                <span class="app-brand-text demo fw-bold">Rental Manga</span>
            </a>
        </div>

        <ul class="menu-inner py-1">
            <li class="menu-item active">
                <a href="{{ route('dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-home"></i>
                    <div>Dashboard</div>
                </a>
            </li>

            <li class="menu-item">
                <a href="{{ route('user.comic.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-book"></i>
                    <div>Komik</div>
                </a>
            </li>

            <li class="menu-item">
                <a href="{{ route('user.loan.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-history"></i>
                    <div>Riwayat Peminjaman</div>
                </a>
            </li>
        </ul>
    </aside>

    {{-- MAIN --}}
    <div class="layout-page">

        {{-- NAVBAR --}}
        <nav class="layout-navbar navbar navbar-expand-xl navbar-light bg-navbar-theme">
            <div class="container-fluid">
                <div class="navbar-nav ms-auto">
                    <span class="nav-item nav-link">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                </div>
            </div>
        </nav>

        {{-- CONTENT --}}
        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
                @yield('content')
            </div>
        </div>

    </div>
</div>
</div>

{{-- Sneat JS --}}
<script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('sneat/assets/js/main.js') }}"></script>

</body>
</html>
