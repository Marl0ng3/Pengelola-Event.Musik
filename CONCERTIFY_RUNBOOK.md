# CONCERTIFY — Runbook

## Kebutuhan
- PHP 8.2 atau lebih baru
- Composer
- Node.js/NPM
- SQLite untuk pengembangan atau MySQL untuk produksi

## Menjalankan
```powershell
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8001
```

Akses: `http://127.0.0.1:8001`

Admin demo:
- Email: `admin@concertify.local`
- Password: `password`

## Konfigurasi MySQL
Ubah `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=concertify
DB_USERNAME=root
DB_PASSWORD=
```

Kemudian jalankan `php artisan migrate:fresh --seed`.

## Konfigurasi Email
Ganti `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, credential, dan `MAIL_FROM_ADDRESS` pada `.env`.

## Konfigurasi Email Gmail
Pengiriman E-Ticket aktif hanya ketika `.env` sudah berisi Gmail SMTP App Password:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=aryanwisu@gmail.com
MAIL_PASSWORD=APP_PASSWORD_GMAIL_TANPA_SPASI
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="aryanwisu@gmail.com"
MAIL_FROM_NAME="CONCERTIFY"
```

Buat App Password dari Google Account → Security → 2-Step Verification → App passwords. Jangan gunakan password Gmail biasa.

Setelah mengubah `.env`, jalankan:

```powershell
php artisan optimize:clear
```

Setiap pendaftaran gratis akan langsung membuat tiket, membuat satu QR PNG unik per tiket, dan mengirim serta melampirkan QR ke email pendaftar.

## Pengujian Alur
1. Login admin dan buat/ubah event.
2. Tambah kategori tiket.
3. Buat pesanan dari halaman event.
4. Buka halaman pembayaran.
5. Di dashboard transaksi, konfirmasi manual pembayaran.
6. Sistem membuat tiket dan e-ticket melalui email (log mailer secara default).
7. Buka Kelola Scanner dan generate link event.
8. Buka link scanner, gunakan kamera atau kode tiket manual.
9. Scan tiket kedua kali untuk menguji status `ALREADY_USED`.
