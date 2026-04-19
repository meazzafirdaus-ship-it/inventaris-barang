<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->has('search')) {
            $query->where('nama_barang', 'like', '%'.$request->search.'%');
        }

        if ($request->has('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $items = $query->get();
        $stokHampirHabis = Item::whereColumn('stok', '<=', 'stok_minimal')->count();

        return view('items.index', compact('items', 'stokHampirHabis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|in:baik,rusak,perlu_servis',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
            'kategori' => 'nullable|string|max:255',
        ]);

        Item::create($validated);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $histories = $item->histories()->latest()->get();
        return view('items.show', compact('item', 'histories'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|in:baik,rusak,perlu_servis',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
            'kategori' => 'nullable|string|max:255',
        ]);

        $keterangan = $request->input('keterangan');

        // Log perubahan kondisi
        if ($item->kondisi !== $validated['kondisi']) {
            $item->updateKondisi($validated['kondisi'], $keterangan);
        }

        // Log perubahan stok
        if ($item->stok !== $validated['stok']) {
            $item->updateStok($validated['stok'], $keterangan);
        }

        // Update data lainnya
        $item->update([
            'nama_barang' => $validated['nama_barang'],
            'deskripsi' => $validated['deskripsi'],
            'kategori' => $validated['kategori'],
            'stok_minimal' => $validated['stok_minimal'],
        ]);

        return redirect()->route('items.show', $item)->with('success', 'Barang berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus');
    }

    /**
     * Update kondisi barang
     */
    public function updateKondisi(Request $request, Item $item)
    {
        $request->validate([
            'kondisi' => 'required|in:baik,rusak,perlu_servis',
            'keterangan' => 'nullable|string',
        ]);

        $item->updateKondisi($request->kondisi, $request->keterangan);

        return redirect()->back()->with('success', 'Kondisi barang berhasil diperbarui');
    }
}
