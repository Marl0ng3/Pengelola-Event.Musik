# CONCERTIFY — Analisis Awal

## Sitemap
- `/` — Beranda
- `/events` — Daftar event dengan pencarian dan filter
- `/events/{slug}` — Detail event
- `/events/{slug}/checkout` — Pemesanan tiket
- `/payment/{order}` — Status pembayaran
- `/tickets/{order}` — E-ticket
- `/login` — Login admin
- `/admin` — Dashboard admin
- `/admin/events` — CRUD event
- `/admin/events/{event}/categories` — Kategori tiket
- `/admin/attendees` — Pengunjung
- `/admin/transactions` — Transaksi
- `/admin/tickets` — Tiket
- `/admin/scanners` — Scanner link
- `/scanner/{token}` — Scanner petugas

## ERD Ringkas
```mermaid
erDiagram
  ADMINS ||--o{ EVENTS : manages
  EVENTS ||--o{ TICKET_CATEGORIES : has
  EVENTS ||--o{ ORDERS : receives
  ATTENDEES ||--o{ ORDERS : places
  ORDERS ||--o{ TICKETS : contains
  TICKET_CATEGORIES ||--o{ TICKETS : classifies
  ORDERS ||--o| PAYMENTS : has
  EVENTS ||--o{ SCANNER_LINKS : has
  ADMINS ||--o{ SCANNER_LINKS : creates
  TICKETS ||--o| CHECK_INS : has
  SCANNER_LINKS ||--o{ CHECK_INS : records
```

## Flow Pemesanan
1. Pengunjung memilih event dan kategori.
2. Laravel memvalidasi kuota dan periode penjualan dalam transaksi database.
3. Attendee dan order dibuat; slot kuota ditambah ke kategori.
4. Admin memverifikasi pembayaran secara manual.
5. PaymentService mengunci order, mengubah status paid, dan membuat satu tiket per pembelian.
6. Setiap tiket mendapat kode dan 32-byte random token; QR berisi hanya token.
7. Laravel Mail mengirim e-ticket.

## Flow Scanner
1. Admin membuat random 32-byte token scanner.
2. Hanya SHA-256 token yang disimpan sebagai `token_hash`.
3. Petugas membuka URL unik dan memindai kode/manual.
4. ScannerService memvalidasi link, event, status, dan token dalam database transaction.
5. Ticket dikunci dan statusnya diubah menjadi `used` atomik.
6. Check-in unik dicegah oleh unique `ticket_id`.

## Package Utama
- Laravel 12 / PHP 8.2+
- Tailwind CSS 4
- Endroid QR Code 6
- Chart.js dari CDN
- html5-qrcode dari CDN
- SQLite saat pengembangan; MySQL tersedia lewat konfigurasi `.env`.
