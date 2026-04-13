@extends('layouts.app')

@section('title', 'Jadwal Pengangkutan')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- HEADER -->
    <h1 class="text-3xl font-bold text-gray-800 mb-8">📅 Jadwal Pengangkutan Sampah</h1>

    <!-- DAFTAR JADWAL -->
    @if($schedules->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($schedules as $schedule)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-l-4 border-green-600">
                    <div class="bg-green-50 px-6 py-4">
                        <h3 class="text-xl font-bold text-gray-800">
                            📍 {{ $schedule->area }}
                        </h3>
                    </div>

                    <div class="px-6 py-4">
                        <!-- TANGGAL -->
                        <div class="mb-4">
                            <p class="text-sm text-gray-600">Tanggal Pengangkutan</p>
                            <p class="text-2xl font-bold text-green-600">
                                {{ $schedule->pickup_date->format('d M Y') }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $schedule->pickup_date->translatedFormat('l') }}
                            </p>
                        </div>

                        <!-- DESKRIPSI -->
                        @if($schedule->description)
                            <div class="mb-4">
                                <p class="text-sm text-gray-600">Keterangan</p>
                                <p class="text-gray-800">{{ $schedule->description }}</p>
                            </div>
                        @endif

                        <!-- INFORMASI TAMBAHAN -->
                        <div class="bg-blue-50 rounded-lg p-4 text-sm text-blue-800 space-y-1">
                            <p>⏰ Waktu: Pagi sampai sore</p>
                            <p>🚛 Armada: Tersedia</p>
                            <p>👤 Koordinator akan menghubungi untuk konfirmasi</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- INFO -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mt-8">
            <h4 class="font-semibold text-yellow-900 mb-2">⚠️ Perhatian</h4>
            <ul class="text-sm text-yellow-800 space-y-1">
                <li>✓ Pastikan sampah sudah dikumpulkan di lokasi yang mudah diakses</li>
                <li>✓ Hubungi admin jika ada perubahan jadwal</li>
                <li>✓ Jadwal dapat berubah tergantung kondisi cuaca</li>
            </ul>
        </div>
    @else
        <div class="bg-gray-100 rounded-lg p-12 text-center">
            <p class="text-gray-600 text-lg mb-4">Belum ada jadwal pengangkutan yang tersedia saat ini.</p>
            <p class="text-gray-500">Silakan kembali lagi kemudian untuk melihat jadwal terbaru.</p>
        </div>
    @endif
</div>
@endsection
