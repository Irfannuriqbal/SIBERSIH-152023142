@extends('layouts.app')

@section('title', 'Buat Laporan - SIBERSIH')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">📝 Buat Laporan Sampah Liar</h4>
            </div>

            <div class="card-body">
                <!-- VALIDASI ERROR -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>❌ Validasi Gagal:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- FORM BUAT LAPORAN -->
                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- FIELD JUDUL -->
                    <div class="mb-3">
                        <label for="title" class="form-label">📌 Judul Laporan</label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               placeholder="Contoh: Sampah Menumpuk di Pinggir Jalan"
                               value="{{ old('title') }}"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- FIELD DESKRIPSI -->
                    <div class="mb-3">
                        <label for="description" class="form-label">📄 Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4"
                                  placeholder="Jelaskan jenis sampah, volume, kondisi, dll..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- FIELD LOKASI -->
                    <div class="mb-3">
                        <label for="location" class="form-label">📍 Lokasi</label>
                        <input type="text" 
                               class="form-control @error('location') is-invalid @enderror" 
                               id="location" 
                               name="location" 
                               placeholder="Contoh: Jl. Sudirman No. 123, Jakarta Pusat"
                               value="{{ old('location') }}"
                               required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- FIELD FOTO -->
                    <div class="mb-3">
                        <label for="photo" class="form-label">📸 Foto Sampah (Opsional)</label>
                        <input type="file" 
                               class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" 
                               name="photo" 
                               accept="image/*">
                        <small class="form-text text-muted">
                            Format: JPG, PNG, GIF | Ukuran maksimal: 2MB
                        </small>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PREVIEW FOTO -->
                    <div class="mb-3" id="preview-container" style="display: none;">
                        <label>Preview Foto:</label>
                        <img id="preview-img" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
                    </div>

                    <!-- BUTTONS -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            ✅ Kirim Laporan
                        </button>
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                            ← Kembali
                        </a>
                    </div>
                </form>

                <!-- INFO BOX -->
                <div class="alert alert-info mt-4" role="alert">
                    <h6>💡 Tips Pengisian Laporan:</h6>
                    <ul class="mb-0 small">
                        <li>✓ Jelaskan lokasi dengan detail (jalan, nomor rumah, landmark)</li>
                        <li>✓ Upload foto yang jelas dan menunjukkan kondisi sampah</li>
                        <li>✓ Semakin akurat informasi, semakin cepat ditangani</li>
                        <li>✓ Admin akan menghubungi jika perlu informasi tambahan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT PREVIEW FOTO -->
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
