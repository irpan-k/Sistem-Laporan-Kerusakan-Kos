<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kamarData = [
            [
                'nomor_kamar'  => 'A-101',
                'gedung'       => 'A',
                'lantai'       => 1,
                'tipe_kamar'   => 'Standard',
                'status_kamar' => 'Huni',
            ],
            [
                'nomor_kamar'  => 'A-102',
                'gedung'       => 'A',
                'lantai'       => 1,
                'tipe_kamar'   => 'Standard',
                'status_kamar' => 'Huni',
            ],
            [
                'nomor_kamar'  => 'A-103',
                'gedung'       => 'A',
                'lantai'       => 1,
                'tipe_kamar'   => 'Standard',
                'status_kamar' => 'Kosong',
            ],
            [
                'nomor_kamar'  => 'B-201',
                'gedung'       => 'B',
                'lantai'       => 2,
                'tipe_kamar'   => 'Deluxe',
                'status_kamar' => 'Huni',
            ],
            [
                'nomor_kamar'  => 'B-202',
                'gedung'       => 'B',
                'lantai'       => 2,
                'tipe_kamar'   => 'Deluxe',
                'status_kamar' => 'Maintenance',
            ],
        ];

        foreach ($kamarData as $kamar) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => $kamar['nomor_kamar']],
                $kamar
            );
        }
    }
}
