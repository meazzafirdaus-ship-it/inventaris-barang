<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold">Daftar Barang</h1>
            <p class="text-blue-100 mt-1">Kelola dan monitor semua item inventaris</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Success Alert -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> 
                {{ session('success') }}
            </div>
        @endif

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-4xl font-bold text-blue-600">{{ $items->count() }}</span>
                    <span class="text-gray-600">Total Barang</span>
                </div>

                @if(auth()->user()->role == 'admin' && $stokHampirHabis > 0)
                    <div class="flex items-center gap-2 text-orange-600">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">{{ $stokHampirHabis }} barang dengan stok rendah</span>
                    </div>
                @else
                    <p class="text-green-600">
                        <i class="fas fa-check-circle mr-1"></i>Semua stok dalam kondisi optimal
                    </p>
                @endif
            </div>

            @if(auth()->user()->role == 'admin')
                <a href="{{ route('items.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Barang Baru
                </a>
            @endif
        </div>

        <!-- Items Table -->
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                @if($items->count() > 0)
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b-2 border-gray-200">
                            <tr class="text-gray-700 font-semibold">
                                <th class="text-left py-3 px-4">Nama Barang</th>
                                <th class="text-left py-3 px-4">Kategori</th>
                                <th class="text-left py-3 px-4">Lokasi</th>
                                <th class="text-center py-3 px-4">Stok</th>
                                <th class="text-center py-3 px-4">Kondisi</th>
                                <th class="text-center py-3 px-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @foreach($items as $item)
                                <tr class="hover:bg-blue-50 transition">
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-gray-800">{{ $item->nama_barang }}</div>

                                        @if(auth()->user()->role == 'admin' && $item->isStokLow())
                                            <div class="text-xs text-orange-600 mt-1">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>Stok rendah
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4">
                                        @if($item->kategori)
                                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                                {{ $item->kategori }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-gray-700">
                                        <i class="fas fa-map-marker-alt text-blue-500 mr-1"></i>{{ $item->lokasi }}
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <span class="font-bold text-lg text-gray-800">{{ $item->stok }}</span>

                                            <span class="px-2 py-1 rounded text-xs font-semibold
                                                {{ $item->stok <= $item->stok_minimal ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">
                                                Min: {{ $item->stok_minimal }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        @if($item->kondisi === 'baik')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                                ✔ Baik
                                            </span>
                                        @elseif($item->kondisi === 'rusak')
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                                ✖ Rusak
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                                ⚙ Servis
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <div class="flex justify-center gap-2">

                                            <!-- Lihat (SEMUA ROLE) -->
                                            <a href="{{ route('items.show', $item) }}"
                                               class="p-2 rounded-lg text-blue-600 hover:bg-blue-100 transition">
                                                Lihat
                                            </a>

                                            @if(auth()->user()->role == 'admin')

                                                <!-- Edit -->
                                                <a href="{{ route('items.edit', $item) }}"
                                                   class="p-2 rounded-lg text-amber-600 hover:bg-amber-100 transition">
                                                    Edit
                                                </a>

                                                <!-- Delete -->
                                                <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="p-2 rounded-lg text-red-600 hover:bg-red-100 transition"
                                                        onclick="return confirm('Yakin hapus?')">
                                                        Hapus
                                                    </button>
                                                </form>

                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-600 text-lg mb-4">Belum ada barang</p>

                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('items.create') }}" class="btn btn-primary">
                                + Tambah Barang Pertama
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>