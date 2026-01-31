<?php

namespace App\Http\Controllers;

use App\Models\Sarana;
use Illuminate\Http\Request;

class SaranaController extends Controller
{
    public function index()
    {
        $saranas = Sarana::paginate(10);
        return view('sarana.index', compact('saranas'));
    }

    public function create()
    {
        return view('sarana.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Sarana::create($request->all());

        return redirect()->route('sarana.index')->with('success', 'Sarana berhasil ditambahkan.');
    }

    public function show(Sarana $sarana)
    {
        return view('sarana.show', compact('sarana'));
    }

    public function edit(Sarana $sarana)
    {
        return view('sarana.edit', compact('sarana'));
    }

    public function update(Request $request, Sarana $sarana)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $sarana->update($request->all());

        return redirect()->route('sarana.index')->with('success', 'Sarana berhasil diperbarui.');
    }

    public function destroy(Sarana $sarana)
    {
        $sarana->delete();

        return redirect()->route('sarana.index')->with('success', 'Sarana berhasil dihapus.');
    }
}
