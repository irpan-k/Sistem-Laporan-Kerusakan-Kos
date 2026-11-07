<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\Kamar;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penghuni;
use App\Models\Teknisi;
use App\Models\User;
use App\Support\StatusLaporan;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KriteriaPenerimaanTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected User $adminUser;
    protected User $penghuniUser;
    protected User $penghuniLainUser;
    protected Penghuni $penghuni;
    protected Penghuni $penghuniLain;
    protected User $teknisiUser;
    protected Teknisi $teknisi;
    protected User $teknisiLainUser;
    protected Teknisi $teknisiLain;
    protected User $teknisiNonaktifUser;
    protected Teknisi $teknisiNonaktif;
    protected Kategori $kategoriAir;
    protected Kategori $kategoriListrik;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->adminUser = User::where('email', 'admin@kos.test')->first();
        $this->penghuniUser = User::where('email', 'jian@kos.test')->first();
        $this->penghuni = Penghuni::where('user_id', $this->penghuniUser->id)->first();

        $this->penghuniLainUser = User::where('email', 'jova@kos.test')->first();
        $this->penghuniLain = Penghuni::where('user_id', $this->penghuniLainUser->id)->first();

        $this->teknisiUser = User::where('email', 'agus@kos.test')->first();
        $this->teknisi = Teknisi::where('user_id', $this->teknisiUser->id)->first();

        $this->teknisiLainUser = User::where('email', 'ahmad@kos.test')->first();
        $this->teknisiLain = Teknisi::where('user_id', $this->teknisiLainUser->id)->first();

        $this->teknisiNonaktifUser = User::where('email', 'budi@kos.test')->first();
        $this->teknisiNonaktif = Teknisi::where('user_id', $this->teknisiNonaktifUser->id)->first();

        $this->kategoriAir = Kategori::where('nama_kategori', 'Air')->first();
        $this->kategoriListrik = Kategori::where('nama_kategori', 'Listrik')->first();
    }

    /**
     * TC-01: Registrasi dengan data lengkap dan valid
     * Hasil yang diharapkan: Akun dan data penghuni tersimpan; kamar jadi Huni; pesan berhasil
     */
    public function test_tc_01_registrasi_data_lengkap_dan_valid(): void
    {
        $kamar = Kamar::where('status_kamar', 'Kosong')->first();
        if (! $kamar) {
            $kamar = Kamar::create([
                'nomor_kamar'  => 'A-103',
                'gedung'       => 'A',
                'lantai'       => 1,
                'tipe_kamar'   => 'Standard',
                'status_kamar' => 'Kosong',
            ]);
        }

        $emailBaru = 'penghuni.baru@test.com';

        $response = $this->post('/registrasi', [
            'nama'                  => 'Penghuni Sukses',
            'email'                 => $emailBaru,
            'no_hp'                 => '081234567890',
            'nomor_kamar'           => $kamar->nomor_kamar,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('sukses', 'Registrasi berhasil. Silakan login.');

        $this->assertDatabaseHas('users', [
            'email' => $emailBaru,
            'role'  => 'penghuni',
        ]);

        $this->assertDatabaseHas('kamar', [
            'nomor_kamar'  => $kamar->nomor_kamar,
            'status_kamar' => 'Huni',
        ]);
    }

    /**
     * TC-02: Registrasi dengan e-mail yang sudah terdaftar
     * Hasil yang diharapkan: Ditolak dengan pesan kesalahan
     */
    public function test_tc_02_registrasi_email_sudah_terdaftar(): void
    {
        $kamar = Kamar::where('status_kamar', 'Kosong')->first();

        $response = $this->post('/registrasi', [
            'nama'                  => 'Duplikat Email',
            'email'                 => 'jian@kos.test', // email sudah ada
            'no_hp'                 => '081299998888',
            'nomor_kamar'           => $kamar ? $kamar->nomor_kamar : 'A-103',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * TC-03: Login dengan e-mail dan password benar
     * Hasil yang diharapkan: Masuk ke dashboard sesuai role
     */
    public function test_tc_03_login_email_dan_password_benar(): void
    {
        // 1. Penghuni login -> /penghuni/dashboard
        $resPenghuni = $this->post('/login', [
            'email'    => 'jian@kos.test',
            'password' => 'password',
        ]);
        $resPenghuni->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertRedirect('/penghuni/dashboard');
        $this->get('/penghuni/dashboard')->assertStatus(200);

        $this->post('/logout');

        // 2. Admin login -> /admin/dashboard
        $resAdmin = $this->post('/login', [
            'email'    => 'admin@kos.test',
            'password' => 'password',
        ]);
        $resAdmin->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertStatus(200);

        $this->post('/logout');

        // 3. Teknisi login -> /teknisi/dashboard
        $resTeknisi = $this->post('/login', [
            'email'    => 'agus@kos.test',
            'password' => 'password',
        ]);
        $resTeknisi->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertRedirect('/teknisi/dashboard');
        $this->get('/teknisi/dashboard')->assertStatus(200);
    }

    /**
     * TC-04: Login dengan password salah
     * Hasil yang diharapkan: Pesan "Email atau password salah."
     */
    public function test_tc_04_login_password_salah(): void
    {
        $response = $this->post('/login', [
            'email'    => 'admin@kos.test',
            'password' => 'passwordsalah123',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Email atau password salah.',
        ]);
        $this->assertGuest();
    }

    /**
     * TC-05: Buat laporan dengan semua isian valid + foto
     * Hasil yang diharapkan: Laporan tersimpan, kode KC-xxx, status Menunggu Verifikasi, satu baris riwayat
     */
    public function test_tc_05_buat_laporan_semua_isian_valid_dan_foto(): void
    {
        $foto = UploadedFile::fake()->image('wastafel_rusak.jpg', 600, 400);

        $response = $this->actingAs($this->penghuniUser)->post('/penghuni/laporan', [
            'kategori_id'    => $this->kategoriAir->id,
            'judul'          => 'Kran Wastafel Kamar Bocor Deras',
            'deskripsi'      => 'Air menetes kencang dan tidak bisa ditutup rapat sejak tadi sore.',
            'area_fasilitas' => 'Kamar Mandi',
            'foto'           => $foto,
        ]);

        $laporan = Laporan::where('judul', 'Kran Wastafel Kamar Bocor Deras')->first();
        $this->assertNotNull($laporan);

        $response->assertRedirect(route('penghuni.laporan.show', $laporan->id));
        $this->assertEquals(StatusLaporan::MENUNGGU_VERIFIKASI, $laporan->status);
        $this->assertMatchesRegularExpression('/^KC-\d{3}$/', $laporan->kode_laporan);
        $this->assertNotNull($laporan->foto);
        Storage::disk('public')->assertExists($laporan->foto);

        // Memastikan riwayat status awal tercatat satu baris
        $this->assertCount(1, $laporan->riwayatStatus);
        $this->assertEquals(StatusLaporan::MENUNGGU_VERIFIKASI, $laporan->riwayatStatus->first()->status);
    }

    /**
     * TC-06: Buat laporan saat isian wajib kosong
     * Hasil yang diharapkan: Tidak tersimpan, pesan kesalahan
     */
    public function test_tc_06_buat_laporan_isian_wajib_kosong(): void
    {
        $response = $this->actingAs($this->penghuniUser)->post('/penghuni/laporan', [
            'kategori_id' => '',
            'judul'       => '',
            'deskripsi'   => 'pendek', // minimal 10 karakter
        ]);

        $response->assertSessionHasErrors(['kategori_id', 'judul', 'deskripsi']);
    }

    /**
     * TC-07: Admin memverifikasi laporan
     * Hasil yang diharapkan: Status Diverifikasi, riwayat tercatat
     */
    public function test_tc_07_verifikasi_admin_memverifikasi(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Pipa Saluran Kran Bocor',
            'deskripsi'   => 'Air merembes keluar pipa wastafel kamar mandi.',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/verifikasi");

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        $this->assertEquals(StatusLaporan::DIVERIFIKASI, $laporan->status);

        // Riwayat Diverifikasi tercatat
        $riwayat = $laporan->riwayatStatus->where('status', StatusLaporan::DIVERIFIKASI)->first();
        $this->assertNotNull($riwayat);
    }

    /**
     * TC-08: Admin menolak laporan dengan alasan
     * Hasil yang diharapkan: Status Ditolak, riwayat berisi alasan, penghuni menerima notifikasi
     */
    public function test_tc_08_penolakan_admin_menolak_dengan_alasan(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Minta Ganti Bak Mandi',
            'deskripsi'   => 'Ingin ganti bak mandi yang lebih besar.',
        ]);

        $alasan = 'Bukan kerusakan fasilitas, bak masih layak pakai.';
        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/tolak", [
                'alasan' => $alasan,
            ]);

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        $this->assertEquals(StatusLaporan::DITOLAK, $laporan->status);

        // Riwayat status mencatat alasan penolakan
        $riwayat = $laporan->riwayatStatus->where('status', StatusLaporan::DITOLAK)->first();
        $this->assertNotNull($riwayat);
        $this->assertEquals($alasan, $riwayat->keterangan);

        // Penghuni menerima notifikasi berisi alasan
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
            'pesan'      => "Laporan {$laporan->kode_laporan} ditolak. Alasan: {$alasan}",
        ]);
    }

    /**
     * TC-09: Admin menugaskan teknisi dengan tanggal, jam, dan catatan
     * Hasil yang diharapkan: Penugasan tersimpan, status Teknisi Ditugaskan, notifikasi dibuat
     */
    public function test_tc_09_penugasan_admin_memilih_teknisi_tanggal_jam_catatan(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Kran Kamar Mandi Patah',
            'deskripsi'   => 'Gagang kran patah sehingga air menyembur deras.',
        ]);
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);

        $besok = now()->addDay()->format('Y-m-d');
        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/tugaskan", [
                'teknisi_id' => $this->teknisi->id,
                'tanggal'    => $besok,
                'jam'        => '09:30',
                'catatan'    => 'Bawa pengganti kran baru ukuran standar.',
                'prioritas'  => 'Tinggi',
            ]);

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        $this->assertEquals(StatusLaporan::TEKNISI_DITUGASKAN, $laporan->status);
        $this->assertEquals('Tinggi', $laporan->prioritas);
        $this->assertNotNull($laporan->penugasan);
        $this->assertEquals($this->teknisi->id, $laporan->penugasan->teknisi_id);

        // Notifikasi ke teknisi dan penghuni
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->teknisiUser->id,
            'laporan_id' => $laporan->id,
        ]);
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
        ]);
    }

    /**
     * TC-10: Teknisi menekan Mulai
     * Hasil yang diharapkan: Status berubah menjadi Sedang Diperbaiki
     */
    public function test_tc_10_status_perbaikan_teknisi_menekan_mulai(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Pipa Air Bocor',
            'deskripsi'   => 'Pipa pembuangan air wastafel menetes terus.',
        ]);
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $this->teknisi->id,
            'tanggal'    => now()->toDateString(),
            'jam'        => '10:00:00',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);

        $response = $this->actingAs($this->teknisiUser)
            ->post("/teknisi/tugas/{$laporan->id}/mulai");

        $response->assertRedirect(route('teknisi.tugas.pekerjaan', $laporan->id));
        $laporan->refresh();
        $this->assertEquals(StatusLaporan::SEDANG_DIPERBAIKI, $laporan->status);
    }

    /**
     * TC-11: Teknisi mengisi catatan dan unggah foto
     * Hasil yang diharapkan: Catatan dan foto tersimpan dan tampil
     */
    public function test_tc_11_catatan_perbaikan_teknisi_mengisi_catatan_dan_unggah_foto(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Kran Dapur Rusak',
            'deskripsi'   => 'Kran air dapur tidak bisa mengalir lancar.',
        ]);
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $this->teknisi->id,
            'tanggal'    => now()->toDateString(),
            'jam'        => '10:00:00',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);
        $laporan->ubahStatus(StatusLaporan::SEDANG_DIPERBAIKI);

        $fotoSebelum = UploadedFile::fake()->image('sebelum_perbaikan.jpg', 400, 300);
        $fotoSesudah = UploadedFile::fake()->image('sesudah_perbaikan.jpg', 400, 300);

        $response = $this->actingAs($this->teknisiUser)
            ->post("/teknisi/tugas/{$laporan->id}/catatan", [
                'catatan'      => 'Pipa saluran tersumbat kerak kapur, sudah dibersihkan.',
                'foto_sebelum' => $fotoSebelum,
                'foto_sesudah' => $fotoSesudah,
            ]);

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        $this->assertNotNull($laporan->catatanPerbaikan);
        $this->assertEquals('Pipa saluran tersumbat kerak kapur, sudah dibersihkan.', $laporan->catatanPerbaikan->catatan);
        Storage::disk('public')->assertExists($laporan->catatanPerbaikan->foto_sebelum);
        Storage::disk('public')->assertExists($laporan->catatanPerbaikan->foto_sesudah);

        // Halaman pekerjaan menampilkan catatan
        $resPekerjaan = $this->actingAs($this->teknisiUser)
            ->get("/teknisi/tugas/{$laporan->id}/pekerjaan");
        $resPekerjaan->assertStatus(200);
        $resPekerjaan->assertSee('Pipa saluran tersumbat kerak kapur, sudah dibersihkan.');
    }

    /**
     * TC-12: Teknisi menandai selesai
     * Hasil yang diharapkan: Status Selesai, penghuni menerima notifikasi
     */
    public function test_tc_12_selesai_teknisi_menandai_selesai(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Perbaikan Selesai Kran',
            'deskripsi'   => 'Kran air lepas dari drat dinding.',
        ]);
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $this->teknisi->id,
            'tanggal'    => now()->toDateString(),
            'jam'        => '10:00:00',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);
        $laporan->ubahStatus(StatusLaporan::SEDANG_DIPERBAIKI);

        $response = $this->actingAs($this->teknisiUser)
            ->post("/teknisi/tugas/{$laporan->id}/selesai", [
                'catatan' => 'Drat dinding sudah diganti dengan drat kuningan baru.',
            ]);

        $response->assertRedirect(route('teknisi.tugas.show', $laporan->id));
        $laporan->refresh();
        $this->assertEquals(StatusLaporan::SELESAI, $laporan->status);

        // Notifikasi ke penghuni
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
            'pesan'      => "Laporan {$laporan->kode_laporan} telah selesai diperbaiki",
        ]);
    }

    /**
     * TC-13: Penghuni memberi rating pada laporan Selesai
     * Hasil yang diharapkan: Feedback tersimpan
     */
    public function test_tc_13_feedback_penghuni_memberi_rating_pada_laporan_selesai(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Pipa Saluran Selesai',
            'deskripsi'   => 'Pipa air wastafel.',
        ]);
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $this->teknisi->id,
            'tanggal'    => now()->toDateString(),
            'jam'        => '10:00:00',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);
        $laporan->ubahStatus(StatusLaporan::SEDANG_DIPERBAIKI);
        $laporan->ubahStatus(StatusLaporan::SELESAI);

        $response = $this->actingAs($this->penghuniUser)
            ->post("/penghuni/laporan/{$laporan->id}/feedback", [
                'rating'   => 5,
                'komentar' => 'Sangat cepat dan hasilnya rapi sekali!',
            ]);

        $response->assertSessionHas('sukses', 'Feedback berhasil disimpan.');

        $this->assertDatabaseHas('feedback', [
            'laporan_id' => $laporan->id,
            'rating'     => 5,
            'komentar'   => 'Sangat cepat dan hasilnya rapi sekali!',
        ]);
    }

    /**
     * TC-14: Feedback pada laporan belum selesai
     * Hasil yang diharapkan: Ditolak dengan pesan
     */
    public function test_tc_14_feedback_pada_laporan_belum_selesai_ditolak(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Laporan Baru Masuk',
            'deskripsi'   => 'Kran air belum diperbaiki sama sekali.',
        ]);
        // Status masih Menunggu Verifikasi

        $response = $this->actingAs($this->penghuniUser)
            ->post("/penghuni/laporan/{$laporan->id}/feedback", [
                'rating'   => 4,
                'komentar' => 'Semoga lekas ditangani.',
            ]);

        $response->assertSessionHas('gagal', 'Feedback hanya untuk laporan yang sudah selesai.');
        $this->assertDatabaseMissing('feedback', ['laporan_id' => $laporan->id]);
    }

    /**
     * TC-15: Cari dan filter: hanya menampilkan laporan yang sesuai
     * Hasil yang diharapkan: Hanya laporan yang sesuai
     */
    public function test_tc_15_cari_dan_filter_kata_kunci_dan_status(): void
    {
        $lapKran = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Kran Bocor Khusus',
            'deskripsi'   => 'Deskripsi masalah wastafel.',
        ]);

        $lapSaklar = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriListrik->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Saklar Rusak Khusus',
            'deskripsi'   => 'Deskripsi saklar korslet.',
        ]);
        $lapSaklar->ubahStatus(StatusLaporan::DIVERIFIKASI);

        // Cari kata kunci "Kran"
        $resCari = $this->actingAs($this->penghuniUser)->get('/penghuni/laporan?q=Kran');
        $resCari->assertStatus(200);
        $resCari->assertSee('Kran Bocor Khusus');
        $resCari->assertDontSee('Saklar Rusak Khusus');

        // Filter status "Diverifikasi"
        $resStatus = $this->actingAs($this->penghuniUser)->get('/penghuni/laporan?status=Diverifikasi');
        $resStatus->assertStatus(200);
        $resStatus->assertSee('Saklar Rusak Khusus');
        $resStatus->assertDontSee('Kran Bocor Khusus');
    }

    /**
     * TC-16: Logout dan konfirmasi
     * Hasil yang diharapkan: Sesi dihapus, dialihkan ke /login
     */
    public function test_tc_16_logout_dan_sesi_dihapus(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * Uji Tambahan 1: Penghuni membuka URL admin (hasil 403)
     */
    public function test_uji_tambahan_1_penghuni_membuka_url_admin_403(): void
    {
        $responseDashboard = $this->actingAs($this->penghuniUser)->get('/admin/dashboard');
        $responseDashboard->assertStatus(403);

        $responseLaporan = $this->actingAs($this->penghuniUser)->get('/admin/laporan');
        $responseLaporan->assertStatus(403);

        $responseKamar = $this->actingAs($this->penghuniUser)->get('/admin/kamar');
        $responseKamar->assertStatus(403);
    }

    /**
     * Uji Tambahan 2: Penghuni membuka laporan milik penghuni lain (hasil 403)
     */
    public function test_uji_tambahan_2_penghuni_membuka_laporan_penghuni_lain_403(): void
    {
        $laporanJova = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuniLain->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuniLain->kamar_id,
            'judul'       => 'Laporan Rahasia Kamar Jova',
            'deskripsi'   => 'Kerusakan kamar mandi khusus kamar Jova.',
        ]);

        // Jian mencoba membuka laporan Jova -> 403
        $response = $this->actingAs($this->penghuniUser)
            ->get("/penghuni/laporan/{$laporanJova->id}");

        $response->assertStatus(403);
    }

    /**
     * Uji Tambahan 3: Teknisi membuka tugas teknisi lain (hasil 403)
     */
    public function test_uji_tambahan_3_teknisi_membuka_tugas_teknisi_lain_403(): void
    {
        $laporanAhmad = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Pipa Air Utama Gedung',
            'deskripsi'   => 'Kebocoran pipa air utama.',
        ]);
        $laporanAhmad->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporanAhmad->penugasan()->create([
            'teknisi_id' => $this->teknisiLain->id, // Ditugaskan ke Ahmad
            'tanggal'    => now()->toDateString(),
            'jam'        => '08:00:00',
        ]);
        $laporanAhmad->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);

        // Agus mencoba membuka tugas milik Ahmad -> 403
        $response = $this->actingAs($this->teknisiUser)
            ->get("/teknisi/tugas/{$laporanAhmad->id}");

        $response->assertStatus(403);
    }

    /**
     * Uji Tambahan 4: Transisi status yang tidak valid ditolak
     */
    public function test_uji_tambahan_4_transisi_status_tidak_valid_ditolak(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Uji Transisi Status Ilegal',
            'deskripsi'   => 'Laporan baru dibuat status Menunggu Verifikasi.',
        ]);

        // 1. Mencoba langsung lompat ke Selesai via admin Controller
        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/status", [
                'status_baru' => StatusLaporan::SELESAI,
            ]);

        $response->assertSessionHas('gagal');
        $laporan->refresh();
        $this->assertEquals(StatusLaporan::MENUNGGU_VERIFIKASI, $laporan->status);

        // 2. Memastikan DomainException dilempar pada level Model
        $this->expectException(DomainException::class);
        $laporan->ubahStatus(StatusLaporan::SELESAI);
    }

    /**
     * Uji Tambahan 5: Unggah file bukan gambar ditolak
     */
    public function test_uji_tambahan_5_unggah_file_bukan_gambar_ditolak(): void
    {
        // 1. Penghuni mengunggah dokumen PDF pada form laporan
        $filePdf = UploadedFile::fake()->create('dokumen_rusak.pdf', 100, 'application/pdf');

        $resPenghuni = $this->actingAs($this->penghuniUser)->post('/penghuni/laporan', [
            'kategori_id' => $this->kategoriAir->id,
            'judul'       => 'Laporan Dengan File PDF',
            'deskripsi'   => 'Mencoba mengunggah file non-gambar.',
            'foto'        => $filePdf,
        ]);

        $resPenghuni->assertSessionHasErrors(['foto']);

        // 2. Teknisi mengunggah file teks pada catatan perbaikan
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Laporan Untuk Teknisi',
            'deskripsi'   => 'Deskripsi perbaikan pipa.',
        ]);
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $this->teknisi->id,
            'tanggal'    => now()->toDateString(),
            'jam'        => '10:00:00',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);
        $laporan->ubahStatus(StatusLaporan::SEDANG_DIPERBAIKI);

        $fileTeks = UploadedFile::fake()->create('catatan.txt', 50, 'text/plain');

        $resTeknisi = $this->actingAs($this->teknisiUser)
            ->post("/teknisi/tugas/{$laporan->id}/catatan", [
                'catatan'      => 'Catatan perbaikan teknisi.',
                'foto_sebelum' => $fileTeks,
            ]);

        $resTeknisi->assertSessionHasErrors(['foto_sebelum']);
    }

    /**
     * Uji Tambahan 6: Teknisi Nonaktif tidak bisa login dan tidak muncul di pilihan penugasan
     */
    public function test_uji_tambahan_6_teknisi_nonaktif_tidak_bisa_login_dan_tidak_muncul_di_penugasan(): void
    {
        // 1. Teknisi Nonaktif (Budi) tidak bisa login
        $resLogin = $this->from('/login')->post('/login', [
            'email'    => 'budi@kos.test',
            'password' => 'password',
        ]);

        $resLogin->assertRedirect('/login');
        $resLogin->assertSessionHasErrors([
            'email' => 'Akun tidak aktif. Hubungi admin.',
        ]);
        $this->assertGuest();

        // 2. Teknisi Nonaktif tidak muncul di pilihan penugasan admin
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Laporan Verifikasi',
            'deskripsi'   => 'Deskripsi laporan verifikasi.',
        ]);
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);

        $resDetail = $this->actingAs($this->adminUser)
            ->get("/admin/laporan/{$laporan->id}");
        $resDetail->assertStatus(200);

        // Budi tidak boleh muncul dalam daftar pilihan teknisi aktif
        $resDetail->assertDontSee('value="' . $this->teknisiNonaktif->id . '"', false);

        // 3. Jika admin mencoba menugaskan ke Budi secara paksa, sistem menolaknya
        $resTugaskan = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/tugaskan", [
                'teknisi_id' => $this->teknisiNonaktif->id,
                'tanggal'    => now()->addDay()->format('Y-m-d'),
                'jam'        => '10:00',
            ]);

        $resTugaskan->assertSessionHasErrors([
            'teknisi_id' => 'Teknisi yang dipilih tidak aktif.',
        ]);
    }
}

