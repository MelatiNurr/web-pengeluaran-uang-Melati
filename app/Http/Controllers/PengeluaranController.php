<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        $data = Pengeluaran::all();
        return view('pengeluaran.index', compact('data'));
    }

    public function create()
    {
        return view('pengeluaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required',
            'nama_pengeluaran' => 'required',
            'jumlah' => 'required',
            'kategori' => 'required',
            'keterangan' => 'required'
        ]);

        Pengeluaran::create($request->all());

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = Pengeluaran::find($id);
        return view('pengeluaran.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required',
            'nama_pengeluaran' => 'required',
            'jumlah' => 'required',
            'kategori' => 'required',
            'keterangan' => 'required'
        ]);

        $data = Pengeluaran::find($id);
        $data->update($request->all());

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $data = Pengeluaran::find($id);
        $data->delete();

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data berhasil dihapus!');
    }
}
