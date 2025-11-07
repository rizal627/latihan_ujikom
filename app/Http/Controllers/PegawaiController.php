<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::all();
        return view('home.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('home.pegawai.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:45',
            'alamat' => 'required',
            'telepon' => 'required',
            'supplier' => 'required',

        ]
    );
         //tambah data baru
        Pegawai::create([
            'nama'=> $request->nama,
            'alamat' => $request->alamat,
            'telepon'=> $request->telepon,
            'supplier'=> $request->supplier,

        ]);

        return redirect()->route('pegawai.index')->with('success', 'Data resep berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('home.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
             'nama' => 'required|max:45',
            'alamat' => 'required',
            'telepon' => 'required',
            'supplier' => 'required',

        ]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update([
            'nama'=> $request->nama,
            'alamat' => $request->alamat,
            'telepon'=> $request->telepon,
            'supplier'=> $request->supplier,
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Data resep berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $pegawai = pegawai::findOrFail($id);
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data resep berhasil dihapus');
    }
}
