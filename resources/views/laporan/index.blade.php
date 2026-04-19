<x-app-layout>
    <div class="py-10 bg-gray-100 min-h-screen text-gray-800">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="bg-blue shadow rounded-2xl p-6 mb-6 flex justify-between items-center">
                <div>
                    <h4 class="text-lg font-bold text-gray-900">Laporan Barang</h4>
                    <p class="text-sm text-gray-500">Total Barang: {{ $barang->count() }}</p>
                </div>
                <a href="{{ route('laporan.export') }}" 
                   class="flex items-center gap-2 px-6 py-3 text-blue-600 font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                     📥 Export PDF
                </a>
            </div>

            <!-- CARD -->
            <div class="bg-blue rounded-2xl shadow-xl overflow-hidden">

                <!-- FILTER -->
                <div class="px-6 py-4 border-b bg-gray-50">
                    <form method="GET" action="{{ route('laporan.index') }}" 
                    class="flex gap-3 items-center">

                    <!-- Dropdown -->
                    <select name="kondisi" 
                        class="border rounded-lg px-4 py-2 text-gray-700">
                        <option value="">Kondisi</option>
                        <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak" {{ request('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="perlu_servis" {{ request('kondisi') == 'perlu_servis' ? 'selected' : '' }}>Perlu Servis</option>
                    </select>

                    <!-- Tombol Filter -->
                    <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-lg shadow transition">
                        Filter
                    </button>

                    <!-- Tombol Reset -->
                    <a href="{{ route('laporan.index') }}" 
                        class="bg-gray-400 hover:bg-gray-500 px-5 py-2 rounded-lg shadow transition">
                        Reset
                    </a>

                </form>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-gray-800">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold">Nama</th>
                                <th class="px-6 py-3 text-center font-semibold">Kategori</th>
                                <th class="px-6 py-3 text-center font-semibold">Kondisi</th>
                                <th class="px-6 py-3 text-center font-semibold">Stok</th>
                                <th class="px-6 py-3 text-center font-semibold">Stok Minimal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($barang as $item)
                                <tr class="border-t hover:bg-gray-50 transition">
                                    <td class="px-6 py-3">{{ $item->nama_barang }}</td>
                                    <td class="px-6 py-3 text-center">{{ $item->kategori ?? '-' }}</td>

                                    <!-- KONDISI STYLE -->
                                    <td class="px-6 py-3 text-center font-semibold">
                                        @if($item->kondisi == 'baik')
                                            <span style="color:green;">✔ Baik</span>
                                        @elseif($item->kondisi == 'rusak')
                                            <span style="color:red;">✖ Rusak</span>
                                        @else
                                            <span style="color:orange;">⚙ Servis</span>
                                        @endif
                                    </td>

                                    <!-- STOK -->
                                    <td class="px-6 py-3 text-center font-semibold
                                        {{ $item->stok <= $item->stok_minimal ? 'text-red-600' : 'text-gray-800' }}">
                                        {{ $item->stok }}
                                    </td>

                                    <td class="px-6 py-3 text-center text-gray-600">
                                        {{ $item->stok_minimal }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-10 text-gray-500">
                                        Tidak ada data barang
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>