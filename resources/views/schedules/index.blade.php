@extends('layouts.app')

@section('title', 'Jadwal Pengangkutan')

@section('content')
<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
                📅 Jadwal Pengangkutan Sampah
            </h1>
            <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
                Pantau jadwal pengangkutan sampah di area Anda
            </p>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4 border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
    <div class="card-body">
        <form method="GET" action="{{ route('schedules.index') }}" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">🔍 Cari Area/Wilayah</label>
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan area..." value="{{ request('search') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">📅 Tanggal dari</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">📅 Tanggal sampai</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary" style="flex: 1;">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Schedules Grid -->
@if($schedules->count() > 0)
    <div class="row g-4 mb-5">
        @foreach($schedules as $schedule)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease;">
                    
                    <!-- Card Header with Gradient -->
                    <div style="background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-dark) 100%); padding: 20px;">
                        <h5 style="color: #FFFFFF; margin-bottom: 0; font-weight: 600;">
                            📍 {{ $schedule->area }}
                        </h5>
                    </div>

                    <div class="card-body">
                        <!-- Tanggal Pengangkutan -->
                        <div class="mb-4 pb-4" style="border-bottom: 1px solid var(--border-light);">
                            <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                <i class="bi bi-calendar-event"></i> Tanggal Pengangkutan
                            </p>
                            <h5 style="color: var(--primary-green); font-weight: 700; margin-bottom: 4px;">
                                {{ $schedule->pickup_date->format('d M Y') }}
                            </h5>
                            <p style="color: var(--text-gray); font-size: 13px; margin-bottom: 0;">
                                {{ $schedule->pickup_date->translatedFormat('l') }} - Pagi sampai sore
                            </p>
                        </div>

                        <!-- Deskripsi -->
                        @if($schedule->description)
                            <div class="mb-4 pb-4" style="border-bottom: 1px solid var(--border-light);">
                                <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                    📝 Keterangan
                                </p>
                                <p style="color: var(--text-dark); font-size: 13px; line-height: 1.6; margin-bottom: 0;">
                                    {{ $schedule->description }}
                                </p>
                            </div>
                        @endif

                        <!-- Info Box -->
                        <div style="background-color: var(--background-light); border-left: 4px solid var(--primary-green); border-radius: 6px; padding: 12px; font-size: 13px;">
                            <p style="color: var(--text-dark); margin-bottom: 4px;">🚛 <strong>Armada:</strong> Tersedia</p>
                            <p style="color: var(--text-dark); margin-bottom: 0;">👤 <strong>Koordinator</strong> akan menghubungi untuk konfirmasi</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Info Section -->
    <div style="background-color: #FEF3C7; border-left: 4px solid #FBBF24; border-radius: 8px; padding: 20px; margin-bottom: 24px;">
        <h6 style="color: #92400E; font-weight: 600; margin-bottom: 12px;">
            <i class="bi bi-exclamation-triangle"></i> ⚠️ Perhatian Penting
        </h6>
        <ul style="color: #92400E; margin-bottom: 0; padding-left: 20px; font-size: 13px; line-height: 1.8;">
            <li>✓ Pastikan sampah sudah dikumpulkan di lokasi yang mudah diakses sebelum pengangkutan</li>
            <li>✓ Hubungi admin jika ada perubahan kebutuhan atau kondisi lokasi</li>
            <li>✓ Jadwal dapat berubah tergantung kondisi cuaca atau keperluan operasional</li>
            <li>✓ Tunggu konfirmasi dari koordinator sebelum hari pengangkutan</li>
        </ul>
    </div>

    <!-- Stats Section -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card bg-light-green border-0 h-100" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <div class="card-body text-center">
                    <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                        Total Jadwal
                    </p>
                    <h2 style="color: var(--primary-green); font-weight: 700; margin-bottom: 0;">
                        {{ $schedules->count() }}
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 h-100" style="background-color: #DBEAFE; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <div class="card-body text-center">
                    <p style="color: #1E40AF; font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                        Minggu Depan
                    </p>
                    <h2 style="color: #3B82F6; font-weight: 700; margin-bottom: 0;">
                        {{ $schedules->where('pickup_date', '>=', now())->where('pickup_date', '<=', now()->addWeek())->count() }}
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 h-100" style="background-color: #D1FAE5; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <div class="card-body text-center">
                    <p style="color: #065F46; font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                        Bulan Ini
                    </p>
                    <h2 style="color: var(--primary-green); font-weight: 700; margin-bottom: 0;">
                        {{ $schedules->where('pickup_date', '>=', now()->startOfMonth())->where('pickup_date', '<=', now()->endOfMonth())->count() }}
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 h-100" style="background-color: #FEE2E2; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <div class="card-body text-center">
                    <p style="color: #991B1B; font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                        Area Tercakup
                    </p>
                    <h2 style="color: #EF4444; font-weight: 700; margin-bottom: 0;">
                        {{ $schedules->pluck('area')->count() }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

@else
    <!-- Empty State -->
    <div class="card text-center border-0" style="background-color: var(--background-light); padding: 80px 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="font-size: 64px; color: var(--primary-green); opacity: 0.3; margin-bottom: 16px;">
            <i class="bi bi-calendar2-x"></i>
        </div>
        <h5 style="color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">
            Belum Ada Jadwal
        </h5>
        <p style="color: var(--text-gray); margin-bottom: 24px;">
            Jadwal pengangkutan belum tersedia untuk periode ini. Silakan kembali lagi kemudian.
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">
            <i class="bi bi-house"></i> Kembali ke Dashboard
        </a>
    </div>
@endif
@endsection
