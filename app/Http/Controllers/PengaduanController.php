<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Siswa;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        // If siswa logged in, show only their pengaduans
        if (session('user_type') === 'siswa' && session()->has('siswa_id')) {
            $siswaId = session('siswa_id');
            $pengaduans = Pengaduan::where('siswa_id', $siswaId)->with(['kategori','siswa'])->paginate(15);
            return view('pengaduan.index', compact('pengaduans'));
        }

        // Otherwise (admin), provide filtering list
        // Eager-load related kategori and siswa to ensure kategori is available in views
        $query = Pengaduan::with(['kategori','siswa']);

        if (request()->filled('siswa')) {
            $query->where('siswa_id', request('siswa'));
        }

        if (request()->filled('kategori')) {
            $query->where('id_kategori', request('kategori'));
        }

        if (request()->filled('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }

        if (request()->filled('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }

        if (request()->filled('month') && request()->filled('year')) {
            $query->whereMonth('created_at', request('month'))->whereYear('created_at', request('year'));
        }

        $sort = request('sort', 'desc');
        $query->orderBy('id_pelaporan', $sort === 'asc' ? 'asc' : 'desc');

        $pengaduans = $query->paginate(15)->appends(request()->query());

        $siswas = Siswa::orderBy('nis')->get();
        $kategoris = Kategori::orderBy('ket_kategori')->get();

        return view('pengaduan.index', compact('pengaduans','siswas','kategoris'));
    }

    public function create()
    {
        if (session('user_type') !== 'siswa' || !session()->has('siswa_id')) {
            return redirect()->route('login');
        }

        $kategoris = Kategori::orderBy('ket_kategori')->get();
        return view('pengaduan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        if (session('user_type') !== 'siswa' || !session()->has('siswa_id')) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul' => 'nullable|string|max:100',
            'isi' => 'required|string',
            'lokasi' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Jika tidak ada file baru, jangan biarkan key 'gambar' (null) menimpa nilai lama
        if (!$request->hasFile('gambar') && array_key_exists('gambar', $data)) {
            unset($data['gambar']);
        }
        $data['siswa_id'] = session('siswa_id');
        $data['status'] = 'Menunggu';

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('pengaduan', 'public');
            $data['gambar'] = $path;
        }

        Pengaduan::create($data);

        return redirect()->route('pengaduan.index')->with('success','Pengaduan terkirim.');
    }

    public function show(Pengaduan $pengaduan)
    {
        // Ensure kategori and siswa relations are loaded for the detail view
        $pengaduan->load(['kategori','siswa']);

        // Admin dapat melihat semua pengaduan
        if (session('user_type') === 'admin') {
            return view('pengaduan.show', compact('pengaduan'));
        }

        // Siswa hanya bisa melihat pengaduan mereka sendiri
        if (session('user_type') !== 'siswa' || session('siswa_id') != $pengaduan->siswa_id) {
            return redirect()->route('login');
        }

        return view('pengaduan.show', compact('pengaduan'));
    }

    public function edit(Pengaduan $pengaduan)
    {
        if (session('user_type') !== 'siswa' || session('siswa_id') != $pengaduan->siswa_id) {
            return redirect()->route('login');
        }

        $kategoris = Kategori::orderBy('ket_kategori')->get();
        return view('pengaduan.edit', compact('pengaduan', 'kategoris'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        if (session('user_type') !== 'siswa' || session('siswa_id') != $pengaduan->siswa_id) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul' => 'nullable|string|max:100',
            'isi' => 'required|string',
            'lokasi' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($pengaduan->gambar && Storage::disk('public')->exists($pengaduan->gambar)) {
                Storage::disk('public')->delete($pengaduan->gambar);
            }
            // Simpan gambar baru
            $data['gambar'] = $request->file('gambar')->store('pengaduan', 'public');
        }

        $pengaduan->update($data);

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan diperbarui.');
    }

    public function destroy(Pengaduan $pengaduan)
    {
        // Admin can delete any pengaduan
        if (session('user_type') === 'admin') {
            if ($pengaduan->gambar && Storage::disk('public')->exists($pengaduan->gambar)) {
                Storage::disk('public')->delete($pengaduan->gambar);
            }
            $pengaduan->delete();
            return redirect()->route('pengaduan.index')->with('success', 'Pengaduan dihapus.');
        }

        // Siswa can only delete their own pengaduan
        if (session('user_type') !== 'siswa' || session('siswa_id') != $pengaduan->siswa_id) {
            return redirect()->route('login');
        }

        if ($pengaduan->gambar && Storage::disk('public')->exists($pengaduan->gambar)) {
            Storage::disk('public')->delete($pengaduan->gambar);
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan dihapus.');
    }

    /**
     * Admin: update status of a pengaduan
     */
    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        if (session('user_type') !== 'admin') {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'status' => 'required|string|in:Menunggu,Proses,Selesai'
        ]);

        $pengaduan->status = $data['status'];
        $pengaduan->save();

        return redirect()->back()->with('success', 'Status pengaduan diperbarui.');
    }
}
