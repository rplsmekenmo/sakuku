# SakuKu — Personal Finance Manager

SakuKu adalah aplikasi manajemen keuangan pribadi berbasis **Laravel 13**, **Vite**, dan **Neon PostgreSQL** dengan dukungan PWA, manajemen multi-dompet, transaksi (pemasukan, pengeluaran, transfer), anggaran, target tabungan, kalender keuangan, serta ekspor laporan PDF & Excel.

## Tech Stack

- **Backend:** PHP 8.3+ / Laravel 13 (`barryvdh/laravel-dompdf`, `maatwebsite/excel`)
- **Frontend:** Blade, CSS Aurora Glass (Light & Dark Mode), Vite 7, Chart.js, Lucide Icons
- **Database:** Neon PostgreSQL (`pgsql`)
- **Deployment:** Vercel Services (`vercel.json` + `Dockerfile` berbasis FrankenPHP)

---

## Menjalankan Secara Lokal

1. **Install dependency PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Atur koneksi database Neon PostgreSQL pada `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_URL="postgresql://USER:PASSWORD@ep-xxxx-pooler.region.aws.neon.tech/neondb?sslmode=require"
   DB_SSLMODE=require
   ```

3. **Jalankan migrasi database:**
   ```bash
   php artisan migrate
   ```

4. **Jalankan server development:**
   ```bash
   composer run dev
   ```
   Atau secara terpisah:
   ```bash
   php artisan serve
   npm run dev
   ```

---

## Deploy ke Vercel (Container Runtime + Neon DB)

Repository ini sudah dikonfigurasi untuk deploy ke Vercel menggunakan **Vercel Services** ([`vercel.json`](./vercel.json)) dengan runtime `container` ([`Dockerfile`](./Dockerfile)) berbasis `dunglas/frankenphp`.

### 1. Environment Variables di Vercel

Tambahkan environment variables berikut di **Vercel Project Settings → Environment Variables**:

| Variable | Contoh / Nilai |
| --- | --- |
| `APP_NAME` | `SakuKu` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Hasil dari `php artisan key:generate --show` |
| `APP_URL` | `https://nama-project-kamu.vercel.app` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | Connection string Neon PostgreSQL (`?sslmode=require`) |
| `DB_SSLMODE` | `require` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `LOG_CHANNEL` | `stderr` |

### 2. Migrasi Database Neon

Pastikan schema database (termasuk tabel `sessions`, `cache`, dan `jobs`) sudah dimigrasi ke Neon sebelum atau sesudah deploy:

```bash
php artisan migrate --force
```

### 3. Deploy

Push ke repository Git yang terhubung ke Vercel, atau deploy langsung menggunakan Vercel CLI:

```bash
vercel --prod
```

Untuk pengujian lokal menggunakan Vercel CLI:

```bash
vercel dev
```

### Catatan Arsitektur Container di Vercel

- **Read-only root filesystem:** Di runtime container Vercel, hanya direktori `/tmp` yang writable. `Dockerfile` memetakan `storage/` ke `/tmp/storage` secara otomatis saat container berjalan. Karena bersifat ephemeral, fitur upload file permanen (jika ditambahkan nanti) sebaiknya menggunakan object storage eksternal seperti S3 atau Cloudflare R2.
- **Reverse Proxy HTTPS:** `bootstrap/app.php` mengaktifkan `trustProxies(at: '*')` agar Laravel mengenali header `X-Forwarded-Proto: https` dari Vercel dengan benar.
