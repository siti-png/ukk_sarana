<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['id_kategori' => 1, 'ket_kategori' => 'Kerusakan Alat'],
            ['id_kategori' => 2, 'ket_kategori' => 'Kebersihan'],
            ['id_kategori' => 3, 'ket_kategori' => 'Bangunan'],
            ['id_kategori' => 4, 'ket_kategori' => 'Fasilitas'],
            ['id_kategori' => 5, 'ket_kategori' => 'Lainnya'],
        ];

        foreach ($items as $item) {
            Kategori::firstOrCreate(['id_kategori' => $item['id_kategori']], $item);
        }
    }
}
