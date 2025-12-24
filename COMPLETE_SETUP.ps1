# ===================================================================
# SCRIPT FINAL: Setup Lengkap Semua Project
# ===================================================================
# Script ini melengkapi file-file yang diperlukan untuk ketiga project
# Run setelah SEPARATE_MODULES.ps1
# ===================================================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SETUP LENGKAP FILE KONFIGURASI  " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

$sourceDir = "d:\xampp\htdocs\3Website"
$templateDir = "$sourceDir\TEMPLATES"

# ===================================================================
# PROJECT 1: PEMINJAMAN BARANG - File Konfigurasi
# ===================================================================

Write-Host "`n[PEMINJAMAN BARANG] Mengkonfigurasi file..." -ForegroundColor Yellow

$peminjaman = "d:\xampp\htdocs\peminjaman-barang"

if (Test-Path $peminjaman) {
    # Routes
    Copy-Item "$templateDir\peminjaman-routes.php" "$peminjaman\routes\web.php" -Force
    Write-Host "  ✓ routes/web.php" -ForegroundColor Green
    
    # User Model
    Copy-Item "$templateDir\peminjaman-User.php" "$peminjaman\app\Models\User.php" -Force
    Write-Host "  ✓ app/Models/User.php" -ForegroundColor Green
    
    # RoleSeeder
    Copy-Item "$templateDir\peminjaman-RoleSeeder.php" "$peminjaman\database\seeders\RoleSeeder.php" -Force
    Write-Host "  ✓ database/seeders/RoleSeeder.php" -ForegroundColor Green
    
    # Update DatabaseSeeder
    $dbSeeder = @"
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        `$this->call(RoleSeeder::class);
    }
}
"@
    Set-Content "$peminjaman\database\seeders\DatabaseSeeder.php" $dbSeeder -Force
    Write-Host "  ✓ database/seeders/DatabaseSeeder.php" -ForegroundColor Green
} else {
    Write-Host "  ✗ Folder peminjaman-barang tidak ditemukan!" -ForegroundColor Red
}

# ===================================================================
# PROJECT 2: PERBAIKAN BARANG - File Konfigurasi
# ===================================================================

Write-Host "`n[PERBAIKAN BARANG] Mengkonfigurasi file..." -ForegroundColor Yellow

$service = "d:\xampp\htdocs\perbaikan-barang"

if (Test-Path $service) {
    # Routes
    Copy-Item "$templateDir\service-routes.php" "$service\routes\web.php" -Force
    Write-Host "  ✓ routes/web.php" -ForegroundColor Green
    
    # User Model
    Copy-Item "$templateDir\service-User.php" "$service\app\Models\User.php" -Force
    Write-Host "  ✓ app/Models/User.php" -ForegroundColor Green
    
    # RoleSeeder
    Copy-Item "$templateDir\service-RoleSeeder.php" "$service\database\seeders\RoleSeeder.php" -Force
    Write-Host "  ✓ database/seeders/RoleSeeder.php" -ForegroundColor Green
    
    # ServiceAdminSeeder
    Copy-Item "$templateDir\service-ServiceAdminSeeder.php" "$service\database\seeders\ServiceAdminSeeder.php" -Force
    Write-Host "  ✓ database/seeders/ServiceAdminSeeder.php" -ForegroundColor Green
    
    # Update DatabaseSeeder
    $dbSeeder = @"
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        `$this->call([
            RoleSeeder::class,
            ServiceAdminSeeder::class,
        ]);
    }
}
"@
    Set-Content "$service\database\seeders\DatabaseSeeder.php" $dbSeeder -Force
    Write-Host "  ✓ database/seeders/DatabaseSeeder.php" -ForegroundColor Green
} else {
    Write-Host "  ✗ Folder perbaikan-barang tidak ditemukan!" -ForegroundColor Red
}

# ===================================================================
# PROJECT 3: PENGARSIPAN SURAT - File Konfigurasi
# ===================================================================

Write-Host "`n[PENGARSIPAN SURAT] Mengkonfigurasi file..." -ForegroundColor Yellow

$arsip = "d:\xampp\htdocs\pengarsipan-surat"

if (Test-Path $arsip) {
    # Routes - Copy dari source
    $routesContent = Get-Content "$sourceDir\routes\web.php" -Raw
    $arsipRoutesStart = $routesContent.IndexOf("/*`n|--------------------------------------------------------------------------`n| Rute Modul Arsip Surat")
    $arsipRoutesEnd = $routesContent.LastIndexOf("Route::get('/mails/{mail}', [MailController::class, 'show'])->name('mails.show');`n});") + "Route::get('/mails/{mail}', [MailController::class, 'show'])->name('mails.show');`n});".Length
    
    $routesHeader = @"
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Arsip\DashboardController;
use App\Http\Controllers\Arsip\MailController;
use App\Http\Controllers\Arsip\UsersController;
use App\Http\Controllers\Arsip\MailClassificationController;
use App\Http\Controllers\Arsip\LetterTypeController;
use App\Http\Controllers\Arsip\AttachmentController;
use App\Http\Controllers\Arsip\WorkUnitController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('arsip.dashboard');
});

Auth::routes();

Route::get('/home', function() {
    return redirect()->route('arsip.dashboard');
})->name('home');

"@
    
    $arsipRoutes = $routesContent.Substring($arsipRoutesStart, $arsipRoutesEnd - $arsipRoutesStart)
    Set-Content "$arsip\routes\web.php" ($routesHeader + $arsipRoutes) -Force
    Write-Host "  ✓ routes/web.php" -ForegroundColor Green
    
    # User Model
    Copy-Item "$templateDir\arsip-User.php" "$arsip\app\Models\User.php" -Force
    Write-Host "  ✓ app/Models/User.php" -ForegroundColor Green
    
    # RoleSeeder
    Copy-Item "$templateDir\arsip-RoleSeeder.php" "$arsip\database\seeders\RoleSeeder.php" -Force
    Write-Host "  ✓ database/seeders/RoleSeeder.php" -ForegroundColor Green
    
    # ArsipSuratSeeder
    Copy-Item "$sourceDir\database\seeders\ArsipSuratSeeder.php" "$arsip\database\seeders\" -Force
    Write-Host "  ✓ database/seeders/ArsipSuratSeeder.php" -ForegroundColor Green
    
    # Update DatabaseSeeder
    $dbSeeder = @"
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        `$this->call([
            RoleSeeder::class,
            ArsipSuratSeeder::class,
        ]);
    }
}
"@
    Set-Content "$arsip\database\seeders\DatabaseSeeder.php" $dbSeeder -Force
    Write-Host "  ✓ database/seeders/DatabaseSeeder.php" -ForegroundColor Green
} else {
    Write-Host "  ✗ Folder pengarsipan-surat tidak ditemukan!" -ForegroundColor Red
}

Write-Host "`n========================================" -ForegroundColor Green
Write-Host "  KONFIGURASI FILE SELESAI!  " -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green

Write-Host "`nLangkah selanjutnya:" -ForegroundColor Cyan
Write-Host "1. Buat 3 database di MySQL" -ForegroundColor Yellow
Write-Host "2. Setup .env untuk masing-masing project" -ForegroundColor Yellow
Write-Host "3. Jalankan migrate & seed untuk masing-masing project" -ForegroundColor Yellow
Write-Host "`nLihat README_NEXT_STEPS.txt untuk detail lengkap." -ForegroundColor White
