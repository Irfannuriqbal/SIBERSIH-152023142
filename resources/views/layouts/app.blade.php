<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SIBERSIH') }} - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('head')
</head>
<body class="bg-gray-50">
    <!-- NAVIGATION / NAVBAR -->
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <!-- LOGO -->
                <a href="{{ route('home') }}" class="text-xl font-bold text-green-600">
                    🗑️ SIBERSIH
                </a>

                <!-- MENU -->
                @if(auth()->check())
                    <div class="flex items-center gap-4">
                        <!-- USER MENU -->
                        @if(auth()->user()->isAdmin())
                            <!-- ADMIN MENU -->
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-green-600">
                                📊 Admin Dashboard
                            </a>
                            <a href="{{ route('admin.schedules.index') }}" class="text-gray-700 hover:text-green-600">
                                📅 Kelola Jadwal
                            </a>
                        @else
                            <!-- USER MENU -->
                            <a href="{{ route('reports.index') }}" class="text-gray-700 hover:text-green-600">
                                📝 Laporan Saya
                            </a>
                            <a href="{{ route('reports.create') }}" class="text-gray-700 hover:text-green-600">
                                ➕ Buat Laporan
                            </a>
                            <a href="{{ route('schedules.index') }}" class="text-gray-700 hover:text-green-600">
                                📅 Jadwal Pengangkutan
                            </a>
                        @endif

                        <!-- USER PROFILE DROPDOWN -->
                        <div class="relative group">
                            <button class="text-gray-700 hover:text-green-600 flex items-center gap-2">
                                👤 {{ auth()->user()->name }}
                            </button>
                            <div class="hidden group-hover:block absolute right-0 bg-white shadow-lg rounded-lg py-2 mt-2 w-48">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Dashboard
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- GUEST MENU -->
                    <div class="flex gap-4">
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-green-600">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                            Daftar
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container mx-auto px-4 py-8">
        <!-- FLASH MESSAGE (Success/Error) -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- PAGE CONTENT -->
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-800 text-gray-400 text-center py-4 mt-12">
        <p>&copy; 2024 SIBERSIH - Sistem Pelaporan Sampah Liar | Irfan Nur Iqbal (1520322142)</p>
    </footer>

    @stack('scripts')
</body>
</html>
