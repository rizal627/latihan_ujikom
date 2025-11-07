<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resep;

class ResepController extends Controller
{
    public function index()
    {
        $resep = Resep::all();
        return view('home.resep.index', compact('resep'));
    }

    public function create()
    {
        return view('home.resep.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'notta' => 'required|max:45',
            'fre_obat' => 'required',
        ]
    );
         //tambah data baru
        Resep::create([
            'notta' => $request->notta,
            'fre_obat' => $request->fre_obat,
        ]);

        return redirect()->route('resep.index')->with('success', 'Data resep berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $resep = Resep::findOrFail($id);
        return view('home.resep.edit', compact('resep'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'notta' => 'required|max:45',
            'fre_obat' => 'required',
        ]);

        $resep = Resep::findOrFail($id);
        $resep->update([
            'notta' => $request->notta,
            'fre_obat' => $request->fre_obat,
        ]);

        return redirect()->route('resep.index')->with('success', 'Data resep berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $resep = Resep::findOrFail($id);
        $resep->delete();
        return redirect()->route('resep.index')->with('success', 'Data resep berhasil dihapus');
    }
}
