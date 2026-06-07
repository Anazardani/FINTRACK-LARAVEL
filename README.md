# FinTrack / Finlytics — Personal Finance Tracker
Full-stack **Laravel 11 + MySQL + Tailwind CSS** (tema Dark Mode).

Proyek ini **sudah lengkap & siap dijalankan**. Yang tidak ikut dikemas hanyalah
folder `vendor/` dan `node_modules/` (standar — keduanya dibuat saat instalasi).

---

## ✅ Prasyarat
- PHP **8.2+** (disarankan 8.3) + ekstensi: `pdo_mysql`, `mbstring`, `xml`, `ctype`, `bcmath`
- Composer
- Node.js 18+ & npm
- MySQL 5.7+ / MariaDB

---

## 🚀 Cara Menjalankan (langkah demi langkah)

```bash
# 1) Masuk ke folder proyek
cd fintrack-laravel

# 2) Install dependency PHP & JS
composer install
npm install

# 3) Generate APP_KEY (file .env sudah disiapkan & sudah memakai MySQL)
php artisan key:generate
```

**4) Buat database MySQL** bernama `fintrack` (sesuai .env):
```sql
CREATE DATABASE fintrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
> Jika user/password MySQL kamu berbeda, ubah `DB_USERNAME` / `DB_PASSWORD` di file `.env`.

```bash
# 5) Jalankan migrasi (membuat tabel users, sessions, categories, transactions, dll.)
php artisan migrate

# 6) Jalankan aplikasi (butuh DUA terminal)
npm run dev          # terminal 1 — build asset Tailwind/Vite (biarkan berjalan)
php artisan serve    # terminal 2 — http://127.0.0.1:8000
```

Buka **http://127.0.0.1:8000/register** untuk membuat akun pertama.
Kategori default (Gaji, Investasi, Makanan, Transport, Tagihan) otomatis dibuat saat register.

---

## 🔧 Konfigurasi MySQL (sudah di-set di `.env`)
```env
APP_NAME=Finlytics
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fintrack
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
```

---

## 🗂️ Struktur penting
```
app/Models/                  User, Category, Transaction (relasi One-to-Many)
app/Http/Controllers/
  ├─ Auth/AuthController.php  register / login (throttle) / logout
  ├─ DashboardController.php  ringkasan saldo + data chart
  ├─ TransactionController.php CRUD transaksi (scoped per-user)
  └─ CategoryController.php    CRUD kategori
app/Http/Requests/TransactionRequest.php   validasi + cek kepemilikan kategori
database/migrations/         users(+sessions), categories, transactions (+FK)
routes/web.php               guest & auth group + throttle login
resources/views/             layouts, auth, dashboard, transactions, categories
resources/css/app.css        tema dark + komponen Tailwind
tailwind.config.js           palette dark premium + font kustom
```

## 🔐 Keamanan yang diterapkan
- CSRF di semua form; password di-hash (cast `hashed`).
- Login dibatasi `throttle:5,1` (anti brute-force).
- `session()->regenerate()` saat login & `invalidate()` saat logout (anti session fixation).
- Anti-IDOR: semua query lewat `auth()->user()->...`; `category_id` divalidasi milik user.
- Mass-assignment dibatasi `$fillable`; FK `cascade`/`restrict` di level DB.

## 🩺 Troubleshooting
- **Tampilan polos / tanpa gaya** → pastikan `npm run dev` sedang berjalan (atau jalankan `npm run build` untuk produksi).
- **`SQLSTATE[HY000] [1049] Unknown database`** → database `fintrack` belum dibuat (lihat langkah 4).
- **`Access denied for user`** → samakan `DB_USERNAME`/`DB_PASSWORD` di `.env` dengan MySQL kamu.
- **`No application encryption key`** → jalankan `php artisan key:generate`.
- Setelah ubah `.env`: `php artisan config:clear`.
