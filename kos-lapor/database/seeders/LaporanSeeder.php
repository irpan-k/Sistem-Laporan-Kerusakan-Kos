<?php

namespace Database\Seeders;

use App\Models\CatatanPerbaikan;
use App\Models\Feedback;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penghuni;
use App\Models\Penugasan;
use App\Models\RiwayatStatusLaporan;
use App\Models\Teknisi;
use App\Models\User;
use App\Support\StatusLaporan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jian  = User::where('email', 'jian@kos.test')->first()->penghuni;
        $jova  = User::where('email', 'jova@kos.test')->first()->penghuni;
        $rizka = User::where('email', 'rizka@kos.test')->first()->penghuni;

        $agus  = User::where('email', 'agus@kos.test')->first()->teknisi;
        $ahmad = User::where('email', 'ahmad@kos.test')->first()->teknisi;

        $katAC          = Kategori::where('nama_kategori', 'AC')->first();
        $katAir         = Kategori::where('nama_kategori', 'Air')->first();
        $katListrik     = Kategori::where('nama_kategori', 'Listrik')->first();
        $katKamarMandi  = Kategori::where('nama_kategori', 'Kamar Mandi')->first();
        $katInternet    = Kategori::where('nama_kategori', 'Internet')->first();
        $katFasUmum     = Kategori::where('nama_kategori', 'Fasilitas Umum')->first();

        // 1. KC-001: AC kamar tidak dingin (Status Selesai)
        $lap1 = Laporan::updateOrCreate(
            ['kode_laporan' => 'KC-001'],
            [
                'penghuni_id'     => $jian->id,
                'kategori_id'     => $katAC->id,
                'kamar_id'        => $jian->kamar_id,
                'judul'           => 'AC kamar tidak dingin',
                'deskripsi'       => 'AC di kamar A-101 hanya mengeluarkan angin biasa dan tidak terasa dingin sama sekali.',
                'area_fasilitas'  => 'Kamar tidur unit A-101',
                'foto'            => null,
                'tanggal_laporan' => '2026-08-15',
                'status'          => StatusLaporan::SELESAI,
                'prioritas'       => StatusLaporan::TINGGI,
            ]
        );

        RiwayatStatusLaporan::where('laporan_id', $lap1->id)->delete();
        $riwayat1 = [
            ['status' => StatusLaporan::MENUNGGU_VERIFIKASI, 'tanggal' => '2026-08-15 08:30:00', 'keterangan' => 'Laporan dikirim'],
            ['status' => StatusLaporan::DIVERIFIKASI,        'tanggal' => '2026-08-15 10:00:00', 'keterangan' => 'Laporan diverifikasi oleh admin'],
            ['status' => StatusLaporan::TEKNISI_DITUGASKAN,  'tanggal' => '2026-08-15 11:00:00', 'keterangan' => 'Ditugaskan ke teknisi Agus'],
            ['status' => StatusLaporan::SEDANG_DIPERBAIKI,   'tanggal' => '2026-08-16 09:15:00', 'keterangan' => 'Teknisi memulai perbaikan'],
            ['status' => StatusLaporan::SELESAI,             'tanggal' => '2026-08-16 11:45:00', 'keterangan' => 'Perbaikan selesai dan unit AC dingin kembali'],
        ];
        foreach ($riwayat1 as $r) {
            RiwayatStatusLaporan::create(array_merge($r, ['laporan_id' => $lap1->id]));
        }

        Penugasan::updateOrCreate(
            ['laporan_id' => $lap1->id],
            [
                'teknisi_id' => $agus->id,
                'tanggal'    => '2026-08-16',
                'jam'        => '09:00:00',
                'catatan'    => 'Periksa tekanan freon dan filter AC unit A-101.',
            ]
        );

        CatatanPerbaikan::updateOrCreate(
            ['laporan_id' => $lap1->id],
            [
                'teknisi_id'   => $agus->id,
                'catatan'      => 'Freon AC ditambah dan filter indoor sudah dicuci bersih.',
                'foto_sebelum' => null,
                'foto_sesudah' => null,
                'tanggal'      => '2026-08-16 11:30:00',
            ]
        );

        Feedback::updateOrCreate(
            ['laporan_id' => $lap1->id],
            [
                'rating'   => 5,
                'komentar' => 'AC sudah dingin kembali, pengerjaan cepat dan teknisi ramah.',
            ]
        );

        Notifikasi::create([
            'user_id'     => $jian->user_id,
            'laporan_id'  => $lap1->id,
            'pesan'       => "Laporan {$lap1->kode_laporan} telah selesai diperbaiki",
            'tanggal'     => '2026-08-16 11:45:00',
            'status_baca' => true,
        ]);

        // 2. KC-002: Kran bocor (Status Teknisi Ditugaskan)
        $lap2 = Laporan::updateOrCreate(
            ['kode_laporan' => 'KC-002'],
            [
                'penghuni_id'     => $jova->id,
                'kategori_id'     => $katAir->id,
                'kamar_id'        => $jova->kamar_id,
                'judul'           => 'Kran bocor',
                'deskripsi'       => 'Kran wastafel di kamar mandi terus menetes meskipun sudah diputar rapat.',
                'area_fasilitas'  => 'Kamar mandi unit A-102',
                'foto'            => null,
                'tanggal_laporan' => '2026-09-10',
                'status'          => StatusLaporan::TEKNISI_DITUGASKAN,
                'prioritas'       => StatusLaporan::SEDANG,
            ]
        );

        RiwayatStatusLaporan::where('laporan_id', $lap2->id)->delete();
        $riwayat2 = [
            ['status' => StatusLaporan::MENUNGGU_VERIFIKASI, 'tanggal' => '2026-09-10 13:00:00', 'keterangan' => 'Laporan dikirim'],
            ['status' => StatusLaporan::DIVERIFIKASI,        'tanggal' => '2026-09-10 14:30:00', 'keterangan' => 'Laporan diverifikasi'],
            ['status' => StatusLaporan::TEKNISI_DITUGASKAN,  'tanggal' => '2026-09-11 09:00:00', 'keterangan' => 'Ditugaskan ke teknisi Ahmad'],
        ];
        foreach ($riwayat2 as $r) {
            RiwayatStatusLaporan::create(array_merge($r, ['laporan_id' => $lap2->id]));
        }

        Penugasan::updateOrCreate(
            ['laporan_id' => $lap2->id],
            [
                'teknisi_id' => $ahmad->id,
                'tanggal'    => '2026-09-12',
                'jam'        => '14:00:00',
                'catatan'    => 'Bawa seal karet dan kran wastafel cadangan.',
            ]
        );

        Notifikasi::create([
            'user_id'     => $ahmad->user_id,
            'laporan_id'  => $lap2->id,
            'pesan'       => "Tugas baru {$lap2->kode_laporan}, jadwal 12/09/2026 14:00",
            'tanggal'     => '2026-09-11 09:00:00',
            'status_baca' => false,
        ]);

        // 3. KC-003: Lampu mati (Status Menunggu Verifikasi)
        $lap3 = Laporan::updateOrCreate(
            ['kode_laporan' => 'KC-003'],
            [
                'penghuni_id'     => $rizka->id,
                'kategori_id'     => $katListrik->id,
                'kamar_id'        => $rizka->kamar_id,
                'judul'           => 'Lampu mati',
                'deskripsi'       => 'Lampu utama kamar tidur tiba-tiba padam dan tidak menyala lagi.',
                'area_fasilitas'  => 'Kamar tidur unit B-201',
                'foto'            => null,
                'tanggal_laporan' => '2026-10-12',
                'status'          => StatusLaporan::MENUNGGU_VERIFIKASI,
                'prioritas'       => StatusLaporan::SEDANG,
            ]
        );

        RiwayatStatusLaporan::where('laporan_id', $lap3->id)->delete();
        RiwayatStatusLaporan::create([
            'laporan_id' => $lap3->id,
            'status'     => StatusLaporan::MENUNGGU_VERIFIKASI,
            'tanggal'    => '2026-10-12 19:20:00',
            'keterangan' => 'Laporan dikirim',
        ]);

        // 4. KC-004: Kloset mampet di kamar mandi (Status Sedang Diperbaiki)
        $lap4 = Laporan::updateOrCreate(
            ['kode_laporan' => 'KC-004'],
            [
                'penghuni_id'     => $jian->id,
                'kategori_id'     => $katKamarMandi->id,
                'kamar_id'        => $jian->kamar_id,
                'judul'           => 'Kloset mampet di kamar mandi',
                'deskripsi'       => 'Saluran pembuangan kloset tersumbat dan air lambat sekali surut.',
                'area_fasilitas'  => 'Kamar mandi unit A-101',
                'foto'            => null,
                'tanggal_laporan' => '2026-09-20',
                'status'          => StatusLaporan::SEDANG_DIPERBAIKI,
                'prioritas'       => StatusLaporan::DARURAT,
            ]
        );

        RiwayatStatusLaporan::where('laporan_id', $lap4->id)->delete();
        $riwayat4 = [
            ['status' => StatusLaporan::MENUNGGU_VERIFIKASI, 'tanggal' => '2026-09-20 14:00:00', 'keterangan' => 'Laporan dikirim'],
            ['status' => StatusLaporan::DIVERIFIKASI,        'tanggal' => '2026-09-20 14:30:00', 'keterangan' => 'Laporan diverifikasi darurat'],
            ['status' => StatusLaporan::TEKNISI_DITUGASKAN,  'tanggal' => '2026-09-20 15:00:00', 'keterangan' => 'Ditugaskan ke teknisi Ahmad'],
            ['status' => StatusLaporan::SEDANG_DIPERBAIKI,   'tanggal' => '2026-09-20 16:10:00', 'keterangan' => 'Teknisi memulai perbaikan pipa'],
        ];
        foreach ($riwayat4 as $r) {
            RiwayatStatusLaporan::create(array_merge($r, ['laporan_id' => $lap4->id]));
        }

        Penugasan::updateOrCreate(
            ['laporan_id' => $lap4->id],
            [
                'teknisi_id' => $ahmad->id,
                'tanggal'    => '2026-09-20',
                'jam'        => '16:00:00',
                'catatan'    => 'Prioritas darurat sanitasi, bawa alat pelancar saluran pipa.',
            ]
        );

        CatatanPerbaikan::updateOrCreate(
            ['laporan_id' => $lap4->id],
            [
                'teknisi_id'   => $ahmad->id,
                'catatan'      => 'Pembersihan pipa saluran sedang dilakukan dengan kawat spiral.',
                'foto_sebelum' => null,
                'foto_sesudah' => null,
                'tanggal'      => '2026-09-20 16:30:00',
            ]
        );

        // 5. KC-005: Koneksi WiFi lantai 1 tidak ada internet (Status Selesai)
        $lap5 = Laporan::updateOrCreate(
            ['kode_laporan' => 'KC-005'],
            [
                'penghuni_id'     => $jova->id,
                'kategori_id'     => $katInternet->id,
                'kamar_id'        => $jova->kamar_id,
                'judul'           => 'Koneksi WiFi lantai 1 tidak ada internet',
                'deskripsi'       => 'Sinyal WiFi penuh tetapi tidak dapat mengakses internet sejak pagi hari.',
                'area_fasilitas'  => 'Area lorong lantai 1',
                'foto'            => null,
                'tanggal_laporan' => '2026-07-25',
                'status'          => StatusLaporan::SELESAI,
                'prioritas'       => StatusLaporan::RENDAH,
            ]
        );

        RiwayatStatusLaporan::where('laporan_id', $lap5->id)->delete();
        $riwayat5 = [
            ['status' => StatusLaporan::MENUNGGU_VERIFIKASI, 'tanggal' => '2026-07-25 09:00:00', 'keterangan' => 'Laporan dikirim'],
            ['status' => StatusLaporan::DIVERIFIKASI,        'tanggal' => '2026-07-25 10:30:00', 'keterangan' => 'Laporan diverifikasi'],
            ['status' => StatusLaporan::TEKNISI_DITUGASKAN,  'tanggal' => '2026-07-25 11:00:00', 'keterangan' => 'Ditugaskan ke teknisi Agus'],
            ['status' => StatusLaporan::SEDANG_DIPERBAIKI,   'tanggal' => '2026-07-25 13:10:00', 'keterangan' => 'Teknisi memeriksa modem dan access point'],
            ['status' => StatusLaporan::SELESAI,             'tanggal' => '2026-07-25 14:00:00', 'keterangan' => 'Router di-restart dan koneksi kembali normal'],
        ];
        foreach ($riwayat5 as $r) {
            RiwayatStatusLaporan::create(array_merge($r, ['laporan_id' => $lap5->id]));
        }

        Penugasan::updateOrCreate(
            ['laporan_id' => $lap5->id],
            [
                'teknisi_id' => $agus->id,
                'tanggal'    => '2026-07-25',
                'jam'        => '13:00:00',
                'catatan'    => 'Cek kabel LAN dan router access point lantai 1.',
            ]
        );

        CatatanPerbaikan::updateOrCreate(
            ['laporan_id' => $lap5->id],
            [
                'teknisi_id'   => $agus->id,
                'catatan'      => 'Access point di-restart dan konektor RJ45 dipasang ulang.',
                'foto_sebelum' => null,
                'foto_sesudah' => null,
                'tanggal'      => '2026-07-25 13:50:00',
            ]
        );

        Feedback::updateOrCreate(
            ['laporan_id' => $lap5->id],
            [
                'rating'   => 4,
                'komentar' => 'Internet sudah kembali normal dan cepat.',
            ]
        );

        // 6. KC-006: Plafon kamar rembes air saat hujan deras (Status Ditolak)
        $lap6 = Laporan::updateOrCreate(
            ['kode_laporan' => 'KC-006'],
            [
                'penghuni_id'     => $rizka->id,
                'kategori_id'     => $katFasUmum->id,
                'kamar_id'        => $rizka->kamar_id,
                'judul'           => 'Plafon kamar rembes air saat hujan deras',
                'deskripsi'       => 'Ada bekas lembab di pojok plafon kamar setelah hujan lebat kemarin.',
                'area_fasilitas'  => 'Plafon kamar unit B-201',
                'foto'            => null,
                'tanggal_laporan' => '2026-10-01',
                'status'          => StatusLaporan::DITOLAK,
                'prioritas'       => null,
            ]
        );

        RiwayatStatusLaporan::where('laporan_id', $lap6->id)->delete();
        $riwayat6 = [
            ['status' => StatusLaporan::MENUNGGU_VERIFIKASI, 'tanggal' => '2026-10-01 10:00:00', 'keterangan' => 'Laporan dikirim'],
            ['status' => StatusLaporan::DITOLAK,             'tanggal' => '2026-10-01 11:30:00', 'keterangan' => 'Setelah dicek staf gedung, tidak ditemukan kebocoran aktif dan area sudah kering.'],
        ];
        foreach ($riwayat6 as $r) {
            RiwayatStatusLaporan::create(array_merge($r, ['laporan_id' => $lap6->id]));
        }

        Notifikasi::create([
            'user_id'     => $rizka->user_id,
            'laporan_id'  => $lap6->id,
            'pesan'       => "Laporan {$lap6->kode_laporan} ditolak. Alasan: Setelah dicek staf gedung, tidak ditemukan kebocoran aktif dan area sudah kering.",
            'tanggal'     => '2026-10-01 11:30:00',
            'status_baca' => false,
        ]);

        // 7. KC-007: Stopkontak meja belajar longgar (Status Diverifikasi)
        $lap7 = Laporan::updateOrCreate(
            ['kode_laporan' => 'KC-007'],
            [
                'penghuni_id'     => $jian->id,
                'kategori_id'     => $katListrik->id,
                'kamar_id'        => $jian->kamar_id,
                'judul'           => 'Stopkontak meja belajar longgar',
                'deskripsi'       => 'Colokan sering kendor dan kadang mengeluarkan percikan api saat dicolokkan.',
                'area_fasilitas'  => 'Dekat meja belajar unit A-101',
                'foto'            => null,
                'tanggal_laporan' => '2026-10-14',
                'status'          => StatusLaporan::DIVERIFIKASI,
                'prioritas'       => StatusLaporan::DARURAT,
            ]
        );

        RiwayatStatusLaporan::where('laporan_id', $lap7->id)->delete();
        $riwayat7 = [
            ['status' => StatusLaporan::MENUNGGU_VERIFIKASI, 'tanggal' => '2026-10-14 08:00:00', 'keterangan' => 'Laporan dikirim'],
            ['status' => StatusLaporan::DIVERIFIKASI,        'tanggal' => '2026-10-14 09:15:00', 'keterangan' => 'Laporan diverifikasi dengan prioritas Darurat'],
        ];
        foreach ($riwayat7 as $r) {
            RiwayatStatusLaporan::create(array_merge($r, ['laporan_id' => $lap7->id]));
        }

        Notifikasi::create([
            'user_id'     => $jian->user_id,
            'laporan_id'  => $lap7->id,
            'pesan'       => "Laporan {$lap7->kode_laporan} telah diverifikasi",
            'tanggal'     => '2026-10-14 09:15:00',
            'status_baca' => false,
        ]);
    }
}
