<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\ItemHistory;
use Barryvdh\DomPDF\Facade\Pdf;


class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        // Filter berdasarkan kategori
        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // Filter berdasarkan kondisi
        if($request->kondisi){
            $query->where('kondisi', strtolower($request->kondisi));
        }
        

        // Filter stok rendah
        if ($request->stok_rendah == 1) {
            $query->whereRaw('stok <= stok_minimal');
        }

        $barang = $query->orderBy('kategori')->orderBy('nama_barang')->get();

        return view('laporan.index', compact('barang'));
    }

    public function export(Request $request)
    {
        $query = Item::query();

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->kondisi) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->stok_rendah == 1) {
            $query->whereRaw('stok <= stok_minimal');
        }

        $barang = $query->orderBy('kategori')->orderBy('nama_barang')->get();
        $pdf = Pdf::loadView('laporan.pdf', compact('barang'));

        return $pdf->download('laporan.pdf');
    }

    public function riwayat()
    {
        $riwayat = ItemHistory::with('item')->orderBy('created_at', 'desc')->get();
        return view('laporan.riwayat', compact('riwayat'));
    }

    public function exportRiwayat()
    {
        $riwayat = ItemHistory::with('item')->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('laporan.riwayat_pdf', compact('riwayat'));
        return $pdf->download('laporan_riwayat.pdf');
    }
}
