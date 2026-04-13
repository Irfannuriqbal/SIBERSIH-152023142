@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- WELCOME -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Selamat datang, {{ auth()->user()->name }}! 👋</h1>
        <p class="text-gray-600 mt-2">Halaman dashboard untuk melihat laporan dan jadwal pengangkutan sampah</p>
    </div>

    <!-- CARDS STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <!-- CARD: Total Laporan -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-600 text-sm font-semibold">Total Laporan</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ auth()->user()->reports()->count() }}</p>
            <p class="text-xs text-gray-500 mt-2">Laporan yang Anda buat</p>
        </div>

        <!-- CARD: Laporan Menunggu -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-600 text-sm font-semibold">Menunggu Diproses</h3>
            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ auth()->user()->reports()->where('status', 'menunggu')->count() }}</p>
            <p class="text-xs text-gray-500 mt-2">Belum ditangani</p>
        </div>

        <!-- CARD: Laporan Selesai -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-600 text-sm font-semibold">Sudah Selesai</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ auth()->user()->reports()->where('status', 'selesai')->count() }}</p>
            <p class="text-xs text-gray-500 mt-2">Ditangani oleh petugas</p>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.create') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                ➕ Buat Laporan Baru
            </a>
            <a href="{{ route('reports.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                📝 Lihat Semua Laporan Saya
            </a>
            <a href="{{ route('schedules.index') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                📅 Lihat Jadwal Pengangkutan
            </a>
        </div>
    </div>

    <!-- INFORMASI APLIKASI -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-bold text-blue-900 mb-2">ℹ️ Tentang SIBERSIH</h3>
        <p class="text-blue-800 mb-4">
            SIBERSIH adalah Sistem Pelaporan Sampah Liar berbasis Cloud Computing menggunakan AWS. 
            Aplikasi ini memudahkan masyarakat untuk melaporkan tempat sampah liar dan admin pemerintah 
            untuk mengelola laporan serta jadwal pengangkutan sampah.
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-800">
            <div>
                <strong>Fitur untuk Masyarakat:</strong>
                <ul class="list-disc list-inside mt-2">
                    <li>Membuat laporan sampah liar</li>
                    <li>Upload foto sebagai bukti</li>
                    <li>Melihat status laporan</li>
                    <li>Melihat jadwal pengangkutan</li>
                </ul>
            </div>
            <div>
                <strong>Fitur untuk Admin:</strong>
                <ul class="list-disc list-inside mt-2">
                    <li>Kelola semua laporan</li>
                    <li>Update status laporan</li>
                    <li>Kelola jadwal pengangkutan</li>
                    <li>Lihat statistik laporan</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
