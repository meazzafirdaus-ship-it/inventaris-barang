<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display dashboard with inventory statistics.
     */
    public function index()
    {
        $totalBarang = Item::count();

        $warning = Item::whereColumn('stok','<=','stok_minimum')->get();

        $stokHampirHabis = Item::whereColumn('stok', '<=', 'stok_minimal')->count();
        $barangRusak = Item::where('kondisi', 'rusak')->count();
        $barangPerluServis = Item::where('kondisi', 'perlu_servis')->count();

        $totalStok = Item::sum('stok');

        $baik = Item::where('kondisi','baik')->count();
        $rusak = Item::where('kondisi','rusak')->count();
        $servis = Item::where('kondisi','perlu_servis')->count();

        // Statistik per kategori
        $statistikKategori = Item::selectRaw('kategori, COUNT(*) as jumlah, SUM(stok) as total_stok')
            ->whereNotNull('kategori')
            ->groupBy('kategori')
            ->get();

        // Statistik kondisi
        $statistikKondisi = Item::selectRaw('kondisi, COUNT(*) as jumlah')
            ->groupBy('kondisi')
            ->get();

        // Item dengan stok hampir habis
        $itemStokHampirHabis = Item::whereColumn('stok', '<=', 'stok_minimal')
            ->orderBy('stok')
            ->limit(5)
            ->get();

        // Item terbaru
        $recentItems = Item::latest()->limit(5)->get();

        // Riwayat terbaru
        $riwayatTerbaru = \App\Models\ItemHistory::latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalBarang',
            'stokHampirHabis',
            'barangRusak',
            'barangPerluServis',
            'totalStok',
            'baik',
            'rusak',
            'servis',
            'statistikKategori',
            'statistikKondisi',
            'itemStokHampirHabis',
            'recentItems',
            'riwayatTerbaru'
        ));
    }
}

