<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index(Request $request)
    {
        $query = InputAspirasi::with('siswa', 'kategori');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $aspirasis = $query->paginate(10);
        $kategoris = Kategori::all();

        return view('aspirasi.index', compact('aspirasis', 'kategoris'));
    }

    public function show(InputAspirasi $aspirasi)
    {
        return view('aspirasi.show', compact('aspirasi'));
    }

    public function edit(InputAspirasi $aspirasi)
    {
        $kategoris = Kategori::all();
        return view('aspirasi.edit', compact('aspirasi', 'kategoris'));
    }

    public function update(Request $request, InputAspirasi $aspirasi)
    {
        $request->validate([
            'lokasi' => 'required|string',
            'keterangan' => 'required|string',
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'nullable|string',
            'id_kategori' => 'required|exists:kategori,id_kategori',
        ]);

        $aspirasi->update($request->all());

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil diperbarui.');
    }

    public function destroy(InputAspirasi $aspirasi)
    {
        $aspirasi->delete();

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}
