@extends('layouts.app')

@section('title', 'Daftar Laporan')

@section('content')
<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
                📋 Daftar Laporan Saya
            </h1>
            <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
                Kelola dan pantau semua laporan sampah liar yang telah Anda buat
            </p>
        </div>
        <a href="{{ route('reports.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Laporan Baru
        </a>
    </div>
</div>

<!-- Filter & Search Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">🔍 Cari Lokasi</label>
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan lokasi..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">🏷️ Jenis Sampah</label>
                <select name="category" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="organic" {{ request('category') == 'organic' ? 'selected' : '' }}>Sampah Organik</option>
                    <option value="plastic" {{ request('category') == 'plastic' ? 'selected' : '' }}>Sampah Plastik</option>
                    <option value="metal" {{ request('category') == 'metal' ? 'selected' : '' }}>Sampah Logam</option>
                    <option value="other" {{ request('category') == 'other' ? 'selected' : '' }}>Sampah Lainnya</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">📊 Status</label>
                <select name="status" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="menunggu" {{ in_array(request('status'), ['pending', 'menunggu']) ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ in_array(request('status'), ['processing', 'in_progress', 'diproses']) ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ in_array(request('status'), ['completed', 'processed', 'selesai']) ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ in_array(request('status'), ['rejected', 'ditolak']) ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reports Grid -->
<div class="row g-4 mb-5">
    @forelse($reports as $report)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease;">
                <!-- Card Header with Status -->
                <div style="background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-dark) 100%); padding: 16px 20px;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p style="color: rgba(255,255,255,0.9); font-size: 12px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                <i class="bi bi-file-earmark"></i> Laporan #{{ $report->id }}
                            </p>
                            <h6 style="color: #FFFFFF; margin-bottom: 0; font-weight: 600;">
                                {{ ucfirst(str_replace('_', ' ', $report->category)) }}
                            </h6>
                        </div>
                        @if(in_array($report->status, ['pending', 'menunggu']))
                            <span class="badge badge-pending">Menunggu</span>
                        @elseif(in_array($report->status, ['processing', 'in_progress', 'diproses']))
                            <span class="badge badge-processing">Diproses</span>
                        @elseif(in_array($report->status, ['completed', 'processed', 'selesai']))
                            <span class="badge badge-completed">Selesai</span>
                        @else
                            <span class="badge badge-rejected">Ditolak</span>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <!-- Location -->
                    <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-light);">
                        <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                            📍 Lokasi
                        </p>
                        <h6 style="color: var(--text-dark); margin-bottom: 0; font-weight: 500;">
                            {{ $report->location }}
                        </h6>
                    </div>

                    <!-- Date -->
                    <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-light);">
                        <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                            📅 Tanggal
                        </p>
                        <h6 style="color: var(--text-dark); margin-bottom: 0; font-weight: 500;">
                            {{ $report->created_at->format('d M Y H:i') }}
                        </h6>
                    </div>

                    <!-- Description Preview -->
                    <div class="mb-4">
                        <p style="color: var(--text-gray); font-size: 12px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                            📝 Deskripsi
                        </p>
                        <p style="color: var(--text-dark); font-size: 13px; line-height: 1.6; margin-bottom: 0;">
                            {{ Str::limit($report->description, 80, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card-footer" style="background-color: var(--background-light); border-top: 1px solid var(--border-light); padding: 12px 16px;">
                    <div class="d-flex gap-2 justify-content-between">
                        <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="bi bi-eye"></i> Lihat
                        </a>
                        <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger flex-fill" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $report->id }}">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <div class="modal fade" id="deleteModal{{ $report->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            <h5 class="modal-title" style="color: var(--text-dark);">⚠️ Hapus Laporan?</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p style="color: var(--text-gray);">
                                Anda yakin ingin menghapus laporan #{$report->id}}? Tindakan ini tidak dapat dibatalkan.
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
        </div>
    @empty
        <div class="col-12">
            <div class="card text-center border-0" style="background-color: var(--background-light); padding: 60px 20px;">
                <div style="font-size: 64px; color: var(--primary-green); opacity: 0.3; margin-bottom: 16px;">
                    <i class="bi bi-inbox"></i>
                </div>
                <h5 style="color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">
                    Belum Ada Laporan
                </h5>
                <p style="color: var(--text-gray); margin-bottom: 24px;">
                    Anda belum membuat laporan apapun. Mulai dengan membuat laporan sampah liar yang Anda temukan.
                </p>
                <a href="{{ route('reports.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Buat Laporan Pertama
                </a>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($reports instanceof Illuminate\Pagination\Paginator)
    <div class="d-flex justify-content-center">
        {{ $reports->links() }}
    </div>
@endif
@endsection
