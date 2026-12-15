<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Mazer Admin Dashboard')</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/assets/css/bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('template/assets/vendors/iconly/bold.css') }}">

    <link rel="stylesheet" href="{{ asset('template/assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('template/assets/images/favicon.svg') }}" type="image/x-icon">
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo w-100">
                            @auth
                                <div class="d-flex align-items-center justify-content-between w-100 gap-2">
                                    <a href="/" class="d-flex align-items-center gap-2 text-decoration-none overflow-hidden">
                                        <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('template/assets/images/faces/1.jpg') }}"
                                             alt="Avatar"
                                             class="rounded-circle border border-2 border-primary flex-shrink-0"
                                             style="width: 38px; height: 38px; object-fit: cover;">
                                        <div class="text-truncate" style="line-height: 1.2;">
                                            <span class="fw-bold d-block text-primary text-truncate" style="font-size: 0.9rem;">{{ Auth::user()->name }}</span>
                                            <small class="text-muted text-uppercase" style="font-size: 0.7rem;">{{ Auth::user()->role }}</small>
                                        </div>
                                    </a>
                                    <form action="/pertemuan-11/logout" method="POST" class="m-0 flex-shrink-0" title="Logout">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" onclick="return confirm('Yakin ingin logout?')">
                                            <i class="bi bi-box-arrow-right"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="d-flex align-items-center justify-content-between w-100 gap-2">
                                    <a href="/"><img src="{{ asset('template/assets/images/logo/logo.png') }}" alt="Logo" srcset=""></a>
                                    <a href="/pertemuan-11" class="btn btn-sm btn-primary px-2 py-1 d-flex align-items-center gap-1" title="Login">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                        <span style="font-size: 0.8rem;">Login</span>
                                    </a>
                                </div>
                            @endauth
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item {{ request()->is('/') ? 'active' : '' }}">
                            <a href="/" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        @if (Auth::check() && Auth::user()->role === 'admin')
                            <li class="sidebar-item {{ request()->is('data-user*') ? 'active' : '' }}">
                                <a href="/data-user" class='sidebar-link'>
                                    <i class="bi bi-people-fill"></i>
                                    <span>Data User</span>
                                </a>
                            </li>
                        @endif

                        <li class="sidebar-title">Praktikum Susulan</li>

                        <li class="sidebar-item {{ request()->is('pertemuan-11*') ? 'active' : '' }}">
                            <a href="/pertemuan-11" class='sidebar-link'>
                                <i class="bi bi-shield-lock-fill"></i>
                                <span>Pertemuan 11</span>
                            </a>
                        </li>

                        <li class="sidebar-item {{ request()->is('pertemuan-13*') ? 'active' : '' }}">
                            <a href="/pertemuan-13" class='sidebar-link'>
                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                <span>Pertemuan 13</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading"><h3>@yield('heading', 'Profile Statistics')</h3></div>
            <div class="page-content">
                @yield('content')
            </div>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2021 © Mazer</p>
                    </div>
                    <div class="float-end">
                        <p>Crafted with <span class="text-danger"><i class="bi bi-heart"></i></span> by <a
                                href="http://ahmadsaugi.com">A. Saugi</a></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{ asset('template/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('template/assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('template/assets/vendors/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('template/assets/js/pages/dashboard.js') }}"></script>

    <script src="{{ asset('template/assets/js/main.js') }}"></script>
</body>

</html>