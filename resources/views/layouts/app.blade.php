<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SIBERSIH') }} - @yield('title')</title>
    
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
            --text-dark: #374151;
            --text-gray: #9CA3AF;
            --border-light: #E5E7EB;
            --background-light: #F3F4F6;
        }

        * {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        html, body {
            height: 100%;
        }

        body {
            background-color: #FFFFFF;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            min-height: 100vh;
            padding-top: 20px;
            padding-bottom: 60px;
        }

        /* NAVBAR STYLES */
        .navbar {
            background-color: #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            height: 72px;
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-green) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand svg {
            height: 32px;
            width: 32px;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            font-size: 14px;
            margin: 0 4px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-green) !important;
        }

        /* PRIMARY BUTTONS */
        .btn-primary {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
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
            border-radius: 6px;
        }

        .btn-outline-primary:hover {
            background-color: var(--light-green);
            border-color: var(--primary-green);
            color: var(--primary-green);
        }

        /* CARDS */
        .card {
            border: 1px solid var(--border-light);
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            padding: 0;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-green);
        }

        .card-body {
            padding: 24px;
        }

        .card-header {
            background-color: var(--background-light);
            border-color: var(--border-light);
            padding: 16px 24px;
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
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.1);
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
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .dropdown-item {
            color: var(--text-dark);
            transition: all 0.2s ease;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background-color: var(--light-green);
            color: var(--primary-dark);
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
    </style>

    @stack('head')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <svg class="icon" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3-8c0 1.66-1.34 3-3 3s-3-1.34-3-3 1.34-3 3-3 3 1.34 3 3z"/>
                </svg>
                <span>SIBERSIH</span>
            </a>

            <!-- Toggler for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                @if(auth()->check())
                    <ul class="navbar-nav ms-auto">
                        @if(auth()->user()->isAdmin())
                            <!-- Admin Menu -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.schedules.index') }}">
                                    <i class="bi bi-calendar-event"></i> Jadwal
                                </a>
                            </li>
                        @else
                            <!-- User Menu -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reports.index') }}">
                                    <i class="bi bi-file-earmark-text"></i> Laporan Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reports.create') }}">
                                    <i class="bi bi-plus-circle"></i> Buat Laporan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('schedules.index') }}">
                                    <i class="bi bi-calendar-check"></i> Jadwal Pengangkutan
                                </a>
                            </li>
                        @endif

                        <!-- User Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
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
                    <div class="navbar-nav ms-auto d-flex gap-2">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">
                            <i class="bi bi-person-plus"></i> Daftar
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="py-4">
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
                        <svg class="icon" style="color: var(--primary-green);" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3-8c0 1.66-1.34 3-3 3s-3-1.34-3-3 1.34-3 3-3 3 1.34 3 3z"/>
                        </svg>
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
