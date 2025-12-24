# Script untuk menyiapkan Project Peminjaman Barang
# Run this PowerShell script from d:\xampp\htdocs\3Website directory

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Setup Peminjaman Barang Project" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

$sourceDir = "d:\xampp\htdocs\3Website"
$targetDir = "d:\xampp\htdocs\3Website\temp-peminjaman-barang"

# Copy Controllers
Write-Host "`nCopying Controllers..." -ForegroundColor Yellow
Copy-Item "$sourceDir\app\Http\Controllers\Peminjaman\BarangController.php" "$targetDir\app\Http\Controllers\Peminjaman\" -Force
Copy-Item "$sourceDir\app\Http\Controllers\Peminjaman\Admin\UserController.php" "$targetDir\app\Http\Controllers\Peminjaman\Admin\" -Force

# Copy Models  
Write-Host "Copying Models..." -ForegroundColor Yellow
Copy-Item "$sourceDir\app\Models\Peminjaman\*.php" "$targetDir\app\Models\Peminjaman\" -Force

# Copy Views
Write-Host "Copying Views..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force-Path "$targetDir\resources\views\peminjaman" | Out-Null
Copy-Item "$sourceDir\resources\views\peminjaman\*" "$targetDir\resources\views\peminjaman\" -Recurse -Force

# Copy Migrations
Write-Host "Copying Migrations..." -ForegroundColor Yellow
$migrations = @(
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
    Copy-Item "$sourceDir\database\migrations\$migration" "$targetDir\database\migrations\" -Force
}

Write-Host "`n========================================" -ForegroundColor Green
Write-Host "Files copied successfully!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host "`nNext steps:" -ForegroundColor Cyan
Write-Host "1. Update User model" -ForegroundColor White
Write-Host "2. Create routes" -ForegroundColor White
Write-Host "3. Create seeders" -ForegroundColor White
Write-Host "4. Setup .env" -ForegroundColor White
