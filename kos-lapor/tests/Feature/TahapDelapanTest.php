<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Penghuni;
use App\Models\Teknisi;
use App\Models\User;
use App\Support\StatusLaporan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TahapDelapanTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected User $adminUser;
    protected User $penghuniUser;
    protected User $teknisiUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::where('email', 'admin@kos.test')->first();
        $this->penghuniUser = User::where('email', 'jian@kos.test')->first();
        $this->teknisiUser = User::where('email', 'agus@kos.test')->first();
    }

    /**
     * Dashboard Admin: Menampilkan angka statistik dan ringkasan status sesuai isi DB.
     */
    public function test_dashboard_admin_menampilkan_angka_dan_status_yang_sesuai(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin');
        $response->assertSee('Total Penghuni');
        $response->assertSee('Total Kamar');
        $response->assertSee('Laporan Masuk');
        $response->assertSee('Ringkasan Status Laporan');

        $response->assertViewHasAll([
            'totalPenghuni',
            'totalKamar',
            'totalLaporan',
            'sedangDiperbaiki',
            'selesai',
            'menungguVerifikasi',
            'statusSummary',
            'laporanTerbaru',
        ]);
    }

    /**
     * Dashboard Penghuni: Menampilkan 4 kartu metrik dan laporan terbaru milik penghuni.
     */
    public function test_dashboard_penghuni_menampilkan_angka_dan_laporan_terbaru(): void
    {
        $response = $this->actingAs($this->penghuniUser)->get('/penghuni/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Halo, ' . $this->penghuniUser->nama);
        $response->assertSee('Semua Laporan');
        $response->assertSee('Menunggu Verifikasi');
        $response->assertSee('Sedang Diproses / Perbaikan');
        $response->assertSee('Selesai');

        $response->assertViewHasAll([
            'penghuni',
            'totalLaporan',
            'menungguVerifikasi',
            'sedangDiproses',
            'selesai',
            'laporanTerbaru',
        ]);
    }

    /**
     * Dashboard Teknisi: Menampilkan 3 kartu metrik dan tugas terbaru teknisi bersangkutan.
     */
    public function test_dashboard_teknisi_menampilkan_angka_dan_tugas_terbaru(): void
    {
        $response = $this->actingAs($this->teknisiUser)->get('/teknisi/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Halo, ' . $this->teknisiUser->nama);
        $response->assertSee('Tugas Baru');
        $response->assertSee('Sedang Dikerjakan');
        $response->assertSee('Selesai');

        $response->assertViewHasAll([
            'teknisi',
            'tugasBaru',
            'sedangDikerjakan',
            'selesai',
            'tugasTerbaru',
        ]);
    }

    /**
     * Halaman Analitik Admin: Menampilkan 4 indikator, data grafik bulanan, dan 3 tabel ringkasan.
     */
    public function test_analitik_admin_menampilkan_grafik_dan_rumus_statistik(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/analitik');

        $response->assertStatus(200);
        $response->assertSee('Laporan dan Analitik');
        $response->assertSee('Laporan / Bulan Ini');
        $response->assertSee('Rata-rata Selesai');
        $response->assertSee('Teknisi Terbanyak');
        $response->assertSee('Kategori Terbanyak');
        $response->assertSee('Grafik Jumlah Laporan per Bulan');

        $response->assertViewHasAll([
            'laporanBulanIni',
            'rataRataSelesai',
            'teknisiTerbanyak',
            'kategoriTerbanyak',
            'bulanGrafik',
            'dataGrafik',
            'laporanPerStatus',
            'laporanPerPrioritas',
            'kategoriList',
        ]);
    }

    /**
     * Profil Penghuni: Tampil dan dapat diperbarui datanya.
     */
    public function test_profil_penghuni_dapat_diperbarui(): void
    {
        $response = $this->actingAs($this->penghuniUser)->get('/penghuni/profil');
        $response->assertStatus(200);
        $response->assertSee('Profil Penghuni');

        $responseUpdate = $this->actingAs($this->penghuniUser)->post('/penghuni/profil', [
            'nama'  => 'Jian Dirgantara Baru',
            'no_hp' => '081299998888',
        ]);

        $responseUpdate->assertRedirect('/penghuni/profil');
        $responseUpdate->assertSessionHas('sukses');

        $this->assertDatabaseHas('users', [
            'id'    => $this->penghuniUser->id,
            'nama'  => 'Jian Dirgantara Baru',
            'no_hp' => '081299998888',
        ]);
    }

    /**
     * Profil Admin: Tampil dan dapat diperbarui datanya.
     */
    public function test_profil_admin_dapat_diperbarui(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/profil');
        $response->assertStatus(200);
        $response->assertSee('Profil Admin');

        $responseUpdate = $this->actingAs($this->adminUser)->post('/admin/profil', [
            'nama'  => 'Admin Kos Utama',
            'no_hp' => '081112223334',
        ]);

        $responseUpdate->assertRedirect('/admin/profil');
        $responseUpdate->assertSessionHas('sukses');

        $this->assertDatabaseHas('users', [
            'id'    => $this->adminUser->id,
            'nama'  => 'Admin Kos Utama',
            'no_hp' => '081112223334',
        ]);
    }

    /**
     * Profil Teknisi: Tampil dan dapat diperbarui datanya.
     */
    public function test_profil_teknisi_dapat_diperbarui(): void
    {
        $response = $this->actingAs($this->teknisiUser)->get('/teknisi/profil');
        $response->assertStatus(200);
        $response->assertSee('Profil Teknisi');
        $response->assertSee($this->teknisiUser->teknisi->keahlian);

        $responseUpdate = $this->actingAs($this->teknisiUser)->post('/teknisi/profil', [
            'nama'  => 'Agus Pratama Baru',
            'no_hp' => '085566778899',
        ]);

        $responseUpdate->assertRedirect('/teknisi/profil');
        $responseUpdate->assertSessionHas('sukses');

        $this->assertDatabaseHas('users', [
            'id'    => $this->teknisiUser->id,
            'nama'  => 'Agus Pratama Baru',
            'no_hp' => '085566778899',
        ]);
    }

    /**
     * Ganti Password: Ditolak bila password lama salah, berhasil bila password lama benar.
     */
    public function test_ganti_password_pada_profil(): void
    {
        // 1. Password lama salah -> gagal validasi
        $responseSalah = $this->actingAs($this->penghuniUser)->post('/penghuni/profil', [
            'nama'                       => $this->penghuniUser->nama,
            'no_hp'                      => $this->penghuniUser->no_hp,
            'password_lama'              => 'passwordsalah123',
            'password_baru'              => 'passwordbaru123',
            'password_baru_confirmation' => 'passwordbaru123',
        ]);

        $responseSalah->assertSessionHasErrors(['password_lama']);

        // 2. Password lama benar -> berhasil ganti password
        $responseBenar = $this->actingAs($this->penghuniUser)->post('/penghuni/profil', [
            'nama'                       => $this->penghuniUser->nama,
            'no_hp'                      => $this->penghuniUser->no_hp,
            'password_lama'              => 'password',
            'password_baru'              => 'passwordbaru123',
            'password_baru_confirmation' => 'passwordbaru123',
        ]);

        $responseBenar->assertRedirect('/penghuni/profil');
        $responseBenar->assertSessionHas('sukses');

        // Verifikasi password baru dapat digunakan
        $this->penghuniUser->refresh();
        $this->assertTrue(Hash::check('passwordbaru123', $this->penghuniUser->password));
    }
}

