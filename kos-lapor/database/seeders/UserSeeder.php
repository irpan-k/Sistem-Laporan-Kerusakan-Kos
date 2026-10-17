<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Admin Kos
        User::updateOrCreate(
            ['email' => 'admin@kos.test'],
            [
                'nama'     => 'Admin Kos',
                'no_hp'    => '081234567890',
                'password' => $password,
                'role'     => 'admin',
            ]
        );

        // 2. Teknisi
        $teknisiList = [
            [
                'nama'           => 'Agus',
                'email'          => 'agus@kos.test',
                'no_hp'          => '081234567891',
                'keahlian'       => 'Listrik / AC',
                'status_teknisi' => 'Aktif',
            ],
            [
                'nama'           => 'Ahmad',
                'email'          => 'ahmad@kos.test',
                'no_hp'          => '081234567892',
                'keahlian'       => 'Plumbing / Air',
                'status_teknisi' => 'Aktif',
            ],
            [
                'nama'           => 'Budi',
                'email'          => 'budi@kos.test',
                'no_hp'          => '081234567893',
                'keahlian'       => 'Umum',
                'status_teknisi' => 'Nonaktif',
            ],
        ];

        foreach ($teknisiList as $t) {
            $user = User::updateOrCreate(
                ['email' => $t['email']],
                [
                    'nama'     => $t['nama'],
                    'no_hp'    => $t['no_hp'],
                    'password' => $password,
                    'role'     => 'teknisi',
                ]
            );

            Teknisi::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'keahlian'       => $t['keahlian'],
                    'status_teknisi' => $t['status_teknisi'],
                ]
            );
        }

        // 3. Penghuni
        $penghuniList = [
            [
                'nama'        => 'Jian',
                'email'       => 'jian@kos.test',
                'no_hp'       => '081234567894',
                'nomor_kamar' => 'A-101',
            ],
            [
                'nama'        => 'Jova',
                'email'       => 'jova@kos.test',
                'no_hp'       => '081234567895',
                'nomor_kamar' => 'A-102',
            ],
            [
                'nama'        => 'Rizka',
                'email'       => 'rizka@kos.test',
                'no_hp'       => '081234567896',
                'nomor_kamar' => 'B-201',
            ],
        ];

        foreach ($penghuniList as $p) {
            $user = User::updateOrCreate(
                ['email' => $p['email']],
                [
                    'nama'     => $p['nama'],
                    'no_hp'    => $p['no_hp'],
                    'password' => $password,
                    'role'     => 'penghuni',
                ]
            );

            $kamar = Kamar::where('nomor_kamar', $p['nomor_kamar'])->first();
            if ($kamar) {
                Penghuni::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'kamar_id' => $kamar->id,
                    ]
                );
            }
        }
    }
}
