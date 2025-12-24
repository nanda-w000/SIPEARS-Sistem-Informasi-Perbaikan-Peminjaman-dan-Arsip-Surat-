# README - LANGKAH SELANJUTNYA

Setelah menjalankan script `SEPARATE_MODULES.ps1`, ikuti langkah berikut untuk menyelesaikan setup:

## 1. Buat Database di MySQL

Buka MySQL dan jalankan:

```sql
CREATE DATABASE peminjaman_barang;
CREATE DATABASE perbaikan_barang;
CREATE DATABASE pengarsipan_surat;
```

## 2. Setup Project Peminjaman Barang

```bash
cd d:\xampp\htdocs\peminjaman-barang

# Copy .env
copy .env.example .env

# Edit .env dan ubah:
# DB_DATABASE=peminjaman_barang
# APP_NAME="Peminjaman Barang"

# Generate key
php artisan key:generate

# Jalankan migrations
php artisan migrate

# Jalankan seeders
php artisan db:seed

# Test server
php artisan serve --port=8001
```

Akses: http://localhost:8001

## 3. Setup Project Perbaikan Barang

```bash
cd d:\xampp\htdocs\perbaikan-barang

copy .env.example .env

# Edit .env dan ubah:
# DB_DATABASE=perbaikan_barang
# APP_NAME="Perbaikan Barang"

php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link

php artisan serve --port=8002
```

Akses: http://localhost:8002
Login: admin@service.com / password

## 4. Setup Project Pengarsipan Surat

```bash
cd d:\xampp\htdocs\pengarsipan-surat

copy .env.example .env

# Edit .env dan ubah:
# DB_DATABASE=pengarsipan_surat
# APP_NAME="Pengarsipan Surat"

php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link

php artisan serve --port=8003
```

Akses: http://localhost:8003

## 5. Install NPM Dependencies (Opsional)

Jika ingin build frontend assets:

```bash
# Di masing-masing folder project
npm install
npm run build
```

## 6. File-file yang Perlu Ditambahkan Manual

### A. Peminjaman Barang

#### `routes/web.php`
Lihat template di `3Website\TEMPLATES\peminjaman-routes.php`

#### `app/Models/User.php`
Lihat template di `3Website\TEMPLATES\peminjaman-User.php`

#### `database/seeders/RoleSeeder.php`
Lihat template di `3Website\TEMPLATES\peminjaman-RoleSeeder.php`

#### `database/seeders/DatabaseSeeder.php`
Update run() method:
```php
public function run(): void
{
    $this->call(RoleSeeder::class);
}
```

### B. Perbaikan Barang

#### `routes/web.php`
Lihat template di `3Website\TEMPLATES\service-routes.php`

#### `app/Models/User.php`
Lihat template di `3Website\TEMPLATES\service-User.php`

#### `database/seeders/RoleSeeder.php`
Lihat template di `3Website\TEMPLATES\service-RoleSeeder.php`

#### `database/seeders/ServiceAdminSeeder.php`
Lihat template di `3Website\TEMPLATES\service-ServiceAdminSeeder.php`

#### `database/seeders/DatabaseSeeder.php`
```php
public function run(): void
{
    $this->call([
        RoleSeeder::class,
        ServiceAdminSeeder::class,
    ]);
}
```

### C. Pengarsipan Surat

#### `routes/web.php`
Copy dari `3Website\routes\web.php` line 96-151 (bagian Arsip)

#### `app/Models/User.php`
Lihat template di `3Website\TEMPLATES\arsip-User.php`

#### `database/seeders/RoleSeeder.php`
Lihat template di `3Website\TEMPLATES\arsip-RoleSeeder.php`

#### `database/seeders/ArsipSuratSeeder.php`
Copy dari `3Website\database\seeders\ArsipSuratSeeder.php`

#### `database/seeders/DatabaseSeeder.php`
```php
public function run(): void
{
    $this->call([
        RoleSeeder::class,
        ArsipSuratSeeder::class,
    ]);
}
```

## 7. Testing

### Peminjaman Barang (Port 8001)
- Register user baru
- Login
- Create peminjaman
- Cetak surat peminjaman
- Login sebagai admin untuk konfirmasi pengembalian

### Perbaikan Barang (Port 8002)
- Akses halaman public
- Login admin: admin@service.com / password
- Create service request
- Upload foto before/after
- Update status

### Pengarsipan Surat (Port 8003)
- Akses dashboard public
- Register user baru
- Login
- Create mail
- Upload attachment
- Test filter dan search

## 8. Troubleshooting

### Error "Class not found"
```bash
composer dump-autoload
```

### Migration error
```bash
php artisan migrate:fresh --seed
```

### Error 500
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Storage permission (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

## 9. Deployment

Untuk deploy ke server production:

1. Copy semua file project
2. Jalankan `composer install --no-dev`
3. Setup `.env` dengan konfigurasi production
4. `php artisan key:generate`
5. `php artisan migrate --force`
6. `php artisan db:seed --force`
7. `php artisan storage:link`
8. `php artisan config:cache`
9. `php artisan route:cache`
10. `php artisan view:cache`

## 10. Dokumentasi Lengkap

Lihat file-file berikut untuk informasi lebih detail:

- `PANDUAN_PEMISAHAN_MANUAL.md` - Panduan manual step-by-step
- `TEMPLATES/` - Template file-file yang diperlukan
- `implementation_plan.md` - Rencana implementasi detail

---

**SELAMAT! Project Anda sudah terpisah menjadi 3 module independen!** 🎉
