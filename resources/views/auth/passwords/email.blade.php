@extends('layouts.app')

@section('background_image', asset('images/rumah_kodiklat_blur.png'))

@section('body')
<style>
    .form-control {
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
        font-size: 1rem;
    }
    
    .form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.15);
        transform: translateY(-2px);
    }
    
    .form-control:hover:not(:focus) {
        border-color: #d1d5db;
    }
    
    .btn-success {
        transition: all 0.3s ease;
        font-weight: 600;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);
    }
    
    .btn-success:active {
        transform: translateY(0);
    }
    
    .reset-card {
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

<div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 100vh;">
    
    <!-- Back Button -->
    <div class="mb-3">
        <a href="{{ route('login') }}" class="back-btn btn btn-secondary" style="min-width: 120px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-lg border-0 reset-card" style="width: 100%; max-width: 500px;">
        <div class="card-header bg-white border-bottom py-4 text-center">
            <i class="bi bi-envelope-at text-success mb-2" style="font-size: 2.5rem;"></i>
            <h2 class="h4 mb-1 fw-bold text-dark">Reset Password</h2>
            <p class="card-text text-muted mb-0" style="font-size: 0.95rem;">Masukkan email Anda untuk reset password</p>
        </div>
        <div class="card-body p-4">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Berhasil!</strong> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Error!</strong> Periksa kembali email Anda.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold" style="font-size: 1rem;">
                        <i class="bi bi-envelope me-1"></i> Email Address
                    </label>
                    <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email Anda">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <div class="form-text mt-2">
                        <i class="bi bi-info-circle me-1"></i> Kami akan mengirim link reset password ke email ini.
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success btn-lg" style="min-height: 50px;">
                        <i class="bi bi-send me-2"></i> Kirim Link Reset Password
                    </button>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="font-size: 0.9rem; color: #6b7280;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <p class="mt-4 text-white-50 small">Sistem Manajemen KODIKLAT TNI-AD</p>
</div>
@endsection
