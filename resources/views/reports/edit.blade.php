@extends('layouts.app')

@section('title', 'Edit Laporan - SIBERSIH')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">✏️ Edit Laporan</h4>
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

                <!-- FORM EDIT LAPORAN -->
                <form action="{{ route('reports.update', $report) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- FIELD JUDUL -->
                    <div class="mb-3">
                        <label for="title" class="form-label">📌 Judul Laporan</label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $report->title) }}"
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
                                  required>{{ old('description', $report->description) }}</textarea>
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
                               value="{{ old('location', $report->location) }}"
                               required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- FIELD FOTO -->
                    <div class="mb-3">
                        <label for="photo" class="form-label">📸 Ganti Foto (Opsional)</label>

                        <!-- FOTO LAMA -->
                        @if($report->photo_url)
                            <div class="mb-3">
                                <p class="small text-muted">Foto saat ini:</p>
                                <img src="{{ Storage::url($report->photo_url) }}" alt="Foto Laporan" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        @endif

                        <input type="file" 
                               class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" 
                               name="photo" 
                               accept="image/*">
                        <small class="form-text text-muted">
                            Jika kosong, foto lama tetap digunakan. Format: JPG, PNG, GIF | Max: 2MB
                        </small>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PREVIEW FOTO BARU -->
                    <div class="mb-3" id="preview-container" style="display: none;">
                        <label>Preview Foto Baru:</label>
                        <img id="preview-img" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
                    </div>

                    <!-- BUTTONS -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            💾 Simpan Perubahan
                        </button>
                        <a href="{{ route('reports.show', $report) }}" class="btn btn-secondary">
                            ← Batal
                        </a>
                    </div>
                </form>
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
