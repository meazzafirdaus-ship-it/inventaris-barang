<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    protected $fillable = ['barang_id','aksi'];

    public function item()
    {
        return $this->belongsTo(Item::class, 'barang_id');
    }
}

