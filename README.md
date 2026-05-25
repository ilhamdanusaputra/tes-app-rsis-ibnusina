# Aplikasi Pencatatan Pasien Rawat Jalan

Aplikasi ini dibuat dengan Laravel 12 untuk kebutuhan tes praktik IT Programmer. Fitur utama:

- pendaftaran pasien rawat jalan
- edit data pasien dan kunjungan
- pembatalan kunjungan tanpa menghapus riwayat
- asesmen rawat jalan per kunjungan
- riwayat asesmen pasien
- laporan kunjungan dengan filter pasien, tanggal, dokter, diagnosis, dan status
- login berbasis role `admin` dan `dokter`

## Stack

- PHP 8.3
- Laravel 12
- MySQL 8.4 via Docker Compose
- Tailwind CSS 4 via Vite
- PHPUnit 11

## Struktur Data Utama

- `patients`
- `visits`
- `assessments`
- `clinics`
- `doctors`
- `payment_methods`

## Menjalankan Aplikasi

1. Install dependency backend:

```bash
composer install
```

2. Install dependency frontend:

```bash
npm install
```

3. Copy environment file jika belum ada:

```bash
cp .env.example .env
php artisan key:generate
```

4. Jalankan database MySQL dan Adminer:

```bash
docker compose up -d
```

5. Jalankan migrasi dan seed data aplikasi:

```bash
php artisan migrate:fresh --seed
```

6. Jalankan aplikasi:

```bash
php artisan serve
npm run dev
```

7. Akses aplikasi:

- App: `http://127.0.0.1:8000`
- Adminer: `http://127.0.0.1:8080`

## Akun Demo Login

Seeder bawaan membuat akun login berikut dengan password yang sama:

- Admin: `admin@rsis.test`
- Dokter: `dr.andi.pratama@rsis.test`
- Dokter: `dr.siti.lestari@rsis.test`

Password semua akun demo: `password`

## Kredensial Database Docker

- Host: `127.0.0.1`
- Port: `3306`
- Database: `tes_app_rsis_ibnusina`
- Username: `laravel`
- Password: `laravel`
- Root password: `root`

## Menjalankan Test

```bash
php artisan test
```

## Catatan

- Status kunjungan yang digunakan: `registered`, `assessed`, `cancelled`
- Satu kunjungan hanya memiliki satu asesmen
- `php artisan migrate:fresh --seed` akan mengisi data master poli, dokter, dan metode pembayaran, sekaligus data demo pasien, kunjungan, asesmen, dan akun login role-based
- Dataset demo bawaan mencakup kunjungan `registered`, `assessed`, dan `cancelled`, termasuk pasien dengan riwayat lebih dari satu kunjungan agar halaman riwayat asesmen dan laporan langsung bisa direview
