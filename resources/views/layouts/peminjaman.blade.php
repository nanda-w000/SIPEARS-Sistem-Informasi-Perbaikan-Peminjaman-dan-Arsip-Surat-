@extends('layouts.app') {{-- Memakai kerangka master --}}

@section('background_image', asset('images/rumah_kodiklat_bright.png'))

@section('body')
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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

    {{-- Navbar khusus untuk modul Peminjaman --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-custom-green shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('peminjaman.index') }}">
                <i class="bi bi-box-seam me-2"></i>Modul Peminjaman
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="btn btn-outline-light btn-sm" href="{{ route('login', ['module' => 'peminjaman']) }}" style="min-width: 100px;">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                                </a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('peminjaman.index') }}">
                                <i class="bi bi-list-ul me-1"></i>Daftar Peminjaman
                            </a>
                        </li>
                        @role('admin-peminjaman')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('users.index') }}">
                                    <i class="bi bi-people me-1"></i>Manajemen User
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('barang.index') }}">
                                    <i class="bi bi-archive me-1"></i>Manajemen Barang
                                </a>
                            </li>
                        @endrole
                        <li class="nav-item ms-lg-3">
                            <span class="nav-link text-white-50 pe-2">
                                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-light btn-sm" style="min-width: 100px;">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Konten dari halaman spesifik (misal: daftar_peminjam) akan masuk di sini --}}
    <main class="py-4 d-flex justify-content-center">
        <div class="container my-4 px-4 py-4 rounded shadow" style="background-color: rgba(255,255,255,0.95);">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
@endsection
