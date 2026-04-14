@extends('layouts.app')

@section('title', 'Kelola Jadwal Pengangkutan')

@section('content')
<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
                📅 Kelola Jadwal Pengangkutan
            </h1>
            <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
                Atur jadwal pengangkutan sampah di berbagai area
            </p>
        </div>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal Baru
        </a>
    </div>
</div>

@if($schedules->count() > 0)
    <!-- Schedules Table -->
    <div class="card border-0" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Area/Wilayah</th>
                        <th>Tanggal Pengangkutan</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $schedule)
                        <tr>
                            <td><strong>#{{ $schedule->id }}</strong></td>
                            <td>{{ $schedule->area }}</td>
                            <td>
                                <div>{{ $schedule->pickup_date->format('d M Y') }}</div>
                                <small style="color: var(--text-gray);">{{ $schedule->pickup_date->translatedFormat('l') }}</small>
                            </td>
                            <td style="max-width: 250px;">
                                <span style="display: inline-block; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $schedule->description ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 4px;">
                                    <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $schedule->id }}" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $schedule->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">⚠️ Hapus Jadwal?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Anda yakin ingin menghapus jadwal pengangkutan di <strong>{{ $schedule->area }}</strong> tanggal {{  $schedule->pickup_date->format('d M Y') }}? Tindakan ini tidak dapat dibatalkan.</p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus Jadwal</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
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
            Belum ada jadwal pengangkutan. Mulai buat jadwal pertama Anda sekarang.
        </p>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Jadwal Pertama
        </a>
    </div>
@endif
@endsection
