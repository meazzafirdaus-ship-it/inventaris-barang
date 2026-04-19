<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'lokasi',
        'kondisi',
        'stok',
        'stok_minimal',
        'kategori',
    ];

    /**
     * Get the histories for the item.
     */
    public function histories(): HasMany
    {
        return $this->hasMany(ItemHistory::class);
    }

    /**
     * Check if item stock is low
     */
    public function isStokLow(): bool
    {
        return $this->stok <= $this->stok_minimal;
    }

    /**
     * Get kondisi label
     */
    public function getKondisiLabelAttribute(): string
    {
        return match ($this->kondisi) {
            'baik' => '✓ Baik',
            'rusak' => '✗ Rusak',
            'perlu_servis' => '⚙ Perlu Servis',
            default => 'Unknown',
        };
    }

    /**
     * Update kondisi and log history
     */
    public function updateKondisi(string $kondisiBaru, string $keterangan = null): void
    {
        $kondisiLama = $this->kondisi;
        
        $this->update(['kondisi' => $kondisiBaru]);
        
        ItemHistory::create([
            'item_id' => $this->id,
            'tipe_perubahan' => 'kondisi',
            'nilai_lama' => $kondisiLama,
            'nilai_baru' => $kondisiBaru,
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Update stok and log history
     */
    public function updateStok(int $stokBaru, string $keterangan = null): void
    {
        $stokLama = $this->stok;
        
        $this->update(['stok' => $stokBaru]);
        
        ItemHistory::create([
            'item_id' => $this->id,
            'tipe_perubahan' => 'stok',
            'nilai_lama' => (string) $stokLama,
            'nilai_baru' => (string) $stokBaru,
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Update lokasi and log history
     */
    public function updateLokasi(string $lokasiBar, string $keterangan = null): void
    {
        $lokasiBaru = $this->lokasi;
        
        $this->update(['lokasi' => $lokasiBar]);
        
        ItemHistory::create([
            'item_id' => $this->id,
            'tipe_perubahan' => 'lokasi',
            'nilai_lama' => $lokasiBaru,
            'nilai_baru' => $lokasiBar,
            'keterangan' => $keterangan,
        ]);
    }
}
