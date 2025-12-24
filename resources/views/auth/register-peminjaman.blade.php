@extends('layouts.app')

@section('background_image', asset('images/rumah_kodiklat_blur.png'))

@section('body')
<style>
    .form-control {
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.15);
        transform: translateY(-2px);
    }
    
    .btn-success {
        transition: all 0.3s ease;
        font-weight: 600;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);
    }
    
    .register-card {
        animation: slideInUp 0.5s ease-out;
        background-color: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .back-btn {
        transition: all 0.3s ease;
    }
    
    .back-btn:hover {
        transform: translateX(-5px);
    }
</style>

<div class="d-flex flex-column align-items-center justify-content-center py-5" style="min-height: 100vh;">
    
    <!-- Back Button -->
    <div class="mb-3">
        <a href="{{ route('landing') }}" class="back-btn btn btn-secondary shadow-sm" style="min-width: 120px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-lg border-0 register-card" style="width: 100%; max-width: 500px;">
        <div class="card-header bg-white border-bottom py-4 text-center">
            <i class="bi bi-person-plus-fill text-success mb-2" style="font-size: 2.5rem;"></i>
            <h2 class="h4 mb-1 fw-bold text-dark">Register</h2>
            <p class="card-text text-muted mb-0" style="font-size: 0.95rem;">Daftar Akun Baru</p>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        <i class="bi bi-person me-1"></i> Nama
                    </label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nrp" class="form-label fw-semibold">
                        <i class="bi bi-person-badge me-1"></i> NRP/NIP
                    </label>
                    <input id="nrp" type="text" class="form-control @error('nrp') is-invalid @enderror" name="nrp" value="{{ old('nrp') }}" required placeholder="Masukkan NRP" maxlength="25">
                    @error('nrp')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="pangkat" class="form-label fw-semibold">
                        <i class="bi bi-award me-1"></i> Pangkat
                    </label>
                    <input id="pangkat" type="text" class="form-control @error('pangkat') is-invalid @enderror" name="pangkat" value="{{ old('pangkat') }}" required placeholder="Masukkan pangkat">
                    @error('pangkat')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        <i class="bi bi-envelope me-1"></i> Email Address
                    </label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="email@example.com">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        <i class="bi bi-key me-1"></i> Password
                    </label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="Minimal 8 karakter">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password-confirm" class="form-label fw-semibold">
                        <i class="bi bi-key-fill me-1"></i> Confirm Password
                    </label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required placeholder="Ulangi password">
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success btn-lg" style="min-height: 50px;">
                        <i class="bi bi-person-plus me-2"></i> Register
                    </button>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('login', ['module' => 'peminjaman']) }}" class="text-decoration-none" style="font-size: 0.9rem; color: #6b7280;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sudah punya akun? Login di sini
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <p class="mt-4 text-white-50 small">Sistem Peminjaman Barang KODIKLAT TNI-AD</p>
</div>
@endsection
