<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-white">📜 Riwayat Perubahan</h2>
                <p class="text-blue-100 mt-1">Pantau semua perubahan dan aktivitas pada inventaris</p>
            </div>
            <a href="{{ route('laporan.riwayat.export') }}" class="flex items-center gap-2 px-6 py-3 text-blue-600 font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                <span>📥</span> Export PDF
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-600 font-medium rounded-lg hover:bg-blue-200 transition">
                    ← Kembali ke Laporan
                </a>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Riwayat Perubahan Barang</h3>
                    <p class="text-sm text-gray-500 mt-1">Total {{ count($riwayat) }} perubahan</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                            <tr class="uppercase text-xs font-bold tracking-wider">
                                <th class="py-4 px-6 text-left">Tanggal & Waktu</th>
                                <th class="py-4 px-6 text-left">Nama Barang</th>
                                <th class="py-4 px-6 text-left">Jenis Perubahan</th>
                                <th class="py-4 px-6 text-left">Dari → Ke</th>
                                <th class="py-4 px-6 text-left">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($riwayat as $r)
                                <tr class="hover:bg-blue-50 transition-colors duration-200">
                                    <td class="py-4 px-6">
                                        <div class="flex flex-col">
                                            <span class="font-medium text-gray-900">{{ $r->created_at->format('d M Y') }}</span>
                                            <span class="text-sm text-gray-500">{{ $r->created_at->format('H:i') }} WIB</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="font-medium text-gray-900">{{ $r->item ? $r->item->nama_barang : '❌ Barang tidak ditemukan' }}</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        @php
                                            $changeTypes = [
                                                'stok' => ['icon' => '📦', 'color' => 'bg-blue-100 text-blue-800', 'label' => 'Stok'],
                                                'kondisi' => ['icon' => '✓', 'color' => 'bg-green-100 text-green-800', 'label' => 'Kondisi'],
                                                'kategori' => ['icon' => '📂', 'color' => 'bg-purple-100 text-purple-800', 'label' => 'Kategori'],
                                                'harga' => ['icon' => '💰', 'color' => 'bg-yellow-100 text-yellow-800', 'label' => 'Harga'],
                                            ];
                                            $type = $changeTypes[$r->tipe_perubahan] ?? ['icon' => '⚙', 'color' => 'bg-gray-100 text-gray-800', 'label' => ucfirst($r->tipe_perubahan)];
                                        @endphp
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium {{ $type['color'] }}">
                                            {{ $type['icon'] }} {{ $type['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-1 bg-red-50 text-red-700 rounded font-mono text-sm">{{ $r->nilai_lama }}</span>
                                            <span class="text-gray-400">→</span>
                                            <span class="px-2 py-1 bg-green-50 text-green-700 rounded font-mono text-sm">{{ $r->nilai_baru }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($r->keterangan)
                                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded text-sm">{{ $r->keterangan }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <p class="text-5xl mb-3">📭</p>
                                            <p class="text-gray-500 font-medium text-lg">Belum ada riwayat perubahan</p>
                                            <p class="text-gray-400 text-sm mt-2">Semua perubahan pada barang akan ditampilkan di sini</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex gap-3 justify-between">
                <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-300">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>