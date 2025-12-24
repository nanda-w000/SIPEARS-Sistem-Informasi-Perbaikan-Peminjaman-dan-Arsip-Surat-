# Panduan Konfigurasi Email untuk Forgot Password

## Masalah yang Terjadi

Error: `Failed to authenticate on SMTP server with username "your-email@gmail.com"`

Ini terjadi karena:
1. File `.env` masih menggunakan placeholder `your-email@gmail.com`
2. Gmail membutuhkan "App Password" khusus, bukan password biasa
3. Konfigurasi SMTP belum lengkap

## Solusi 1: Gunakan Log Driver (RECOMMENDED untuk Development)

Untuk development, lebih mudah menggunakan log driver. Email tidak benar-benar terkirim tapi bisa dilihat di log file.

### Langkah-langkah:

1. **Edit file `.env`** dan ubah bagian MAIL menjadi:

```env
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@kodiklat.mil.id"
MAIL_FROM_NAME="${APP_NAME}"
```

2. **Clear config cache:**

```bash
php artisan config:cache
```

3. **Test forgot password** - email akan tersimpan di `storage/logs/laravel.log`

4. **Lihat email di log:**

```bash
# PowerShell
Get-Content storage\logs\laravel.log -Tail 200 | Select-String -Pattern "password" -Context 5,5
```

---

## Solusi 2: Gunakan Gmail SMTP (untuk Production/Testing Email Nyata)

Jika Anda ingin mengirim email sungguhan ke inbox:

### Langkah 1: Setup Gmail App Password

1. **Login ke Google Account:** https://myaccount.google.com/
2. **Aktifkan 2-Step Verification** (jika belum):
   - Go to Security → 2-Step Verification
   - Follow the setup process
3. **Generate App Password:**
   - Go to Security → App passwords (atau https://myaccount.google.com/apppasswords)
   - Select app: "Mail"
   - Select device: "Windows Computer"
   - Click **Generate**
   - Copy the 16-character password (format: xxxx xxxx xxxx xxxx)

### Langkah 2: Update `.env`

Edit file `.env` dengan kredensial Gmail Anda yang ASLI:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=walddan1993@gmail.com
MAIL_PASSWORD=xxxx xxxx xxxx xxxx    # <-- Paste App Password dari langkah 1
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@kodiklat.mil.id"
MAIL_FROM_NAME="KODIKLAT TNI-AD"
```

> ⚠️ **PENTING:** Ganti `xxxx xxxx xxxx xxxx` dengan App Password yang Anda generate, BUKAN password Gmail biasa!

### Langkah 3: Clear Config Cache

```bash
php artisan config:cache
```

### Langkah 4: Test Forgot Password

Sekarang email akan benar-benar terkirim ke inbox Gmail.

---

## Rekomendasi

| Environment | Recommended | Alasan |
|------------|-------------|--------|
| **Development (Local)** | `MAIL_MAILER=log` | ✅ Cepat, tidak perlu setup email, lihat di log file |
| **Staging/Testing** | `MAIL_MAILER=smtp` | ✅ Test email sungguhan sebelum production |
| **Production** | `MAIL_MAILER=smtp` | ✅ Kirim email ke user asli |

---

## Troubleshooting

### Error: "Username and Password not accepted"

**Penyebab:** 
- Masih menggunakan password Gmail biasa (bukan App Password)
- App Password salah/expired

**Solusi:** 
- Generate ulang App Password
- Pastikan 2-Step Verification sudah aktif

### Error: "Could not open stream"

**Penyebab:** Port 587 blocked atau firewall

**Solusi:**
- Cek firewall/antivirus
- Coba ganti `MAIL_PORT=465` dan `MAIL_ENCRYPTION=ssl`

### Email masuk ke Spam

**Solusi:**
- Update `MAIL_FROM_ADDRESS` dengan domain yang valid
- Untuk production, gunakan dedicated email service (SendGrid, Mailgun, SES)

---

## Alternatif Email Services untuk Production

Untuk production, pertimbangkan menggunakan:

1. **Mailtrap** (Free for development)
   - https://mailtrap.io

2. **Mailgun** (First 5,000 emails free/month)
   - https://www.mailgun.com

3. **SendGrid** (100 emails free/day)
   - https://sendgrid.com

4. **Amazon SES** (62,000 emails free/month if in EC2)
   - https://aws.amazon.com/ses

Konfigurasi tinggal update `.env` dengan kredensial dari service tersebut.
