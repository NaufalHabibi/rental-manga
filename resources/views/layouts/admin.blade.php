<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr">
<head>
    <meta charset="utf-8" />
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Sneat CSS -->
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat/assets/img/favicon/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/boxicons/css/boxicons.min.css') }}">
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
<div class="layout-container">

    <!-- SIDEBAR -->
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
            <a href="{{ route('dashboard') }}" class="app-brand-link">
                <span class="app-brand-text demo menu-text fw-bolder ms-2">
                    Rental Manga
                </span>
            </a>
        </div>

        <ul class="menu-inner py-1">

            <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-home-circle"></i>
                    <div>Dashboard</div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <a href="{{ route('categories.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-category"></i>
                    <div>Kategori</div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('comic.*') ? 'active' : '' }}">
                <a href="{{ route('comic.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-category"></i>
                    <div>Komik</div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('loan.*') ? 'active' : '' }}">
                <a href="{{ route('loan.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-category"></i>
                    <div>Peminjaman</div>
                </a>
            </li>


        </ul>
    </aside>
    <!-- /SIDEBAR -->

    <!-- MAIN -->
    <div class="layout-page">

        <!-- TOPBAR -->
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

        <!-- /TOPBAR -->

        <!-- CONTENT -->
        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
                @yield('content')
            </div>

            <footer class="content-footer footer bg-footer-theme">
                <div class="container-xxl d-flex justify-content-between py-2">
                    <div>© 2026 Rental Manga</div>
                </div>
            </footer>
        </div>
        <!-- /CONTENT -->

    </div>
</div>
</div>

<!-- Sneat JS -->
<script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('sneat/assets/js/main.js') }}"></script>

</body>
</html>
