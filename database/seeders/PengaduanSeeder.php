<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaduan;
use Carbon\Carbon;

class PengaduanSeeder extends Seeder
{
    public function run()
    {
        $pengaduans = [
            [
                'siswa_id' => 1,
                'id_kategori' => 1,
                'judul' => 'Bangunan Depan Rusak',
                'isi' => 'Dinding bangunan depan sudah rusak parah dan perlu perbaikan segera',
                'lokasi' => 'Gedung Utama',
                'ket' => 'Kerusakan struktural',
                'gambar' => null,
                'status' => 'Menunggu',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'siswa_id' => 2,
                'id_kategori' => 2,
                'judul' => 'Kebersihan Kamar Mandi',
                'isi' => 'Kamar mandi kelas sangat kotor dan tidak terawat dengan baik',
                'lokasi' => 'Kamar Mandi Lantai 1',
                'ket' => 'Kebersihan kurang terjaga',
                'gambar' => null,
                'status' => 'Proses',
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'siswa_id' => 3,
                'id_kategori' => 3,
                'judul' => 'Kursi dan Meja Rusak',
                'isi' => 'Beberapa kursi dan meja di kelas sudah rusak dan tidak bisa digunakan',
                'lokasi' => 'Kelas X TKJ 2',
                'ket' => 'Furniture rusak',
                'gambar' => null,
                'status' => 'Selesai',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
        ];

        foreach ($pengaduans as $pengaduan) {
            Pengaduan::create($pengaduan);
        }
    }
}
