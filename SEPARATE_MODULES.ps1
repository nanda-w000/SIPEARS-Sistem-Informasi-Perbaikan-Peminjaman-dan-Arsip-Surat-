# ===================================================================
# SCRIPT OTOMATIS: Pemisahan 3 Module Laravel
# ===================================================================
# Script ini akan membuat 3 project Laravel terpisah secara otomatis
# Author: Antigravity AI
# Date: 2025-12-08
# ===================================================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  PEMISAHAN MODULE LARAVEL OTOMATIS  " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# Configuration
$sourceDir = "d:\xampp\htdocs\3Website"
$baseDir = "d:\xampp\htdocs"

# Project paths
$projects = @{
    "peminjaman" = @{
        "name" = "peminjaman-barang"
        "db" = "peminjaman_barang"
        "app_name" = "Peminjaman Barang"
        "port" = "8001"
    }
    "service" = @{
        "name" = "perbaikan-barang"
        "db" = "perbaikan_barang"
        "app_name" = "Perbaikan Barang"
        "port" = "8002"
    }
    "arsip" = @{
        "name" = "pengarsipan-surat"
        "db" = "pengarsipan_surat"
        "app_name" = "Pengarsipan Surat"
        "port" = "8003"
    }
}

Write-Host "`nNOTE: Script ini akan membuat 3 project baru:" -ForegroundColor Yellow
foreach ($key in $projects.Keys) {
    $proj = $projects[$key]
    Write-Host "  - $baseDir\$($proj.name)" -ForegroundColor White
}

Write-Host "`nApakah Anda ingin melanjutkan? (Y/N): " -ForegroundColor Green -NoNewline
$confirm = Read-Host
if ($confirm -ne 'Y' -and $confirm -ne 'y') {
    Write-Host "Dibatalkan oleh user." -ForegroundColor Red
    exit
}

# ===================================================================
# PROJECT 1: PEMINJAMAN BARANG
# ===================================================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "PROJECT 1: PEMINJAMAN BARANG" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

$projectPath = "$baseDir\peminjaman-barang"

Write-Host "`n[1/9] Creating Laravel project..." -ForegroundColor Yellow
Set-Location $baseDir
if (Test-Path $projectPath) {
    Write-Host "WARNING: Folder sudah ada. Melewati create-project..." -ForegroundColor Yellow
} else {
    composer create-project laravel/laravel peminjaman-barang --quiet
}

Write-Host "[2/9] Installing dependencies..." -ForegroundColor Yellow
Set-Location $projectPath
composer require laravel/ui spatie/laravel-permission --quiet

Write-Host "[3/9] Setting up authentication..." -ForegroundColor Yellow
php artisan ui bootstrap --auth --no-interaction

Write-Host "[4/9] Copying controllers..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "app\Http\Controllers\Peminjaman\Admin" | Out-Null
Copy-Item "$sourceDir\app\Http\Controllers\Peminjaman\PeminjamanController.php" "app\Http\Controllers\Peminjaman\" -Force
Copy-Item "$sourceDir\app\Http\Controllers\Peminjaman\BarangController.php" "app\Http\Controllers\Peminjaman\" -Force
Copy-Item "$sourceDir\app\Http\Controllers\Peminjaman\Admin\UserController.php" "app\Http\Controllers\Peminjaman\Admin\" -Force

Write-Host "[5/9] Copying models..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "app\Models\Peminjaman" | Out-Null
Copy-Item "$sourceDir\app\Models\Peminjaman\*.php" "app\Models\Peminjaman\" -Force

Write-Host "[6/9] Copying views..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "resources\views\peminjaman" | Out-Null
Copy-Item "$sourceDir\resources\views\peminjaman\*" "resources\views\peminjaman\" -Recurse -Force

Write-Host "[7/9] Copying migrations..." -ForegroundColor Yellow
$migrations = @(
    "2025_10_05_235511_create_permission_tables.php",
    "2025_10_06_021403_add_nrp_and_pangkat_to_users_table.php",
    "2025_10_06_052219_create_barangs_table.php",
    "2025_10_06_052407_create_peminjaman_table.php",
    "2025_10_06_052443_create_detail_peminjaman_table.php",
    "2025_10_07_084826_add_confirmation_columns_to_peminjamans_table.php",
    "2025_10_08_032419_add_nama_barang_history_to_detail_peminjamans_table.php",
    "2025_12_04_133128_add_organization_units_to_peminjamans_table.php",
    "2025_12_04_135918_add_signer_details_to_peminjamans_table.php"
)
foreach ($migration in $migrations) {
    Copy-Item "$sourceDir\database\migrations\$migration" "database\migrations\" -Force
}

Write-Host "[8/9] Creating configuration files..." -ForegroundColor Yellow
# Will be created via separate template files

Write-Host "[9/9] Setup complete!" -ForegroundColor Green

# ===================================================================
# PROJECT 2: PERBAIKAN BARANG (SERVICE)
# ===================================================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "PROJECT 2: PERBAIKAN BARANG" -ForegroundColor Cyan 
Write-Host "========================================" -ForegroundColor Cyan

$projectPath = "$baseDir\perbaikan-barang"

Write-Host "`n[1/8] Creating Laravel project..." -ForegroundColor Yellow
Set-Location $baseDir
if (Test-Path $projectPath) {
    Write-Host "WARNING: Folder sudah ada. Melewati create-project..." -ForegroundColor Yellow
} else {
    composer create-project laravel/laravel perbaikan-barang --quiet
}

Write-Host "[2/8] Installing dependencies..." -ForegroundColor Yellow
Set-Location $projectPath
composer require laravel/ui spatie/laravel-permission --quiet

Write-Host "[3/8] Setting up authentication..." -ForegroundColor Yellow
php artisan ui bootstrap --auth --no-interaction

Write-Host "[4/8] Copying controllers..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "app\Http\Controllers\Service" | Out-Null
Copy-Item "$sourceDir\app\Http\Controllers\Service\ServiceController.php" "app\Http\Controllers\Service\" -Force

Write-Host "[5/8] Copying models..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "app\Models\Service" | Out-Null
Copy-Item "$sourceDir\app\Models\Service\*.php" "app\Models\Service\" -Force

Write-Host "[6/8] Copying views..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "resources\views\service" | Out-Null
Copy-Item "$sourceDir\resources\views\service\*" "resources\views\service\" -Recurse -Force

Write-Host "[7/8] Copying migrations..." -ForegroundColor Yellow
Copy-Item "$sourceDir\database\migrations\2025_10_05_235511_create_permission_tables.php" "database\migrations\" -Force
Copy-Item "$sourceDir\database\migrations\2025_10_09_061900_create_services_table.php" "database\migrations\" -Force

Write-Host "[8/8] Setup complete!" -ForegroundColor Green

# ===================================================================
# PROJECT 3: PENGARSIPAN SURAT
# ===================================================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "PROJECT 3: PENGARSIPAN SURAT" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

$projectPath = "$baseDir\pengarsipan-surat"

Write-Host "`n[1/9] Creating Laravel project..." -ForegroundColor Yellow
Set-Location $baseDir
if (Test-Path $projectPath) {
    Write-Host "WARNING: Folder sudah ada. Melewati create-project..." -ForegroundColor Yellow
} else {
    composer create-project laravel/laravel pengarsipan-surat --quiet
}

Write-Host "[2/9] Installing dependencies..." -ForegroundColor Yellow
Set-Location $projectPath
composer require laravel/ui spatie/laravel-permission --quiet

Write-Host "[3/9] Setting up authentication..." -ForegroundColor Yellow
php artisan ui bootstrap --auth --no-interaction

Write-Host "[4/9] Copying controllers..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "app\Http\Controllers\Arsip" | Out-Null
Copy-Item "$sourceDir\app\Http\Controllers\Arsip\*.php" "app\Http\Controllers\Arsip\" -Force

Write-Host "[5/9] Copying models..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "app\Models\Arsip" | Out-Null
Copy-Item "$sourceDir\app\Models\Arsip\*.php" "app\Models\Arsip\" -Force

Write-Host "[6/9] Copying views..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "resources\views\arsip" | Out-Null
Copy-Item "$sourceDir\resources\views\arsip\*" "resources\views\arsip\" -Recurse -Force

Write-Host "[7/9] Copying migrations..." -ForegroundColor Yellow
$migrations = @(
    "2025_10_05_235511_create_permission_tables.php",
    "2025_10_06_021403_add_nrp_and_pangkat_to_users_table.php",
    "2025_10_20_024412_create_arsip_surat_tables.php",
    "2025_10_20_042630_make_email_nullable_in_users_table.php",
    "2025_10_30_014942_add_access_level_to_mail_classifications_table.php",
    "2025_10_30_021846_update_mail_classifications_remove_confidential_level.php",
    "2025_11_04_141500_update_mails_nullable_foreign_keys.php",
    "2025_11_19_130000_create_work_units_table.php",
    "2025_11_19_131000_add_work_unit_id_to_users_table.php",
    "2025_11_19_132000_add_work_unit_id_to_mails_table.php",
    "2025_11_20_000001_add_deleted_letter_type_code_to_mails_table.php",
    "2025_11_20_000010_remove_code_from_work_units_table.php",
    "2025_11_26_033000_add_mail_target_work_units.php",
    "2025_11_26_041700_add_profile_photo_to_users_table.php"
)
foreach ($migration in $migrations) {
    Copy-Item "$sourceDir\database\migrations\$migration" "database\migrations\" -Force
}

Write-Host "[8/9] Copying public assets..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "public\images" | Out-Null
if (Test-Path "$sourceDir\public\images\default-avatar.svg") {
    Copy-Item "$sourceDir\public\images\default-avatar.svg" "public\images\" -Force
}

Write-Host "[9/9] Setup complete!" -ForegroundColor Green

# ===================================================================
# SUMMARY
# ===================================================================

Write-Host "`n========================================" -ForegroundColor Green
Write-Host "  SEMUA PROJECT BERHASIL DIBUAT!  " -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green

Write-Host "`nLangkah selanjutnya:" -ForegroundColor Cyan
Write-Host "`n1. Buat 3 database di MySQL:" -ForegroundColor Yellow
Write-Host "   - peminjaman_barang" -ForegroundColor White
Write-Host "   - perbaikan_barang" -ForegroundColor White
Write-Host "   - pengarsipan_surat" -ForegroundColor White

Write-Host "`n2. Jalankan script berikut untuk setup masing masing project:" -ForegroundColor Yellow
Write-Host "   cd d:\xampp\htdocs\peminjaman-barang" -ForegroundColor White
Write-Host "   php -r `"copy('.env.example', '.env');`"" -ForegroundColor White
Write-Host "   # Edit .env (ubah DB_DATABASE=peminjaman_barang)" -ForegroundColor White
Write-Host "   php artisan key:generate" -ForegroundColor White
Write-Host "   php artisan migrate" -ForegroundColor White
Write-Host "   php artisan db:seed" -ForegroundColor White
Write-Host "   php artisan serve --port=8001" -ForegroundColor White

Write-Host "`n3. Ulangi langkah 2 untuk:" -ForegroundColor Yellow
Write-Host "   - d:\xampp\htdocs\perbaikan-barang (port 8002)" -ForegroundColor White
Write-Host "   - d:\xampp\htdocs\pengarsipan-surat (port 8003)" -ForegroundColor White

Write-Host "`n4. Lihat file README_NEXT_STEPS.txt di folder 3Website untuk detail lebih lanjut." -ForegroundColor Yellow

Write-Host "`n========================================" -ForegroundColor Green
Write-Host "DONE! " -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Green
