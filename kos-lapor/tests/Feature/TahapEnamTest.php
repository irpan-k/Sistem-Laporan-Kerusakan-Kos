<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penghuni;
use App\Models\Teknisi;
use App\Models\User;
use App\Support\StatusLaporan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapEnamTest extends TestCase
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
    protected Kategori $kategoriAir;
    protected Kategori $kategoriListrik;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::where('email', 'admin@kos.test')->first();
        $this->penghuniUser = User::where('email', 'jian@kos.test')->first();
        $this->penghuni = Penghuni::where('user_id', $this->penghuniUser->id)->first();

        $this->penghuniLainUser = User::where('email', 'jova@kos.test')->first();
        $this->penghuniLain = Penghuni::where('user_id', $this->penghuniLainUser->id)->first();

        $this->teknisiUser = User::where('email', 'agus@kos.test')->first();
        $this->teknisi = Teknisi::where('user_id', $this->teknisiUser->id)->first();

        $this->kategoriAir = Kategori::where('nama_kategori', 'Air')->first();
        $this->kategoriListrik = Kategori::where('nama_kategori', 'Listrik')->first();
    }

    /**
     * TC-08: Penolakan laporan oleh admin dengan alasan wajib
     */
    public function test_tc_08_penolakan_admin_dengan_alasan_dan_notifikasi(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Minta pasang bath tube di kamar mandi',
            'deskripsi'   => 'Ingin upgrade kamar mandi dengan bath tube baru.',
        ]);

        $alasanPenolakan = 'Fasilitas kamar kos standar tidak mencakup bath tube.';
        $response = $this->actingAs($this->adminUser)
            ->post("/admin/laporan/{$laporan->id}/tolak", [
                'alasan' => $alasanPenolakan,
            ]);

        $response->assertSessionHas('sukses');
        $laporan->refresh();

        // 1. Status berubah menjadi Ditolak
        $this->assertEquals(StatusLaporan::DITOLAK, $laporan->status);

        // 2. Riwayat status mencatat alasan penolakan
        $riwayat = $laporan->riwayatStatus->where('status', StatusLaporan::DITOLAK)->first();
        $this->assertNotNull($riwayat);
        $this->assertEquals($alasanPenolakan, $riwayat->keterangan);

        // 3. Penghuni menerima notifikasi penolakan
        $this->assertDatabaseHas('notifikasi', [
            'user_id'    => $this->penghuniUser->id,
            'laporan_id' => $laporan->id,
            'pesan'      => "Laporan {$laporan->kode_laporan} ditolak. Alasan: {$alasanPenolakan}",
        ]);
    }

    /**
     * TC-13: Penghuni memberi feedback rating pada laporan Selesai
     */
    public function test_tc_13_feedback_tersimpan_pada_laporan_selesai(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriListrik->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Saklar Lampu Rusak',
            'deskripsi'   => 'Saklar lampu kamar mandi konslet dan tidak bisa menyala.',
        ]);

        $laporan->ubahStatus(StatusLaporan::DIVERIFIKASI);
        $laporan->penugasan()->create([
            'teknisi_id' => $this->teknisi->id,
            'tanggal'    => now()->toDateString(),
            'jam'        => '11:00:00',
        ]);
        $laporan->ubahStatus(StatusLaporan::TEKNISI_DITUGASKAN);
        $laporan->ubahStatus(StatusLaporan::SEDANG_DIPERBAIKI);
        $laporan->ubahStatus(StatusLaporan::SELESAI);

        $response = $this->actingAs($this->penghuniUser)
            ->post("/penghuni/laporan/{$laporan->id}/feedback", [
                'rating'   => 5,
                'komentar' => 'Pelayanan teknisi sangat cepat dan ramah, terima kasih!',
            ]);

        $response->assertSessionHas('sukses', 'Feedback berhasil disimpan.');

        $this->assertDatabaseHas('feedback', [
            'laporan_id' => $laporan->id,
            'rating'     => 5,
            'komentar'   => 'Pelayanan teknisi sangat cepat dan ramah, terima kasih!',
        ]);

        // Periksa bahwa detail laporan sekarang menampilkan feedback
        $resShow = $this->actingAs($this->penghuniUser)->get("/penghuni/laporan/{$laporan->id}");
        $resShow->assertStatus(200);
        $resShow->assertSee('5 / 5');
        $resShow->assertSee('Pelayanan teknisi sangat cepat dan ramah, terima kasih!');
    }

    /**
     * TC-14: Feedback pada laporan yang belum selesai ditolak dengan pesan
     */
    public function test_tc_14_feedback_pada_laporan_belum_selesai_ditolak(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Kran Wastafel Rusak',
            'deskripsi'   => 'Kran air patah dan tidak bisa dipakai.',
        ]);

        // Status masih Menunggu Verifikasi
        $response = $this->actingAs($this->penghuniUser)
            ->post("/penghuni/laporan/{$laporan->id}/feedback", [
                'rating'   => 4,
                'komentar' => 'Cepat ya tolong diperbaiki.',
            ]);

        $response->assertSessionHas('gagal', 'Feedback hanya untuk laporan yang sudah selesai.');
        $this->assertDatabaseMissing('feedback', [
            'laporan_id' => $laporan->id,
        ]);
    }

    /**
     * TC-15: Cari dan filter: hanya menampilkan laporan yang sesuai
     */
    public function test_tc_15_cari_dan_filter_hanya_menampilkan_laporan_yang_sesuai(): void
    {
        // Bersihkan atau buat laporan dengan data spesifik
        $lap1 = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Pipa Saluran Kran Bocor Halus',
            'deskripsi'   => 'Ada tetesan air di bawah wastafel kamar mandi.',
        ]);

        $lap2 = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriListrik->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Stop Kontak Kamar Kendor',
            'deskripsi'   => 'Colokan listrik goyang saat dicolokkan kabel.',
        ]);
        $lap2->ubahStatus(StatusLaporan::DIVERIFIKASI);

        // 1. Filter pencarian kata kunci di halaman penghuni
        $responseCari = $this->actingAs($this->penghuniUser)
            ->get('/penghuni/laporan?q=Kran');
        $responseCari->assertStatus(200);
        $responseCari->assertSee('Pipa Saluran Kran Bocor Halus');
        $responseCari->assertDontSee('Stop Kontak Kamar Kendor');

        // 2. Filter status di halaman penghuni
        $responseStatus = $this->actingAs($this->penghuniUser)
            ->get('/penghuni/laporan?status=Diverifikasi');
        $responseStatus->assertStatus(200);
        $responseStatus->assertSee('Stop Kontak Kamar Kendor');
        $responseStatus->assertDontSee('Pipa Saluran Kran Bocor Halus');

        // 3. Filter kategori di halaman riwayat penghuni
        $responseKategori = $this->actingAs($this->penghuniUser)
            ->get("/penghuni/riwayat?kategori_id={$this->kategoriAir->id}");
        $responseKategori->assertStatus(200);
        $responseKategori->assertSee('Pipa Saluran Kran Bocor Halus');
        $responseKategori->assertDontSee('Stop Kontak Kamar Kendor');

        // 4. Filter di halaman admin (pencarian + status)
        $responseAdmin = $this->actingAs($this->adminUser)
            ->get('/admin/laporan?q=Stop+Kontak&status=Diverifikasi');
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('Stop Kontak Kamar Kendor');
        $responseAdmin->assertDontSee('Pipa Saluran Kran Bocor Halus');
    }

    /**
     * Pengujian fitur notifikasi: buka notifikasi, tandai dibaca, dan dialihkan ke laporan
     */
    public function test_notifikasi_dapat_dibaca_dan_mengarahkan_ke_laporan(): void
    {
        $laporan = Laporan::buatLaporanBaru([
            'penghuni_id' => $this->penghuni->id,
            'kategori_id' => $this->kategoriAir->id,
            'kamar_id'    => $this->penghuni->kamar_id,
            'judul'       => 'Uji Notifikasi',
            'deskripsi'   => 'Deskripsi uji notifikasi.',
        ]);

        $notif = Notifikasi::create([
            'user_id'     => $this->penghuniUser->id,
            'laporan_id'  => $laporan->id,
            'pesan'       => "Laporan {$laporan->kode_laporan} telah diverifikasi",
            'tanggal'     => now(),
            'status_baca' => false,
        ]);

        $this->assertFalse($notif->status_baca);

        $response = $this->actingAs($this->penghuniUser)
            ->post("/notifikasi/{$notif->id}/baca");

        $response->assertRedirect(route('penghuni.laporan.show', $laporan->id));
        $notif->refresh();
        $this->assertTrue($notif->status_baca);
    }
}
