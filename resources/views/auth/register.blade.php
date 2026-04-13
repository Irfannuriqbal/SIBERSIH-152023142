@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div style="min-height: 90vh; display: flex; align-items: center; background-color: var(--background-light);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <!-- Register Card -->
                <div class="card border-0" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                    <div class="card-body p-5">
                        <!-- Header -->
                        <div class="text-center mb-5">
                            <div style="font-size: 48px; color: var(--primary-green); margin-bottom: 16px;">
                                <i class="bi bi-person-plus"></i>
                            </div>
                            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">
                                Bergabung dengan SIBERSIH
                            </h1>
                            <p style="color: var(--text-gray); font-size: 14px;">
                                Daftar untuk mulai berkontribusi pada kota yang lebih bersih
                            </p>
                        </div>

                        <!-- Error Alert -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex">
                                    <i class="bi bi-exclamation-circle me-2" style="margin-top: 2px;"></i>
                                    <div>
                                        <strong style="display: block; margin-bottom: 6px;">Registrasi Gagal!</strong>
                                        <ul class="mb-0" style="font-size: 13px;">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Register Form -->
                        <form action="{{ route('register') }}" method="POST" novalidate>
                            @csrf

                            <!-- Full Name Field -->
                            <div class="mb-4">
                                <label for="name" class="form-label d-flex align-items-center gap-2">
                                    <i class="bi bi-person" style="color: var(--primary-green);"></i>
                                    Nama Lengkap
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       placeholder="Masukkan nama lengkap Anda"
                                       required
                                       autofocus>
                                @error('name')
                                    <div class="invalid-feedback d-block" style="font-size: 13px;">
                                        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div class="mb-4">
                                <label for="email" class="form-label d-flex align-items-center gap-2">
                                    <i class="bi bi-envelope" style="color: var(--primary-green);"></i>
                                    Email Address
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="nama@example.com"
                                       required>
                                <small class="form-text text-muted" style="font-size: 12px; display: block; margin-top: 6px;">
                                    Pastikan email Anda valid dan belum pernah didaftarkan
                                </small>
                                @error('email')
                                    <div class="invalid-feedback d-block" style="font-size: 13px;">
                                        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div class="mb-4">
                                <label for="password" class="form-label d-flex align-items-center gap-2">
                                    <i class="bi bi-lock" style="color: var(--primary-green);"></i>
                                    Password
                                </label>
                                <div class="input-group mb-2">
                                    <input type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           id="password" 
                                           name="password"
                                           placeholder="••••••••"
                                           required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-color: var(--border-light); color: var(--text-gray);">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <small class="form-text text-muted" style="font-size: 12px; display: block;">
                                    <i class="bi bi-info-circle"></i> Minimal 8 karakter, gabung huruf besar, kecil, dan angka
                                </small>
                                @error('password')
                                    <div class="invalid-feedback d-block" style="font-size: 13px;">
                                        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Confirm Password Field -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle" style="color: var(--primary-green);"></i>
                                    Konfirmasi Password
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           id="password_confirmation" 
                                           name="password_confirmation"
                                           placeholder="••••••••"
                                           required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm" style="border-color: var(--border-light); color: var(--text-gray);">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block" style="font-size: 13px;">
                                        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Terms Checkbox -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                                    <label class="form-check-label" for="terms" style="font-size: 13px; color: var(--text-dark);">
                                        Saya setuju dengan 
                                        <a href="#" style="color: var(--primary-green); text-decoration: none;">Syarat Layanan</a> 
                                        dan 
                                        <a href="#" style="color: var(--primary-green); text-decoration: none;">Kebijakan Privasi</a>
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 btn-lg mb-3" style="font-weight: 600;">
                                <i class="bi bi-person-plus"></i> Daftar Sekarang
                            </button>
                        </form>

                        <!-- Divider -->
                        <div style="display: flex; align-items: center; gap: 12px; margin: 20px 0; color: var(--text-gray);">
                            <div style="flex: 1; height: 1px; background-color: var(--border-light);"></div>
                            <span style="font-size: 13px;">atau</span>
                            <div style="flex: 1; height: 1px; background-color: var(--border-light);"></div>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center">
                            <p style="margin-bottom: 0; color: var(--text-gray); font-size: 14px;">
                                Sudah memiliki akun? 
                                <a href="{{ route('login') }}" style="color: var(--primary-green); font-weight: 600; text-decoration: none;">
                                    Masuk di sini
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Footer Info -->
                <p style="text-align: center; margin-top: 24px; color: var(--text-gray); font-size: 12px;">
                    Dengan mendaftar, Anda akan menerima update dan notifikasi dari SIBERSIH
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordField = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});

// Toggle confirm password visibility
document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
    const passwordField = document.getElementById('password_confirmation');
    const icon = this.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    // Check password match
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;
    
    if (password !== confirmation) {
        e.preventDefault();
        alert('Password dan konfirmasi password tidak cocok!');
        return false;
    }
});
</script>
@endsection
