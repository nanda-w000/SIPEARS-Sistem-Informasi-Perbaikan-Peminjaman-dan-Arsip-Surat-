# 🚀 SHORTCUT & PANDUAN WEBSITE

## 📂 File-File Shortcut yang Tersedia

Semua file shortcut (.bat) sudah siap digunakan. **Double-click** untuk menjalankan!

### 🔹 Untuk Project 3Website (Gabungan)
| File | Fungsi | Port |
|------|--------|------|
| **START_SERVER.bat** | Jalankan 3Website (semua module gabung) | 8000 |

### 🔹 Untuk Project Terpisah
| File | Fungsi | Port |
|------|--------|------|
| **START_PEMINJAMAN.bat** | Jalankan Peminjaman Barang | 8001 |
| **START_PERBAIKAN.bat** | Jalankan Perbaikan Barang | 8002 |
| **START_ARSIP.bat** | Jalankan Pengarsipan Surat | 8003 |
| **START_ALL_SERVERS.bat** | Jalankan semua 3 server sekaligus | 8001-8003 |

---

## 📖 Dokumentasi Lengkap

| File | Isi |
|------|-----|
| **BUKU_PETUNJUK_PENGGUNAAN.txt** | Panduan lengkap cara menjalankan server, troubleshooting, dll |
| **KREDENSIAL_ADMIN.txt** | Daftar username & password admin untuk semua module |

---

## 🎯 CARA CEPAT MULAI

### Untuk 3Website (Existing - Gabungan):
1. Pastikan XAMPP MySQL running
2. Double-click **START_SERVER.bat**
3. Buka browser: http://localhost:8000
4. Lihat kredensial di **KREDENSIAL_ADMIN.txt**

### Untuk Project Terpisah (Setelah Pemisahan):
1. Pastikan XAMPP MySQL running
2. Double-click **START_ALL_SERVERS.bat**
3. Akan terbuka 3 window server
4. Akses:
   - Peminjaman: http://localhost:8001
   - Perbaikan: http://localhost:8002
   - Arsip: http://localhost:8003

---

## 💡 TIPS

✅ **MySQL harus running** sebelum start server
   - Buka XAMPP Control Panel
   - Start MySQL

✅ **Untuk menghentikan server**
   - Tekan CTRL+C di window server
   - Atau tutup window

✅ **Jika port sudah terpakai**
   - Tutup semua window server yang lama
   - Atau gunakan Task Manager untuk end "php.exe"

---

## 📞 BANTUAN

📖 Baca: **BUKU_PETUNJUK_PENGGUNAAN.txt** untuk panduan lengkap
🔑 Lihat: **KREDENSIAL_ADMIN.txt** untuk username & password

---

**Selamat menggunakan!** 🎉
