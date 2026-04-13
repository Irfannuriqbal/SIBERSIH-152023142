@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="min-height: 90vh; display: flex; align-items: center; background-color: var(--background-light);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-6">
                <!-- Login Card -->
                <div class="card border-0" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                    <div class="card-body p-5">
                        <!-- Header -->
                        <div class="text-center mb-5">
                            <div style="font-size: 48px; color: var(--primary-green); margin-bottom: 16px;">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </div>
                            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">
                                Masuk ke SIBERSIH
                            </h1>
                            <p style="color: var(--text-gray); font-size: 14px;">
                                Masukkan kredensial Anda untuk melanjutkan
                            </p>
                        </div>

                        <!-- Error Alert -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex">
                                    <i class="bi bi-exclamation-circle me-2" style="margin-top: 2px;"></i>
                                    <div>
                                        <strong style="display: block; margin-bottom: 6px;">Login Gagal!</strong>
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

                        <!-- Login Form -->
                        <form action="{{ route('login') }}" method="POST" novalidate>
                            @csrf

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
                                       placeholder="name@example.com"
                                       required
                                       autofocus>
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
                                <div class="input-group">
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
                                @error('password')
                                    <div class="invalid-feedback d-block" style="font-size: 13px;">
                                        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Remember Me Checkbox -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                                    <label class="form-check-label" for="remember" style="font-size: 14px; color: var(--text-dark);">
                                        Ingat saya di perangkat ini
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 btn-lg mb-3" style="font-weight: 600;">
                                <i class="bi bi-box-arrow-in-right"></i> Masuk
                            </button>
                        </form>

                        <!-- Divider -->
                        <div style="display: flex; align-items: center; gap: 12px; margin: 20px 0; color: var(--text-gray);">
                            <div style="flex: 1; height: 1px; background-color: var(--border-light);"></div>
                            <span style="font-size: 13px;">atau</span>
                            <div style="flex: 1; height: 1px; background-color: var(--border-light);"></div>
                        </div>

                        <!-- Register Link -->
                        <div class="text-center mb-4">
                            <p style="margin-bottom: 0; color: var(--text-gray); font-size: 14px;">
                                Belum memiliki akun? 
                                <a href="{{ route('register') }}" style="color: var(--primary-green); font-weight: 600; text-decoration: none;">
                                    Daftar Sekarang
                                </a>
                            </p>
                        </div>

                        <!-- Demo Credentials Info -->
                        <div class="alert" style="background-color: var(--light-green); border: 1px solid #A7F3D0; color: #065F46; padding: 12px 14px; font-size: 13px; margin-bottom: 0;">
                            <strong style="display: block; margin-bottom: 6px;">
                                <i class="bi bi-info-circle"></i> Demo Credentials
                            </strong>
                            <div style="line-height: 1.6;">
                                <span style="display: block;"><strong>Admin:</strong> admin@sibersih.local / admin123456</span>
                                <span style="display: block;"><strong>User:</strong> user1@sibersih.local / user123456</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Info -->
                <p style="text-align: center; margin-top: 24px; color: var(--text-gray); font-size: 12px;">
                    Dengan masuk, Anda menyetujui 
                    <a href="#" style="color: var(--primary-green); text-decoration: none;">Kebijakan Privasi</a> 
                    dan 
                    <a href="#" style="color: var(--primary-green); text-decoration: none;">Syarat Layanan</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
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
</script>
@endsection
