<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Penghuni;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapTujuhTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::where('email', 'admin@kos.test')->first();
    }

    /**
     * CRUD Kategori: Tambah, Edit, dan Proteksi Hapus
     */
    public function test_crud_kategori_dan_proteksi_hapus(): void
    {
        // 1. Tambah kategori baru
        $response = $this->actingAs($this->adminUser)->post('/admin/kategori', [
            'nama_kategori' => 'Kunci & Pintu',
        ]);
        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Kunci & Pintu']);

        $kategoriBaru = Kategori::where('nama_kategori', 'Kunci & Pintu')->first();

        // 2. Edit kategori
        $responseEdit = $this->actingAs($this->adminUser)->put("/admin/kategori/{$kategoriBaru->id}", [
            'nama_kategori' => 'Kunci, Grendel & Pintu',
        ]);
        $responseEdit->assertSessionHas('sukses');
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Kunci, Grendel & Pintu']);

        // 3. Hapus kategori yang belum terikat laporan -> Berhasil
        $responseHapus = $this->actingAs($this->adminUser)->delete("/admin/kategori/{$kategoriBaru->id}");
        $responseHapus->assertSessionHas('sukses');
        $this->assertDatabaseMissing('kategori', ['id' => $kategoriBaru->id]);

        // 4. Hapus kategori yang masih dipakai laporan -> Ditolak dengan bar pesan merah
        $kategoriDipakai = Kategori::where('nama_kategori', 'AC')->first();
        $this->assertTrue($kategoriDipakai->laporan()->exists());

        $responseGagalHapus = $this->actingAs($this->adminUser)->from('/admin/kategori')->delete("/admin/kategori/{$kategoriDipakai->id}");
        $responseGagalHapus->assertSessionHas('gagal', 'Kategori tidak dapat dihapus karena masih digunakan oleh laporan kerusakan.');
        $this->assertDatabaseHas('kategori', ['id' => $kategoriDipakai->id]);

        $resTampilKategori = $this->actingAs($this->adminUser)
            ->withSession(['gagal' => 'Kategori tidak dapat dihapus karena masih digunakan oleh laporan kerusakan.'])
            ->get('/admin/kategori');
        $resTampilKategori->assertSee('alert-kos-gagal');
        $resTampilKategori->assertSee('Kategori tidak dapat dihapus karena masih digunakan oleh laporan kerusakan.');
    }

    /**
     * CRUD Kamar: Tambah, Edit, dan Proteksi Hapus
     */
    public function test_crud_kamar_dan_proteksi_hapus(): void
    {
        // 1. Tambah kamar baru
        $response = $this->actingAs($this->adminUser)->post('/admin/kamar', [
            'nomor_kamar'  => 'C-301',
            'gedung'       => 'C',
            'lantai'       => 3,
            'tipe_kamar'   => 'VIP Suite',
            'status_kamar' => 'Kosong',
        ]);
        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('kamar', ['nomor_kamar' => 'C-301']);

        $kamarBaru = Kamar::where('nomor_kamar', 'C-301')->first();

        // 2. Edit kamar
        $responseEdit = $this->actingAs($this->adminUser)->put("/admin/kamar/{$kamarBaru->id}", [
            'nomor_kamar'  => 'C-301',
            'gedung'       => 'C',
            'lantai'       => 3,
            'tipe_kamar'   => 'Presidential Suite',
            'status_kamar' => 'Maintenance',
        ]);
        $responseEdit->assertSessionHas('sukses');
        $this->assertDatabaseHas('kamar', [
            'id'           => $kamarBaru->id,
            'tipe_kamar'   => 'Presidential Suite',
            'status_kamar' => 'Maintenance',
        ]);

        // 3. Hapus kamar yang kosong dan tidak memiliki laporan -> Berhasil
        $responseHapus = $this->actingAs($this->adminUser)->delete("/admin/kamar/{$kamarBaru->id}");
        $responseHapus->assertSessionHas('sukses');
        $this->assertDatabaseMissing('kamar', ['id' => $kamarBaru->id]);

        // 4. Hapus kamar yang masih berpenghuni -> Ditolak dengan pesan
        $kamarBerpenghuni = Kamar::where('nomor_kamar', 'A-101')->first();
        $this->assertTrue($kamarBerpenghuni->penghuni()->exists());

        $responseGagalHuni = $this->actingAs($this->adminUser)->from('/admin/kamar')->delete("/admin/kamar/{$kamarBerpenghuni->id}");
        $responseGagalHuni->assertSessionHas('gagal');
        $this->assertDatabaseHas('kamar', ['id' => $kamarBerpenghuni->id]);

        $resTampilKamar = $this->actingAs($this->adminUser)
            ->withSession(['gagal' => "Kamar {$kamarBerpenghuni->nomor_kamar} tidak dapat dihapus karena masih berpenghuni dan memiliki riwayat laporan kerusakan."])
            ->get('/admin/kamar');
        $resTampilKamar->assertSee('alert-kos-gagal');
        $resTampilKamar->assertSee("Kamar {$kamarBerpenghuni->nomor_kamar} tidak dapat dihapus");

        // 5. Hapus kamar yang masih memiliki laporan -> Ditolak
        $this->assertTrue($kamarBerpenghuni->laporan()->exists());
    }

    /**
     * CRUD Teknisi: Tambah akun user + teknisi satu transaksi, Login, Muncul di Penugasan
     */
    public function test_tambah_teknisi_bisa_login_dan_muncul_di_penugasan(): void
    {
        // 1. Tambah teknisi baru
        $response = $this->actingAs($this->adminUser)->post('/admin/teknisi', [
            'nama'                  => 'Dedi Kusnadi',
            'email'                 => 'dedi@kos.test',
            'no_hp'                 => '081299887766',
            'keahlian'              => 'Elektronik & CCTV',
            'status_teknisi'        => 'Aktif',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $response->assertSessionHas('sukses');

        // Pastikan akun user dan teknisi terbuat dalam database
        $userTeknisi = User::where('email', 'dedi@kos.test')->first();
        $this->assertNotNull($userTeknisi);
        $this->assertEquals('teknisi', $userTeknisi->role);

        $teknisiDedi = Teknisi::where('user_id', $userTeknisi->id)->first();
        $this->assertNotNull($teknisiDedi);
        $this->assertEquals('Elektronik & CCTV', $teknisiDedi->keahlian);
        $this->assertEquals('Aktif', $teknisiDedi->status_teknisi);

        // 2. Teknisi baru bisa login
        $this->post('/logout');
        $responseLogin = $this->post('/login', [
            'email'    => 'dedi@kos.test',
            'password' => 'password123',
        ]);
        $responseLogin->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($userTeknisi);

        // 3. Teknisi baru (Aktif) muncul di pilihan penugasan laporan admin
        $laporan = Laporan::where('status', 'Diverifikasi')->first();
        $responsePenugasanView = $this->actingAs($this->adminUser)->get("/admin/laporan/{$laporan->id}");
        $responsePenugasanView->assertStatus(200);
        $responsePenugasanView->assertSee('Dedi Kusnadi');
        $responsePenugasanView->assertSee('Elektronik & CCTV');

        // 4. Ubah status teknisi menjadi Nonaktif
        $responseEdit = $this->actingAs($this->adminUser)->put("/admin/teknisi/{$teknisiDedi->id}", [
            'nama'           => 'Dedi Kusnadi',
            'email'          => 'dedi@kos.test',
            'no_hp'          => '081299887766',
            'keahlian'       => 'Elektronik & CCTV',
            'status_teknisi' => 'Nonaktif',
        ]);
        $responseEdit->assertSessionHas('sukses');
        $teknisiDedi->refresh();
        $this->assertEquals('Nonaktif', $teknisiDedi->status_teknisi);

        // Teknisi nonaktif tidak muncul di pilihan penugasan
        $responsePenugasanNonaktif = $this->actingAs($this->adminUser)->get("/admin/laporan/{$laporan->id}");
        $responsePenugasanNonaktif->assertDontSee('value="' . $teknisiDedi->id . '"', false);

        // Teknisi nonaktif tidak boleh login
        $this->post('/logout');
        $responseLoginNonaktif = $this->post('/login', [
            'email'    => 'dedi@kos.test',
            'password' => 'password123',
        ]);
        $responseLoginNonaktif->assertSessionHasErrors(['email' => 'Akun tidak aktif. Hubungi admin.']);
        $this->assertGuest();
    }

    /**
     * CRUD Penghuni: Tambah akun user + penghuni, status kamar jadi Huni, proteksi hapus jika ada laporan
     */
    public function test_crud_penghuni_kamar_huni_dan_proteksi_hapus(): void
    {
        $kamarKosong = Kamar::where('nomor_kamar', 'A-103')->first();
        $this->assertEquals('Kosong', $kamarKosong->status_kamar);

        // 1. Tambah penghuni baru di kamar A-103
        $response = $this->actingAs($this->adminUser)->post('/admin/penghuni', [
            'nama'                  => 'Rina Melati',
            'email'                 => 'rina@kos.test',
            'no_hp'                 => '085566778899',
            'kamar_id'              => $kamarKosong->id,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $response->assertSessionHas('sukses');

        $userRina = User::where('email', 'rina@kos.test')->first();
        $this->assertNotNull($userRina);
        $this->assertEquals('penghuni', $userRina->role);

        $penghuniRina = Penghuni::where('user_id', $userRina->id)->first();
        $this->assertNotNull($penghuniRina);

        // Kamar A-103 otomatis berubah status menjadi Huni
        $kamarKosong->refresh();
        $this->assertEquals('Huni', $kamarKosong->status_kamar);

        // 2. Buka halaman lihat kamar penghuni
        $resKamar = $this->actingAs($this->adminUser)->get("/admin/penghuni/{$penghuniRina->id}/kamar");
        $resKamar->assertStatus(200);
        $resKamar->assertSee('A-103');
        $resKamar->assertSee('Rina Melati');

        // 3. Hapus penghuni yang belum punya laporan -> Sukses, kamar kembali Kosong
        $responseHapus = $this->actingAs($this->adminUser)->delete("/admin/penghuni/{$penghuniRina->id}");
        $responseHapus->assertSessionHas('sukses');
        $this->assertDatabaseMissing('penghuni', ['id' => $penghuniRina->id]);
        $this->assertDatabaseMissing('users', ['id' => $userRina->id]);

        $kamarKosong->refresh();
        $this->assertEquals('Kosong', $kamarKosong->status_kamar);

        // 4. Hapus penghuni yang masih memiliki laporan -> Ditolak (Bagian 6.8: pesan "Penghuni masih memiliki laporan.")
        $penghuniJian = Penghuni::whereHas('user', fn ($u) => $u->where('email', 'jian@kos.test'))->first();
        $this->assertTrue($penghuniJian->laporan()->exists());

        $responseGagalHapus = $this->actingAs($this->adminUser)->from('/admin/penghuni')->delete("/admin/penghuni/{$penghuniJian->id}");
        $responseGagalHapus->assertSessionHas('gagal', 'Penghuni masih memiliki laporan.');
        $this->assertDatabaseHas('penghuni', ['id' => $penghuniJian->id]);

        $resTampilPenghuni = $this->actingAs($this->adminUser)
            ->withSession(['gagal' => 'Penghuni masih memiliki laporan.'])
            ->get('/admin/penghuni');
        $resTampilPenghuni->assertSee('alert-kos-gagal');
        $resTampilPenghuni->assertSee('Penghuni masih memiliki laporan.');
    }
}
