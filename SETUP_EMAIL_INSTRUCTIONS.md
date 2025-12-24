# Setup Gmail SMTP - Langkah demi Langkah

Ikuti langkah-langkah ini untuk mengaktifkan pengiriman email sungguhan menggunakan Gmail.

---

## 📋 Langkah 1: Generate Gmail App Password

**PENTING:** Anda TIDAK bisa menggunakan password Gmail biasa. Anda harus membuat "App Password" khusus.

### A. Aktifkan 2-Step Verification (jika belum)

1. Buka: https://myaccount.google.com/security
2. Scroll ke bagian **"How you sign in to Google"**
3. Klik **"2-Step Verification"**
4. Ikuti instruksi untuk mengaktifkannya (menggunakan nomor HP)
5. Setelah selesai, kembali ke halaman security

### B. Generate App Password

1. Tetap di halaman: https://myaccount.google.com/security
2. Scroll ke bagian **"How you sign in to Google"**
3. Klik **"App passwords"** (atau langsung buka https://myaccount.google.com/apppasswords)
   - Jika tidak muncul, pastikan 2-Step Verification sudah aktif
4. Pilih app: **"Mail"**
5. Pilih device: **"Windows Computer"** atau **"Other (Custom name)"**
6. Klik **"Generate"**
7. **COPY password 16 karakter** yang muncul (format: `xxxx xxxx xxxx xxxx`)
   - Password ini hanya muncul sekali!
   - Simpan di tempat aman

---

## 📝 Langkah 2: Update File .env

1. **Buka file `.env`** di project root (sudah terbuka di editor Anda)

2. **Cari bagian MAIL** dan **ubah** menjadi:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=walddan1993@gmail.com
MAIL_PASSWORD=PASTE_APP_PASSWORD_DISINI
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@kodiklat.mil.id"
MAIL_FROM_NAME="KODIKLAT TNI-AD"
```

3. **Ganti `PASTE_APP_PASSWORD_DISINI`** dengan App Password 16 karakter dari Langkah 1
   - Hapus semua spasi, hanya gunakan 16 karakter saja
   - Contoh: `abcd efgh ijkl mnop` → `abcdefghijklmnop`

4. **Save file `.env`**

---

## ⚙️ Langkah 3: Clear Config Cache

Setelah save file `.env`, jalankan command ini:

```bash
php artisan config:cache
```

**SAYA AKAN JALANKAN COMMAND INI UNTUK ANDA** setelah Anda konfirmasi sudah update `.env`.

---

## ✅ Langkah 4: Test Forgot Password

1. Buka browser: http://127.0.0.1:8000/login?module=peminjaman
2. Klik "Forgot Your Password?"
3. Masukkan email: `walddan1993@gmail.com`
4. Klik "Kirim Link Reset Password"
5. **Cek inbox email Anda** - seharusnya ada email dari sistem

---

## ❓ Status Saat Ini

- [x] Fitur Forgot Password sudah diimplementasikan
- [x] Views sudah dibuat dengan styling modern
- [ ] **Generate Gmail App Password** ← LAKUKAN INI SEKARANG
- [ ] **Update .env dengan App Password**
- [ ] Clear config cache
- [ ] Test pengiriman email

---

## 🔴 Jangan Lakukan Ini:

- ❌ Jangan gunakan password Gmail biasa
- ❌ Jangan share App Password ke orang lain
- ❌ Jangan commit file `.env` ke Git

## ✅ Lakukan Ini:

- ✅ Generate App Password dari Google Account
- ✅ Paste App Password tanpa spasi di .env
- ✅ Simpan App Password di tempat aman jika perlu revoke nanti

---

## 🆘 Troubleshooting

**Q: Tidak ada menu "App passwords" di Google Account**
- A: Pastikan 2-Step Verification sudah aktif terlebih dahulu

**Q: Masih error "Username and Password not accepted"**
- A: Cek lagi App Password, pastikan tidak ada spasi dan semua 16 karakter tercopy

**Q: Email masuk ke folder Spam**
- A: Normal untuk testing, mark as "Not Spam". Untuk production, pertimbangkan dedicated email service

---

# 📢 KONFIRMASI SETELAH SELESAI

Setelah Anda:
1. ✅ Generate App Password dari Gmail
2. ✅ Update file `.env` dengan App Password tersebut
3. ✅ Save file `.env`

**Balas dengan:** "Sudah update .env"

Saya akan:
1. Clear config cache
2. Test pengiriman email
3. Verifikasi semuanya berfungsi
