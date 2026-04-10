<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index()
    {
        $warga = Warga::all();
        return view('home.warga.index', compact('warga'));
    }

    public function create()
    {
        return view('home.warga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_warga' => 'required',
            'nik' => 'required',
            'alamat' => 'required'
        ]);

        Warga::create([
            'nama_warga' => $request->nama_warga,
            'nik' => $request->nik,
            'alamat' => $request->alamat
        ]);

        return redirect()->route('warga.index')
            ->with('success', 'Data warga berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
{
    $warga = Warga::findOrFail($id);
    return view('home.warga.edit', compact('warga'));
}

public function update(Request $request, string $id)
{
    $request->validate([
        'nama_warga' => 'required',
        'nik' => 'required',
        'alamat' => 'required'
    ]);

    $warga = Warga::findOrFail($id);

    $warga->update([
        'nama_warga' => $request->nama_warga,
        'nik' => $request->nik,
        'alamat' => $request->alamat
    ]);

    return redirect()->route('warga.index')
        ->with('success','Data warga berhasil diupdate');
}

public function destroy(string $id)
{
    $warga = Warga::findOrFail($id);
    $warga->delete();

    return redirect()->route('warga.index')
        ->with('success','Data warga berhasil dihapus');
}

public function destroySelected(Request $request)
{
    $ids = $request->input('ids', []);

    if (empty($ids)) {
        return redirect()->back()->with('error', 'Pilih data warga terlebih dahulu');
    }

    Warga::whereIn('id', $ids)->delete();

    return redirect()->route('warga.index')
        ->with('success', 'Data warga terpilih berhasil dihapus');
}

public function destroyAll()
{
    Warga::query()->delete();

    return redirect()->route('warga.index')
        ->with('success', 'Semua data warga berhasil dihapus');
}
}