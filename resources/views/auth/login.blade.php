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
    
    .login-card {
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
        <a href="{{ route('landing') }}" class="back-btn btn btn-secondary" style="min-width: 120px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-lg border-0 login-card" style="width: 100%; max-width: 450px;">
        <div class="card-header bg-white border-bottom py-4 text-center">
            <i class="bi bi-shield-lock text-success mb-2" style="font-size: 2.5rem;"></i>
            <h2 class="h4 mb-1 fw-bold text-dark">Login</h2>
            <p class="card-text text-muted mb-0" style="font-size: 0.95rem;">Masuk ke Sistem</p>
        </div>
        <div class="card-body p-4">

            @if ($alreadyAuthenticated ?? false)
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-octagon me-2"></i>
                    Anda masih login di sesi sebelumnya. Gunakan tombol di bawah untuk melanjutkan atau logout terlebih dahulu.
                </div>

                <div class="d-grid gap-2">
                    @if(!empty($alreadyAuthenticatedRedirect))
                        <a href="{{ $alreadyAuthenticatedRedirect }}" class="btn btn-success">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Lanjutkan ke Dashboard
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-box-arrow-left me-1"></i> Logout dari Sesi Sebelumnya
                        </button>
                    </form>
                </div>
            @else
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Login gagal!</strong> Periksa kembali kredensial Anda.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="{{ $loginField }}" class="form-label fw-semibold" style="font-size: 1rem;">
                        <i class="bi bi-person-badge me-1"></i> {{ __($loginLabel) }}
                    </label>
                    <input id="{{ $loginField }}" type="text" class="form-control form-control-lg @error($loginField) is-invalid @enderror" name="{{ $loginField }}" value="{{ old($loginField) }}" required autofocus placeholder="Masukkan {{ __($loginLabel) }}">
                    @error($loginField)
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold" style="font-size: 1rem;">
                        <i class="bi bi-key me-1"></i> Password
                    </label>
                    <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required placeholder="Masukkan password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success btn-lg" style="min-height: 50px;">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                    </button>
                </div>

                @php
                    $module = $module ?? session('login_module', 'peminjaman');
                @endphp

                {{-- Link Register --}}
                @if (Route::has("register.{$module}"))
                    <div class="text-center mt-4">
                        <a href="{{ route("register.{$module}") }}" class="text-decoration-none" style="font-size: 0.9rem; color: #6b7280;">
                            <i class="bi bi-person-plus me-1"></i> Belum punya akun? Register di sini
                        </a>
                    </div>
                @endif

                {{-- Link Forgot Password --}}
                @if (Route::has('password.request'))
                    <div class="text-center mt-2">
                        <a href="{{ route('password.request') }}" class="text-decoration-none" style="font-size: 0.85rem; color: #6b7280;">
                            <i class="bi bi-question-circle me-1"></i> Forgot Your Password?
                        </a>
                    </div>
                @endif
            </form>
            @endif
        </div>
    </div>
    
    
    <p class="mt-4 text-white-50 small">Sistem Manajemen KODIKLAT TNI-AD</p>
</div>
@endsection