<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $obat = Obat::all();
        return view('home.obat.index', compact('obat'));
    }

    public function create()
    {
        return view('home.obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|max:45',
            'id_kategori' => 'required',
            'harga' => 'required',
            'satuan' => 'required',
            'stok' => 'required',
            'tanggal_kadaluarsa' => 'required',
        ]
    );
         //tambah data baru
        Obat::create([
            'nama_obat'=> $request->nama_obat,
            'id_kategori' => $request->id_kategori,
            'harga'=> $request->harga,
            'satuan'=> $request->satuan,
            'stok'=> $request->stok,
            'tanggal_kadaluarsa'=> $request->tanggal_kadaluarsa,
        ]);

        return redirect()->route('obat.index')->with('success', 'Data resep berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);
        return view('home.obat.edit', compact('obat'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
             'nama_obat' => 'required|max:45',
            'id_kategori' => 'required',
            'harga' => 'required',
            'satuan' => 'required',
            'stok' => 'required',
            'tanggal_kadaluarsa' => 'required',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update([
            'nama_obat'=> $request->nama_obat,
            'id_kategori' => $request->id_kategori,
            'harga'=> $request->harga,
            'satuan'=> $request->satuan,
            'stok'=> $request->stok,
            'tanggal_kadaluarsa'=> $request->tanggal_kadaluarsa,
        ]);

        return redirect()->route('obat.index')->with('success', 'Data resep berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $obat = obat::findOrFail($id);
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'Data resep berhasil dihapus');
    }
}
