# KOS Sistem Laporan

**KOS Sistem Laporan** adalah aplikasi web berbasis **Laravel 13** untuk mengelola pelaporan dan dokumentasi penanganan kerusakan fasilitas di lingkungan rumah kos. Aplikasi ini memfasilitasi koordinasi langsung antara tiga peran pengguna: **Penghuni**, **Admin (Pengelola Kos)**, dan **Teknisi**.

Sistem ini dikembangkan secara murni menggunakan arsitektur server-side **Laravel Blade** dan **Bootstrap 5 lokal** tanpa build tool frontend eksternal (tanpa Vite, Node.js, npm, maupun Tailwind CSS) sehingga dapat berjalan sepenuhnya secara luring (*offline/local*).

---

## 1. Syarat Lingkungan (Prerequisites)

Sebelum memulai instalasi, pastikan perangkat komputer Anda telah terpasang:
- **Git**: Untuk mengunduh (*clone*) repositori kode sumber.
- **PHP 8.3** atau yang lebih baru (`php -v`):
  - Ekstensi PHP yang wajib aktif: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `tokenizer`, `xml`.
- **Composer 2** (`composer -V`): Manajer paket PHP.
- **Server Database MySQL**:
  - Di Windows: **WAMP Server** (ikon hijau menyala) atau XAMPP.
  - Di Linux / macOS: Service MySQL lokal (`mysql-server`) atau MariaDB.
- **Database kosong** bernama **`kos_lapor`** dengan collation `utf8mb4_unicode_ci`.
- **Web Browser modern**: Google Chrome, Mozilla Firefox, atau Microsoft Edge.

---

## 2. Langkah Instalasi dari Nol (Step-by-Step)

Ikuti langkah-langkah di bawah ini secara berurutan pada terminal (PowerShell / Command Prompt untuk Windows, atau Bash untuk Linux/macOS):

### Langkah 1: Clone Repositori
Unduh repositori proyek ke komputer Anda:
```bash
git clone https://github.com/kimjann/Sistem-Laporan-Kerusakan-Kos.git
```

Masuk ke dalam folder aplikasi Laravel:
```bash
cd Sistem-Laporan-Kerusakan-Kos/kos-lapor
```

---

### Langkah 2: Unduh Dependensi PHP
Jalankan Composer untuk mengunduh pustaka (*libraries*) yang dibutuhkan:
```bash
composer install
```

---

### Langkah 3: Siapkan File Konfigurasi Lingkungan (`.env`)
Salin file konfigurasi contoh `.env.example` menjadi `.env`:

- **Di Windows (Command Prompt / PowerShell):**
  ```bash
  copy .env.example .env
  ```
- **Di Linux / macOS:**
  ```bash
  cp .env.example .env
  ```

Buka file `.env` menggunakan teks editor (misalnya VS Code atau Notepad), lalu pastikan bagian koneksi database sudah sesuai dengan server MySQL Anda:
```env
APP_NAME="KOS Sistem Laporan"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kos_lapor
DB_USERNAME=root
DB_PASSWORD=
```
*(Catatan: Jika MySQL Anda menggunakan password, sesuaikan nilai `DB_PASSWORD`)*.

---

### Langkah 4: Generate Application Key
Buat kunci keamanan enkripsi aplikasi Laravel:
```bash
php artisan key:generate
```

---

### Langkah 5: Buat Database `kos_lapor`
Pastikan server MySQL Anda sudah berjalan:
1. Buka browser dan masuk ke phpMyAdmin: `http://localhost/phpmyadmin` (atau buka CLI MySQL).
2. Buat database baru bernama **`kos_lapor`** dengan collation `utf8mb4_unicode_ci`.

*(Atau via terminal MySQL: `CREATE DATABASE kos_lapor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`)*

---

### Langkah 6: Jalankan Migrasi Database & Seeder Data Awal
Perintah ini akan membuat seluruh 11 tabel database secara otomatis serta mengisi data awal (akun pengguna, kamar, kategori, dan laporan contoh):
```bash
php artisan migrate:fresh --seed
```

---

### Langkah 7: Hubungkan Penyimpanan File Unggahan (`storage:link`)
Buat tautan simbolik (*symlink*) agar foto kerusakan dan bukti perbaikan teknisi dapat ditampilkan di browser:
```bash
php artisan storage:link
```

---

### Langkah 8: Jalankan Server Web Lokal
Mulai server pengembang Laravel:
```bash
php artisan serve
```

Buka browser dan akses alamat aplikasi:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 3. Daftar Akun Pengguna Demo

Aplikasi sudah disiapkan dengan akun-akun percontohan untuk mempermudah demonstrasi dan pengujian ketiga peran:

> **Kata sandi (*password*) untuk SEMUA akun:** `password`

| Peran (Role) | Nama Pengguna | E-mail Login | Kamar / Keahlian | Status |
| :--- | :--- | :--- | :--- | :---: |
| **Admin** | Admin Kos | `admin@kos.test` | Pengelola Kos | Aktif |
| **Teknisi** | Agus | `agus@kos.test` | Listrik / AC | Aktif |
| **Teknisi** | Ahmad | `ahmad@kos.test` | Plumbing / Air | Aktif |
| **Teknisi** | Budi | `budi@kos.test` | Umum | *Nonaktif* |
| **Penghuni** | Jian | `jian@kos.test` | Kamar A-101 | Aktif |
| **Penghuni** | Jova | `jova@kos.test` | Kamar A-102 | Aktif |
| **Penghuni** | Rizka | `rizka@kos.test` | Kamar B-201 | Aktif |

*Catatan:* Akun teknisi **Budi** sengaja diset berstatus `Nonaktif` untuk menguji skenario penolakan login dan filter penugasan teknisi nonaktif.

---

## 4. Status Fitur Aplikasi

Berikut adalah rincian status fitur yang telah selesai dibangun dan fitur yang berada di luar cakupan spesifikasi:

### A. Fitur yang Sudah Selesai (100% Berfungsi)

| No | Modul / Fitur | Deskripsi | Status |
| :---: | :--- | :--- | :---: |
| 1 | **Landing Page (`/`)** | Halaman depan publik dengan ringkasan statistik, 4 kartu alur kerja, info fasilitas, dan tombol cepat login/daftar. | **Selesai** |
| 2 | **Autentikasi & Registrasi** | Login dengan pengalihan otomatis sesuai peran; registrasi penghuni mandiri dengan validasi kamar kosong (kamar otomatis jadi `Huni`); pesan kesalahan Bahasa Indonesia. | **Selesai** |
| 3 | **Hak Akses & Keamanan** | Middleware `CekRole` (blokir akses halaman peran lain -> 403); proteksi query data milik pengguna sendiri (403 jika membuka data orang lain); proteksi teknisi nonaktif; dialog konfirmasi logout. | **Selesai** |
| 4 | **Buat Laporan Kerusakan** | Formulir pembuatan laporan oleh penghuni dengan input kategori, lokasi kamar otomatis, area fasilitas, deskripsi (min. 10 karakter), dan unggah foto kerusakan (maks. 2 MB). | **Selesai** |
| 5 | **Alur Status & Riwayat** | Penomoran otomatis format `KC-xxx`, status awal `Menunggu Verifikasi`, pencatatan riwayat perubahan status pada tabel `riwayat_status_laporan`, serta validasi transisi status legal. | **Selesai** |
| 6 | **Verifikasi & Penolakan (Admin)** | Admin memverifikasi laporan menjadi `Diverifikasi` atau menolak laporan menjadi `Ditolak` disertai alasan penolakan wajib (min. 5 karakter). | **Selesai** |
| 7 | **Penugasan Teknisi & Jadwal** | Admin menentukan prioritas (`Darurat`, `Tinggi`, `Sedang`, `Rendah`), memilih teknisi aktif, tanggal jadwal (tidak boleh masa lalu), jam, dan catatan instruksi. | **Selesai** |
| 8 | **Pengerjaan Tugas (Teknisi)** | Teknisi menekan tombol **Mulai** (status `Sedang Diperbaiki`), mengisi catatan perbaikan, mengunggah foto sebelum dan sesudah perbaikan, lalu menekan **Tandai Sebagai Selesai** (status `Selesai`). | **Selesai** |
| 9 | **Feedback & Rating Bintang** | Penghuni dapat memberikan rating bintang (1–5) dan ulasan pada laporan yang telah berstatus `Selesai` (laporan belum selesai ditolak). | **Selesai** |
| 10 | **Sistem Notifikasi Internal** | Ikon lonceng notifikasi pada navbar dengan jumlah pesan belum dibaca; pemberitahuan saat laporan ditolak, diverifikasi, ditugaskan, atau selesai; klik notifikasi menandai dibaca dan membuka detail laporan. | **Selesai** |
| 11 | **Data Master (Admin)** | Modul CRUD Kamar/Unit, CRUD Kategori Kerusakan, CRUD Penghuni (dengan pelepasan kamar menjadi `Kosong`), dan Manajemen Teknisi (status Aktif/Nonaktif) dengan aturan proteksi integritas data saat hapus. | **Selesai** |
| 12 | **Dashboard & Analitik** | Dashboard kartu angka untuk 3 peran; halaman analitik admin dengan metrik rata-rata durasi selesai, teknisi tersibuk, kategori terbanyak, dan grafik bulanan menggunakan **Chart.js lokal**. | **Selesai** |
| 13 | **Pencarian, Filter & Paginasi** | Pencarian kata kunci kode/masalah, filter kategori, status, prioritas, tanggal, dan lokasi kamar dengan paginasi 10 data per halaman. | **Selesai** |
| 14 | **Manajemen Profil Pengguna** | Halaman profil untuk masing-masing peran (ubah nama, nomor HP, foto profil, dan ubah password). | **Selesai** |
| 15 | **Desain & Responsivitas** | Tema warna kustom cokelat-krem (`#F5E9D9`, `#6F4F38`, dll.), tata letak responsif untuk perangkat mobile dengan sidebar toggle dan backdrop, serta halaman galat 403 & 404 bertema seragam. | **Selesai** |

---

### B. Fitur di Luar Cakupan (*Out of Scope* / Sengaja Tidak Dibuat)

Sesuai ketentuan **SPEC.md Bagian 15**, fitur-fitur berikut **tidak dibuat** karena di luar batasan prototipe tugas:
- ❌ **REST API / Frontend SPA terpisah** (tidak memakai Vue, React, atau Sanctum API).
- ❌ **Kompilasi Frontend Node/Vite/Tailwind** (seluruh aset memakai Bootstrap 5 lokal dan CSS murni).
- ❌ **Pengiriman E-mail / WhatsApp / SMS nyata** (seluruh notifikasi murni tersimpan di database dan tampil di website).
- ❌ **Fitur Reset Password Otomatis** (tautan "Lupa password?" menampilkan teks petunjuk untuk menghubungi admin).
- ❌ **Sistem Pembayaran / Tagihan Sewa Kos Online**.
- ❌ **Aplikasi Seluler (Android/iOS)**.
- ❌ **Penentuan Prioritas Otomatis / AI SLA**.
- ❌ **Multi-bahasa** (hanya Bahasa Indonesia).
- ❌ **Unggah Banyak Foto Sekaligus** (hanya 1 foto kerusakan, 1 foto sebelum, 1 foto sesudah).

---

## 5. Menjalankan Pengujian Otomatis (*Feature Testing*)

Aplikasi telah dilengkapi pengujian otomatis menyeluruh menggunakan PHPUnit/Pest bawaan Laravel.

Untuk menjalankan seluruh tes otomatis:
```bash
php artisan test
```

Untuk menjalankan pengujian spesifik **Kriteria Penerimaan (TC-01 s.d. TC-16 & Uji Tambahan)**:
```bash
php artisan test --filter=KriteriaPenerimaanTest
```
*(Hasil: Seluruh skenario pengujian berstatus hijau / **PASS** tanpa error)*.

---

## 6. Panduan Menguji Alur Inti di Browser

Untuk memastikan aplikasi bekerja dengan baik dari ujung ke ujung:
1. Masuk sebagai **Penghuni** (`jian@kos.test` / `password`), buka menu **Buat Laporan**, isi formulir dan foto, lalu kirim. Status laporan: `Menunggu Verifikasi`.
2. Keluar, lalu masuk sebagai **Admin** (`admin@kos.test` / `password`). Buka menu **Laporan Masuk**, klik **Detail**, klik tombol **Verifikasi** (status jadi `Diverifikasi`), lalu tentukan prioritas dan tugaskan teknisi `Agus` beserta tanggal dan jam (status jadi `Teknisi Ditugaskan`).
3. Keluar, lalu masuk sebagai **Teknisi** (`agus@kos.test` / `password`). Buka menu **Tugas Saya**, klik **Detail**, tekan tombol **Mulai** (status jadi `Sedang Diperbaiki`), isi catatan perbaikan dan unggah foto bukti sebelum & sesudah, lalu klik **Tandai Sebagai Selesai** (status jadi `Selesai`).
4. Masuk kembali sebagai **Penghuni**, periksa lonceng notifikasi, buka detail laporan yang selesai, klik **Beri Feedback**, lalu berikan rating bintang 1–5 dan ulasan.

---

## 7. Solusi Kendala Umum (*Troubleshooting*)

- **Kendala: `SQLSTATE[HY000] [2002] Connection refused`**
  - *Penyebab:* Service MySQL belum menyala.
  - *Solusi:* Pastikan WAMP Server aktif (ikon berwarna hijau) atau jalankan service MySQL (`sudo service mysql start` di Linux).
- **Kendala: Foto kerusakan atau profil tidak muncul (gambar pecah)**
  - *Penyebab:* Belum membuat tautan penyimpanan simbolik.
  - *Solusi:* Jalankan perintah `php artisan storage:link`.
- **Kendala: Halaman menampilkan `403 Forbidden`**
  - *Penyebab:* Anda sedang mencoba membuka halaman milik peran lain (misalnya akun Penghuni membuka URL `/admin/...`).
  - *Solusi:* Sistem memang membatasi hak akses berdasarkan peran pengguna yang sedang login. Masuklah dengan akun yang sesuai.
- **Kendala: Port 8000 sudah terpakai**
  - *Solusi:* Jalankan server pada port alternatif: `php artisan serve --port=8080`.
