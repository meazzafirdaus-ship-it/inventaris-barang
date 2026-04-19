<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Riwayat;
use App\Models\Item;

class RiwayatController extends Controller
{
    //
    public function store(Request $request)
{
    $barang = Item::create($request->all());

    Riwayat::create([
        'barang_id' => $barang->id,
        'aksi' => 'Barang ditambahkan'
    ]);

    return redirect()->back();
}
    public function update(Request $request, $id)
{
    $barang = Item::findOrFail($id);

    if($barang->stok != $request->stok){
        Riwayat::create([
            'barang_id' => $id,
            'aksi' => 'Stok berubah dari '.$barang->stok.' ke '.$request->stok
        ]);
    }

    if($barang->kondisi != $request->kondisi){
        Riwayat::create([
            'barang_id' => $id,
            'aksi' => 'Kondisi berubah dari '.$barang->kondisi.' ke '.$request->kondisi
        ]);
    }

    $barang->update($request->all());

    return redirect()->back();
}

}
