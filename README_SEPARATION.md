# 🚀 PEMISAHAN MODULE LARAVEL - QUICK START

## 📌 Apa Ini?

Folder ini berisi **semua yang Anda butuhkan** untuk memisahkan project Laravel monolitik `3Website` menjadi 3 project terpisah:

1. **Peminjaman Barang** - Sistem peminjaman barang
2. **Perbaikan Barang** - Sistem service/perbaikan barang
3. **Pengarsipan Surat** - Sistem pengarsipan dan manajemen surat

---

## ⚡ CARA TERCEPAT (1 Perintah!)

```powershell
cd d:\xampp\htdocs\3Website
.\RUN_ME.ps1
```

Lalu ikuti instruksi di layar!

---

## 📂 File-File Penting

| File | Deskripsi |
|------|-----------|
| **`RUN_ME.ps1`** ⭐ | **JALANKAN INI!** Script master untuk semua proses otomatis |
| `README_NEXT_STEPS.txt` | Panduan lengkap langkah selanjutnya setelah script selesai |
| `PANDUAN_PEMISAHAN_MANUAL.md` | Panduan jika ingin melakukan manual (tanpa script) |
| `SEPARATE_MODULES.ps1` | Script untuk copy files (auto-run oleh RUN_ME.ps1) |
| `COMPLETE_SETUP.ps1` | Script untuk konfigurasi (auto-run oleh RUN_ME.ps1) |

### Folder TEMPLATES/
Berisi template file untuk masing-masing project (routes, User model, seeders).

---

## 🎯 Apa Yang Akan Terjadi?

Setelah menjalankan `RUN_ME.ps1`:

### 1. Project Baru Dibuat
```
d:\xampp\htdocs\
├── peminjaman-barang\      ← Project baru
├── perbaikan-barang\       ← Project baru
└── pengarsipan-surat\      ← Project baru
```

### 2. Dependencies Terinstall
- Laravel UI (Bootstrap + Auth scaffolding)
- Spatie Laravel Permission

### 3. Files Ter-copy
- Controllers, Models, Views
- Migrations (hanya yang relevan)
- Seeders

### 4. Konfigurasi Selesai
- Routes sudah dikonfigurasi
- User models sudah disesuaikan
- Seeders siap dijalankan

---

## 📋 Langkah Setelah Script Selesai

### 1. Buat 3 Database
```sql
CREATE DATABASE peminjaman_barang;
CREATE DATABASE perbaikan_barang;
CREATE DATABASE pengarsipan_surat;
```

### 2. Setup Masing-Masing Project

```bash
# Project 1: Peminjaman Barang
cd d:\xampp\htdocs\peminjaman-barang
copy .env.example .env
# Edit .env: DB_DATABASE=peminjaman_barang
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve --port=8001

# Project 2: Perbaikan Barang
cd d:\xampp\htdocs\perbaikan-barang
copy .env.example .env
# Edit .env: DB_DATABASE=perbaikan_barang
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve --port=8002

# Project 3: Pengarsipan Surat
cd d:\xampp\htdocs\pengarsipan-surat
copy .env.example .env
# Edit .env: DB_DATABASE=pengarsipan_surat
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve --port=8003
```

### 3. Akses Project

- **Peminjaman Barang**: http://localhost:8001
- **Perbaikan Barang**: http://localhost:8002
- **Pengarsipan Surat**: http://localhost:8003

---

## ⏱️ Estimasi Waktu

- Script otomatis: **10-15 menit**
- Setup database & .env: **5 menit**
- Migrate & seed: **5 menit per project** (15 menit total)
- **Total: ~30-40 menit**

---

## 📖 Dokumentasi Lengkap

Untuk informasi lebih detail, lihat:

1. **README_NEXT_STEPS.txt** - Langkah-langkah lengkap dengan troubleshooting
2. **PANDUAN_PEMISAHAN_MANUAL.md** - Panduan manual step-by-step (jika tidak ingin pakai script)

---

## 🆘 Troubleshooting

### Script error?
- Pastikan composer terinstall
- Pastikan PHP di PATH
- Jalankan PowerShell as Administrator

### Class not found setelah setup?
```bash
composer dump-autoload
```

### Migration error?
```bash
php artisan migrate:fresh --seed
```

### Error 500?
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## ✅ Checklist

- [ ] Jalankan `RUN_ME.ps1`
- [ ] Buat 3 database di MySQL
- [ ] Setup .env untuk 3 project
- [ ] Run migrate & seed untuk semua project
- [ ] Test akses ketiga project
- [ ] 🎉 Selesai!

---

## 📞 Bantuan

Jika mengalami kendala:
1. Cek file `README_NEXT_STEPS.txt` untuk detail troubleshooting
2. Lihat `PANDUAN_PEMISAHAN_MANUAL.md` untuk memahami step-by-step
3. Check file log di masing-masing project: `storage/logs/laravel.log`

---

## 🎉 Selamat!

Setelah semua selesai, Anda akan memiliki 3 project Laravel terpisah yang:
- ✅ Berjalan independen
- ✅ Database terpisah
- ✅ Bisa di-deploy terpisah
- ✅ Lebih mudah di-maintain

**Good luck!** 🚀
