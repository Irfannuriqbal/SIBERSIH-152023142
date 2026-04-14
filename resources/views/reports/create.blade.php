@extends('layouts.app')

@section('title', 'Buat Laporan Baru')

@section('content')
<!-- Header Section -->
<div class="mb-5 pb-4" style="border-bottom: 2px solid var(--border-light);">
    <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark);">
        ✏️ Buat Laporan Baru
    </h1>
    <p style="font-size: 16px; color: var(--text-gray); margin-bottom: 0;">
        Laporkan sampah liar yang Anda temukan untuk membantu menjaga kebersihan lingkungan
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

                <!-- Form Buat Laporan -->
                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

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
                               value="{{ old('title') }}"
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
                            <option value="organic" {{ old('category') === 'organic' ? 'selected' : '' }}>
                                🥬 Sampah Organik (Daun, Tumbuhan, Buah)
                            </option>
                            <option value="plastic" {{ old('category') === 'plastic' ? 'selected' : '' }}>
                                🟦 Sampah Plastik (Botol, Kantong, Styrofoam)
                            </option>
                            <option value="metal" {{ old('category') === 'metal' ? 'selected' : '' }}>
                                🔩 Sampah Logam (Kaleng, Besi, Tembaga)
                            </option>
                            <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>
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
                                  placeholder="Jelaskan kondisi sampah, volume kurang lebih berapa banyak, terdapat limbah berbahaya atau tidak, dll..."
                                  required>{{ old('description') }}</textarea>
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
                               placeholder="Contoh: Jl. Sudirman No. 123, Depan Taman Kota, Jakarta Pusat"
                               value="{{ old('location') }}"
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
                            📸 Foto Sampah <span style="color: var(--text-gray); font-weight: 400;">(Sangat Membantu)</span>
                        </label>
                        
                        <!-- File Input -->
                        <div class="input-group">
                            <input type="file" 
                                   class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" 
                                   name="photo" 
                                   accept="image/*">
                        </div>
                        <small style="color: var(--text-gray); display: block; margin-top: 8px;">
                            Format: JPG, PNG, GIF | Ukuran maksimal: 2MB | Minimal 1 foto yang jelas menunjukkan kondisi sampah
                        </small>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <!-- Preview Container -->
                        <div id="preview-container" style="display: none; margin-top: 20px;">
                            <h6 style="color: var(--text-dark); font-weight: 600; margin-bottom: 12px;">👁️ Preview Foto:</h6>
                            <div style="background-color: var(--background-light); border: 2px dashed var(--border-light); border-radius: 8px; padding: 16px; text-align: center;">
                                <img id="preview-img" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 6px;">
                            </div>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div style="background-color: var(--light-green); border-left: 4px solid var(--primary-green); border-radius: 6px; padding: 16px; margin-bottom: 24px;">
                        <h6 style="color: #065F46; font-weight: 600; margin-bottom: 8px;">💡 Tips Pengisian Laporan:</h6>
                        <ul style="color: #065F46; margin-bottom: 0; padding-left: 20px; font-size: 13px;">
                            <li>✓ Lokasi dengan landmark atau nomor rumah yang jelas</li>
                            <li>✓ Foto harus menunjukkan kondisi sampah dengan jelas</li>
                            <li>✓ Deskripsi yang detail membantu petugas bekerja lebih cepat</li>
                            <li>✓ Laporan akurat = penanganan lebih efektif dan cepat</li>
                        </ul>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <i class="bi bi-check-circle"></i> Kirim Laporan
                        </button>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary" style="flex: 1;">
                            <i class="bi bi-arrow-left"></i> Kembali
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
