@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<!-- Welcome Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
        👋 Selamat datang kembali, {{ auth()->user()->name }}!
    </h1>
    <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
        Kelola laporan sampah Anda dan lihat progres penanganan di sini
    </p>
</div>

<!-- Statistics Section -->
<div class="row g-4 mb-5">
    <!-- Card: Total Laporan -->
    <div class="col-md-6 col-lg-3">
        <div class="card bg-light-green border-0 h-100">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <p style="color: var(--text-gray); font-size: 13px; font-weight: 500; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="bi bi-file-earmark"></i> Total Laporan
                        </p>
                        <h2 style="font-size: 36px; font-weight: 700; color: var(--primary-green); margin-bottom: 4px;">
                            {{ auth()->user()->reports()->count() }}
                        </h2>
                        <p style="color: var(--text-gray); font-size: 13px; margin-bottom: 0;">
                            Laporan yang sudah dibuat
                        </p>
                    </div>
                    <i class="bi bi-inbox" style="font-size: 32px; color: var(--primary-green); opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card: Menunggu -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 h-100" style="background-color: #FEF3C7;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <p style="color: #92400E; font-size: 13px; font-weight: 500; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="bi bi-clock"></i> Menunggu
                        </p>
                        <h2 style="font-size: 36px; font-weight: 700; color: #FBBF24; margin-bottom: 4px;">
                            {{ auth()->user()->reports()->whereIn('status', ['pending', 'menunggu'])->count() }}
                        </h2>
                        <p style="color: #92400E; font-size: 13px; margin-bottom: 0;">
                            Belum diproses
                        </p>
                    </div>
                    <i class="bi bi-hourglass-split" style="font-size: 32px; color: #FBBF24; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card: Diproses -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 h-100" style="background-color: #DBEAFE;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <p style="color: #1E40AF; font-size: 13px; font-weight: 500; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="bi bi-gear"></i> Diproses
                        </p>
                        <h2 style="font-size: 36px; font-weight: 700; color: #3B82F6; margin-bottom: 4px;">
                            {{ auth()->user()->reports()->whereIn('status', ['processing', 'in_progress', 'diproses'])->count() }}
                        </h2>
                        <p style="color: #1E40AF; font-size: 13px; margin-bottom: 0;">
                            Dalam penanganan
                        </p>
                    </div>
                    <i class="bi bi-arrow-repeat" style="font-size: 32px; color: #3B82F6; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card: Selesai -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 h-100" style="background-color: #D1FAE5;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <p style="color: #065F46; font-size: 13px; font-weight: 500; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="bi bi-check"></i> Selesai
                        </p>
                        <h2 style="font-size: 36px; font-weight: 700; color: var(--primary-green); margin-bottom: 4px;">
                            {{ auth()->user()->reports()->whereIn('status', ['completed', 'processed', 'selesai'])->count() }}
                        </h2>
                        <p style="color: #065F46; font-size: 13px; margin-bottom: 0;">
                            Sudah ditangani
                        </p>
                    </div>
                    <i class="bi bi-check-circle" style="font-size: 32px; color: var(--primary-green); opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mb-5">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-lightning-fill" style="color: var(--primary-green);"></i> Quick Actions
        </h5>
    </div>
    <div class="card-body">
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('reports.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Laporan Baru
            </a>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-text"></i> Lihat Semua Laporan
            </a>
            <a href="{{ route('schedules.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar-event"></i> Jadwal Pengangkutan
            </a>
        </div>
    </div>
</div>

<!-- Recent Reports -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-text" style="color: var(--primary-green);"></i> Laporan Terbaru Saya
            </h5>
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Jenis Sampah</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse(auth()->user()->reports()->latest()->take(5)->get() as $report)
                    <tr>
                        <td>
                            <strong>#{{ $report->id }}</strong>
                        </td>
                        <td>
                            <span class="badge" style="background-color: var(--light-green); color: #065F46;">
                                {{ ucfirst($report->category) }}
                            </span>
                        </td>
                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $report->location }}
                        </td>
                        <td style="font-size: 13px;">
                            {{ $report->created_at->format('d M Y') }}
                        </td>
                        <td>
                            @if(in_array($report->status, ['pending', 'menunggu']))
                                <span class="badge badge-pending">Menunggu</span>
                            @elseif(in_array($report->status, ['processing', 'in_progress', 'diproses']))
                                <span class="badge badge-processing">Diproses</span>
                            @elseif(in_array($report->status, ['completed', 'processed', 'selesai']))
                                <span class="badge badge-completed">Selesai</span>
                            @else
                                <span class="badge badge-rejected">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <p style="color: var(--text-gray); margin-bottom: 0;">
                                <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 8px; opacity: 0.3;"></i>
                                Anda belum membuat laporan. 
                                <a href="{{ route('reports.create') }}" style="color: var(--primary-green); font-weight: 600;">Mulai membuat laporan</a>
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Info Section -->
<div class="row g-4 mt-4">
    <div class="col-md-6">
        <div class="card border-0 bg-light">
            <div class="card-body">
                <div style="display: flex; gap: 16px;">
                    <div style="font-size: 40px; color: var(--primary-green); opacity: 0.7;">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div>
                        <h6 style="color: var(--text-dark); font-weight: 600; margin-bottom: 4px;">📝 Cara Membuat Laporan</h6>
                        <p style="font-size: 13px; color: var(--text-gray); margin-bottom: 0; line-height: 1.6;">
                            1. Klik tombol "Buat Laporan Baru"<br>
                            2. Ambil foto sampah liar<br>
                            3. Isi lokasi dan deskripsi<br>
                            4. Klik "Submit Laporan"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 bg-light">
            <div class="card-body">
                <div style="display: flex; gap: 16px;">
                    <div style="font-size: 40px; color: var(--primary-green); opacity: 0.7;">
                        <i class="bi bi-question-circle"></i>
                    </div>
                    <div>
                        <h6 style="color: var(--text-dark); font-weight: 600; margin-bottom: 4px;">❓ Status Laporan</h6>
                        <p style="font-size: 13px; color: var(--text-gray); margin-bottom: 0; line-height: 1.6;">
                            <strong>Menunggu:</strong> Laporan diterima<br>
                            <strong>Diproses:</strong> Petugas sedang menangani<br>
                            <strong>Selesai:</strong> Sampah sudah dibersihkan
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
