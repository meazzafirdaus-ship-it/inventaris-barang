<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'tipe_perubahan',
        'nilai_lama',
        'nilai_baru',
        'keterangan',
    ];

    /**
     * Get the item that owns the history.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Get display text for the change
     */
    public function getDisplayTextAttribute(): string
    {
        $tipe = match ($this->tipe_perubahan) {
            'kondisi' => 'Kondisi',
            'stok' => 'Stok',
            'lokasi' => 'Lokasi',
            default => ucfirst($this->tipe_perubahan),
        };

        return "{$tipe}: {$this->nilai_lama} → {$this->nilai_baru}";
    }
}
