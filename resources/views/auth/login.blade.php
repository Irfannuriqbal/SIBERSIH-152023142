@extends('layouts.app')

@section('title', 'Login - SIBERSIH')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h1 class="text-center mb-4" style="color: #2ecc71;">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </h1>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Login Gagal!</strong>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" 
                                   placeholder="your@email.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" placeholder="Your Password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Remember Me
                            </label>
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-lg" style="background-color: #2ecc71; border: none;">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p>Belum punya akun? 
                            <a href="{{ route('register') }}" style="color: #2ecc71; text-decoration: none; font-weight: bold;">
                                Daftar di sini
                            </a>
                        </p>
                    </div>

                    <hr>

                    <div class="text-center" style="color: #666; font-size: 0.9rem;">
                        <p><strong>Demo Credentials:</strong></p>
                        <p>
                            <strong>Admin:</strong> admin@sibersih.local / admin123456<br>
                            <strong>User:</strong> user1@sibersih.local / user123456
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
