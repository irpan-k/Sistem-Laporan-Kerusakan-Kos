# KOS Sistem Laporan

Sistem Laporan Kerusakan Kos adalah aplikasi web berbasis Laravel untuk memudahkan penghuni kos melaporkan kerusakan fasilitas, admin kos memverifikasi dan menugaskan teknisi, serta teknisi mencatat dan mendokumentasikan perbaikan fasilitas kos.

---

## 1. Persyaratan Sistem

Pastikan perangkat Anda telah terpasang:
- **PHP 8.3** atau yang lebih baru
- **Composer 2**
- **WAMP Server** (dengan MySQL aktif)
- Database kosong bernama `kos_lapor` di phpMyAdmin (`utf8mb4_unicode_ci`)

---

## 2. Langkah Instalasi & Menjalankan Proyek

Buka terminal (PowerShell / Command Prompt) di folder proyek ini, lalu jalankan langkah-langkah berikut:

### 1. Unduh Dependensi Proyek
```bash
composer install
```

### 2. Siapkan File Konfigurasi Lingkungan (.env)
Jika file `.env` belum ada, salin dari `.env.example`:
```bash
copy .env.example .env
```
Pastikan pengaturan database di file `.env` sudah sesuai:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kos_lapor
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Jalankan Migrasi Database & Data Awal (Seeder)
*(Pastikan WAMP aktif dan database `kos_lapor` sudah dibuat)*
```bash
php artisan migrate:fresh --seed
```

### 5. Buat Tautan Penyimpanan Foto (Storage Link)
Agar foto kerusakan dan dokumentasi perbaikan dapat ditampilkan di browser:
```bash
php artisan storage:link
```

### 6. Jalankan Server Web Lokal
```bash
php artisan serve
```
Buka browser dan akses alamat: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 3. Akun Demo untuk Pengujian

Semua akun pengujian menggunakan kata sandi (*password*): `password`

| Peran (Role) | Nama | E-mail | Keterangan |
| --- | --- | --- | --- |
| **Admin** | Admin Kos | `admin@kos.test` | Pengelola kos |
| **Teknisi** | Agus | `agus@kos.test` | Teknisi Listrik / AC (Aktif) |
| **Teknisi** | Ahmad | `ahmad@kos.test` | Teknisi Plumbing / Air (Aktif) |
| **Teknisi** | Budi | `budi@kos.test` | Teknisi Umum (Nonaktif) |
| **Penghuni** | Jian | `jian@kos.test` | Penghuni Kamar A-101 |
| **Penghuni** | Jova | `jova@kos.test` | Penghuni Kamar A-102 |
| **Penghuni** | Rizka | `rizka@kos.test` | Penghuni Kamar B-201 |
