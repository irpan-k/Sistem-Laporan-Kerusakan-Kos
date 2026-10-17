<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            'Listrik',
            'Air',
            'AC',
            'Internet',
            'Kebersihan',
            'Kamar Mandi',
            'Fasilitas Umum',
        ];

        foreach ($kategori as $nama) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $nama],
                ['nama_kategori' => $nama]
            );
        }
    }
}
