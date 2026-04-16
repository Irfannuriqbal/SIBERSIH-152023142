@extends('layouts.app')

@section('title', 'Detail Laporan - ' . $report->id)

@section('content')
<!-- Breadcrumb -->
<nav style="margin-bottom: 24px;" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: var(--primary-green);">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" style="color: var(--primary-green);">Laporan Saya</a></li>
        <li class="breadcrumb-item active">Laporan #{{ $report->id }}</li>
    </ol>
</nav>

<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
                📋 Detail Laporan #{{ $report->id }}
            </h1>
            <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
                {{ $report->location }}
            </p>
        </div>
        <div style="text-align: right;">
            @if(in_array($report->status, ['pending', 'menunggu']))
                <span class="badge badge-pending" style="font-size: 14px; padding: 8px 12px;">Menunggu</span>
            @elseif(in_array($report->status, ['processing', 'in_progress', 'diproses']))
                <span class="badge badge-processing" style="font-size: 14px; padding: 8px 12px;">Diproses</span>
            @elseif(in_array($report->status, ['completed', 'processed', 'selesai']))
                <span class="badge badge-completed" style="font-size: 14px; padding: 8px 12px;">Selesai</span>
            @else
                <span class="badge badge-rejected" style="font-size: 14px; padding: 8px 12px;">Ditolak</span>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-8">

        <!-- Report Card -->
        <div class="card border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
            
            <!-- Photo Section -->
            @if($report->photo_url)
                <img src="{{ \Illuminate\Support\Str::startsWith($report->photo_url, ['http://', 'https://']) ? $report->photo_url : Storage::url($report->photo_url) }}" alt="Foto Laporan" class="card-img-top" style="height: 400px; object-fit: cover;">
            @else
                <div style="height: 200px; background: linear-gradient(135deg, var(--light-green) 0%, #AED6F1 100%); display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center; color: var(--primary-dark); opacity: 0.5;">
                        <i class="bi bi-image" style="font-size: 48px; display: block; margin-bottom: 8px;"></i>
                        <p>Tidak ada foto</p>
                    </div>
                </div>
            @endif

            <div class="card-body">

                <!-- Basic Info Section -->
                <div class="row mb-4 pb-4" style="border-bottom: 1px solid var(--border-light);">
                    <div class="col-md-6">
                        <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                            🏷️ Jenis Sampah
                        </p>
                        <h5 style="color: var(--text-dark); font-weight: 600; margin-bottom: 0;">
                            {{ ucfirst(str_replace('_', ' ', $report->category)) }}
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                            📍 Lokasi
                        </p>
                        <h5 style="color: var(--text-dark); font-weight: 600; margin-bottom: 0;">
                            {{ $report->location }}
                        </h5>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4 pb-4" style="border-bottom: 1px solid var(--border-light);">
                    <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                        📝 Deskripsi
                    </p>
                    <p style="color: var(--text-dark); line-height: 1.8; margin-bottom: 0; white-space: pre-wrap;">
                        {{ $report->description }}
                    </p>
                </div>

                <!-- Metadata -->
                <div class="row" style="font-size: 13px;">
                    <div class="col-md-6">
                        <p style="color: var(--text-gray); margin-bottom: 4px;"><strong>Pembuat:</strong></p>
                        <p style="color: var(--text-dark); margin-bottom: 12px;">{{ $report->user->name }}</p>

                        <p style="color: var(--text-gray); margin-bottom: 4px;"><strong>Email:</strong></p>
                        <p style="color: var(--text-dark); margin-bottom: 0;">{{ $report->user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p style="color: var(--text-gray); margin-bottom: 4px;"><strong>Dibuat:</strong></p>
                        <p style="color: var(--text-dark); margin-bottom: 12px;">{{ $report->created_at->format('d M Y H:i') }}</p>

                        <p style="color: var(--text-gray); margin-bottom: 4px;"><strong>Terakhir Diupdate:</strong></p>
                        <p style="color: var(--text-dark); margin-bottom: 0;">{{ $report->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Action Buttons -->
        @if($report->user_id === auth()->id())
            <div class="row g-3">
                <div class="col-6">
                    <a href="{{ route('reports.edit', $report) }}" class="btn btn-primary w-100">
                        <i class="bi bi-pencil"></i> Edit Laporan
                    </a>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="bi bi-trash"></i> Hapus Laporan
                    </button>
                </div>
            </div>
        @endif

    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        
        <!-- Status Card -->
        <div class="card border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
            <div class="card-body">
                <h6 style="color: var(--text-dark); font-weight: 600; margin-bottom: 16px;">
                    <i class="bi bi-info-circle" style="color: var(--primary-green); margin-right: 8px;"></i>
                    Status Laporan
                </h6>
                
                @if(in_array($report->status, ['pending', 'menunggu']))
                    <div style="padding: 16px; background-color: #FEF3C7; border-left: 4px solid #FBBF24; border-radius: 6px; margin-bottom: 12px;">
                        <p style="color: #92400E; font-weight: 600; margin-bottom: 4px;">⏳ Menunggu Diproses</p>
                        <p style="color: #92400E; font-size: 13px; margin-bottom: 0;">Laporan Anda sedang menunggu untuk diverifikasi dan diproses oleh admin.</p>
                    </div>
                @elseif(in_array($report->status, ['processing', 'in_progress', 'diproses']))
                    <div style="padding: 16px; background-color: #DBEAFE; border-left: 4px solid #3B82F6; border-radius: 6px; margin-bottom: 12px;">
                        <p style="color: #1E40AF; font-weight: 600; margin-bottom: 4px;">🔄 Sedang Diproses</p>
                        <p style="color: #1E40AF; font-size: 13px; margin-bottom: 0;">Petugas sedang menangani laporan Anda. Sampah akan segera dibersihkan.</p>
                    </div>
                @elseif(in_array($report->status, ['completed', 'processed', 'selesai']))
                    <div style="padding: 16px; background-color: #D1FAE5; border-left: 4px solid var(--primary-green); border-radius: 6px; margin-bottom: 12px;">
                        <p style="color: #065F46; font-weight: 600; margin-bottom: 4px;">✅ Selesai Ditangani</p>
                        <p style="color: #065F46; font-size: 13px; margin-bottom: 0;">Terima kasih! Sampah liar telah berhasil dibersihkan.</p>
                    </div>
                @else
                    <div style="padding: 16px; background-color: #FEE2E2; border-left: 4px solid #EF4444; border-radius: 6px; margin-bottom: 12px;">
                        <p style="color: #991B1B; font-weight: 600; margin-bottom: 4px;">❌ Laporan Ditolak</p>
                        <p style="color: #991B1B; font-size: 13px; margin-bottom: 0;">Laporan Anda tidak memenuhi kriteria. Silakan buat laporan baru dengan informasi yang lebih akurat.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Summary Card -->
        <div class="card border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div class="card-body">
                <h6 style="color: var(--text-dark); font-weight: 600; margin-bottom: 14px;">
                    <i class="bi bi-file-earmark-text" style="color: var(--primary-green); margin-right: 8px;"></i>
                    Ringkasan
                </h6>

                <div style="padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px solid var(--border-light);">
                    <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 4px;">ID Laporan</p>
                    <p style="color: var(--text-dark); font-weight: 600; margin-bottom: 0; font-family: monospace;">#{{ $report->id }}</p>
                </div>

                <div style="padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px solid var(--border-light);">
                    <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 4px;">Status</p>
                    <p style="margin-bottom: 0;">
                        @if(in_array($report->status, ['pending', 'menunggu']))
                            <span class="badge badge-pending">Menunggu</span>
                        @elseif(in_array($report->status, ['processing', 'in_progress', 'diproses']))
                            <span class="badge badge-processing">Diproses</span>
                        @elseif(in_array($report->status, ['completed', 'processed', 'selesai']))
                            <span class="badge badge-completed">Selesai</span>
                        @else
                            <span class="badge badge-rejected">Ditolak</span>
                        @endif
                    </p>
                </div>

                <div style="padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px solid var(--border-light);">
                    <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 4px;">Dibuat:</p>
                    <p style="color: var(--text-dark); font-size: 13px; margin-bottom: 0;">{{ $report->created_at->format('d M Y H:i') }}</p>
                </div>

                <div>
                    <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 4px;">Terakhir Diupdate:</p>
                    <p style="color: var(--text-dark); font-size: 13px; margin-bottom: 0;">{{ $report->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" style="color: var(--text-dark);">⚠️ Hapus Laporan?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="color: var(--text-gray); line-height: 1.6;">
                    Anda yakin ingin menghapus laporan #{{ $report->id }}? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('reports.destroy', $report) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Laporan</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
