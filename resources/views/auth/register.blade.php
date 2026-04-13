@extends('layouts.app')

@section('title', 'Register - SIBERSIH')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h1 class="text-center mb-4" style="color: #2ecc71;">
                        <i class="bi bi-person-plus"></i> Daftar
                    </h1>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Registrasi Gagal!</strong>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="Your Full Name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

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
                                   id="password" name="password" placeholder="Create a Strong Password" required>
                            @error('password')
                                <div class="invalid-feedback">
                                    @if (is_array($errors->get('password')))
                                        {{ implode(', ', $errors->get('password')) }}
                                    @else
                                        {{ $errors->first('password') }}
                                    @endif
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   id="password_confirmation" name="password_confirmation" 
                                   placeholder="Confirm Your Password" required>
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info" role="alert">
                            <small>
                                <strong>Password Requirements:</strong><br>
                                • At least 8 characters<br>
                                • Mix of uppercase & lowercase letters<br>
                                • At least one number
                            </small>
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-lg" style="background-color: #2ecc71; border: none;">
                            <i class="bi bi-person-plus"></i> Daftar
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p>Sudah punya akun? 
                            <a href="{{ route('login') }}" style="color: #2ecc71; text-decoration: none; font-weight: bold;">
                                Login di sini
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
