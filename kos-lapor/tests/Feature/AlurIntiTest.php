<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penghuni;
use App\Models\Teknisi;
use App\Models\User;
use App\Support\StatusLaporan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurIntiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected User $adminUser;
    protected User $penghuniUser;
    protected User $teknisiUser;
    protected Penghuni $penghuni;
    protected Teknisi $teknisi;
    protected Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->adminUser = User::where('email', 'admin@kos.test')->first();
        $this->penghuniUser = User::where('email', 'jian@kos.test')->first();
        $this->penghuni = Penghuni::where('user_id', $this->penghuniUser->id)->first();
        $this->teknisiUser = User::where('email', 'agus@kos.test')->first();
        $this->teknisi = Teknisi::where('user_id', $this->teknisiUser->id)->first();
        $this->kategori = Kategori::first();
    }

    /**
     * TC-05 & TC-06: Penghuni membuat laporan kerusakan dengan foto
     */
    public function test_penghuni_dapat_membuat_laporan_dan_menghasilkan_kode_dan_status_awal(): void
    {
        $foto = UploadedFile::fake()->image('rusak.jpg', 600, 400);

        $response = $this->actingAs($this->penghuniUser)->post('/penghuni/laporan', [
            'kategori_id'    => $this->kategori->id,
            'judul'          => 'Kran Wastafel Kamar Bocor Deras',
            'deskripsi'      => 'Air terus menetes dan menggenang di lantai kamar mandi sejak kemarin malam.',
            'area_fasilitas' => 'Kamar Mandi',
            'foto'           => $foto,
        ]);

        $laporan = Laporan::where('judul', 'Kran Wastafel Kamar Bocor Deras')->first();
        $this->assertNotNull($laporan);

        $response->assertRedirect(route('penghuni.laporan.show', $laporan->id));
        $this->assertEquals(StatusLaporan::MENUNGGU_VERIFIKASI, $laporan->status);
        $this->assertStringStartsWith('KC-', $laporan->kode_laporan);
        $this->assertNotNull($laporan->foto);
        Storage::disk('public')->assertExists($laporan->foto);

        // Riwayat status pertama tersimpan
        $this->assertCount(1, $laporan->riwayatStatus);
        $this->assertEquals(StatusLaporan::MENUNGGU_VERIFIKASI, $laporan->riwayatStatus->first()->status);
    }

    public function test_validasi_laporan_gagal_bila_isian_wajib_kosong(): void
    {
        $response = $this->actingAs($this->penghuniUser)->post('/penghuni/laporan', [
            'kategori_id' => '',
            'judul'       => '',
            'deskripsi'   => 'pendek', // kurang dari 10 karakter
        ]);

        $response->assertSessionHasErrors(['kategori_id', 'judul', 'deskripsi']);
    }

    /**
     * TC-07: Admin memverifikasi laporan
     */
    public function test_admin_dapat_memverifikasi_laporan(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategori->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Pintu Lemari Rusak',
            'deskripsi'   => 'Engsel pintu lemari pakaian copot sehingga tidak bisa ditutup rapat.',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/verifikasi");

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        $this->assertEquals(StatusLaporan::DIVERIFIKASI, $laporan->status);

        // Notifikasi ke penghuni terbuat
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
            'pesan'      => "Laporan {$laporan->kode_laporan} telah diverifikasi",
        ]);
    }

    /**
     * TC-08: Admin menolak laporan disertai alasan wajib
     */
    public function test_admin_dapat_menolak_laporan_dengan_alasan(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategori->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Minta Ganti Kasur Baru',
            'deskripsi'   => 'Ingin mengganti kasur yang lebih empuk walaupun kasur saat ini masih bagus.',
        ]);

        $alasan = 'Bukan kerusakan fasilitas, kasur masih dalam kondisi layak pakai.';
        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/tolak", [
                'alasan' => $alasan,
            ]);

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        $this->assertEquals(StatusLaporan::DITOLAK, $laporan->status);

        // Riwayat mencatat alasan penolakan
        $riwayatTolak = $laporan->riwayatStatus->where('status', StatusLaporan::DITOLAK)->first();
        $this->assertNotNull($riwayatTolak);
        $this->assertEquals($alasan, $riwayatTolak->keterangan);

        // Notifikasi penolakan ke penghuni
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
        ]);
    }

    /**
     * TC-09: Admin mengatur prioritas dan menugaskan teknisi
     */
    public function test_admin_dapat_menentukan_prioritas_dan_menugaskan_teknisi(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategori->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Stop Kontak Mengeluarkan Percikan Api',
            'deskripsi'   => 'Saat mencolokkan charger timbul percikan api dan bau hangus.',
        ]);

        // Verifikasi dulu
        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);

        // Admin mengatur prioritas Darurat
        $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/prioritas", [
                'prioritas' => StatusLaporan::DARURAT,
            ]);
        $laporan->refresh();
        $this->assertEquals(StatusLaporan::DARURAT, $laporan->prioritas);

        // Admin menugaskan teknisi
        $besok = now()->addDay()->format('Y-m-d');
        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/tugaskan", [
                'teknisi_id' => $this->teknisi->id,
                'tanggal'    => $besok,
                'jam'        => '10:00',
                'catatan'    => 'Bawa obeng tespen dan stop kontak cadangan.',
            ]);

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        $this->assertEquals(StatusLaporan::TEKNISI_DITUGASKAN, $laporan->status);
        $this->assertNotNull($laporan->penugasan);
        $this->assertEquals($this->teknisi->id, $laporan->penugasan->teknisi_id);

        // Notifikasi ke teknisi
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->teknisiUser->id,
            'laporan_id' => $laporan->id,
        ]);

        // Notifikasi ke penghuni
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
        ]);
    }

    /**
     * TC-10, TC-11, TC-12: Teknisi memulai, mengisi catatan & foto, lalu menyelesaikan
     */
    public function test_alur_teknisi_mulai_catat_dan_selesai(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategori->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Lampu Kamar Mandi Mati Total',
            'deskripsi'   => 'Lampu mati meskipun saklar sudah dinyalakan berkali-kali.',
        ]);

        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $this->teknisi->id,
            'tanggal'    => now()->toDateString(),
            'jam'        => '14:00:00',
            'catatan'    => 'Ganti bohlam LED.',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);

        // 1. Teknisi menekan Mulai
        $responseMulai = $this->actingAs($this->teknisiUser)
            ->post("/teknisi/tugas/{$laporan->id}/mulai");

        $responseMulai->assertRedirect(route('teknisi.tugas.pekerjaan', $laporan->id));
        $laporan->refresh();
        $this->assertEquals(StatusLaporan::SEDANG_DIPERBAIKI, $laporan->status);

        // 2. Teknisi menyimpan catatan dan foto perbaikan
        $fotoSebelum = UploadedFile::fake()->image('sebelum.jpg', 400, 300);
        $fotoSesudah = UploadedFile::fake()->image('sesudah.jpg', 400, 300);

        $responseCatatan = $this->actingAs($this->teknisiUser)
            ->post("/teknisi/tugas/{$laporan->id}/catatan", [
                'catatan'      => 'Bohlam lama putus, fitting lampu dibersihkan.',
                'foto_sebelum' => $fotoSebelum,
                'foto_sesudah' => $fotoSesudah,
            ]);

        $responseCatatan->assertSessionHas('sukses');
        $laporan->refresh();
        $this->assertNotNull($laporan->catatanPerbaikan);
        $this->assertEquals('Bohlam lama putus, fitting lampu dibersihkan.', $laporan->catatanPerbaikan->catatan);
        Storage::disk('public')->assertExists($laporan->catatanPerbaikan->foto_sebelum);
        Storage::disk('public')->assertExists($laporan->catatanPerbaikan->foto_sesudah);

        // 3. Teknisi menandai Selesai
        $responseSelesai = $this->actingAs($this->teknisiUser)
            ->post("/teknisi/tugas/{$laporan->id}/selesai", [
                'catatan' => 'Pemasangan bohlam LED baru 15W selesai dan dites normal.',
            ]);

        $responseSelesai->assertRedirect(route('teknisi.tugas.show', $laporan->id));
        $laporan->refresh();
        $this->assertEquals(StatusLaporan::SELESAI, $laporan->status);

        // Notifikasi ke penghuni bahwa perbaikan selesai
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
            'pesan'      => "Laporan {$laporan->kode_laporan} telah selesai diperbaiki",
        ]);

        // Penghuni membuka detail laporan dan melihat status Selesai
        $responsePenghuni = $this->actingAs($this->penghuniUser)
            ->get("/penghuni/laporan/{$laporan->id}");
        $responsePenghuni->assertStatus(200);
        $responsePenghuni->assertSee('Selesai');
    }

    /**
     * Hak akses: penghuni tidak bisa membuka laporan penghuni lain (403)
     */
    public function test_penghuni_tidak_bisa_membuka_laporan_milik_penghuni_lain(): void
    {
        $penghuniLainUser = User::where('email', 'jova@kos.test')->first();
        $penghuniLain = Penghuni::where('user_id', $penghuniLainUser->id)->first();

        $laporanJova = Laporan::buatLaporanBaru([
            'penghuni_id' => $penghuniLain->id,
            'kategori_id' => $this->kategori->id,
            'kamar_id'    => $penghuniLain->kamar_id,
            'judul'       => 'Laporan Rahasia Jova',
            'deskripsi'   => 'Deskripsi masalah fasilitas kamar milik Jova.',
        ]);

        // Jian mencoba membuka laporan Jova -> 403
        $response = $this->actingAs($this->penghuniUser)
            ->get("/penghuni/laporan/{$laporanJova->id}");

        $response->assertStatus(403);
    }

    /**
     * Hak akses: teknisi tidak bisa membuka tugas yang tidak ditugaskan kepadanya (403)
     */
    public function test_teknisi_tidak_bisa_membuka_tugas_teknisi_lain(): void
    {
        $teknisiLainUser = User::where('email', 'ahmad@kos.test')->first();
        $teknisiLain = Teknisi::where('user_id', $teknisiLainUser->id)->first();

        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategori->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Pipa Air Bocor',
            'deskripsi'   => 'Saluran pembuangan air pipa utama bocor.',
        ]);

        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $teknisiLain->id, // Ditugaskan ke Ahmad
            'tanggal'    => now()->toDateString(),
            'jam'        => '09:00:00',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);

        // Agus mencoba membuka tugas Ahmad -> 403
        $response = $this->actingAs($this->teknisiUser)
            ->get("/teknisi/tugas/{$laporan->id}");

        $response->assertStatus(403);
    }
}
