<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SIBERSIH') }} - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-green: #10B981;
            --primary-dark: #059669;
            --light-green: #D1FAE5;
            --primary-blue: #2563EB;
            --text-dark: #374151;
            --text-gray: #9CA3AF;
            --border-light: #E5E7EB;
            --background-light: #F3F4F6;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        html, body {
            height: 100%;
        }

        body {
            background-color: #FFFFFF;
            color: var(--text-dark);
            margin: 0;
            font-size: 15px;
            line-height: 1.6;
        }

        main {
            min-height: calc(100vh - 72px);
            padding: 24px 0 56px;
        }

        /* NAVBAR STYLES */
        .navbar {
            background-color: #FFFFFF;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
            height: 72px;
            padding: 0.85rem 0;
            border-bottom: 1px solid rgba(229, 231, 235, 0.8);
        }

        .navbar-brand {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-dark) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.02em;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            border: 1px solid rgba(16, 185, 129, 0.28);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.24);
            flex-shrink: 0;
            position: relative;
        }

        .brand-mark i {
            color: #FFFFFF !important;
            font-size: 18px;
            position: relative;
            z-index: 2;
        }

        .brand-mark .brand-accent {
            position: absolute;
            right: 5px;
            bottom: 5px;
            font-size: 10px;
            color: rgba(255, 255, 255, 0.8) !important;
            z-index: 1;
        }

        .brand-wordmark {
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary-dark);
            letter-spacing: -0.03em;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            font-size: 14px;
            margin: 0 4px;
            padding: 10px 14px !important;
            border-radius: 999px;
            transition: all 0.25s ease;
        }

        .nav-link:hover {
            color: var(--primary-green) !important;
            background-color: rgba(16, 185, 129, 0.08);
            transform: translateY(-1px);
        }

        .nav-link.active {
            color: var(--primary-green) !important;
            background-color: rgba(16, 185, 129, 0.12);
            box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.12);
        }

        /* PRIMARY BUTTONS */
        .btn-primary {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.16);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.28);
            transform: translateY(-1px);
        }

        .btn-primary:active, .btn-primary.active {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-primary:focus {
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-lg {
            padding: 12px 24px;
            font-size: 16px;
        }

        /* SECONDARY BUTTONS */
        .btn-outline-primary {
            color: var(--primary-green);
            border-color: var(--primary-green);
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-outline-primary:hover {
            background-color: var(--light-green);
            border-color: var(--primary-green);
            color: var(--primary-green);
            transform: translateY(-1px);
        }

        .btn,
        .dropdown-item,
        .card,
        .nav-link {
            transition: all 0.25s ease;
        }

        /* CARDS */
        .card {
            border: 1px solid var(--border-light);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: all 0.25s ease;
            padding: 0;
        }

        .card:hover {
            box-shadow: 0 16px 30px rgba(15, 23, 42, 0.12);
            border-color: var(--primary-green);
            transform: translateY(-3px);
        }

        .card-body {
            padding: 20px;
        }

        .card-header {
            background-color: var(--background-light);
            border-color: var(--border-light);
            padding: 20px 20px;
            font-weight: 600;
        }

        /* Dashboard Cards */
        .bg-light-green {
            background-color: var(--light-green) !important;
        }

        /* STATUS BADGES */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-pending {
            background-color: #FEF3C7;
            color: #92400E;
        }

        .badge-processing {
            background-color: #DBEAFE;
            color: #1E40AF;
        }

        .badge-completed {
            background-color: #D1FAE5;
            color: #065F46;
        }

        .badge-rejected {
            background-color: #FEE2E2;
            color: #991B1B;
        }

        /* INPUTS & FORMS */
        .form-control, .form-select {
            border: 1px solid var(--border-light);
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }

        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-text {
            font-size: 13px;
            color: var(--text-gray);
        }

        /* TABLES */
        .table {
            font-size: 14px;
        }

        .table thead {
            background-color: var(--background-light);
            font-weight: 600;
            color: var(--text-dark);
        }

        .table tbody tr {
            border-color: var(--border-light);
        }

        .table tbody tr:hover {
            background-color: var(--background-light);
        }

        .table td {
            padding: 14px;
            vertical-align: middle;
        }

        /* ALERTS */
        .alert {
            border-radius: 6px;
            border: 1px solid;
            padding: 14px 16px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #D1FAE5;
            border-color: #A7F3D0;
            color: #065F46;
        }

        .alert-danger {
            background-color: #FEE2E2;
            border-color: #FECACA;
            color: #991B1B;
        }

        .alert-warning {
            background-color: #FEF3C7;
            border-color: #FCD34D;
            color: #92400E;
        }

        .alert-info {
            background-color: #DBEAFE;
            border-color: #BAE6FD;
            color: #1E40AF;
        }

        /* FOOTER */
        footer {
            background-color: #1F2937;
            color: var(--text-gray);
            padding: 48px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
            position: relative;
            z-index: 1;
        }

        footer a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* HEADINGS */
        h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        h2 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 24px;
            line-height: 1.2;
        }

        h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        /* TEXT UTILITIES */
        .text-primary {
            color: var(--primary-green) !important;
        }

        .text-secondary {
            color: var(--text-gray) !important;
        }

        .bg-light-green {
            background-color: var(--light-green) !important;
        }

        /* SECTION SPACING */
        .section {
            padding: 64px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-header h2 {
            margin-bottom: 16px;
        }

        .section-header p {
            font-size: 16px;
            color: var(--text-gray);
            max-width: 600px;
            margin: 0 auto;
        }

        /* DROPDOWN MENU */
        .dropdown-menu {
            border: 1px solid var(--border-light);
            border-radius: 12px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
            padding: 8px;
        }

        .dropdown-item {
            color: var(--text-dark);
            transition: all 0.2s ease;
            font-size: 14px;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .dropdown-item:hover {
            background-color: var(--light-green);
            color: var(--primary-dark);
        }

        .dropdown-item.active,
        .dropdown-item:active {
            background-color: rgba(16, 185, 129, 0.12);
            color: var(--primary-dark);
        }

        .dropdown-toggle::after {
            margin-left: 0.5rem;
            vertical-align: 0.15em;
        }

        .page-section {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .dropdown-divider {
            border-color: var(--border-light);
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            h1 {
                font-size: 32px;
            }

            h2 {
                font-size: 26px;
            }

            .section {
                padding: 48px 0;
            }

            .navbar {
                height: auto;
                padding: 0.5rem 0;
            }

            .nav-link {
                padding: 8px 12px !important;
                margin: 2px 0;
            }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 28px;
            }

            h2 {
                font-size: 22px;
            }

            .section {
                padding: 32px 0;
            }

            .nav-link {
                padding: 0.5rem 0 !important;
                font-size: 13px;
            }
        }

        /* UTILITY CLASSES */
        .bg-light {
            background-color: var(--background-light) !important;
        }

        .border-light {
            border-color: var(--border-light) !important;
        }

        .icon {
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .brand-subtitle {
            display: block;
            font-size: 11px;
            line-height: 1;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-gray);
            margin-top: 2px;
            font-weight: 600;
        }
    </style>

    @stack('head')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background-color: #FFFFFF; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-mark">
                    <i class="bi bi-trash3-fill"></i>
                    <i class="bi bi-leaf-fill brand-accent"></i>
                </span>
                <span class="brand-wordmark">
                    <span class="brand-name">SIBERSIH</span>
                    <span class="brand-subtitle">CLEAN CITY</span>
                </span>
            </a>

            <!-- Toggler for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border: none;">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                @if(auth()->check())
                    <ul class="navbar-nav ms-auto" style="gap: 8px;">
                        @if(auth()->user()->isAdmin())
                            <!-- Admin Menu -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}" href="{{ route('admin.schedules.index') }}">
                                    <i class="bi bi-calendar-event"></i> Jadwal
                                </a>
                            </li>
                        @else
                            <!-- User Menu -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                    <i class="bi bi-file-earmark-text"></i> Laporan Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.create') ? 'active' : '' }}" href="{{ route('reports.create') }}">
                                    <i class="bi bi-plus-circle"></i> Buat Laporan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('schedules.index') ? 'active' : '' }}" href="{{ route('schedules.index') }}">
                                    <i class="bi bi-calendar-check"></i> Jadwal
                                </a>
                            </li>
                        @endif

                        <!-- User Dropdown -->
                        <li class="nav-item dropdown" style="margin-left: 12px; padding-left: 12px; border-left: 1px solid #E5E7EB;">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="border: 1px solid #E5E7EB; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                                <li>
                                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                                        <i class="bi bi-speedometer2"></i> Dashboard Saya
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                @else
                    <!-- Guest Menu -->
                    <div class="navbar-nav ms-auto d-flex gap-2" style="align-items: center;">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}" style="font-weight: 600; border-radius: 10px; padding: 10px 16px;">
                            <i class="bi bi-person-plus"></i> Daftar
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="page-section">
        <div class="container">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> <strong>Terjadi Kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3">
                        <span class="brand-mark" style="width: 32px; height: 32px; display: inline-flex; margin-right: 8px; vertical-align: middle;">
                            <i class="bi bi-leaf-fill" style="color: var(--primary-green); font-size: 16px;"></i>
                        </span>
                        SIBERSIH
                    </h5>
                    <p class="small">
                        Sistem Pelaporan Sampah untuk Kota Bersih dan Tertata. Bersama membangun lingkungan yang lebih bersih dan sehat.
                    </p>
                </div>

                <div class="col-md-4 mb-4 mb-md-0">
                    <h6 class="mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                    </ul>
                </div>

                <div class="col-md-4">
                    <h6 class="mb-3">Kontak Kami</h6>
                    <p class="small mb-2">
                        <i class="bi bi-envelope"></i> info@sibersih.local
                    </p>
                    <p class="small">
                        <i class="bi bi-telephone"></i> +62 XXX-XXX-XXXX
                    </p>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.1); margin: 24px 0;">

            <div class="row">
                <div class="col-md-6">
                    <p class="small">
                        &copy; 2024 SIBERSIH - All Rights Reserved | Irfan Nur Iqbal (1520322142)
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small">
                        <a href="#">Privacy Policy</a> • 
                        <a href="#">Terms of Service</a> • 
                        <a href="#">Contact Us</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>
