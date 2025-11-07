<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelian = Pembelian::all();
        return view('home.pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        return view('home.pembelian.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:45',
            'telepon' => 'required',
            'status' => 'required',
            'diskon' => 'required|numeric',
        ]);

        Pembelian::create([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'status' => $request->status,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil ditambahkan');
    }

    public function edit($id_pembelian)
    {
        $pembelian = Pembelian::findOrFail($id_pembelian);
        return view('home.pembelian.edit', compact('pembelian'));
    }

    public function update(Request $request, $id_pembelian)
    {
        $request->validate([
            'nama' => 'required|max:45',
            'telepon' => 'required',
            'status' => 'required',
            'diskon' => 'required|numeric',
        ]);

        $pembelian = Pembelian::findOrFail($id_pembelian);
        $pembelian->update([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'status' => $request->status,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil diperbarui');
    }

    public function destroy($id_pembelian)
    {
        $pembelian = Pembelian::findOrFail($id_pembelian);
        $pembelian->delete();
        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil dihapus');
    }
}
