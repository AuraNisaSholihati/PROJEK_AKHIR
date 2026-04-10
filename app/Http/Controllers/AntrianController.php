<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Warga;
use Illuminate\Http\Request;

class AntrianController extends Controller
{

public function index()
{
    $antrian = Antrian::with('warga')->orderBy('id','asc')->get();
    return view('home.antrian.index', compact('antrian'));
}

public function create()
{
    $warga = Warga::all();
    return view('home.antrian.create', compact('warga'));
}

public function store(Request $request)
{

$last = Antrian::orderBy('id','desc')->first();

if(!$last){
    $nomor = "A001";
}else{
    $number = intval(substr($last->no_antrian,1)) + 1;
    $nomor = "A".str_pad($number,3,'0',STR_PAD_LEFT);
}

Antrian::create([
'id_warga' => $request->id_warga,
'no_antrian' => $nomor,
'status' => 'menunggu',
'tanggal' => date('Y-m-d')
]);

return redirect()->route('antrian.index')
->with('success','Antrian berhasil ditambahkan');

}


public function panggil($id)
{

$antrian = Antrian::with('warga')->findOrFail($id);

$antrian->update([
'status' => 'selesai'
]);

return view('home.antrian.panggil',compact('antrian'));

}


public function destroy($id)
{

$antrian = Antrian::findOrFail($id);

$antrian->delete();

return redirect()->route('antrian.index')
->with('success','Antrian berhasil dihapus');

}

public function destroySelected(Request $request)
{
    $ids = $request->input('ids', []);

    if (empty($ids)) {
        return redirect()->back()->with('error', 'Pilih data antrian terlebih dahulu');
    }

    Antrian::whereIn('id', $ids)->delete();

    return redirect()->route('antrian.index')
        ->with('success', 'Antrian terpilih berhasil dihapus');
}

public function destroyAll()
{
    Antrian::query()->delete();

    return redirect()->route('antrian.index')
        ->with('success', 'Semua antrian berhasil dihapus');
}

}