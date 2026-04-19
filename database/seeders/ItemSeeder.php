<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'nama_barang' => 'Laptop Dell XPS 13',
                'deskripsi' => 'Laptop ringan untuk desain grafis',
                'lokasi' => 'Gudang A, Rak 1',
                'kondisi' => 'baik',
                'stok' => 5,
                'stok_minimal' => 2,
                'kategori' => 'Elektronik',
            ],
            [
                'nama_barang' => 'Monitor LG 24 Inch',
                'deskripsi' => 'Monitor LED Full HD',
                'lokasi' => 'Gudang A, Rak 2',
                'kondisi' => 'baik',
                'stok' => 8,
                'stok_minimal' => 3,
                'kategori' => 'Elektronik',
            ],
            [
                'nama_barang' => 'Printer HP LaserJet',
                'deskripsi' => 'Printer laser mono A4',
                'lokasi' => 'Gudang B, Rak 1',
                'kondisi' => 'rusak',
                'stok' => 2,
                'stok_minimal' => 1,
                'kategori' => 'Elektronik',
            ],
            [
                'nama_barang' => 'Meja Kerja Kayu',
                'deskripsi' => 'Meja kerja dengan 3 laci',
                'lokasi' => 'Gudang C, Area Furnitur',
                'kondisi' => 'baik',
                'stok' => 3,
                'stok_minimal' => 1,
                'kategori' => 'Furniture',
            ],
            [
                'nama_barang' => 'Kursi Kantor Executive',
                'deskripsi' => 'Kursi ergonomis dengan support punggung',
                'lokasi' => 'Gudang C, Area Furnitur',
                'kondisi' => 'perlu_servis',
                'stok' => 1,
                'stok_minimal' => 2,
                'kategori' => 'Furniture',
            ],
            [
                'nama_barang' => 'Keyboard Mekanik RGB',
                'deskripsi' => 'Keyboard gaming dengan backlighting RGB',
                'lokasi' => 'Gudang A, Rak 3',
                'kondisi' => 'baik',
                'stok' => 2,
                'stok_minimal' => 3,
                'kategori' => 'Elektronik',
            ],
            [
                'nama_barang' => 'Mouse Wireless Logitech',
                'deskripsi' => 'Mouse nirkabel dengan presisi tinggi',
                'lokasi' => 'Gudang A, Rak 3',
                'kondisi' => 'baik',
                'stok' => 15,
                'stok_minimal' => 5,
                'kategori' => 'Elektronik',
            ],
            [
                'nama_barang' => 'UPS Stabilizer 2000VA',
                'deskripsi' => 'UPS untuk menjaga stabilitas listrik',
                'lokasi' => 'Gudang B, Rak 2',
                'kondisi' => 'baik',
                'stok' => 4,
                'stok_minimal' => 2,
                'kategori' => 'Elektronik',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
