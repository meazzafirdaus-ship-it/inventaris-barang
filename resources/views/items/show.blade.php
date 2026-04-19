<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold">Detail Barang</h1>
            <p class="text-blue-100 mt-1">{{ $item->nama_barang }}</p>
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

        <!-- Header Card -->
        <div class="card p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $item->nama_barang }}</h1>
                    <div class="flex flex-wrap gap-2">
                        <!-- Kondisi Badge -->
                        @if($item->kondisi === 'baik')
                            <span class="px-3 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold flex items-center gap-2">
                                <i class="fas fa-check-circle"></i> Baik
                            </span>
                        @elseif($item->kondisi === 'rusak')
                            <span class="px-3 py-2 bg-red-100 text-red-700 rounded-full text-sm font-semibold flex items-center gap-2">
                                <i class="fas fa-times-circle"></i> Rusak
                            </span>
                        @else
                            <span class="px-3 py-2 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold flex items-center gap-2">
                                <i class="fas fa-tools"></i> Perlu Servis
                            </span>
                        @endif

                        <!-- Stock Alert -->
                        @if($item->isStokLow())
                            <span class="px-3 py-2 bg-orange-100 text-orange-700 rounded-full text-sm font-semibold flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle"></i> Stok Rendah
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-2">
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('items.destroy', $item) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white" onclick="return confirm('Yakin ingin menghapus barang ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Informasi Barang -->
            <div class="card p-6">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-200">
                    <i class="fas fa-cube text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-800">Informasi Barang</h3>
                </div>

                <div class="space-y-4">
                    @if($item->kategori)
                        <div>
                            <div class="text-sm font-semibold text-blue-600 mb-1">Kategori</div>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">{{ $item->kategori }}</span>
                        </div>
                    @endif

                    @if($item->deskripsi)
                        <div>
                            <div class="text-sm font-semibold text-blue-600 mb-1">Deskripsi</div>
                            <p class="text-gray-700">{{ $item->deskripsi }}</p>
                        </div>
                    @endif

                    <div>
                        <div class="text-sm font-semibold text-blue-600 mb-1">
                            <i class="fas fa-map-marker-alt mr-1"></i>Lokasi Penyimpanan
                        </div>
                        <p class="text-gray-700">{{ $item->lokasi }}</p>
                    </div>

                    <div>
                        <div class="text-sm font-semibold text-blue-600 mb-1">
                            <i class="fas fa-calendar-alt mr-1"></i>Dibuat Pada
                        </div>
                        <p class="text-gray-700">{{ $item->created_at->translatedFormat('d F Y H:i') }}</p>
                    </div>

                    <div>
                        <div class="text-sm font-semibold text-blue-600 mb-1">
                            <i class="fas fa-sync-alt mr-1"></i>Diperbarui Pada
                        </div>
                        <p class="text-gray-700">{{ $item->updated_at->translatedFormat('d F Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Manajemen Stok -->
            <div class="card p-6">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-200">
                    <i class="fas fa-boxes text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-800">Manajemen Stok</h3>
                </div>

                <div class="space-y-4">
                    <!-- Current Stock -->
                    <div class="p-4 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200">
                        <div class="text-sm font-semibold text-blue-600 mb-2">Stok Saat Ini</div>
                        <div class="flex items-end gap-3">
                            <div class="text-4xl font-bold text-blue-700">{{ $item->stok }}</div>
                            <div class="text-lg mb-1">
                                @if($item->isStokLow())
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Rendah
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                        <i class="fas fa-check mr-1"></i>Normal
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Minimum Stock -->
                    <div>
                        <div class="text-sm font-semibold text-blue-600 mb-2">Stok Minimal</div>
                        <div class="px-4 py-2 bg-gray-100 rounded-lg text-gray-800 font-semibold">{{ $item->stok_minimal }} unit</div>
                    </div>

                    <!-- Stock Difference -->
                    <div>
                        <div class="text-sm font-semibold text-blue-600 mb-2">
                            <i class="fas fa-chart-bar mr-1"></i>Status Stok
                        </div>
                        @php
                            $selisih = $item->stok - $item->stok_minimal;
                            $persen = min(abs(($selisih / max($item->stok_minimal, 1)) * 100), 100);
                            $statusColor = $selisih >= 0 ? 'bg-green-500' : 'bg-red-500';
                        @endphp
                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                            <div class="h-full {{ $statusColor }} transition-all duration-300" style="width: {{ min($persen, 100) }}%"></div>
                        </div>
                        <div class="mt-2 text-sm">
                            @if($selisih >= 0)
                                <span class="text-green-600 font-semibold">
                                    <i class="fas fa-plus mr-1"></i>{{ $selisih }} unit lebih dari minimum
                                </span>
                            @else
                                <span class="text-red-600 font-semibold">
                                    <i class="fas fa-minus mr-1"></i>{{ abs($selisih) }} unit kurang dari minimum
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Section -->
        <div class="card p-6">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-200">
                <i class="fas fa-history text-blue-500 text-xl"></i>
                <h3 class="text-lg font-bold text-gray-800">Riwayat Perubahan</h3>
                @if(!$histories->isEmpty())
                    <span class="ml-auto px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                        {{ $histories->count() }}
                    </span>
                @endif
            </div>

            @if($histories->isEmpty())
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 text-3xl mb-2"></i>
                    <p class="text-gray-500">Belum ada riwayat perubahan untuk barang ini</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($histories as $history)
                        <div class="p-4 border-l-4 {{ $history->tipe_perubahan === 'kondisi' ? 'border-blue-500 bg-blue-50' : ($history->tipe_perubahan === 'stok' ? 'border-green-500 bg-green-50' : 'border-purple-500 bg-purple-50') }} rounded">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-semibold text-gray-800 mb-1">
                                        @if($history->tipe_perubahan === 'kondisi')
                                            <i class="fas fa-circle-check text-blue-600 mr-2"></i>Perubahan Kondisi
                                        @elseif($history->tipe_perubahan === 'stok')
                                            <i class="fas fa-box text-green-600 mr-2"></i>Perubahan Stok
                                        @elseif($history->tipe_perubahan === 'lokasi')
                                            <i class="fas fa-location-dot text-purple-600 mr-2"></i>Perubahan Lokasi
                                        @else
                                            <i class="fas fa-edit text-gray-600 mr-2"></i>{{ ucfirst($history->tipe_perubahan) }}
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-700 mb-2">
                                        <span class="font-semibold">Dari:</span> <span class="px-2 py-1 bg-white rounded text-sm">{{ $history->nilai_lama }}</span>
                                        <i class="fas fa-arrow-right text-gray-400 mx-2"></i>
                                        <span class="font-semibold">Ke:</span> <span class="px-2 py-1 bg-white rounded text-sm">{{ $history->nilai_baru }}</span>
                                    </div>
                                    @if($history->keterangan)
                                        <div class="text-sm text-gray-600 italic">
                                            <i class="fas fa-quote-left mr-1"></i>{{ $history->keterangan }}
                                        </div>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 whitespace-nowrap ml-4">
                                    {{ $history->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Back Button -->
        <div class="flex justify-center">
            <a href="{{ route('items.index') }}" class="btn btn-secondary px-8 py-3">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</x-app-layout>
