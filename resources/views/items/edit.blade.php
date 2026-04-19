<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold">Edit Barang</h1>
            <p class="text-blue-100 mt-1">{{ $item->nama_barang }}</p>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Error Alert -->
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span class="font-semibold">Terjadi kesalahan saat validasi:</span>
                <ul class="mt-2 ml-6 space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="list-disc">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('items.update', $item) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Informasi Dasar Section -->
            <div class="card p-6">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-200">
                    <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-800">Informasi Dasar</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Barang -->
                    <div>
                        <label for="nama_barang" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Nama Barang
                        </label>
                        <input type="text" 
                            id="nama_barang" 
                            name="nama_barang" 
                            value="{{ $item->nama_barang }}"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('nama_barang') border-red-500 @enderror"
                            required>
                        @error('nama_barang')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori
                        </label>
                        <input type="text" 
                            id="kategori" 
                            name="kategori" 
                            value="{{ $item->kategori }}"
                            placeholder="Contoh: Elektronik, Furniture"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('kategori') border-red-500 @enderror">
                        @error('kategori')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mt-6">
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea 
                        id="deskripsi" 
                        name="deskripsi" 
                        rows="3"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('deskripsi') border-red-500 @enderror">{{ $item->deskripsi }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Lokasi & Kondisi Section -->
            <div class="card p-6">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-200">
                    <i class="fas fa-map-marker-alt text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-800">Lokasi & Kondisi</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Lokasi -->
                    <div>
                        <label for="lokasi" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Lokasi Penyimpanan
                        </label>
                        <input type="text" 
                            id="lokasi" 
                            name="lokasi" 
                            value="{{ $item->lokasi }}"
                            placeholder="Contoh: Gudang A, Rak 5"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('lokasi') border-red-500 @enderror"
                            required>
                        @error('lokasi')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kondisi -->
                    <div>
                        <label for="kondisi" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Kondisi Barang
                        </label>
                        <select 
                            id="kondisi" 
                            name="kondisi"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('kondisi') border-red-500 @enderror"
                            required>
                            <option value="baik" {{ $item->kondisi === 'baik' ? 'selected' : '' }}>✓ Baik</option>
                            <option value="rusak" {{ $item->kondisi === 'rusak' ? 'selected' : '' }}>✗ Rusak</option>
                            <option value="perlu_servis" {{ $item->kondisi === 'perlu_servis' ? 'selected' : '' }}>⚙ Perlu Servis</option>
                        </select>
                        @error('kondisi')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Manajemen Stok Section -->
            <div class="card p-6">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-200">
                    <i class="fas fa-boxes text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-800">Manajemen Stok</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Stok Saat Ini -->
                    <div>
                        <label for="stok" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Jumlah Stok
                        </label>
                        <input type="number" 
                            id="stok" 
                            name="stok" 
                            min="0"
                            value="{{ $item->stok }}"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('stok') border-red-500 @enderror"
                            required>
                        <p class="text-gray-500 text-sm mt-2"><i class="fas fa-info-circle mr-1"></i>Masukkan jumlah barang yang ada sekarang</p>
                        @error('stok')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok Minimal -->
                    <div>
                        <label for="stok_minimal" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Stok Minimal
                        </label>
                        <input type="number" 
                            id="stok_minimal" 
                            name="stok_minimal" 
                            min="0"
                            value="{{ $item->stok_minimal }}"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('stok_minimal') border-red-500 @enderror"
                            required>
                        <p class="text-gray-500 text-sm mt-2"><i class="fas fa-info-circle mr-1"></i>Notifikasi akan muncul jika stok di bawah ini</p>
                        @error('stok_minimal')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Keterangan Perubahan Section -->
            <div class="card p-6">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-200">
                    <i class="fas fa-comment-dots text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-800">Keterangan Perubahan</h3>
                </div>

                <div>
                    <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-2">
                        Catatan (Opsional)
                    </label>
                    <textarea 
                        id="keterangan" 
                        name="keterangan" 
                        rows="3"
                        placeholder="Contoh: Perbaikan kondisi, Restock barang, dll"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">{{ old('keterangan') }}</textarea>
                    <p class="text-gray-500 text-sm mt-2"><i class="fas fa-info-circle mr-1"></i>Masukkan alasan atau penjelasan perubahan barang ini untuk riwayat</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <button type="submit" class="btn btn-primary px-8 py-3">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('items.show', $item) }}" class="btn btn-secondary px-8 py-3">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
