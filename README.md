# NeonTix — Website Penjualan Tiket Konser

Aplikasi penjualan tiket konser berbasis **Laravel 13 + Blade + Tailwind CSS 4 + Alpine.js + MySQL (MariaDB)**.

Fitur utama: katalog konser dengan filter, detail konser (lineup, rundown, FAQ), checkout dengan penguncian stok, transfer bank manual + unggah bukti, e-ticket QR + PDF, panel admin (CRUD konser/lineup/kategori tiket, verifikasi pembayaran, daftar pemegang tiket, check-in QR, export Excel), serta pembatalan otomatis pesanan kedaluwarsa lewat scheduler.

## 1. Cara Menjalankan

Prasyarat: PHP 8.3+ (diuji 8.4), Composer, Node.js 20+, MySQL/MariaDB.

```bash
# 1. Dependency
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan database di .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=web_konser
#    DB_USERNAME=root
#    DB_PASSWORD=
#
#    Buat database terlebih dahulu:
#    CREATE DATABASE web_konser CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 4. Migrasi + data contoh
php artisan migrate:fresh --seed

# 5. Link storage (poster, foto artis, bukti transfer)
php artisan storage:link

# 6. Asset
npm run dev      # mode pengembangan (terminal terpisah)
# atau
npm run build    # build produksi

# 7. Jalankan aplikasi
php artisan serve
```

Buka **http://127.0.0.1:8000**.

### Scheduler pembatalan otomatis (batas bayar 24 jam)

Pesanan `pending` yang melewati `expired_at` dibatalkan otomatis dan stoknya dikembalikan.

```bash
# Untuk development (jalankan di terminal terpisah)
php artisan schedule:work
```

Di server produksi tambahkan cron:

```cron
* * * * * cd /path/ke/project && php artisan schedule:run >> /dev/null 2>&1
```

Perintah manualnya: `php artisan orders:expire`.

### Catatan Windows: unggah file gagal

`php artisan serve` di Windows tidak meneruskan variabel `TEMP`/`TMP` ke proses PHP server, sehingga PHP memakai `C:\WINDOWS` sebagai folder sementara dan unggahan gagal ("Bukti transfer gagal diunggah"). Solusinya, tambahkan di `php.ini`:

```ini
upload_tmp_dir = "C:\Users\<nama-user>\AppData\Local\Temp"
```

Alternatif tanpa mengubah `php.ini`, jalankan server dengan folder temporer eksplisit:

```bash
php -d upload_tmp_dir="C:/Users/<nama-user>/AppData/Local/Temp" -S 127.0.0.1:8000 -t public public/index.php
```

Atau akses lewat virtual host Herd/Laragon yang sudah menyetel environment dengan benar.

## 2. Akun Uji Coba

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `password` |
| Pembeli | `pembeli@example.com` | `password` |
| Pembeli | `sari@example.com` | `password` |
| Pembeli | `dewi@example.com` | `password` |

Data seeder: 3 konser lengkap (lineup, rundown, FAQ, 2–3 kategori tiket), 3 pesanan dummy (lunas + 2 e-ticket, menunggu verifikasi dengan bukti transfer, dan menunggu pembayaran), dan 1 bukti transfer contoh (`storage/app/public/payment-proofs/demo-proof.svg`).

## 3. Struktur Folder Penting

```
app/
├─ Contracts/PaymentGateway.php        # kontrak pembayaran (ganti ke Midtrans di sini)
├─ Services/
│  ├─ OrderService.php                 # create order, lockForUpdate, approve/reject, expire
│  ├─ ManualTransferGateway.php        # implementasi transfer bank manual
│  └─ QrCodeService.php                # QR e-ticket (SVG & PNG)
├─ Exports/                            # SalesExport, BuyerExport (Laravel Excel)
├─ Http/
│  ├─ Controllers/                     # publik, pembeli, dan Controllers/Admin
│  ├─ Requests/                        # validasi + pesan Bahasa Indonesia
│  └─ Middleware/EnsureUserIsAdmin.php # middleware role admin
├─ Actions/Fortify/CreateNewUser.php   # registrasi role "pembeli"
├─ Models/                             # Concert, Artist, TicketCategory, Order, OrderItem, Ticket
└─ Console/Commands/ExpireOrders.php   # artisan orders:expire

database/
├─ migrations/                         # users+role, concerts, artists, ticket_categories,
│                                      # orders, order_items, tickets (FK + index)
└─ seeders/DatabaseSeeder.php

resources/views/
├─ layouts/                            # public, auth, admin
├─ components/                         # alert, poster, concert-card, rupiah, status-badge
├─ partials/                           # navbar, footer, pagination
├─ home.blade.php
├─ concerts/, checkout/, orders/, tickets/, profile/, auth/
└─ admin/                              # dashboard, concerts, orders, tickets, checkin

lang/id/validation.php                 # pesan error Bahasa Indonesia
routes/web.php                         # seluruh route publik, pembeli, admin
routes/console.php                     # schedule orders:expire tiap menit
```

## 4. Alur Bisnis Penting

- **Stok aman dari oversell**: `OrderService::create()` memakai `DB::transaction()` + `lockForUpdate()` pada `ticket_categories`, memvalidasi periode jual dan stok, lalu mengurangi stok. Maksimal 5 tiket per transaksi.
- **Kode unik pembayaran**: total tiket + kode unik 101–999. Batas bayar 24 jam (`expired_at`).
- **Status pesanan**: `pending` → (unggah bukti) `waiting_verification` → (disetujui) `paid` → e-ticket terbit. Bisa juga `rejected`, `cancelled`, atau `expired`; stok dikembalikan saat reject/cancel/expire.
- **E-ticket**: satu `ticket` per tiket dengan `ticket_code` acak; QR berisi kode tiket, PDF dihasilkan DomPDF.
- **Check-in**: scan kamera (`html5-qrcode`) atau input manual; tiket ganda, tiket belum lunas, dan kode tidak dikenal ditolak.
- **Ganti ke Midtrans**: buat implementasi baru `App\Contracts\PaymentGateway` (mis. `MidtransGateway`), lalu ubah binding di `AppServiceProvider::register()`. Alur checkout tidak perlu diubah.

## 5. Catatan Teknis / Penyimpangan Kecil dari Spesifikasi

1. **Autentikasi memakai Fortify + view Blade, bukan Breeze.** Repo ini adalah starter kit Laravel 13 dengan Fortify terpasang dan Breeze belum mendukung Laravel 13. Seluruh halaman login/register/reset password tetap Blade; role `admin`/`pembeli` diatur lewat kolom `users.role` + middleware `admin`.
2. **QR code memakai `endroid/qr-code`, bukan `simplesoftwareio/simple-qrcode`.** `simple-qrcode` membutuhkan `bacon/bacon-qr-code ^2`, sedangkan Fortify memakai versi 3, sehingga tidak bisa dipasang bersamaan. Hasil QR tetap sama dan dirender sebagai SVG/PNG.
3. **Laravel Excel v4** (`maatwebsite/excel ^4.0`) karena versi 3 belum mendukung Laravel 13.
4. Aset Inertia/Vue dari starter kit tidak dipakai lagi (entry Vite sekarang `resources/js/app.js` + Alpine), tetapi file lamanya dibiarkan agar tidak ada penghapusan destruktif.

## 6. Pemeriksaan yang Sudah Dilakukan

- `php artisan migrate:fresh --seed` berhasil (3 konser, 3 pesanan, 2 e-ticket).
- Halaman publik, login/registrasi, checkout, pesanan, e-ticket, PDF, dan seluruh halaman admin merespons 200; pembeli yang membuka `/admin` mendapat 403.
- Alur checkout → unggah bukti → approve → e-ticket terbit → check-in berhasil, dan scan ganda ditolak.
- Reject pembayaran mengembalikan stok; `orders:expire` membatalkan pesanan lewat 24 jam dan mengembalikan stok.
- Export penjualan & pembeli menghasilkan file `.xlsx`; `php artisan schedule:list` menampilkan `orders:expire`.
- `vendor/bin/phpstan analyse` tanpa error; `npm run build` berhasil.
- Tampilan belum ditinjau lewat screenshot browser dan kamera QR belum diuji di perangkat fisik.
