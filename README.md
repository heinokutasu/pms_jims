# SiKos — Sistem Informasi Kosan

Aplikasi manajemen kosan berbasis Laravel 12 + SQLite dengan fitur lengkap sesuai PRD.

---

## ✅ Fitur yang Diimplementasikan

- **Dashboard** — Ringkasan hunian, pendapatan bulan ini, masa sewa hampir habis, grid status kamar
- **Manajemen Tipe Kamar** — CRUD tipe + matriks harga harian/mingguan/bulanan
- **Manajemen Kamar** — CRUD 37 kamar, filter status, grid visual
- **Manajemen Tamu** — CRUD data tamu + riwayat sewa
- **Penyewaan / Booking** — Check-in dengan auto-hitung harga + tanggal, perpanjang sewa
- **Validasi Check-out** — ❌ Sistem MEMBLOKIR check-out bila masih ada tunggakan
- **Pembayaran** — Catat Tunai/Transfer Bank, progress bar pelunasan
- **Invoice PDF** — Download invoice PDF lengkap dengan riwayat pembayaran
- **Kas Kecil** — Pengajuan multi-item oleh Admin, Approve/Reject oleh Finance
- **Laporan Keuangan** — Grafik 12 bulan, rekap pendapatan vs pengeluaran
- **RBAC** — Admin vs Finance Staff dengan akses terpisah

---

## 🚀 Cara Setup

### 1. Buat proyek Laravel 12 baru
```bash
composer create-project laravel/laravel kosan-app "^12.0"
cd kosan-app
```

### 2. Copy semua file dari paket ini
Salin semua file/folder ke dalam direktori Laravel yang baru dibuat (timpa file yang sudah ada).

### 3. Install dependency tambahan
```bash
composer require barryvdh/laravel-dompdf
```

### 4. Konfigurasi environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME="SiKos"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# Hapus baris DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

Buat file database SQLite:
```bash
touch database/database.sqlite
```

### 5. Jalankan migrasi & seeder
```bash
php artisan migrate --seed
```

### 6. Jalankan aplikasi
```bash
php artisan serve
```

Akses di: **http://localhost:8000**

---

## 👤 Akun Default

| Role         | Email                  | Password  |
|--------------|------------------------|-----------|
| Staff Admin  | admin@kosan.com        | password  |
| Staff Finance| keuangan@kosan.com     | password  |

---

## 📁 Struktur File yang Perlu Dicopy

```
bootstrap/
  app.php                          ← Registrasi middleware 'role'
app/
  Http/
    Controllers/
      AuthController.php
      BookingController.php
      DashboardController.php
      GuestController.php
      PaymentController.php
      PettyCashController.php
      ReportController.php
      RoomController.php
      RoomTypeController.php
    Middleware/
      RoleMiddleware.php
  Models/
    Booking.php
    Guest.php
    Payment.php
    PettyCash.php
    PettyCashItem.php
    Room.php
    RoomType.php
    User.php
database/
  migrations/
    2024_01_01_000001_create_users_table.php
    2024_01_01_000002_create_room_types_table.php
    2024_01_01_000003_create_rooms_table.php
    2024_01_01_000004_create_guests_table.php
    2024_01_01_000005_create_bookings_table.php
    2024_01_01_000006_create_payments_table.php
    2024_01_01_000007_create_petty_cash_tables.php
  seeders/
    DatabaseSeeder.php
resources/
  views/
    auth/login.blade.php
    layouts/app.blade.php
    dashboard/index.blade.php
    rooms/{index,create,edit,show,_form}.blade.php
    room-types/{index,create,edit}.blade.php
    guests/{index,create,edit,show,_form}.blade.php
    bookings/{index,create,show}.blade.php
    petty-cash/{index,create,show}.blade.php
    reports/index.blade.php
    invoices/pdf.blade.php
routes/
  web.php
```

---

## 🖥️ Deploy ke VPS

```bash
# Install PHP 8.2+, Composer, Nginx/Apache
sudo apt install php8.2 php8.2-cli php8.2-fpm php8.2-sqlite3 php8.2-mbstring php8.2-xml php8.2-curl

# Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data .

# Setup Nginx virtual host, arahkan root ke /public
# Copy .env dan jalankan: php artisan migrate --seed --force
```

---

## 🔒 Aturan Bisnis Utama

1. **Checkout diblokir** jika `total_paid < total_price`
2. **Hanya Finance** yang dapat Approve/Reject kas kecil
3. **Kas kecil hanya masuk laporan** setelah disetujui Finance
4. **Perpanjang sewa** menambah tagihan + menggeser tanggal check-out
