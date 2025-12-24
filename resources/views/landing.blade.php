@extends('layouts.app') 

@section('title', 'Sistem Administrasi Terpadu')

@section('body')
<style>
    /* Smooth hover effects untuk module cards */
    .module-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
        cursor: pointer;
    }
    
    .module-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
        border: 2px solid rgba(70, 84, 86, 0.4);
        background-color: rgba(255, 255, 255, 0.5) !important;
    }
    
    .module-card:active {
        transform: translateY(-4px);
    }
    
    .module-card img {
        transition: transform 0.3s ease;
    }
    
    .module-card:hover img {
        transform: scale(1.1);
    }
    
    .module-title {
        transition: color 0.3s ease;
    }
    
    .module-card:hover .module-title {
        color: #2d5016 !important;
    }
    
    /* Smooth fade in animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
    
    .fade-in-up:nth-child(1) { animation-delay: 0.1s; }
    .fade-in-up:nth-child(2) { animation-delay: 0.2s; }
    .fade-in-up:nth-child(3) { animation-delay: 0.3s; }
</style>

<div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 90vh;">

<div class="card shadow-lg border-0" style="width: 100%; max-width: 900px; background-color: rgba(255, 255, 255, 0.9); backdrop-filter: blur(3px);">
        <!-- Logo Kodiklat + Text di Tengah Atas Card -->
        <div class="text-center pt-4 pb-3">
            <div class="d-flex align-items-center justify-content-center gap-3">
                <img src="{{ asset('images/Logo_kodiklat.png') }}" alt="Logo Kodiklat" style="width: 90px; height: auto;"> 
                <div style="font-family: 'Arial Black', 'Arial Bold', sans-serif; font-weight: 900; font-size: 2rem; color: #2d5016; letter-spacing: 2px; line-height: 1.2;">
                    KODIKLAT<br>TNI-AD
                </div>
            </div>
        </div>
        
        <div class="card-header text-center bg-transparent border-0 pt-2 pb-3">
            <h2 class="h2 fw-bold mb-2">Silakan pilih modul yang akan Anda akses</h2>
            <p class="text-muted mb-0">Pilih salah satu sistem untuk melanjutkan</p>
        </div>
        
        <div class="card-body px-5 pb-5 pt-2">
            <div class="row g-4 justify-content-center">
                <!-- Service Barang -->
                <div class="col-12 col-md-4 fade-in-up">
                    <a href="{{ route('service.public.index') }}" class="module-card btn w-100 py-4 shadow-sm d-flex flex-column align-items-center gap-3 text-decoration-none rounded-3" style="min-height: 240px; background-color: transparent;">
                        <img src="{{ asset('images/logo_service_barang.png') }}" alt="Service Barang" style="width: 140px; height: 140px; object-fit: contain;">
                        <span class="module-title h5 mb-1 fw-bold" style="color: #465456;">Perbaikan Barang</span>
                        <small class="text-muted px-3 text-center">Kelola laporan perbaikan barang</small>
                    </a>
                </div>

                <!-- Peminjaman Barang -->
                <div class="col-12 col-md-4 fade-in-up">
                    <a href="{{ route('login', ['module' => 'peminjaman']) }}" class="module-card btn w-100 py-4 shadow-sm d-flex flex-column align-items-center gap-3 text-decoration-none rounded-3" style="min-height: 240px; background-color: transparent;">
                        <img src="{{ asset('images/logo_peminjaman_barang.png') }}" alt="Peminjaman Barang" style="width: 140px; height: 140px; object-fit: contain;">
                        <span class="module-title h5 mb-1 fw-bold" style="color: #465456;">Peminjaman Barang</span>
                        <small class="text-muted px-3 text-center">Ajukan dan kelola peminjaman inventaris</small>
                    </a>
                </div>

                <!-- Arsip Surat -->
                <div class="col-12 col-md-4 fade-in-up">
                    <a href="{{ route('login', ['module' => 'arsip']) }}" class="module-card btn w-100 py-4 shadow-sm d-flex flex-column align-items-center gap-3 text-decoration-none rounded-3" style="min-height: 240px; background-color: transparent;">
                        <img src="{{ asset('images/logo_arsip_surat.png') }}" alt="Arsip Surat" style="width: 140px; height: 140px; object-fit: contain;">
                        <span class="module-title h5 mb-1 fw-bold" style="color: #465456;">Pengarsipan Surat</span>
                        <small class="text-muted px-3 text-center">Kelola pengarsipan surat masuk dan keluar</small>
                    </a>
                </div>
            </div>
        </div>
    </div>    
    <p class="mt-4 text-muted small">Hak Cipta {{ date('Y') }}</p>

</div>
@endsection