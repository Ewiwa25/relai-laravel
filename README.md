# Relai — Laravel 11 + Tailwind CSS + PostgreSQL

Aplikasi manajemen kelas responsif (Desktop & Mobile) dengan Mode Terang/Gelap, Pengaturan Bahasa (ID/EN), Centang Tugas Pribadi per Akun, Upload Lampiran File, Tenggat Tanggal & Jam, Kelompok Terurut per Mata Pelajaran, serta Database PostgreSQL.

## Prasyarat
- PHP 8.2+ (dengan ekstensi `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`)
- Composer
- Node.js 18+ & NPM
- PostgreSQL 14+

## 1. Setup Database PostgreSQL

Buat database kosong di PostgreSQL:
```sql
CREATE DATABASE relai_db;
```

### Cara A — Import File SQL Siap Pakai (Direkomendasikan)
```bash
psql -U postgres -d relai_db -f database/relai_postgresql.sql
```
Atau lewat pgAdmin / DBeaver: buka database `relai_db`, jalankan isi file `database/relai_postgresql.sql`.

### Cara B — Migrasi & Seeder Laravel
```bash
php artisan migrate --seed
```

## 2. Konfigurasi Environment (`.env`)
Sesuaikan kredensial PostgreSQL di file `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=relai_db
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

## 3. Instalasi & Jalankan Aplikasi
```bash
composer install
php artisan key:generate
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Demo (dari Seed SQL / Seeder)
- **Email Anggota:** `nadia.putri@relai.id` | **Password:** `password123`
- **Email Ketua Kelas:** `raka.pratama@relai.id` | **Password:** `password123`
