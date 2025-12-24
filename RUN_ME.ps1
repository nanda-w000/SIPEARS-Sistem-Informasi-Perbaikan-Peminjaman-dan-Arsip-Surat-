# ===================================================================
# MASTER SCRIPT: Pemisahan Otomatis 3 Module Laravel
# ===================================================================
# Script ini akan menjalankan semua langkah otomatis untuk memisahkan
# project Laravel monolitik menjadi 3 project terpisah
# ===================================================================

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "       PEMISAHAN OTOMATIS 3 MODULE LARAVEL" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "`nScript ini akan:" -ForegroundColor Yellow
Write-Host "  1. Membuat 3 project Laravel baru" -ForegroundColor White
Write-Host "  2. Install dependencies (Laravel UI & Spatie Permission)" -ForegroundColor White  
Write-Host "  3. Copy semua file yang diperlukan" -ForegroundColor White
Write-Host "  4. Mengkonfigurasi routes, models, dan seeders" -ForegroundColor White
Write-Host "`nEstimasi waktu: ~10-15 menit" -ForegroundColor Yellow
Write-Host "`nProject yang akan dibuat:" -ForegroundColor Green
Write-Host "  - d:\xampp\htdocs\peminjaman-barang" -ForegroundColor White
Write-Host "  - d:\xampp\htdocs\perbaikan-barang" -ForegroundColor White
Write-Host "  - d:\xampp\htdocs\pengarsipan-surat" -ForegroundColor White

Write-Host "`n==========================================================" -ForegroundColor Cyan

Write-Host "`nLanjutkan? (Y/N): " -ForegroundColor Green -NoNewline
$confirm = Read-Host
if ($confirm -ne 'Y' -and $confirm -ne 'y') {
    Write-Host "Dibatalkan." -ForegroundColor Red
    exit
}

# Set location
Set-Location "d:\xampp\htdocs\3Website"

# Step 1: Run separation script
Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "STEP 1: Memisahkan Module..." -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

& .\SEPARATE_MODULES.ps1

if ($LASTEXITCODE -ne 0 -and $LASTEXITCODE -ne $null) {
    Write-Host "`n✗ Error pada SEPARATE_MODULES.ps1" -ForegroundColor Red
    exit
}

# Step 2: Run complete setup
Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "STEP 2: Melengkapi Konfigurasi..." -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

& .\COMPLETE_SETUP.ps1

if ($LASTEXITCODE -ne 0 -and $LASTEXITCODE -ne $null) {
    Write-Host "`n✗ Error pada COMPLETE_SETUP.ps1" -ForegroundColor Red
    exit
}

# Final Summary
Write-Host "`n==========================================================" -ForegroundColor Green
Write-Host "              ✓ PEMISAHAN SELESAI!  " -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green

Write-Host "`nFile project berhasil dibuat di:" -ForegroundColor Yellow
Write-Host "  📁 d:\xampp\htdocs\peminjaman-barang" -ForegroundColor White
Write-Host "  📁 d:\xampp\htdocs\perbaikan-barang" -ForegroundColor White
Write-Host "  📁 d:\xampp\htdocs\pengarsipan-surat" -ForegroundColor White

Write-Host "`n⚠️  LANGKAH SELANJUTNYA (PENTING!):" -ForegroundColor Red

Write-Host "`n1. Buat 3 database di MySQL:" -ForegroundColor Yellow
Write-Host "   mysql -u root -p" -ForegroundColor Cyan
Write-Host "   CREATE DATABASE peminjaman_barang;" -ForegroundColor White
Write-Host "   CREATE DATABASE perbaikan_barang;" -ForegroundColor White
Write-Host "   CREATE DATABASE pengarsipan_surat;" -ForegroundColor White
Write-Host "   EXIT;" -ForegroundColor White

Write-Host "`n2. Setup Project PEMINJAMAN BARANG:" -ForegroundColor Yellow
Write-Host "   cd d:\xampp\htdocs\peminjaman-barang" -ForegroundColor Cyan
Write-Host "   copy .env.example .env" -ForegroundColor White
Write-Host "   # Edit .env: DB_DATABASE=peminjaman_barang" -ForegroundColor Gray
Write-Host "   php artisan key:generate" -ForegroundColor White
Write-Host "   php artisan migrate" -ForegroundColor White
Write-Host "   php artisan db:seed" -ForegroundColor White
Write-Host "   php artisan serve --port=8001" -ForegroundColor Green

Write-Host "`n3. Setup Project PERBAIKAN BARANG:" -ForegroundColor Yellow
Write-Host "   cd d:\xampp\htdocs\perbaikan-barang" -ForegroundColor Cyan
Write-Host "   copy .env.example .env" -ForegroundColor White
Write-Host "   # Edit .env: DB_DATABASE=perbaikan_barang" -ForegroundColor Gray
Write-Host "   php artisan key:generate" -ForegroundColor White
Write-Host "   php artisan migrate" -ForegroundColor White
Write-Host "   php artisan db:seed" -ForegroundColor White
Write-Host "   php artisan storage:link" -ForegroundColor White
Write-Host "   php artisan serve --port=8002" -ForegroundColor Green

Write-Host "`n4. Setup Project PENGARSIPAN SURAT:" -ForegroundColor Yellow
Write-Host "   cd d:\xampp\htdocs\pengarsipan-surat" -ForegroundColor Cyan
Write-Host "   copy .env.example .env" -ForegroundColor White
Write-Host "   # Edit .env: DB_DATABASE=pengarsipan_surat" -ForegroundColor Gray
Write-Host "   php artisan key:generate" -ForegroundColor White
Write-Host "   php artisan migrate" -ForegroundColor White
Write-Host "   php artisan db:seed" -ForegroundColor White
Write-Host "   php artisan storage:link" -ForegroundColor White
Write-Host "   php artisan serve --port=8003" -ForegroundColor Green

Write-Host "`n==========================================================" -ForegroundColor Cyan
Write-Host "📖 Dokumentasi lengkap ada di:" -ForegroundColor Yellow
Write-Host "   - README_NEXT_STEPS.txt" -ForegroundColor White
Write-Host "   - PANDUAN_PEMISAHAN_MANUAL.md" -ForegroundColor White
Write-Host "==========================================================" -ForegroundColor Cyan

Write-Host "`n🎉 Selamat! 3 Project Laravel terpisah sudah siap!" -ForegroundColor Green
Write-Host ""
