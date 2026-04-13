@extends('layouts.app')

@section('title', 'Detail Laporan - SIBERSIH')

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- HEADER -->
        <div class="mb-4">
            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm mb-3">
                ← Kembali
            </a>
            <h2 class="section-title">{{ $report->title }}</h2>
        </div>

        <!-- CARD DETAIL -->
        <div class="card mb-4">
            <!-- FOTO -->
            @if($report->photo_url)
                <img src="{{ Storage::url($report->photo_url) }}" alt="Foto Laporan" class="card-img-top" style="height: 350px; object-fit: cover;">
            @endif

            <div class="card-body">
                <!-- LOKASI & STATUS -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="text-muted">📍 Lokasi:</label>
                        <p class="fs-6"><strong>{{ $report->location }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">📌 Status:</label>
                        <p>
                            @if($report->status === 'menunggu')
                                <span class="badge badge-menunggu">⏳ Menunggu</span>
                            @elseif($report->status === 'diproses')
                                <span class="badge badge-diproses">🔄 Diproses</span>
                            @else
                                <span class="badge badge-selesai">✅ Selesai</span>
                            @endif
                        </p>
                    </div>
                </div>

                <hr>

                <!-- DESKRIPSI -->
                <div class="mb-4">
                    <label class="text-muted">📄 Deskripsi:</label>
                    <p class="lh-lg">{{ nl2br($report->description) }}</p>
                </div>

                <hr>

                <!-- METADATA -->
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted"><strong>Pembuat:</strong></small>
                        <p class="small">{{ $report->user->name }}</p>

                        <small class="text-muted"><strong>Email:</strong></small>
                        <p class="small">{{ $report->user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted"><strong>Dibuat:</strong></small>
                        <p class="small">{{ $report->created_at->format('d M Y H:i') }}</p>

                        <small class="text-muted"><strong>Diupdate:</strong></small>
                        <p class="small">{{ $report->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        @if($report->user_id === auth()->id())
            <div class="d-flex gap-2">
                <a href="{{ route('reports.edit', $report) }}" class="btn btn-warning flex-grow-1">
                    ✏️ Edit Laporan
                </a>
                <form action="{{ route('reports.destroy', $report) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Yakin ingin hapus laporan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        🗑️ Hapus Laporan
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- SIDEBAR INFO -->
    <div class="col-md-4">
        <div class="card sticky-top">
            <div class="card-header">
                <h5 class="mb-0">ℹ️ Informasi</h5>
            </div>
            <div class="card-body">
                <dl class="row small">
                    <dt class="col-sm-6">ID Laporan:</dt>
                    <dd class="col-sm-6"><code>#{{ $report->id }}</code></dd>

                    <dt class="col-sm-6">Status:</dt>
                    <dd class="col-sm-6">
                        @if($report->status === 'menunggu')
                            <span class="badge badge-menunggu">⏳ Menunggu</span>
                        @elseif($report->status === 'diproses')
                            <span class="badge badge-diproses">🔄 Diproses</span>
                        @else
                            <span class="badge badge-selesai">✅ Selesai</span>
                        @endif
                    </dd>

                    <dt class="col-sm-6">Dibuat:</dt>
                    <dd class="col-sm-6">{{ $report->created_at->diffForHumans() }}</dd>

                    <dt class="col-sm-6">Diubah:</dt>
                    <dd class="col-sm-6">{{ $report->updated_at->diffForHumans() }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
