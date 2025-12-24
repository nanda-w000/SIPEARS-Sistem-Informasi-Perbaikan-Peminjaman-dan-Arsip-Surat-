@extends('layouts.app')
@section('title', $title ?? 'Modul Service')

@section('background_image', asset('images/rumah_kodiklat_bright.png'))

@section('body')
<style>
    /* Custom green color for navbar - matching landing page */
    .bg-custom-green {
        background-color: #060 !important;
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

    <!-- Bootstrap CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <!-- Custom CSS -->
  <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <nav class="navbar navbar-expand-lg navbar-dark bg-custom-green shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('service.public.index') }}">
                <i class="bi bi-tools me-2"></i>Perbaikan Barang
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#serviceNavbar" aria-controls="serviceNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="serviceNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('service.public.index') }}">
                            <i class="bi bi-list-check me-1"></i>Daftar Perbaikan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('service.public.barang') }}">
                            <i class="bi bi-info-circle me-1"></i>Detail Barang
                        </a>
                    </li>
                    
                    @auth
                        @role('admin-service')
                        <li class="nav-item ms-lg-3">
                            <a class="nav-link px-3 py-2 rounded" href="{{ route('service.admin.index') }}" style="background-color: rgba(255,255,255,0.15);">
                                <i class="bi bi-grid-1x2-fill"></i> Bambang Arliman AK
                            </a>
                        </li>
                        @endrole
                        <li class="nav-item ms-lg-2">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-light btn-sm" style="min-width: 110px;">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light btn-sm" href="{{ route('login', ['module' => 'service']) }}" style="min-width: 100px;">
                                <i class="bi bi-person-circle me-1"></i>Login Admin
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4 d-flex justify-content-center">
        <div class="container my-4 px-4 py-4 rounded shadow" style="background-color: rgba(255,255,255,0.9);">
            @yield('content')
        </div>
    </main>

    @stack('modals')
    
    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection