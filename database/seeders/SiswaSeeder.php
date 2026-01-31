<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['nis' => '10001', 'nama' => 'Ahmad Rizki', 'kelas' => '10', 'is_kelas_admin' => false],
            ['nis' => '10002', 'nama' => 'Budi Santoso', 'kelas' => '10', 'is_kelas_admin' => true],
            ['nis' => '10003', 'nama' => 'Citra Dewi', 'kelas' => '10', 'is_kelas_admin' => false],
            ['nis' => '10004', 'nama' => 'Doni Hermawan', 'kelas' => '10', 'is_kelas_admin' => false],
            ['nis' => '11001', 'nama' => 'Eka Putri', 'kelas' => '11', 'is_kelas_admin' => false],
            ['nis' => '11002', 'nama' => 'Fajar Ramadhan', 'kelas' => '11', 'is_kelas_admin' => true],
            ['nis' => '11003', 'nama' => 'Gina Wijaya', 'kelas' => '11', 'is_kelas_admin' => false],
            ['nis' => '11004', 'nama' => 'Hendra Susanto', 'kelas' => '11', 'is_kelas_admin' => false],
            ['nis' => '12001', 'nama' => 'Indah Kusuma', 'kelas' => '12', 'is_kelas_admin' => false],
            ['nis' => '12002', 'nama' => 'Joko Handoko', 'kelas' => '12', 'is_kelas_admin' => true],
        ];

        foreach ($items as $item) {
            Siswa::firstOrCreate(['nis' => $item['nis']], $item);
        }
    }
}

