<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Kategori;
use App\Models\Siswa;

class homecontroller extends Controller
{
    public function index()
    {
        try {
            $total = Pengaduan::count();
            $selesai = Pengaduan::where('status', 'Selesai')->count();
            $menunggu = Pengaduan::where('status', 'Menunggu')->count();
            $proses = Pengaduan::where('status', 'Proses')->count();
            $kategoriCount = Kategori::count();
            $siswaCount = Siswa::count();

            $pengaduans = Pengaduan::with('kategori', 'siswa')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $total = 0;
            $selesai = 0;
            $pengaduans = collect();
        }
        return view('home', compact('total', 'selesai', 'pengaduans', 'menunggu', 'proses', 'kategoriCount', 'siswaCount'));
    }
}
