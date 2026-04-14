@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
        📊 Admin Dashboard
    </h1>
    <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
        Kelola semua laporan sampah dan jadwal pengangkutan dari masyarakat
    </p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-6 col-lg-3">
        <div class="card bg-light-green border-0 h-100" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div class="card-body">
                <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                    <i class="bi bi-inbox"></i> Total Laporan
                </p>
                <h2 style="color: var(--primary-green); font-weight: 700; margin-bottom: 4px;">
                    {{ $allReports->count() }}
                </h2>
                <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 0;">
                    Dari seluruh masyarakat
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 h-100" style="background-color: #FEF3C7; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div class="card-body">
                <p style="color: #92400E; font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                    <i class="bi bi-hourglass-split"></i> Menunggu
                </p>
                <h2 style="color: #FBBF24; font-weight: 700; margin-bottom: 4px;">
                    {{ $waitingCount }}
                </h2>
                <p style="color: #92400E; font-size: 12px; margin-bottom: 0;">
                    Perlu diverifikasi
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 h-100" style="background-color: #DBEAFE; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div class="card-body">
                <p style="color: #1E40AF; font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                    <i class="bi bi-arrow-repeat"></i> Diproses
                </p>
                <h2 style="color: #3B82F6; font-weight: 700; margin-bottom: 4px;">
                    {{ $processCount }}
                </h2>
                <p style="color: #1E40AF; font-size: 12px; margin-bottom: 0;">
                    Sedang ditangani
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 h-100" style="background-color: #D1FAE5; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div class="card-body">
                <p style="color: #065F46; font-size: 12px; text-transform: uppercase; margin-bottom: 8px;">
                    <i class="bi bi-check-circle"></i> Selesai
                </p>
                <h2 style="color: var(--primary-green); font-weight: 700; margin-bottom: 4px;">
                    {{ $finishCount }}
                </h2>
                <p style="color: #065F46; font-size: 12px; margin-bottom: 0;">
                    Sudah dihandle
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mb-5 border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
    <div class="card-body">
        <h5 style="color: var(--text-dark); font-weight: 600; margin-bottom: 12px;">
            <i class="bi bi-lightning-fill" style="color: var(--primary-green);"></i> Quick Actions
        </h5>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-primary">
                <i class="bi bi-calendar-check"></i> Kelola Jadwal
            </a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-list-check"></i> Kelola Laporan
            </a>
        </div>
    </div>
</div>

<!-- All Reports Table -->
<div class="card border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-file-text" style="color: var(--primary-green);"></i> Semua Laporan Sampah
        </h5>
    </div>
    
    @if($allReports->count() > 0)
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelapor</th>
                        <th>Jenis Sampah</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allReports as $report)
                        <tr>
                            <td><strong>#{{ $report->id }}</strong></td>
                            <td>{{ $report->user->name }}</td>
                            <td>
                                <span class="badge" style="background-color: var(--light-green); color: #065F46;">
                                    {{ ucfirst(str_replace('_', ' ', $report->category)) }}
                                </span>
                            </td>
                            <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $report->location }}
                            </td>
                            <td>
                                @if(in_array($report->status, ['pending', 'menunggu']))
                                    <span class="badge badge-pending">Menunggu</span>
                                @elseif(in_array($report->status, ['processing', 'diproses', 'in_progress']))
                                    <span class="badge badge-processing">Diproses</span>
                                @elseif(in_array($report->status, ['completed', 'selesai', 'processed']))
                                    <span class="badge badge-completed">Selesai</span>
                                @else
                                    <span class="badge badge-rejected">Ditolak</span>
                                @endif
                            </td>
                            <td style="font-size: 13px;">{{ $report->created_at->format('d M Y') }}</td>
                            <td>
                                <div style="display: flex; gap: 4px; align-items: center;">
                                    <!-- Status Dropdown -->
                                    <form action="{{ route('admin.reports.updateStatus', $report) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm" style="width: 120px; display: inline-block;" onchange="this.form.submit()">
                                            <option value="menunggu" {{ in_array($report->status, ['pending', 'menunggu']) ? 'selected' : '' }}>Menunggu</option>
                                            <option value="diproses" {{ in_array($report->status, ['processing', 'diproses', 'in_progress']) ? 'selected' : '' }}>Diproses</option>
                                            <option value="selesai" {{ in_array($report->status, ['completed', 'selesai', 'processed']) ? 'selected' : '' }}>Selesai</option>
                                            <option value="ditolak" {{ $report->status === 'ditolak' || $report->status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                    </form>
                                    
                                    <!-- View Button -->
                                    <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $report->id }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $report->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">⚠️ Hapus Laporan?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Anda yakin ingin menghapus laporan #{{ $report->id }} dari {{ $report->user->name }}? Tindakan ini tidak dapat dibatalkan.</p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.reports.delete', $report) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus Laporan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="card-body text-center py-5">
            <p style="color: var(--text-gray);">
                <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 8px; opacity: 0.3;"></i>
                Belum ada laporan.
            </p>
        </div>
    @endif
</div>
@endsection
