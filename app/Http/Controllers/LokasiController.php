<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasis = Lokasi::all();
        return view('lokasi.index', compact('lokasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'keterangan' => 'nullable|string'
        ]);

        Lokasi::create($request->only(['nama_lokasi','keterangan']));
        return redirect()->back()->with('success', 'Lokasi berhasil ditambahkan');
    }

    public function destroy(Lokasi $lokasi)
    {
        $lokasi->delete();
        return redirect()->back()->with('success', 'Lokasi berhasil dihapus');
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'keterangan' => 'nullable|string'
        ]);

        $lokasi->update($request->only(['nama_lokasi','keterangan']));
        return redirect()->back()->with('success', 'Lokasi berhasil diperbarui');
    }
}
