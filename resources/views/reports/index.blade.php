@extends('layouts.app')

@section('title', 'Laporan Saya - SIBERSIH')

@section('content')
<!-- HEADER -->
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="section-title">📝 Laporan Saya</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('reports.create') }}" class="btn btn-primary btn-lg">
            ➕ Buat Laporan Baru
        </a>
    </div>
</div>

<!-- PESAN SUKSES -->
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- DAFTAR LAPORAN -->
@if($reports->count() > 0)
    <div class="row">
        @foreach($reports as $report)
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <!-- FOTO LAPORAN -->
                    @if($report->photo_url)
                        <img src="{{ Storage::url($report->photo_url) }}" alt="Foto Laporan" class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-muted">📷 Tidak ada foto</span>
                        </div>
                    @endif

                    <!-- KONTEN LAPORAN -->
                    <div class="card-body">
                        <!-- JUDUL -->
                        <h5 class="card-title">{{ Str::limit($report->title, 40) }}</h5>

                        <!-- LOKASI -->
                        <p class="card-text text-muted small">
                            📍 {{ Str::limit($report->location, 35) }}
                        </p>

                        <!-- DESKRIPSI -->
                        <p class="card-text small">{{ Str::limit($report->description, 80) }}...</p>

                        <!-- STATUS BADGE -->
                        <div class="mb-2">
                            @if($report->status === 'menunggu')
                                <span class="badge badge-menunggu">⏳ Menunggu</span>
                            @elseif($report->status === 'diproses')
                                <span class="badge badge-diproses">🔄 Diproses</span>
                            @else
                                <span class="badge badge-selesai">✅ Selesai</span>
                            @endif
                        </div>

                        <!-- TANGGAL -->
                        <p class="text-muted-custom mb-3">
                            <i class="bi bi-calendar"></i> {{ $report->created_at->format('d M Y H:i') }}
                        </p>

                        <!-- ACTIONS -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-primary">
                                👁️ Lihat Detail
                            </a>
                            <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('reports.destroy', $report) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <!-- EMPTY STATE -->
    <div class="alert alert-info text-center py-5">
        <h5>📭 Anda Belum Membuat Laporan</h5>
        <p>Mulai buat laporan sekarang untuk membantu menjaga kebersihan lingkungan!</p>
        <a href="{{ route('reports.create') }}" class="btn btn-primary btn-lg">
            ➕ Buat Laporan Pertama Anda
        </a>
    </div>
@endif
@endsection
