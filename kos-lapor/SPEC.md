# SPESIFIKASI SISTEM LAPORAN KERUSAKAN KOS
Dokumen acuan untuk AI coding agent (Antigravity). Bahasa antarmuka aplikasi: **Bahasa Indonesia**.

---

## 0. CARA MEMAKAI DOKUMEN INI (INSTRUKSI UNTUK AI)

Kamu adalah AI yang membangun aplikasi web berdasarkan dokumen ini. Ikuti aturan kerja berikut.

1. **Baca seluruh dokumen sebelum menulis kode.** Buat rencana singkat (daftar tahap) lalu minta persetujuan pengguna sebelum mulai.
2. **Kerjakan per tahap** sesuai Bagian 14 (Urutan Pengerjaan). Selesaikan dan uji satu tahap sebelum pindah ke tahap berikutnya. Setelah tiap tahap, jelaskan apa yang sudah dibuat dan cara mengujinya di browser.
3. **Jangan menambah fitur** yang tidak ada di dokumen ini. Jangan memakai API/REST terpisah, e-mail, WhatsApp, pembayaran, atau aplikasi seluler (lihat Bagian 15, Di Luar Cakupan).
4. **Jika ada hal yang ambigu atau bertentangan, tanyakan ke pengguna.** Jangan menebak untuk keputusan besar. Keputusan kecil yang sudah ditetapkan dokumen ini (bertanda "KEPUTUSAN") harus diikuti.
5. **Pengguna adalah pemula web.** Setiap kali kamu membuat file atau menjalankan perintah, jelaskan dengan bahasa sederhana apa gunanya. Beri perintah yang bisa disalin. Jangan membuat perubahan besar tanpa penjelasan.
6. Gunakan **nama tabel, nama status, dan teks antarmuka persis seperti di dokumen ini.**
7. Semua teks yang tampil ke pengguna dalam Bahasa Indonesia. Nama class, variabel, dan komentar kode boleh Bahasa Indonesia atau Inggris, tetapi **konsisten**. Pakai nama Indonesia untuk domain (Laporan, Penghuni, Teknisi) sesuai tabel.
8. Jangan menaruh password, kunci, atau isi `.env` di Git.

---

## 1. RINGKASAN PRODUK

**Nama:** Sistem Laporan Kerusakan Kos (nama merek di antarmuka: **KOS Sistem Laporan**).

**Tujuan:** website agar penghuni kos melaporkan kerusakan fasilitas, pengelola (admin) memverifikasi dan menugaskan teknisi, dan teknisi memperbaiki serta mendokumentasikan perbaikan. Status laporan dapat dipantau sampai selesai.

**Contoh alur:** penghuni menemukan kran bocor, membuat laporan beserta foto. Admin menerima, memverifikasi, menentukan prioritas, lalu menugaskan teknisi dengan jadwal. Teknisi memulai perbaikan, mencatat dan mengunggah foto sebelum dan sesudah, lalu menandai selesai. Penghuni melihat status Selesai dan memberi rating.

**Tiga aktor (role):** `penghuni`, `admin` (pengelola), `teknisi`.

**Jenis proyek:** prototipe aplikasi web sederhana untuk tugas kuliah Pemrograman Web. Prioritas utama: **alur inti berjalan dari ujung ke ujung** (Bagian 9). Kerapian tampilan menyusul.

---

## 2. TEKNOLOGI DAN SYARAT LINGKUNGAN (REQUIREMENTS)

### 2.1 Stack (KEPUTUSAN, jangan diganti)

| Komponen | Pilihan |
| --- | --- |
| Framework | **Laravel 13** (terbaru saat ini; butuh PHP 8.3 atau lebih baru) |
| Bahasa server | PHP 8.3 atau lebih baru |
| Database | **MySQL** (dari WAMP), melalui Eloquent ORM |
| Template tampilan | **Blade** |
| Gaya tampilan | **Bootstrap 5** + satu file CSS kustom `public/css/app.css` untuk tema cokelat-krem |
| Grafik | **Chart.js** (hanya halaman Analitik) |
| Autentikasi | Auth bawaan Laravel (`Auth::attempt`, session), **tanpa starter kit** |
| Build frontend | **Tidak ada.** Jangan memakai Vite, Node, Tailwind, atau npm. Hapus `@vite` dari layout. Bootstrap dan Chart.js diambil dari file lokal di `public/vendor/` (agar demo tetap jalan tanpa internet). |
| API | **Tidak ada.** Seluruh interaksi lewat route web + controller yang menampilkan view. JavaScript minimal (konfirmasi hapus, pratinjau foto, modal). |

### 2.2 Lingkungan pengembang (WAMP, Windows)

- WAMP aktif (ikon hijau); MySQL berjalan; phpMyAdmin di `localhost/phpmyadmin`.
- PHP yang dipakai terminal dan WAMP harus **8.3 atau lebih baru** (`php -v`).
- Composer 2.
- Ekstensi PHP yang diperlukan: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `tokenizer`, `xml`.
- Web dijalankan dengan `php artisan serve` (alamat bawaan `http://127.0.0.1:8000`). WAMP hanya menyediakan MySQL.
- Database dibuat manual dan kosong di phpMyAdmin dengan nama **`kos_lapor`**, collation `utf8mb4_unicode_ci`. **Semua tabel dibuat lewat migration**, bukan lewat phpMyAdmin.

Nilai `.env` untuk pengembangan:

```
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
SESSION_DRIVER=file
FILESYSTEM_DISK=public
```

Zona waktu aplikasi: `Asia/Jakarta` (atur di `config/app.php`). Format tanggal tampilan: `dd/mm/yyyy`; jam `HH:mm`.

### 2.3 Perintah yang akan dipakai pengguna

| Perintah | Kegunaan |
| --- | --- |
| `composer install` | Mengunduh paket setelah clone |
| `php artisan key:generate` | Membuat kunci aplikasi |
| `php artisan migrate:fresh --seed` | Membuat ulang semua tabel dan mengisi data awal |
| `php artisan storage:link` | Membuat tautan agar foto unggahan tampil |
| `php artisan serve` | Menjalankan web |

Sediakan `README.md` di repository berisi langkah-langkah ini berurutan.

---

## 3. KONVENSI KODE (KEPUTUSAN)

1. **Nama tabel persis seperti ERD** (huruf kecil, snake_case, bentuk tunggal): `users`, `kamar`, `kategori`, `penghuni`, `teknisi`, `laporan`, `riwayat_status_laporan`, `penugasan`, `catatan_perbaikan`, `feedback`, `notifikasi`.
2. **Setiap model WAJIB mengatur `protected $table` secara eksplisit.** Alasan: Laravel akan menebak nama jamak berbahasa Inggris (misalnya `kamars`) yang salah.
3. Primary key setiap tabel bernama `id`. Foreign key bernama `<tabel>_id` (contoh `penghuni_id`, `laporan_id`). Catat pemetaan ke nama di ERD: `id_laporan` ke `laporan.id`, `id_penghuni` ke `penghuni.id`, dan seterusnya.
4. Semua tabel memakai `timestamps()` (`created_at`, `updated_at`), kecuali ditentukan lain.
5. Nama status dan prioritas disimpan sebagai **teks persis** seperti Bagian 5 dan didefinisikan sekali sebagai konstanta (misalnya class `StatusLaporan` dengan konstanta) agar tidak salah ketik.
6. Controller memakai nama dalam Bahasa Indonesia: `AuthController`, `LaporanController`, `PerbaikanController`, `FeedbackController`, `PenghuniController`, `KamarController`, `KategoriController`, `TeknisiController`, `DashboardController`, `AnalitikController`, `ProfilController`, `NotifikasiController`.
7. Validasi memakai `$request->validate()` atau Form Request, dengan **pesan kesalahan Bahasa Indonesia**.
8. Setiap perubahan status laporan **wajib** berada dalam `DB::transaction()` yang juga menulis satu baris `riwayat_status_laporan` (dan notifikasi bila ada). Gunakan satu method service/helper bersama, misalnya `Laporan::ubahStatus($statusBaru, $keterangan = null)`, supaya aturan di Bagian 6 tidak tersebar.

---

## 4. DATABASE

### 4.1 Diagram relasi (ringkas)

```
users 1─0..1 penghuni      users 1─0..1 teknisi      users 1─M notifikasi
kamar 1─M penghuni         kamar 1─M laporan
penghuni 1─M laporan       kategori 1─M laporan
laporan 1─M riwayat_status_laporan
laporan 1─0..1 penugasan   teknisi 1─M penugasan
laporan 1─0..1 catatan_perbaikan   teknisi 1─M catatan_perbaikan
laporan 1─0..1 feedback
laporan 1─M notifikasi
```

KEPUTUSAN: satu laporan hanya punya satu penugasan aktif, satu catatan_perbaikan, dan satu feedback (karena itu kolom `laporan_id` di ketiga tabel itu **unik**). Penugasan ulang oleh admin = mengubah baris penugasan yang ada.

### 4.2 Struktur tabel

**users** (akun semua role; ganti migration bawaan Laravel)

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| nama | string(100) | wajib |
| email | string(150) | wajib, unik |
| no_hp | string(20) | boleh kosong |
| password | string | hash (bcrypt bawaan Laravel) |
| foto | string(255) | boleh kosong, path foto profil |
| role | enum('admin','penghuni','teknisi') | wajib |
| remember_token | string(100) | boleh kosong |
| timestamps | | |

Catatan: pastikan model `User` memakai kolom `nama` (bukan `name`) dan semua factory/seeder disesuaikan. Hapus tabel bawaan yang tidak dipakai (`password_reset_tokens`, `sessions` bila memakai file, `cache`, `jobs`) atau biarkan tanpa dipakai; jangan menambah fitur reset password.

**kamar**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| nomor_kamar | string(20) | wajib, unik, contoh `A-101` |
| gedung | string(10) | contoh `A` |
| lantai | unsignedTinyInteger | contoh `1` |
| tipe_kamar | string(30) | contoh `Standard`, `Deluxe` |
| status_kamar | enum('Kosong','Huni','Maintenance') | bawaan `Kosong` |
| timestamps | | |

**kategori**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| nama_kategori | string(60) | wajib, unik |
| timestamps | | |

**penghuni**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| user_id | foreignId | unik, FK ke users, `cascadeOnDelete` |
| kamar_id | foreignId | FK ke kamar, `restrictOnDelete` |
| timestamps | | |

**teknisi**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| user_id | foreignId | unik, FK ke users, `cascadeOnDelete` |
| keahlian | string(100) | contoh `AC / HVAC` |
| status_teknisi | enum('Aktif','Nonaktif') | bawaan `Aktif` |
| timestamps | | |

KEPUTUSAN: nomor HP teknisi dan penghuni disimpan di `users.no_hp` (bukan di tabel teknisi/penghuni).

**laporan**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| kode_laporan | string(20) | unik, format `KC-001` (lihat 6.1) |
| penghuni_id | foreignId | FK ke penghuni |
| kategori_id | foreignId | FK ke kategori |
| kamar_id | foreignId | FK ke kamar |
| judul | string(150) | wajib |
| deskripsi | text | wajib |
| area_fasilitas | string(100) | boleh kosong, contoh `Kamar mandi atau area umum` |
| foto | string(255) | boleh kosong, path foto kerusakan |
| tanggal_laporan | date | otomatis hari ini |
| status | string(30) | salah satu dari 6 status (Bagian 5), bawaan `Menunggu Verifikasi` |
| prioritas | string(10) | boleh kosong; `Darurat`, `Tinggi`, `Sedang`, atau `Rendah` |
| timestamps | | |

**riwayat_status_laporan**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| laporan_id | foreignId | FK ke laporan, `cascadeOnDelete` |
| status | string(30) | status baru |
| tanggal | dateTime | waktu perubahan |
| keterangan | text | boleh kosong; berisi alasan penolakan, catatan, atau teks seperti "Laporan dikirim" |

**penugasan**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| laporan_id | foreignId | **unik**, FK ke laporan, `cascadeOnDelete` |
| teknisi_id | foreignId | FK ke teknisi |
| tanggal | date | jadwal perbaikan |
| jam | time | jam perbaikan |
| catatan | text | catatan admin untuk teknisi, boleh kosong |
| timestamps | | |

**catatan_perbaikan**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| laporan_id | foreignId | **unik**, FK ke laporan, `cascadeOnDelete` |
| teknisi_id | foreignId | FK ke teknisi |
| catatan | text | boleh kosong |
| foto_sebelum | string(255) | boleh kosong |
| foto_sesudah | string(255) | boleh kosong |
| tanggal | dateTime | waktu terakhir diperbarui |
| timestamps | | |

KEPUTUSAN: satu baris per laporan; teknisi memperbarui baris yang sama (updateOrCreate).

**feedback**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| laporan_id | foreignId | **unik**, FK ke laporan, `cascadeOnDelete` |
| rating | unsignedTinyInteger | 1 sampai 5 |
| komentar | text | boleh kosong |
| timestamps | | |

**notifikasi**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigIncrements | PK |
| user_id | foreignId | penerima, FK ke users, `cascadeOnDelete` |
| laporan_id | foreignId | boleh kosong, FK ke laporan, `cascadeOnDelete` |
| pesan | text | isi pesan |
| tanggal | dateTime | waktu dibuat |
| status_baca | boolean | bawaan `false` |

### 4.3 Urutan migration (agar foreign key tidak error)

1. `users` (ubah bawaan) 2. `kamar` 3. `kategori` 4. `penghuni` 5. `teknisi` 6. `laporan` 7. `riwayat_status_laporan` 8. `penugasan` 9. `catatan_perbaikan` 10. `feedback` 11. `notifikasi`.

### 4.4 Data awal (seeder) — wajib, dipakai untuk demo dan pengujian

Password semua akun contoh: `password` (khusus pengembangan; **wajib diganti** bila aplikasi dipublikasikan).

| Role | Nama | E-mail | Data tambahan |
| --- | --- | --- | --- |
| admin | Admin Kos | admin@kos.test | - |
| teknisi | Agus | agus@kos.test | keahlian `Listrik / AC`, Aktif |
| teknisi | Ahmad | ahmad@kos.test | keahlian `Plumbing / Air`, Aktif |
| teknisi | Budi | budi@kos.test | keahlian `Umum`, Nonaktif |
| penghuni | Jian | jian@kos.test | kamar A-101 |
| penghuni | Jova | jova@kos.test | kamar A-102 |
| penghuni | Rizka | rizka@kos.test | kamar B-201 |

Kamar: A-101 (A, lantai 1, Standard, Huni), A-102 (A, 1, Standard, Huni), A-103 (A, 1, Standard, Kosong), B-201 (B, 2, Deluxe, Huni), B-202 (B, 2, Deluxe, Maintenance).

Kategori (7): Listrik, Air, AC, Internet, Kebersihan, Kamar Mandi, Fasilitas Umum.

Laporan contoh (agar dashboard dan analitik tidak kosong; berikan riwayat status yang konsisten): minimal 6 laporan dengan ragam status, termasuk `KC-001` "AC kamar tidak dingin", `KC-002` "Kran bocor", `KC-003` "Lampu mati", lengkap dengan prioritas, penugasan (untuk yang sudah ditugaskan), dan tanggal tersebar di beberapa bulan terakhir (untuk grafik).

---

## 5. STATUS DAN PRIORITAS (KEPUTUSAN, teks persis)

**Enam status laporan:**

| Status | Arti |
| --- | --- |
| `Menunggu Verifikasi` | Awal, saat penghuni mengirim laporan |
| `Ditolak` | Admin menolak (wajib alasan). **Status akhir.** |
| `Diverifikasi` | Admin menyatakan laporan valid |
| `Teknisi Ditugaskan` | Admin sudah memilih teknisi dan jadwal |
| `Sedang Diperbaiki` | Teknisi memulai pekerjaan |
| `Selesai` | Teknisi menandai selesai. **Status akhir.** |

**Empat prioritas:** `Darurat` (korsleting, kebocoran besar, keamanan), `Tinggi` (AC rusak, toilet tidak berfungsi), `Sedang` (lampu mati), `Rendah` (kerusakan kecil). Urutan tingkat: Darurat > Tinggi > Sedang > Rendah. Prioritas boleh kosong sampai admin menentukannya.

---

## 6. ATURAN BISNIS

### 6.1 Kode laporan
Format `KC-` diikuti nomor urut tiga digit, dibuat dari `id` laporan setelah disimpan: `sprintf('KC-%03d', $id)`. Dibuat dan disimpan dalam transaksi yang sama dengan penyimpanan laporan.

### 6.2 Transisi status yang diizinkan

| Dari | Ke | Dilakukan oleh | Syarat |
| --- | --- | --- | --- |
| (baru) | Menunggu Verifikasi | sistem saat penghuni mengirim | - |
| Menunggu Verifikasi | Diverifikasi | admin | - |
| Menunggu Verifikasi | Ditolak | admin | alasan penolakan wajib |
| Diverifikasi | Teknisi Ditugaskan | admin | teknisi aktif, tanggal, dan jam wajib; prioritas sebaiknya sudah ditentukan |
| Teknisi Ditugaskan | Sedang Diperbaiki | teknisi yang ditugaskan | - |
| Sedang Diperbaiki | Selesai | teknisi yang ditugaskan | catatan perbaikan wajib terisi |

- Perubahan di luar tabel ini **ditolak** dengan pesan kesalahan.
- Fitur "Ubah Status Laporan" milik admin hanya boleh memilih status yang valid menurut tabel di atas (tidak boleh melompat, tidak boleh mengubah status akhir).
- Setiap perubahan menulis satu baris `riwayat_status_laporan` (status baru, waktu sekarang, keterangan).

### 6.3 Notifikasi (di dalam website, disimpan di tabel `notifikasi`)

| Kejadian | Penerima | Isi pesan (contoh) |
| --- | --- | --- |
| Laporan ditolak | penghuni pelapor | "Laporan KC-001 ditolak. Alasan: <alasan>" |
| Teknisi ditugaskan | teknisi dan penghuni pelapor | teknisi: "Tugas baru KC-001, jadwal <tanggal> <jam>"; penghuni: "Laporan KC-001 ditugaskan ke <nama teknisi>" |
| Laporan selesai | penghuni pelapor | "Laporan KC-001 telah selesai diperbaiki" |
| Laporan diverifikasi | penghuni pelapor | "Laporan KC-001 telah diverifikasi" |

Tampilan: ikon lonceng di bagian atas halaman dengan jumlah belum dibaca dan daftar pesan terbaru; menekan pesan menandainya dibaca (`status_baca = true`) dan membuka laporan terkait. Notifikasi tidak dikirim lewat e-mail atau kanal lain.

### 6.4 Registrasi penghuni
- Wajib: nama, e-mail (unik), nomor HP, nomor kamar/unit, password (min. 8 karakter), konfirmasi password.
- Nomor kamar harus **ada** di tabel `kamar` dan berstatus `Kosong`. Jika tidak: pesan "Nomor kamar tidak tersedia."
- Sukses: buat `users` (role `penghuni`, password di-hash), buat `penghuni`, ubah `kamar.status_kamar` menjadi `Huni` (satu transaksi), lalu arahkan ke halaman login dengan pesan "Registrasi berhasil. Silakan login."

### 6.5 Login
- E-mail + password. Gagal: tampilkan pesan "Email atau password salah." di atas formulir (bar pesan seperti di desain) dan jangan membedakan e-mail salah atau password salah.
- Sukses: arahkan sesuai role ke dashboard masing-masing (Bagian 8).
- Link "Lupa password?" di desain: **KEPUTUSAN** tampilkan sebagai teks "Lupa password? Hubungi admin." (tanpa fitur reset).
- Teknisi berstatus `Nonaktif` **tidak boleh login** (pesan "Akun tidak aktif. Hubungi admin.").

### 6.6 Hak akses data
- Penghuni hanya melihat dan menyentuh laporan miliknya (`penghuni_id` = penghuni yang login). **Filter ada di query**, bukan hanya di menu. Mengakses laporan orang lain = `403`.
- Teknisi hanya melihat tugas yang ditugaskan kepadanya (`penugasan.teknisi_id`).
- Admin melihat semua.
- Halaman peran lain = `403`.

### 6.7 Feedback
Hanya untuk laporan berstatus `Selesai`, milik penghuni yang login, dan belum punya feedback. Rating 1 sampai 5 wajib; komentar boleh kosong. Jika status bukan Selesai: pesan "Feedback hanya untuk laporan yang sudah selesai."

### 6.8 Penghapusan data (admin)
Selalu dengan dialog konfirmasi (`confirm()` atau modal).
- Hapus penghuni: **ditolak** bila penghuni punya laporan (pesan "Penghuni masih memiliki laporan."). Bila boleh: hapus `penghuni` dan `users`-nya, ubah kamar menjadi `Kosong`.
- Hapus kamar: ditolak bila masih dipakai penghuni atau laporan.
- Hapus kategori: ditolak bila masih dipakai laporan.
- Teknisi: **tidak dihapus**, cukup diubah statusnya menjadi `Nonaktif` (tombol Edit). Teknisi nonaktif tidak muncul di pilihan penugasan.

### 6.9 Unggah foto
- Jenis `jpg`, `jpeg`, `png`; maksimal **2 MB**.
- Simpan dengan nama acak di disk `public`: `laporan/` (foto kerusakan), `perbaikan/` (foto sebelum dan sesudah), `profil/` (foto profil). Path disimpan di database. Tampilkan lewat `storage/...` (butuh `storage:link`).

### 6.10 Pencarian, filter, halaman
- Pencarian laporan: `LIKE` pada `kode_laporan` dan `judul`.
- Semua daftar memakai paginasi 10 baris per halaman dan mempertahankan filter di tautan halaman.
- Daftar laporan diurutkan terbaru lebih dulu. Daftar tugas teknisi memiliki tombol "Urutkan Prioritas" (Darurat, Tinggi, Sedang, Rendah, lalu tanpa prioritas).

---

## 7. HAK AKSES PER PERAN

| Fitur | Penghuni | Admin | Teknisi |
| --- | :-: | :-: | :-: |
| Registrasi | ✓ | | |
| Login, profil, logout | ✓ | ✓ | ✓ |
| Dashboard | ✓ | ✓ | ✓ |
| Buat laporan, unggah foto kerusakan | ✓ | | |
| Lihat laporan sendiri, detail, status, riwayat, cari, filter | ✓ | | |
| Beri feedback | ✓ | | |
| Lihat semua laporan, cari, filter, detail | | ✓ | |
| Verifikasi, tolak, tentukan prioritas, ubah status | | ✓ | |
| Tugaskan teknisi dan jadwalkan perbaikan | | ✓ | |
| Kelola penghuni, kamar, kategori, teknisi | | ✓ | |
| Statistik analitik | | ✓ | |
| Lihat tugas, detail tugas, jadwal | | | ✓ |
| Ubah status Mulai dan Selesai, catatan, foto sebelum dan sesudah | | | ✓ |
| Riwayat tugas | | | ✓ |
| Notifikasi | ✓ | | ✓ |

---

## 8. ROUTE (URL)

Semua route aplikasi memakai route web biasa. Middleware `role:<peran>` adalah middleware buatan sendiri (`CekRole`, alias `role`) yang memeriksa `auth()->user()->role`, dan memberi `abort(403)` bila tidak cocok. Rute di bawah `auth` mewajibkan login; belum login diarahkan ke `/login`.

### 8.1 Publik
| Method | URL | Controller | Nama route | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/` | BerandaController@index | beranda | Landing page |
| GET | `/login` | AuthController@formLogin | login | |
| POST | `/login` | AuthController@login | login.proses | |
| GET | `/registrasi` | AuthController@formRegistrasi | registrasi | |
| POST | `/registrasi` | AuthController@registrasi | registrasi.proses | |
| POST | `/logout` | AuthController@logout | logout | middleware `auth` |

Setelah login, `/dashboard` mengarahkan ke dashboard sesuai role.

### 8.2 Penghuni (prefix `/penghuni`, middleware `auth`, `role:penghuni`)
| Method | URL | Controller@method | Fungsi |
| --- | --- | --- | --- |
| GET | `/penghuni/dashboard` | DashboardController@penghuni | Ringkasan |
| GET | `/penghuni/laporan/buat` | LaporanController@buat | Formulir |
| POST | `/penghuni/laporan` | LaporanController@simpan | Simpan laporan |
| GET | `/penghuni/laporan` | LaporanController@indexPenghuni | Laporan Saya |
| GET | `/penghuni/laporan/{laporan}` | LaporanController@showPenghuni | Detail + timeline |
| GET | `/penghuni/riwayat` | LaporanController@riwayatPenghuni | Riwayat |
| POST | `/penghuni/laporan/{laporan}/feedback` | FeedbackController@simpan | Simpan feedback |
| GET/POST | `/penghuni/profil` | ProfilController@... | Lihat dan ubah profil |

### 8.3 Admin (prefix `/admin`, middleware `auth`, `role:admin`)
| Method | URL | Controller@method | Fungsi |
| --- | --- | --- | --- |
| GET | `/admin/dashboard` | DashboardController@admin | Ringkasan |
| GET | `/admin/analitik` | AnalitikController@index | Statistik |
| resource | `/admin/penghuni` | PenghuniController | index, create, store, edit, update, destroy; plus GET `/admin/penghuni/{id}/kamar` untuk melihat kamar penghuni |
| resource | `/admin/kamar` | KamarController | CRUD |
| resource | `/admin/kategori` | KategoriController | CRUD (tanpa halaman show) |
| resource | `/admin/teknisi` | TeknisiController | index, create, store, edit, update (tanpa destroy) |
| GET | `/admin/laporan` | LaporanController@indexAdmin | Laporan Masuk (cari + filter) |
| GET | `/admin/laporan/{laporan}` | LaporanController@showAdmin | Detail laporan |
| POST | `/admin/laporan/{laporan}/verifikasi` | LaporanController@verifikasi | |
| POST | `/admin/laporan/{laporan}/tolak` | LaporanController@tolak | butuh `alasan` |
| POST | `/admin/laporan/{laporan}/prioritas` | LaporanController@prioritas | |
| POST | `/admin/laporan/{laporan}/status` | LaporanController@ubahStatus | ubah status valid |
| POST | `/admin/laporan/{laporan}/tugaskan` | LaporanController@tugaskan | teknisi, tanggal, jam, catatan |
| GET/POST | `/admin/profil` | ProfilController@... | Profil admin |

### 8.4 Teknisi (prefix `/teknisi`, middleware `auth`, `role:teknisi`)
| Method | URL | Controller@method | Fungsi |
| --- | --- | --- | --- |
| GET | `/teknisi/dashboard` | DashboardController@teknisi | Ringkasan |
| GET | `/teknisi/tugas` | PerbaikanController@index | Tugas Saya (filter, cari, urut prioritas) |
| GET | `/teknisi/tugas/{laporan}` | PerbaikanController@show | Detail tugas + jadwal |
| POST | `/teknisi/tugas/{laporan}/mulai` | PerbaikanController@mulai | Status ke Sedang Diperbaiki |
| GET | `/teknisi/tugas/{laporan}/pekerjaan` | PerbaikanController@pekerjaan | Halaman Pekerjaan |
| POST | `/teknisi/tugas/{laporan}/catatan` | PerbaikanController@simpanCatatan | Simpan catatan + foto |
| POST | `/teknisi/tugas/{laporan}/selesai` | PerbaikanController@selesai | Tandai selesai |
| GET | `/teknisi/riwayat` | PerbaikanController@riwayat | Riwayat tugas |
| GET/POST | `/teknisi/profil` | ProfilController@... | Profil teknisi |

### 8.5 Notifikasi (semua peran yang login)
`POST /notifikasi/{id}/baca` menandai dibaca lalu mengarahkan ke laporan terkait (sesuai role pemilik).

---

## 9. ALUR INTI (PRIORITAS TERTINGGI)

Alur ini harus berjalan penuh sebelum fitur pelengkap dibuat:

1. **Penghuni** membuat laporan → status `Menunggu Verifikasi`, kode `KC-xxx`, satu baris riwayat.
2. **Admin** membuka Laporan Masuk dan detail, lalu **Verifikasi** (→ `Diverifikasi`) atau **Tolak** + alasan (→ `Ditolak`, notifikasi ke penghuni).
3. **Admin** menentukan **prioritas**, memilih **teknisi + tanggal + jam + catatan**, menekan Tugaskan (→ `Teknisi Ditugaskan`, notifikasi).
4. **Teknisi** melihat tugas, menekan **Mulai** (→ `Sedang Diperbaiki`), mengisi **catatan**, mengunggah **foto sebelum dan sesudah**, menekan **Tandai Sebagai Selesai** (→ `Selesai`, notifikasi ke penghuni).
5. **Penghuni** melihat status `Selesai` pada **timeline**, lalu memberi **feedback**.

---

## 10. DESAIN ANTARMUKA (UI)

Acuan visual: 25 gambar rancangan UI kelompok. Berikut spesifikasi tertulisnya.

### 10.1 Token desain

| Elemen | Nilai (perkiraan dari gambar; boleh disetel halus) |
| --- | --- |
| Latar halaman | krem `#F5E9D9` |
| Latar kartu | krem muda `#FDF6EE`, border 1px cokelat muda `#D9C3A5`, radius 10px |
| Sidebar | cokelat tua `#6F4F38`, teks krem/putih |
| Item sidebar aktif | latar oranye `#D98A3A` |
| Tombol utama | latar oranye `#D98A3A`, teks putih, radius 8px |
| Tombol sekunder | latar putih/krem, border cokelat, teks cokelat |
| Header tabel | cokelat sedang `#8B6A4E`, teks putih |
| Baris tabel | krem muda, pemisah garis tipis |
| Tombol/lencana aksen | tan `#ECB66E` |
| Teks judul | cokelat tua `#4A3426` |
| Font | `Inter`; cadangan `system-ui, sans-serif` (font lokal bila offline) |

**Lencana status (badge kecil, sudut membulat):**

| Status | Warna usulan |
| --- | --- |
| Menunggu Verifikasi | oranye muda `#ECB66E`, teks cokelat tua |
| Diverifikasi | tan `#E3C79A` |
| Teknisi Ditugaskan | tan `#ECB66E` |
| Sedang Diperbaiki | oranye `#D98A3A`, teks putih |
| Selesai | cokelat tua `#6F4F38`, teks putih |
| Ditolak | merah bata `#B8572B`, teks putih |

**Lencana prioritas:** Darurat = merah bata `#B8572B` (teks putih), Tinggi = oranye `#D98A3A`, Sedang = tan `#ECB66E`, Rendah = abu hangat `#BFB3A3`.

### 10.2 Kerangka halaman

- **Halaman tanpa sidebar** (landing, login, registrasi): latar krem, konten di tengah.
- **Halaman dengan sidebar** (semua dashboard dan halaman dalam): sidebar kiri tetap, lebar sekitar 220px; area isi di kanan dengan judul halaman (`h1`) dan kartu.
- Sidebar: bagian atas berisi teks merek **"KOS Sistem Laporan"**; di bawahnya daftar menu; di dasar sidebar tampil **peran dan nama pengguna** yang login.
- **Layout Blade tunggal** `resources/views/layouts/app.blade.php` untuk halaman bersidebar, dan `layouts/tamu.blade.php` untuk halaman tanpa sidebar. Menu dipisah per peran dalam partial (`partials/sidebar-penghuni`, `-admin`, `-teknisi`).
- Bagian atas isi (di kanan): lonceng notifikasi (Bagian 6.3).
- Pesan sukses dan gagal: bar di atas konten (`session('sukses')`, `$errors`), hijau-krem atau merah bata sesuai jenis.
- Responsif: pada layar kecil (di bawah 768px), sidebar menjadi menu yang dapat dibuka/ditutup. Tabel yang lebar dapat di-scroll horizontal.

### 10.3 Menu sidebar per peran

- **Penghuni:** Dashboard, Buat Laporan, Laporan Saya, Riwayat, Profil, Logout.
- **Admin:** Dashboard, Penghuni, Kamar, Kategori, Laporan, Teknisi, Analitik, Logout. (Profil admin diakses lewat nama pengguna di dasar sidebar.)
- **Teknisi:** Dashboard, Tugas Saya, Riwayat, Profil, Logout.

KEPUTUSAN (penyimpangan kecil dari gambar): menu "Detail Laporan" dan "Detail Tugas" yang ada di sidebar pada desain **tidak dibuat sebagai menu**, karena halaman detail butuh laporan tertentu. Detail dibuka dari baris tabel (tautan "Detail" atau "Lihat Detail"). Logout membuka dialog konfirmasi (10.4, halaman 25).

### 10.4 Spesifikasi per halaman

Format: **nama halaman**, URL, view, lalu isi.

**1. Landing page** (`/`, `beranda.blade.php`)
- Bar atas: merek "KOS Sistem Laporan" di kiri; tautan "Home", "Tentang", "Cara kerja", "Kontak" (menggulir ke bagian halaman) dan tombol "Login" di kanan.
- Hero: judul besar **"Laporkan kerusakan tanpa ribet."**, teks pendek "Laporkan masalah fasilitas kos dan pantau proses perbaikannya dalam satu website."; tombol oranye **"Buat Laporan"** (ke `/registrasi`) dan tombol outline **"Login"** (ke `/login`). Di kanan: blok ilustrasi tan berisi teks "Ilustrasi Fasilitas: AC / Air / Listrik / Foto Kerusakan" (boleh ganti gambar).
- Baris empat kartu angka: **Laporan** (total), **Selesai**, **Diproses** (status Teknisi Ditugaskan atau Sedang Diperbaiki), **Fasilitas** (jumlah kategori). Angka diambil dari database.
- Bagian **"Cara kerja"**: empat kartu bernomor: 1 "Buat laporan", 2 "Admin memverifikasi", 3 "Teknisi memperbaiki", 4 "Laporan selesai".
- Bagian Tentang dan Kontak berisi teks pendek statis.

**2. Login** (`/login`, `auth/login.blade.php`)
- Kartu di tengah: merek kecil "KOS Sistem Laporan", judul **"Masuk ke Sistem"**.
- Bar pesan kesalahan (oranye) di atas isian saat gagal login.
- Isian: **Email**, **Password**; tombol cokelat lebar **"Login"**.
- Tautan di bawah: "Lupa password?" (kiri, hanya teks, lihat 6.5) dan "Daftar penghuni" (kanan, ke `/registrasi`).

**3. Registrasi penghuni** (`/registrasi`)
- Kartu di tengah: label "Registrasi", judul **"Buat Akun Penghuni"**, teks "Isi data dengan benar untuk membuat akun."
- Isian berurutan: **Nama**, **Email**, **Nomor HP** dan **Nomor kamar/unit** (dua kolom sebaris), **Password**, **Konfirmasi password**.
- Tombol oranye **"Daftar"**. Bawah: "Sudah punya akun? Login".
- Pesan kesalahan per isian ditampilkan di bawah isian.

**4. Dashboard penghuni** (`/penghuni/dashboard`)
- Judul **"Halo, <nama>"**.
- Empat kartu angka: **Semua laporan**, **Menunggu verifikasi**, **Sedang diproses / Perbaikan** (Diverifikasi, Teknisi Ditugaskan, Sedang Diperbaiki), **Selesai**.
- **"Laporan terbaru"**: tabel kolom Kode, Masalah (judul), Status (lencana); 5 baris terbaru, tiap baris menaut ke detail.

**5. Buat laporan kerusakan** (`/penghuni/laporan/buat`)
- Judul "Buat Laporan Kerusakan"; satu kartu formulir.
- Isian: **Kategori** (dropdown dari tabel kategori), **Nomor kamar/unit**, **Gedung**, **Lantai** (tiga isian sebaris; **KEPUTUSAN:** diisi otomatis dari kamar penghuni dan hanya-baca), **Area fasilitas** (teks bebas, contoh "Kamar mandi atau area umum"), **Judul laporan**, **Deskripsi** (textarea), **Foto kerusakan** (kotak putus-putus "+ Unggah foto (opsional)" dengan pratinjau setelah dipilih).
- Tombol oranye lebar **"Kirim Laporan"**.
- Setelah sukses: arahkan ke detail laporan baru dengan pesan "Laporan berhasil dikirim. Kode laporan: KC-xxx."

**6. Laporan saya** (`/penghuni/laporan`)
- Judul "Laporan Saya"; tombol oranye **"+ Buat Laporan"** di kanan atas.
- Baris filter: kolom pencarian "Cari kode / masalah", dropdown **Status** (Semua + enam status), dropdown **Kategori** (Semua + kategori).
- Tabel: Kode, Masalah, Tanggal, Status (lencana), Aksi (tautan "Detail"). Paginasi.

**7. Detail laporan penghuni** (`/penghuni/laporan/{id}`)
- Judul **"Detail Laporan KC-001"** dengan lencana status di kanan atas.
- Kartu info: Judul, Kategori, Lokasi (kamar - gedung - lantai - area), Tanggal, Deskripsi; di bawahnya foto kerusakan (atau placeholder "Foto kerusakan").
- Kartu **timeline** bertitik, urut waktu dari `riwayat_status_laporan`: "Laporan dikirim", "Diverifikasi", "Teknisi ditugaskan", "Sedang diperbaiki", "Selesai" (atau "Ditolak" beserta alasan). Tahap yang belum terjadi tampil pudar.
- Jika `Selesai` dan belum ada feedback: tombol oranye **"Beri Feedback"** membuka modal (halaman 8). Jika sudah ada feedback: tampilkan rating bintang dan komentar.
- Bila laporan sudah ditugaskan: tampilkan nama teknisi dan jadwal.

**8. Modal feedback** (di halaman 7)
- Kartu modal: judul **"Feedback Laporan KC-001"**, teks "Seberapa puas perbaikannya?", lima bintang yang bisa dipilih, kotak **Komentar** ("Tulis komentar..."), tombol oranye **"Kirim Feedback"**. Sukses: pesan "Feedback berhasil disimpan."

**9. Riwayat penghuni** (`/penghuni/riwayat`)
- Judul "Riwayat Laporan". Filter: kolom pencarian "Cari laporan", dropdown **Kategori**, dropdown **Status**, **pilih tanggal**.
- Tabel: Kode, Masalah, Kategori, Tanggal, Status. Paginasi bernomor di bawah tabel.
- KEPUTUSAN: halaman ini dan "Laporan Saya" memakai query dan komponen daftar yang sama (boleh berbagi partial); bedanya hanya kolom dan filter seperti di atas.

**10. Profil penghuni** (`/penghuni/profil`)
- Judul "Profil Pengguna"; satu kartu: lingkaran foto profil "Foto profil / Ubah foto".
- Isian: **Nama**, **Email** (hanya-baca), **Nomor HP**, **Password** (kosongkan bila tidak diubah; bila diisi, minta konfirmasi password baru).
- Tombol oranye **"Simpan Perubahan"**. Sukses: "Profil berhasil diperbarui."

**11. Dashboard admin** (`/admin/dashboard`)
- Judul "Dashboard Admin".
- Enam kartu angka (dua baris tiga): **Total Penghuni**, **Total Kamar**, **Laporan Masuk** (total laporan), **Sedang Diperbaiki**, **Selesai**, **Menunggu** (Menunggu Verifikasi).
- Kartu **"Ringkasan Status Laporan"**: kotak sebaris **Menunggu**, **Diverifikasi**, **Ditugaskan**, **Diperbaiki**, **Selesai** (kotak Selesai disorot tan). Tambahkan **Ditolak** sebagai kotak keenam.

**12. Data penghuni** (`/admin/penghuni`)
- Judul "Data Penghuni"; tombol oranye **"+ Tambah Penghuni"**; kolom pencarian "Cari penghuni".
- Tabel: Nama, Email, No. HP, Kamar, Aksi (**Edit**, **Hapus** sebagai tautan oranye). Tautan pada nama atau kamar membuka informasi kamar penghuni.
- Formulir tambah dan edit (halaman terpisah, gaya kartu seperti halaman buat laporan): Nama, Email, No. HP, Kamar (dropdown kamar `Kosong`, plus kamar penghuni saat ini pada edit), Password (wajib saat tambah, opsional saat edit).
- Hapus: konfirmasi, aturan di 6.8.
- **Lihat kamar penghuni**: halaman atau modal kecil berisi nomor kamar, gedung, lantai, tipe, status.

**13. Kamar / Unit** (`/admin/kamar`)
- Judul "Kamar / Unit"; tombol **"+ Tambah Kamar"**.
- Tabel: Nomor, Gedung, Lantai, Tipe, Status (lencana: Huni, Kosong, Maintenance), Penghuni (nama atau "-"), Aksi (Edit, Hapus).
- Formulir: Nomor kamar, Gedung, Lantai, Tipe, Status.

**14. Kategori kerusakan** (`/admin/kategori`)
- Judul "Kategori Kerusakan"; tombol **"+ Tambah"**.
- Daftar dalam satu kartu: nama kategori di kiri, tautan **Edit** dan **Hapus** di kanan, satu baris per kategori. Tambah/edit lewat modal kecil atau halaman sederhana berisi satu isian Nama kategori.

**15. Laporan masuk (admin)** (`/admin/laporan`)
- Judul "Laporan Masuk".
- Kartu filter dengan enam isian (dua baris tiga): **Pencarian** (kata kunci), **Status**, **Kategori**, **Prioritas**, **Teknisi**, **Tanggal**; plus **Lokasi** (gedung/kamar). Tombol terapkan dan reset.
- Tabel: Kode, Masalah, Prioritas (lencana), Status (lencana), Aksi (tautan "Detail"). Paginasi.
- KEPUTUSAN (penyimpangan kecil): tombol massal "Verifikasi / Tolak / Prioritas" di bawah tabel pada gambar **tidak dibuat**. Semua keputusan dilakukan per laporan di halaman detail (nomor 16).

**16. Detail laporan admin** (`/admin/laporan/{id}`)
- Judul **"KC-001 - AC kamar tidak dingin"** dengan lencana status di kanan atas.
- Kartu info: Pelapor, Lokasi, Kategori, Deskripsi, foto kerusakan, serta timeline riwayat status.
- Kartu **"Keputusan Admin"**: dropdown **Prioritas** (Darurat, Tinggi, Sedang, Rendah) dengan tombol simpan prioritas; dropdown **Status** berisi status valid berikutnya; tombol oranye **"Verifikasi"** dan tombol outline **"Tolak"** (Tolak membuka isian wajib **Alasan penolakan**). Tombol hanya aktif bila transisinya valid.
- Kartu **"Penugasan Teknisi"** (aktif hanya saat status `Diverifikasi`, atau menampilkan data penugasan bila sudah ditugaskan): **Teknisi** (dropdown teknisi `Aktif`), **Tanggal**, **Jam**, **Catatan** (textarea, contoh "Periksa unit AC kamar A-101"), tombol oranye **"Tugaskan"**.
- Bila sudah ada catatan perbaikan: tampilkan catatan, foto sebelum, dan foto sesudah.
- Bila ada feedback: tampilkan rating dan komentar.

**17. Data teknisi** (`/admin/teknisi`)
- Judul "Data Teknisi"; tombol **"+ Tambah"**.
- Tabel: Nama, Keahlian, No. HP, Status (lencana Aktif atau Nonaktif), Aksi (**Edit**).
- Formulir: Nama, Email, No. HP, Keahlian, Status, Password (wajib saat tambah). Menambah teknisi membuat baris `users` (role `teknisi`) dan `teknisi` sekaligus dalam satu transaksi.

**18. Laporan dan analitik** (`/admin/analitik`)
- Judul "Laporan dan Analitik".
- Empat kartu: **Laporan / bulan** (jumlah laporan bulan ini), **Rata-rata selesai** (hari, lihat rumus), **Teknisi terbanyak** (nama), **Kategori terbanyak** (nama).
- Kartu **"Grafik jumlah laporan per bulan"**: grafik batang (Chart.js), 6 bulan terakhir.
- Tambahan kecil di bawah: tabel ringkas jumlah laporan **per status**, **per prioritas**, dan **per kategori**.
- Rumus: **rata-rata selesai** = rata-rata selisih hari antara `laporan.tanggal_laporan` dan waktu baris riwayat berstatus `Selesai`, hanya untuk laporan Selesai. **Teknisi terbanyak** = teknisi dengan penugasan terbanyak. **Kategori terbanyak** = kategori dengan laporan terbanyak.

**19. Dashboard teknisi** (`/teknisi/dashboard`)
- Judul "Dashboard Teknisi".
- Tiga kartu: **Tugas Baru** (status Teknisi Ditugaskan), **Sedang Dikerjakan** (Sedang Diperbaiki), **Selesai**.
- **"Tugas terbaru"**: tabel Kode, Masalah, Prioritas (lencana), Jadwal (tanggal dan jam).

**20. Tugas saya** (`/teknisi/tugas`)
- Judul "Tugas Saya"; tiga kartu angka seperti dashboard.
- Pil filter (satu aktif): **Semua**, **Tugas Baru**, **Sedang Dikerjakan**, **Selesai**.
- Kolom pencarian "Cari kode laporan atau masalah..." dan tombol **"Urutkan Prioritas"**.
- Daftar **kartu tugas**: tiap kartu berisi kode, judul, "Lokasi", "Kategori", "Jadwal", lencana prioritas (misalnya "Prioritas Tinggi") dan lencana status, serta tombol outline **"Lihat Detail"**.

**21. Detail tugas** (`/teknisi/tugas/{id}`)
- Judul **"Detail Tugas KC-001"** dengan lencana status.
- Kartu info (baris label-nilai): Kode laporan, Nama pelapor, Lokasi, Jenis kerusakan, Deskripsi, Prioritas, Jadwal, Catatan admin; foto kerusakan.
- Tombol oranye **"Mulai"** (aktif hanya saat status `Teknisi Ditugaskan`; mengubah status ke `Sedang Diperbaiki` lalu membuka halaman Pekerjaan). Tombol outline kedua mengarah ke halaman Pekerjaan bila sudah dimulai.

**22. Pekerjaan** (`/teknisi/tugas/{id}/pekerjaan`)
- Judul **"Pekerjaan KC-001"**; penanda langkah tiga titik: **Teknisi Ditugaskan** → **Sedang Diperbaiki** → **Selesai**, titik aktif sesuai status.
- Kartu formulir: **Catatan perbaikan** (textarea), dua kotak unggah putus-putus berdampingan **"Foto sebelum perbaikan"** dan **"Foto sesudah perbaikan"** ("+ Upload foto"), tombol simpan catatan, dan tombol oranye lebar **"Tandai Sebagai Selesai"** (hanya aktif bila status `Sedang Diperbaiki` dan catatan terisi).
- Halaman hanya bisa diakses bila laporan ditugaskan ke teknisi yang login dan status `Sedang Diperbaiki` atau `Selesai` (hanya-baca).

**23. Riwayat tugas** (`/teknisi/riwayat`)
- Judul "Riwayat Tugas". Tabel: Kode, Masalah, Tanggal, Status (lencana Selesai). Hanya tugas berstatus `Selesai` milik teknisi.

**24. Profil teknisi dan admin** (`/teknisi/profil`, `/admin/profil`)
- Judul "Profil Teknisi" (atau "Profil Admin") dengan lencana "Aktif".
- Kartu kepala: lingkaran inisial atau foto, nama, teks "Teknisi • Keahlian: <keahlian>", tombol **"Ubah Foto Profil"**.
- Kartu **"Data Akun"**: Nama, Email (hanya-baca), Nomor HP, Keahlian (hanya-baca; khusus teknisi), Status Teknisi (hanya-baca; khusus teknisi).
- Kartu **"Ubah Password"**: Password lama, Password baru, Konfirmasi password baru.
- Tombol: **Batal**, oranye **"Simpan Perubahan"**, dan tombol outline merah **"Logout"**.
- Profil admin memakai tampilan yang sama tanpa baris keahlian/status.

**25. Dialog logout** (semua peran)
- Latar gelap transparan, kartu di tengah: judul **"Keluar dari akun?"**, teks "Sesi login akan berakhir dan Anda kembali ke halaman Login.", tombol **Batal** (outline) dan **Logout** (oranye). Konfirmasi menjalankan `POST /logout`, lalu mengarahkan ke `/login`.

### 10.5 Halaman galat
Halaman `403` ("Anda tidak berhak mengakses halaman ini.") dan `404` ("Halaman tidak ditemukan.") sederhana, memakai tema yang sama, dengan tautan kembali ke dashboard atau beranda.

---

## 11. VALIDASI FORMULIR

| Formulir | Aturan |
| --- | --- |
| Registrasi | nama wajib maks 100; email wajib, format valid, unik di `users`; no_hp wajib, hanya angka, 9 sampai 15 digit; nomor kamar wajib dan ada dan berstatus `Kosong`; password wajib min 8 dan sama dengan konfirmasi |
| Login | email dan password wajib |
| Buat laporan | kategori wajib dan ada; judul wajib maks 150; deskripsi wajib min 10 karakter; area_fasilitas maks 100; foto jpg/jpeg/png maks 2 MB |
| Tolak laporan | alasan wajib min 5 karakter |
| Prioritas | salah satu dari Darurat, Tinggi, Sedang, Rendah |
| Tugaskan | teknisi_id wajib, ada, dan `Aktif`; tanggal wajib, format tanggal, tidak boleh sebelum hari ini; jam wajib; catatan maks 500 |
| Catatan perbaikan | catatan wajib saat tandai selesai; foto sebelum dan sesudah jpg/jpeg/png maks 2 MB |
| Feedback | rating wajib integer 1 sampai 5; komentar maks 500 |
| Penghuni (admin) | seperti registrasi; password opsional saat edit |
| Kamar | nomor_kamar wajib, unik; gedung wajib; lantai wajib angka; tipe wajib; status salah satu dari tiga nilai |
| Kategori | nama wajib, unik, maks 60 |
| Teknisi (admin) | nama, email unik, no_hp, keahlian wajib; status Aktif atau Nonaktif; password wajib saat tambah |
| Profil | nama wajib; no_hp valid; password baru opsional min 8 dengan konfirmasi; password lama wajib bila password baru diisi |

Pesan kesalahan dalam Bahasa Indonesia (atur `lang/id` atau pesan kustom). Nilai isian dipertahankan setelah gagal validasi (`old()`).

---

## 12. KEAMANAN

1. Password disimpan dengan hash Laravel (`Hash::make`); jangan pernah menyimpan teks asli.
2. Semua formulir POST memakai `@csrf`.
3. Hanya memakai Eloquent atau query builder berparameter; jangan menyusun SQL dari input.
4. Output di Blade memakai `{{ }}` (otomatis di-escape); jangan memakai `{!! !!}` untuk data pengguna.
5. Pembatasan peran lewat middleware `CekRole`, dan kepemilikan data lewat filter query (Bagian 6.6). Uji bahwa mengganti ID di URL tidak membuka data orang lain.
6. Unggahan divalidasi jenis dan ukurannya; nama file diacak; simpan di disk `public`, bukan di folder kode.
7. Regenerasi sesi saat login dan hapus sesi saat logout.
8. `.env` tidak masuk Git. `APP_DEBUG=false` bila dipublikasikan.

---

## 13. PENGUJIAN (KRITERIA PENERIMAAN)

Seluruh skenario berikut harus lulus. Tulis sebagai **Laravel Feature Test** bila memungkinkan, dan tetap sediakan langkah uji manual.

| Kode | Fitur | Skenario | Hasil yang diharapkan |
| --- | --- | --- | --- |
| TC-01 | Registrasi | Data lengkap dan valid | Akun dan data penghuni tersimpan; kamar jadi `Huni`; pesan berhasil |
| TC-02 | Registrasi | E-mail sudah terdaftar | Ditolak dengan pesan kesalahan |
| TC-03 | Login | E-mail dan password benar | Dashboard sesuai role |
| TC-04 | Login | Password salah | Pesan "Email atau password salah." |
| TC-05 | Buat laporan | Semua isian valid + foto | Laporan tersimpan, kode `KC-xxx`, status `Menunggu Verifikasi`, satu baris riwayat |
| TC-06 | Buat laporan | Isian wajib kosong | Tidak tersimpan, pesan kesalahan |
| TC-07 | Verifikasi | Admin memverifikasi | Status `Diverifikasi`, riwayat tercatat |
| TC-08 | Penolakan | Admin menolak dengan alasan | Status `Ditolak`, riwayat berisi alasan, penghuni menerima notifikasi |
| TC-09 | Penugasan | Admin memilih teknisi, tanggal, jam, catatan | Penugasan tersimpan, status `Teknisi Ditugaskan`, notifikasi dibuat |
| TC-10 | Status perbaikan | Teknisi menekan Mulai | Status `Sedang Diperbaiki` |
| TC-11 | Catatan perbaikan | Teknisi mengisi catatan dan unggah foto | Catatan dan foto tersimpan dan tampil |
| TC-12 | Selesai | Teknisi menandai selesai | Status `Selesai`, penghuni menerima notifikasi |
| TC-13 | Feedback | Penghuni memberi rating pada laporan Selesai | Feedback tersimpan |
| TC-14 | Feedback | Pada laporan belum selesai | Ditolak dengan pesan |
| TC-15 | Cari dan filter | Cari kata kunci dan filter status | Hanya laporan yang sesuai |
| TC-16 | Logout | Logout dan konfirmasi | Sesi dihapus, ke `/login` |

Uji tambahan wajib: penghuni membuka URL admin (hasil `403`); penghuni membuka laporan penghuni lain (`403`); teknisi membuka tugas teknisi lain (`403`); transisi status yang tidak valid ditolak; unggah file bukan gambar ditolak; teknisi `Nonaktif` tidak bisa login dan tidak muncul di pilihan penugasan.

---

## 14. URUTAN PENGERJAAN (TAHAP UNTUK AI)

Kerjakan **berurutan**. Setiap tahap selesai bila kriteria selesainya terpenuhi dan pengguna sudah mencobanya.

| Tahap | Pekerjaan | Selesai bila |
| --- | --- | --- |
| 0 | Persiapan proyek: Laravel, `.env`, koneksi `kos_lapor`, zona waktu dan bahasa, README, `.gitignore`, struktur folder, penghapusan `@vite` | `php artisan serve` menampilkan halaman awal tanpa error |
| 1 | Database: 11 migration, model (dengan `$table`), relasi, konstanta status, seeder (Bagian 4.4) | `php artisan migrate:fresh --seed` sukses; 11 tabel dan data contoh terlihat di phpMyAdmin |
| 2 | Kerangka tampilan: `app.css` (token Bagian 10.1), layout bersidebar dan tanpa sidebar, partial menu per peran, pesan, halaman galat | Layout tampil sesuai tema dengan data contoh |
| 3 | Halaman tanpa sidebar: landing, login, registrasi (hanya tampilan, lalu fungsi) | Tampilan sesuai desain |
| 4 | Autentikasi: registrasi, login, logout + dialog, middleware `CekRole`, pengalihan ke dashboard per role | Tiga akun contoh login ke dashboard masing-masing; penghuni ditolak (`403`) di halaman admin |
| 5 | Alur inti (Bagian 9): buat laporan, daftar dan detail (admin dan penghuni), verifikasi/tolak, prioritas, penugasan, halaman teknisi, mulai, catatan dan foto, selesai, timeline | Satu laporan berjalan penuh dari penghuni sampai `Selesai` tanpa mengubah database manual |
| 6 | Pelengkap laporan: notifikasi, feedback, riwayat, pencarian dan filter, riwayat tugas | TC-08, TC-13, TC-14, TC-15 lulus |
| 7 | Data master admin: kategori, kamar, teknisi, penghuni (CRUD + aturan hapus) | Teknisi baru bisa login dan muncul di pilihan penugasan |
| 8 | Dashboard (tiga peran), analitik + grafik, profil (tiga peran) | Angka dashboard cocok dengan isi database; grafik tampil |
| 9 | Poles: kesesuaian tampilan dengan Bagian 10, responsif, pesan jelas | Semua halaman bisa dibuka tanpa error dan konsisten |
| 10 | Pengujian: seluruh TC-01 sampai TC-16 + uji tambahan; perbaikan bug | Semua skenario lulus |
| 11 | Dokumentasi: README (cara instal, akun contoh, cara menjalankan) dan daftar fitur yang selesai | README bisa diikuti anggota lain dari nol |

Jika waktu pengguna terbatas, **Tahap 0 sampai 5 wajib selesai**; Tahap 6 sampai 8 dikerjakan sesuai waktu.

### Struktur folder yang diharapkan

```
app/Http/Controllers/        (controller Bagian 3)
app/Http/Middleware/CekRole.php
app/Models/                  (User, Kamar, Kategori, Penghuni, Teknisi, Laporan,
                              RiwayatStatusLaporan, Penugasan, CatatanPerbaikan,
                              Feedback, Notifikasi)
app/Support/StatusLaporan.php   (konstanta status dan prioritas)
database/migrations/         (11 migration, urutan 4.3)
database/seeders/            (DatabaseSeeder + seeder per tabel)
resources/views/layouts/     (app.blade.php, tamu.blade.php)
resources/views/partials/    (sidebar-*, lencana, pesan, notifikasi)
resources/views/auth/        (login, registrasi)
resources/views/penghuni/    (dashboard, buat-laporan, laporan, detail-laporan, riwayat, profil)
resources/views/admin/       (dashboard, penghuni/, kamar/, kategori/, teknisi/, laporan, detail-laporan, analitik, profil)
resources/views/teknisi/     (dashboard, tugas, detail-tugas, pekerjaan, riwayat, profil)
resources/views/errors/      (403, 404)
public/css/app.css
public/vendor/               (bootstrap, chartjs)
routes/web.php
```

---

## 15. DI LUAR CAKUPAN (JANGAN DIBUAT)

- REST API, Sanctum, atau frontend terpisah (React/Vue).
- Pengiriman e-mail, WhatsApp, SMS, atau notifikasi push.
- Reset password dan verifikasi e-mail.
- Pembayaran sewa atau pengelolaan keuangan kos.
- Aplikasi seluler.
- Penentuan prioritas atau SLA otomatis, rekomendasi teknisi otomatis.
- Pengunggahan banyak foto per laporan (hanya satu foto kerusakan, satu foto sebelum, satu foto sesudah).
- Multi-bahasa (hanya Bahasa Indonesia).
- Tombol aksi massal pada daftar laporan admin.

---

## 16. CATATAN PENYIMPANGAN DARI DOKUMEN DESAIN (UNTUK DIPERHATIKAN)

1. Menu sidebar "Detail Laporan" dan "Detail Tugas" tidak dibuat sebagai menu (10.3).
2. Tombol massal "Verifikasi / Tolak / Prioritas" di Laporan Masuk tidak dibuat (halaman 15).
3. "Lupa password?" hanya teks (6.5).
4. Nomor HP disimpan di `users`, bukan di tabel `teknisi` (4.2).
5. ERD memuat salah ketik penamaan (`id_penguhuni`, `RWAYAT_STATUS_LAPORAN`); implementasi memakai nama yang benar sesuai Bagian 3 dan 4.
6. Diagram manajemen kamar/unit tidak ada di kumpulan activity diagram; fitur ini mengikuti Halaman 13 dan Bagian 6.8.
7. Teknisi berstatus `Nonaktif` tidak ada di desain, tetapi dibutuhkan agar teknisi tidak dihapus (6.8).

Bila pengguna ingin mengubah salah satu penyimpangan di atas, ikuti permintaan pengguna.
