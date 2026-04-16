@extends('layouts.app')

@section('title', 'Edit Laporan #' . $report->id)

@section('content')
<!-- Breadcrumb -->
<nav style="margin-bottom: 24px;" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: var(--primary-green);">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" style="color: var(--primary-green);">Laporan Saya</a></li>
        <li class="breadcrumb-item active">Edit Laporan #{{ $report->id }}</li>
    </ol>
</nav>

<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
        ✏️ Edit Laporan
    </h1>
    <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
        Ubah informasi laporan #{{ $report->id }}
    </p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex gap-2 align-items-start">
                    <i class="bi bi-exclamation-circle" style="font-size: 20px;"></i>
                    <div>
                        <h6 style="margin-bottom: 8px; font-weight: 600;">❌ Validasi Gagal:</h6>
                        <ul style="margin-bottom: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
            <div class="card-body">

                <!-- Form Edit Laporan -->
                <form action="{{ route('reports.update', $report) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Field Judul Laporan -->
                    <div class="mb-4">
                        <label for="title" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            📌 Judul Laporan <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="title"
                               name="title"
                               placeholder="Contoh: Tumpukan Sampah di Depan Pasar"
                               value="{{ old('title', $report->title) }}"
                               required>
                        <small style="color: var(--text-gray);">
                            Gunakan judul singkat dan jelas agar laporan cepat dipahami
                        </small>
                        @error('title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Field Jenis Sampah -->
                    <div class="mb-4">
                        <label for="category" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            🏷️ Jenis Sampah <span style="color: #EF4444;">*</span>
                        </label>
                        <select class="form-select @error('category') is-invalid @enderror" 
                                id="category" 
                                name="category"
                                required>
                            <option value="">-- Pilih Jenis Sampah --</option>
                            <option value="organic" {{ old('category', $report->category) === 'organic' ? 'selected' : '' }}>
                                🥬 Sampah Organik (Daun, Tumbuhan, Buah)
                            </option>
                            <option value="plastic" {{ old('category', $report->category) === 'plastic' ? 'selected' : '' }}>
                                🟦 Sampah Plastik (Botol, Kantong, Styrofoam)
                            </option>
                            <option value="metal" {{ old('category', $report->category) === 'metal' ? 'selected' : '' }}>
                                🔩 Sampah Logam (Kaleng, Besi, Tembaga)
                            </option>
                            <option value="other" {{ old('category', $report->category) === 'other' ? 'selected' : '' }}>
                                📦 Sampah Lainnya
                            </option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Field Deskripsi -->
                    <div class="mb-4">
                        <label for="description" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            📝 Deskripsi Detail <span style="color: #EF4444;">*</span>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="5"
                                  required>{{ old('description', $report->description) }}</textarea>
                        <small style="color: var(--text-gray);">
                            Semakin detail deskripsi, semakin cepat ditangani
                        </small>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Field Lokasi -->
                    <div class="mb-4">
                        <label for="location" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            📍 Lokasi Sampah <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('location') is-invalid @enderror" 
                               id="location" 
                               name="location" 
                               value="{{ old('location', $report->location) }}"
                               required>
                        <small style="color: var(--text-gray);">
                            Semakin spesifik, semakin mudah ditemukan
                        </small>
                        @error('location')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Field Foto -->
                    <div class="mb-4">
                        <label for="photo" class="form-label" style="font-weight: 600; color: var(--text-dark);">
                            📸 Ubah Foto <span style="color: var(--text-gray); font-weight: 400;">(Opsional)</span>
                        </label>

                        <!-- Foto Saat Ini -->
                        @if($report->photo_url)
                            <div style="margin-bottom: 16px;">
                                <p style="color: var(--text-gray); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                    Foto Saat Ini
                                </p>
                                <div style="background-color: var(--background-light); border: 2px dashed var(--border-light); border-radius: 8px; padding: 12px; display: inline-block;">
                                    <img src="{{ \Illuminate\Support\Str::startsWith($report->photo_url, ['http://', 'https://']) ? $report->photo_url : Storage::url($report->photo_url) }}" alt="Foto Laporan" style="max-height: 150px; border-radius: 6px;">
                                </div>
                            </div>
                        @endif
                        
                        <!-- File Input -->
                        <div class="input-group">
                            <input type="file" 
                                   class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" 
                                   name="photo" 
                                   accept="image/*">
                        </div>
                        <small style="color: var(--text-gray); display: block; margin-top: 8px;">
                            Jika kosong, foto lama tetap digunakan. Format: JPG, PNG, GIF | Ukuran maksimal: 2MB
                        </small>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <!-- Preview Container -->
                        <div id="preview-container" style="display: none; margin-top: 16px;">
                            <h6 style="color: var(--text-dark); font-weight: 600; margin-bottom: 12px;">👁️ Preview Foto Baru:</h6>
                            <div style="background-color: var(--background-light); border: 2px dashed var(--border-light); border-radius: 8px; padding: 16px; text-align: center;">
                                <img id="preview-img" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 6px;">
                            </div>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div style="background-color: var(--light-green); border-left: 4px solid var(--primary-green); border-radius: 6px; padding: 16px; margin-bottom: 24px;">
                        <h6 style="color: #065F46; font-weight: 600; margin-bottom: 8px;">💡 Tips Edit Laporan:</h6>
                        <ul style="color: #065F46; margin-bottom: 0; padding-left: 20px; font-size: 13px;">
                            <li>✓ Pastikan informasi lokasi tetap akurat dan spesifik</li>
                            <li>✓ Perbarui deskripsi jika ada informasi baru</li>
                            <li>✓ Ganti foto jika ingin menambahkan dokumentasi lebih detail</li>
                            <li>✓ Simpan perubahan untuk memperbarui laporan</li>
                        </ul>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <i class="bi bi-check-circle"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('reports.show', $report) }}" class="btn btn-outline-secondary" style="flex: 1;">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<!-- JavaScript for Photo Preview -->
<script>
    document.getElementById('photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('preview-container').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
