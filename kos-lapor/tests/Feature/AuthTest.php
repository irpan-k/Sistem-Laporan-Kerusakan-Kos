<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Teknisi;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_halaman_login_dan_registrasi_dapat_dibuka(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);

        $response = $this->get('/registrasi');
        $response->assertStatus(200);
    }

    public function test_login_sukses_admin_dan_pengalihan_dashboard(): void
    {
        $response = $this->post('/login', [
            'email'    => 'admin@kos.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // Mengakses /dashboard langsung mengarahkan ke /admin/dashboard
        $responseDashboard = $this->get('/dashboard');
        $responseDashboard->assertRedirect('/admin/dashboard');

        // Mengakses /admin/dashboard sukses
        $responseAdmin = $this->get('/admin/dashboard');
        $responseAdmin->assertStatus(200);
    }

    public function test_login_sukses_penghuni_dan_pengalihan_dashboard(): void
    {
        $response = $this->post('/login', [
            'email'    => 'jian@kos.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $responseDashboard = $this->get('/dashboard');
        $responseDashboard->assertRedirect('/penghuni/dashboard');

        $responsePenghuni = $this->get('/penghuni/dashboard');
        $responsePenghuni->assertStatus(200);
    }

    public function test_login_sukses_teknisi_dan_pengalihan_dashboard(): void
    {
        $response = $this->post('/login', [
            'email'    => 'agus@kos.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $responseDashboard = $this->get('/dashboard');
        $responseDashboard->assertRedirect('/teknisi/dashboard');

        $responseTeknisi = $this->get('/teknisi/dashboard');
        $responseTeknisi->assertStatus(200);
    }

    public function test_login_gagal_password_salah(): void
    {
        $response = $this->post('/login', [
            'email'    => 'admin@kos.test',
            'password' => 'passwordsalah',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_login_teknisi_nonaktif_ditolak(): void
    {
        // budi@kos.test adalah teknisi dengan status Nonaktif
        $response = $this->from('/login')->post('/login', [
            'email'    => 'budi@kos.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Akun tidak aktif. Hubungi admin.',
        ]);
        $this->assertGuest();
    }

    public function test_penghuni_dilarang_mengakses_halaman_admin(): void
    {
        $penghuni = User::where('email', 'jian@kos.test')->first();

        $response = $this->actingAs($penghuni)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_teknisi_dilarang_mengakses_halaman_admin(): void
    {
        $teknisi = User::where('email', 'agus@kos.test')->first();

        $response = $this->actingAs($teknisi)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_registrasi_penghuni_berhasil_dan_mengubah_status_kamar(): void
    {
        // Cari kamar yang berstatus Kosong dari seeder
        $kamar = Kamar::where('status_kamar', 'Kosong')->first();
        if (! $kamar) {
            $kamar = Kamar::create([
                'nomor_kamar'  => 'A-999',
                'gedung'       => 'A',
                'lantai'       => 1,
                'tipe_kamar'   => 'Standard',
                'status_kamar' => 'Kosong',
            ]);
        }

        $emailBaru = 'penghuni.baru@test.com';

        $response = $this->post('/registrasi', [
            'nama'                  => 'Penghuni Baru',
            'email'                 => $emailBaru,
            'no_hp'                 => '081234567890',
            'nomor_kamar'           => $kamar->nomor_kamar,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('sukses', 'Registrasi berhasil. Silakan login.');

        // Cek database
        $this->assertDatabaseHas('users', ['email' => $emailBaru, 'role' => 'penghuni']);
        $this->assertDatabaseHas('kamar', ['nomor_kamar' => $kamar->nomor_kamar, 'status_kamar' => 'Huni']);
    }

    public function test_registrasi_gagal_bila_kamar_tidak_kosong(): void
    {
        // Kamar A-101 sudah Huni
        $response = $this->post('/registrasi', [
            'nama'                  => 'Penghuni Gagal',
            'email'                 => 'gagal@test.com',
            'no_hp'                 => '081234567890',
            'nomor_kamar'           => 'A-101',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['nomor_kamar']);
    }

    public function test_logout_berhasil(): void
    {
        $admin = User::where('email', 'admin@kos.test')->first();

        $response = $this->actingAs($admin)->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
