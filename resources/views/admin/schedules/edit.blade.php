@extends('layouts.app')

@section('title', 'Edit Jadwal Pengangkutan')

@section('content')
<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
        ✏️ Edit Jadwal Pengangkutan
    </h1>
    <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
        Ubah informasi jadwal pengangkutan sampah
    </p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
            <div class="card-body">

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>❌ Validasi Gagal:</strong>
                        <ul style="margin-bottom: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Form Edit Jadwal -->
                <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Area/Wilayah -->
                    <div class="mb-4">
                        <label for="area" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            📍 Area/Wilayah <span style="color: #EF4444;">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="area" 
                            name="area" 
                            class="form-control @error('area') is-invalid @enderror" 
                            placeholder="Contoh: Jakarta Pusat, Kodya Bandung, Kawasan Industri"
                            value="{{ old('area', $schedule->area) }}"
                            required
                        >
                        <small style="color: var(--text-gray);">Nama area atau wilayah pengangkutan</small>
                        @error('area')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Pengangkutan -->
                    <div class="mb-4">
                        <label for="pickup_date" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            📅 Tanggal Pengangkutan <span style="color: #EF4444;">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="pickup_date" 
                            name="pickup_date" 
                            class="form-control @error('pickup_date') is-invalid @enderror" 
                            value="{{ old('pickup_date', $schedule->pickup_date->format('Y-m-d')) }}"
                            required
                        >
                        <small style="color: var(--text-gray);">Pilih tanggal pengangkutan sampah</small>
                        @error('pickup_date')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label for="description" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            📝 Keterangan <span style="color: var(--text-gray); font-weight: 400;">(Opsional)</span>
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="4"
                            class="form-control @error('description') is-invalid @enderror" 
                            placeholder="Contoh: Pengangkutan dilakukan pukul 07:00 - 12:00. Silakan kumpulkan sampah di lokasi yang mudah diakses. Hubungi koordinator jika ada kendala."
                        >{{ old('description', $schedule->description) }}</textarea>
                        <small style="color: var(--text-gray);">Informasi tambahan tentang jadwal pengangkutan</small>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Info Box -->
                    <div style="background-color: var(--light-blue); border-left: 4px solid var(--primary-blue); border-radius: 6px; padding: 12px; margin-bottom: 20px;">
                        <h6 style="color: #0C4A6E; font-weight: 600; margin-bottom: 6px;">💡 Catatan:</h6>
                        <ul style="color: #0C4A6E; margin-bottom: 0; padding-left: 16px; font-size: 12px;">
                            <li>Perubahan akan ditampilkan secara real-time kepada semua pengguna</li>
                            <li>Pastikan data sudah benar sebelum menyimpan</li>
                        </ul>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <i class="bi bi-check-circle"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary" style="flex: 1;">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
