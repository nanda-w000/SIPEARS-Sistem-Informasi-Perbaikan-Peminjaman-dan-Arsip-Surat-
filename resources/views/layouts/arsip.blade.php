@extends('layouts.app') {{-- Memakai kerangka master --}}

@section('background_image', asset('images/rumah_kodiklat_bright.png'))

@section('body')
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* Global User-Friendly Enhancements */
    
    /* Smooth transitions for all interactive elements */
    .btn, .form-control, .form-select, .page-link, .nav-link, .card, .alert {
        transition: all 0.3s ease;
    }
    
    /* Enhanced button hover effects */
    .btn:not(:disabled):hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .btn:not(:disabled):active {
        transform: translateY(0);
    }
    
    /* Better form control focus states */
    .form-control:focus, .form-select:focus {
        border-width: 2px;
        box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.15);
        transform: translateY(-1px);
    }
    
    /* Smooth pagination hover */
    .pagination .page-link {
        border-radius: 0.375rem;
        margin: 0 2px;
    }
    
    .pagination .page-link:hover {
        background-color: #e9ecef;
        transform: scale(1.05);
    }
    
    .pagination .page-item.active .page-link {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(25, 135, 84, 0.3);
    }
    
    /* Enhanced alert styles */
    .alert {
        border-left: 4px solid;
        animation: slideInRight 0.4s ease-out;
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* Table row hover effects */
    .table-hover tbody tr {
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        background-color: rgba(25, 135, 84, 0.05) !important;
    }
    
    /* Navbar link hover effects */
    .nav-link {
        position: relative;
    }
    
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 2px;
        background-color: white;
        transition: width 0.3s ease;
    }
    
    .nav-link:hover::after {
        width: 80%;
    }
    
    /* Card hover effect */
    .card {
        border-radius: 0.5rem;
    }
    
    .card:hover {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }
    
    /* Loading state for buttons */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }
    
    .btn-loading::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spinner 0.6s linear infinite;
    }
    
    @keyframes spinner {
        to { transform: rotate(360deg); }
    }
    
    /* Smooth scroll behavior */
    html {
        scroll-behavior: smooth;
    }
    
    /* Focus visible for accessibility */
    *:focus-visible {
        outline: 2px solid #198754;
        outline-offset: 2px;
    }
    
    /* Custom green color for navbar - matching landing page */
    .bg-custom-green {
        background-color: #060 !important;
    }

    /* Hide horizontal scrollbar globally */
    html, body {
        overflow-x: hidden;
    }
    body {
        min-height: 100vh;
    }

    /* Navbar link hover effects */
    .nav-link {
        position: relative;
    }
    
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 2px;
        background-color: white;
        transition: width 0.3s ease;
    }
    
    .nav-link:hover::after {
        width: 80%;
    }
</style>

    {{-- Navbar khusus untuk modul Arsip Surat --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-custom-green shadow-sm">
    <div class="container-fluid px-4">
      <a class="navbar-brand fw-bold" href="{{ route('arsip.dashboard') }}">
        <i class="bi bi-file-earmark-text me-2"></i>Sistem Pengarsipan Surat
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#arsipNavbar" aria-controls="arsipNavbar" aria-expanded="false" aria-label="Tampilkan navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="arsipNavbar">
        <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('arsip.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                  </a>
                </li>
                @auth
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('arsip.mails.index') }}">
                    <i class="bi bi-envelope-fill me-1"></i>Daftar Surat
                  </a>
                </li>
                @endauth
                @auth
                    {{-- Tampilkan untuk admin, co-admin, dan user arsip --}}
                    @hasanyrole('admin-arsip|co-admin-arsip|user-arsip')
                        <li class="nav-item">
                          <a class="nav-link" href="{{ route('arsip.mails.create') }}">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Surat
                          </a>
                        </li>
                    @endhasanyrole

                    @can('arsip manage users')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('arsip.users.index') }}">
                              <i class="bi bi-people me-1"></i>Pengguna
                            </a>
                        </li>
                    @endcan
                    <li class="nav-item ms-lg-3">
                        <span class="nav-link text-white-50 pe-2">
                            <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button class="btn btn-light btn-sm" style="min-width: 100px;">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    </li>
                @else
                    {{-- Menu ini hanya muncul jika pengunjung adalah guest --}}
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="{{ route('login', ['module' => 'arsip']) }}" style="min-width: 100px;">
                          <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                    </li>
                @endauth
            </ul>
      </div>
    </div>
  </nav>

  {{-- Toast Notification Container --}}
  <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">
    @if(session('error_guest'))
      <div id="guestErrorToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" style="min-width: 500px; font-size: 1.1rem;">
        <div class="d-flex">
          <div class="toast-body py-3 px-4">
            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.3rem;"></i>
            <strong>{{ session('error_guest') }}</strong>
          </div>
          <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    @endif
    
    @if(session('error'))
      <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" style="min-width: 500px; font-size: 1.1rem;">
        <div class="d-flex">
          <div class="toast-body py-3 px-4">
            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.3rem;"></i>
            <strong>{{ session('error') }}</strong>
          </div>
          <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    @endif
  </div>

  {{-- Konten dari halaman spesifik akan masuk di sini --}}
  <main class="py-4 d-flex justify-content-center">
    <div class="container my-4 px-4 py-4 rounded shadow" style="background-color: rgba(255,255,255,0.95);">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>
          <strong>Berhasil!</strong> {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @yield('content')
    </div>
  </main>

  @stack('modals')
  
  {{-- Auto-hide toast script --}}
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Auto-hide toast untuk guest setelah 6 detik
      const guestToast = document.getElementById('guestErrorToast');
      if (guestToast) {
        // Inisialisasi Bootstrap Toast instance
        const bsGuestToast = new bootstrap.Toast(guestToast, {
          autohide: true,
          delay: 6000 // 6 detik
        });
        bsGuestToast.show();
      }
      
      // Auto-hide toast untuk error biasa setelah 6 detik
      const errorToast = document.getElementById('errorToast');
      if (errorToast) {
        // Inisialisasi Bootstrap Toast instance
        const bsErrorToast = new bootstrap.Toast(errorToast, {
          autohide: true,
          delay: 6000 // 6 detik
        });
        bsErrorToast.show();
      }
    });
  </script>

  
  @endsection