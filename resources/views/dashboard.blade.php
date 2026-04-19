<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold">Dashboard</h1>
            <p class="text-blue-100 mt-1">Kelola inventory barang dengan mudah</p>
        </div>

        <!-- INFO ROLE -->
        <div class="text-right">
            <p class="text-sm text-white-500">Login sebagai</p>
            <span class="px-3 py-1 rounded-full text-xs font-bold
                {{ auth()->user()->role == 'admin' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                {{ strtoupper(auth()->user()->role) }}
            </span>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if(auth()->user()->role == 'admin')
            <div class="p-3 bg-green-100 text-green-700 rounded-lg text-sm font-semibold">
                Anda login sebagai ADMIN (akses penuh)
            </div>
        @else
            <div class="p-3 bg-gray-100 text-gray-700 rounded-lg text-sm">
                Anda login sebagai USER (akses terbatas)
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3">
            @if(auth()->user()->role == 'admin')
                <a href="{{ route('items.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Barang
                </a>
            @endif

            <a href="{{ route('items.index') }}" class="btn btn-primary">
                <i class="fas fa-list"></i> Lihat Semua Barang
            </a>
            @if(Route::has('laporan.index'))
                <a href="{{ route('laporan.index') }}" class="btn btn-primary">
                    <i class="fas fa-file-pdf"></i> Laporan
                </a>
                <a href="{{ route('laporan.riwayat') }}" class="btn btn-primary">
                    <i class="fas fa-history"></i> Riwayat
                </a>
            @endif
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Good Condition -->
            <div class="card p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-16 h-16 bg-green-100 rounded-full -mr-8 -mt-8"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">Kondisi Baik</span>
                        <i class="fas fa-check-circle text-green-500 text-2xl opacity-50"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-800 mb-1">{{ $baik ?? 0 }}</div>
                    <p class="text-sm text-gray-500">Item dalam kondisi baik</p>
                </div>
            </div>

            <!-- Damaged -->
            <div class="card p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-16 h-16 bg-red-100 rounded-full -mr-8 -mt-8"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-red-600 font-semibold text-sm uppercase tracking-wide">Rusak</span>
                        <i class="fas fa-exclamation-circle text-red-500 text-2xl opacity-50"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-800 mb-1">{{ $rusak ?? 0 }}</div>
                    <p class="text-sm text-gray-500">Item perlu perbaikan</p>
                </div>
            </div>

            <!-- In Service -->
            <div class="card p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-16 h-16 bg-yellow-100 rounded-full -mr-8 -mt-8"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-yellow-600 font-semibold text-sm uppercase tracking-wide">Servis</span>
                        <i class="fas fa-tools text-yellow-500 text-2xl opacity-50"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-800 mb-1">{{ $servis ?? 0 }}</div>
                    <p class="text-sm text-gray-500">Item dalam proses servis</p>
                </div>
            </div>

            <!-- Total -->
            <div class="card p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-16 h-16 bg-blue-100 rounded-full -mr-8 -mt-8"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-blue-600 font-semibold text-sm uppercase tracking-wide">Total Barang</span>
                        <i class="fas fa-cube text-blue-500 text-2xl opacity-50"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-800 mb-1">{{ $totalBarang ?? 0 }}</div>
                    <p class="text-sm text-gray-500">Seluruh inventaris</p>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Pie Chart -->
            <div class="card p-6 lg:col-span-1">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-pie text-blue-500 mr-2"></i>Distribusi Kondisi
                </h3>
                <div style="width: 300px; height: 300px; margin:auto;">
                    <canvas id="chartKondisi"></canvas>
                </div>
            </div>

            <!-- Low Stock Alert -->
            <div class="card p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">
                        <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>Stok Hampir Habis
                    </h3>
                    <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-sm font-semibold">
                        {{ count($itemStokHampirHabis) }}
                    </span>
                </div>
                <div class="overflow-x-auto">
                    @if(count($itemStokHampirHabis) > 0)
                        <table class="w-full text-sm">
                            <thead class="border-b-2 border-gray-200">
                                <tr class="text-gray-600 font-semibold">
                                    <th class="text-left py-2 px-3">Nama Barang</th>
                                    <th class="text-left py-2 px-3">Kategori</th>
                                    <th class="text-center py-2 px-3">Stok</th>
                                    <th class="text-center py-2 px-3">Min</th>
                                    <th class="text-center py-2 px-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($itemStokHampirHabis as $item)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-2 px-3 font-medium">{{ $item->nama_barang }}</td>
                                        <td class="py-2 px-3 text-gray-600 text-center">{{ $item->kategori ?? '-' }}</td>
                                        <td class="py-2 px-3 text-center">
                                            <span class="px-2 py-1 bg-orange-100 text-orange-700 rounded text-xs font-bold">
                                                {{ $item->stok }}
                                            </span>
                                        </td>
                                        <td class="py-2 px-3 text-center text-gray-600">{{ $item->stok_minimal }}</td>
                                        <td class="py-2 px-3 text-center">
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs font-semibold">
                                                <i class="fas fa-bell mr-1"></i>Peringatan
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                            <p class="text-gray-600">Semua stok dalam kondisi optimal</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Items -->
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">
                    <i class="fas fa-clock text-blue-500 mr-2"></i>Barang Terbaru
                </h3>
                <a href="{{ route('items.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="overflow-x-auto">
                @if(isset($recentItems) && count($recentItems) > 0)
                    <table class="w-full text-sm">
                        <thead class="border-b-2 border-gray-200 bg-gray-50">
                            <tr class="text-gray-700 font-semibold">
                                <th class="text-left py-3 px-3">Nama Barang</th>
                                <th class="text-left py-3 px-3">Kategori</th>
                                <th class="text-center py-3 px-3">Kondisi</th>
                                <th class="text-center py-3 px-3">Stok</th>
                                <th class="text-center py-3 px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($recentItems as $item)
                                <tr class="hover:bg-blue-50 transition">
                                    <td class="py-3 px-3 font-medium">{{ $item->nama_barang }}</td>
                                    <td class="py-3 px-3 text-gray-600 text-center">{{ $item->kategori ?? '-' }}</td>
                                    <td class="py-3 px-3 text-center font-semibold">
                                        @if($item->kondisi == 'baik')
                                            <span style="color:green;">✔ Baik</span>
                                        @elseif($item->kondisi == 'rusak')
                                            <span style="color:red;">✖ Rusak</span>
                                        @else
                                            <span style="color:orange;">⚙ Servis</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="font-semibold text-gray-800">{{ $item->stok }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <a href="{{ route('items.show', $item) }}" 
                                            style="background:#2563eb; color:#fff; padding:8px 14px; border-radius:8px; display:inline-block; font-size:14px;">
                                            LIHAT
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">Belum ada barang.</p>
                        <a href="{{ route('items.create') }}" class="btn btn-primary mt-4">
                            <i class="fas fa-plus"></i>Tambah Barang
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Last Update Info -->
        <div class="flex justify-end items-center text-sm text-gray-500">
            <i class="fas fa-clock-o mr-2"></i>
            Update terakhir: {{ now()->format('d M Y H:i') }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('chartKondisi');
            if (ctx) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Baik', 'Rusak', 'Servis'],
                        datasets: [{
                            data: [{{ $baik ?? 0 }}, {{ $rusak ?? 0 }}, {{ $servis ?? 0 }}],
                            backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                            borderColor: ['#d1fae5', '#fee2e2', '#fef3c7'],
                            borderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 15,
                                    font: { size: 12, weight: '500' }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>